<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filters\Enums\FilterEvent;
use App\Helpers\RecipientNotificationsCache;
use App\Livewire\Recipient\Index;
use App\Models\Category;
use App\Models\Notification;
use App\Models\NotificationRecipient;
use App\Models\Recipient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class RecipientNotificationsCacheTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-30 10:00:00');

        User::factory()->create(['id' => 1]);
        Category::query()->forceCreate(['id' => 1, 'name' => 'Avisos']);

        // O RecipientObserver define o id sequencialmente: 1 e 2.
        foreach (['a', 'b'] as $name) {
            Recipient::query()->forceCreate(['name' => $name, 'email' => "{$name}@example.com"]);
        }
    }

    public function test_repeated_request_does_not_query_the_database(): void
    {
        $this->createNotification();

        $first = $this->list();

        DB::enableQueryLog();

        $this->assertSame($first, $this->list());
        $this->assertSame([], DB::getQueryLog());
    }

    public function test_filters_and_recipients_do_not_share_entries(): void
    {
        $this->createNotification();
        $this->recipientRow()->markAsRead();

        $this->assertSame(1, $this->list()['total']);
        $this->assertSame(0, $this->list(query: '?read_status=unread')['total']);
        $this->assertSame(1, $this->list(query: '?read_status=read')['total']);
        $this->assertSame(0, $this->list(query: '?type=banner')['total']);
        $this->assertSame(0, $this->list(recipientId: 2)['total']);
    }

    public function test_new_notification_appears_immediately(): void
    {
        $this->assertSame(0, $this->list()['total']);

        $this->createNotification();

        $this->assertSame(1, $this->list()['total']);
    }

    public function test_updated_notification_appears_immediately(): void
    {
        $uuid = $this->createNotification();
        $this->list();

        Notification::query()->findOrFail($uuid)->update(['title' => 'Novo título']);

        $this->assertSame('Novo título', $this->list()['data'][0]['title']);
    }

    public function test_deleted_notification_disappears_immediately(): void
    {
        $uuid = $this->createNotification();
        $this->assertSame(1, $this->list()['total']);

        Notification::query()->findOrFail($uuid)->delete();

        $this->assertSame(0, $this->list()['total']);
    }

    public function test_read_status_is_updated_immediately(): void
    {
        $this->createNotification();
        $this->assertNull($this->list()['data'][0]['readed_at']);

        $this->recipientRow()->markAsRead();

        $this->assertSame('30/12/2026 às 10:00', $this->list()['data'][0]['readed_at']);
    }

    public function test_viewed_status_is_updated_immediately_with_the_server_time(): void
    {
        $this->createNotification();
        $id = $this->list()['data'][0]['id'];

        $this->patchJson("/api/v1/notifications/notification-recipient/{$id}/mark-as-viewed", [
            'viewed_at' => '2026-12-30T13:00:00.000Z',
        ])->assertNoContent();

        $this->assertSame('30/12/2026 às 10:00', $this->list()['data'][0]['viewed_at']);
    }

    public function test_scheduled_banner_appears_and_expires_on_time_with_warm_cache(): void
    {
        $this->createNotification(['type' => 'banner', 'scheduled_date' => '2027-01-05']);

        foreach ([
            '2027-01-05 06:58:00' => 0,
            '2027-01-05 06:59:59' => 0,
            '2027-01-05 07:00:00' => 1,
            '2027-01-06 06:58:00' => 1,
            '2027-01-06 06:59:59' => 1,
            '2027-01-06 07:00:00' => 0,
        ] as $time => $total) {
            $this->travelTo($time);

            $this->assertSame($total, $this->list()['total'], $time);
        }
    }

    public function test_change_outside_the_application_appears_within_five_minutes(): void
    {
        $uuid = $this->createNotification();
        $this->list();

        DB::table('notifications')->where('uuid', $uuid)->update(['title' => 'SQL manual']);

        $this->travel(5)->minutes();

        $this->assertSame('SQL manual', $this->list()['data'][0]['title']);
    }

    public function test_result_computed_before_an_invalidation_is_not_reused(): void
    {
        RecipientNotificationsCache::remember(1, [], function (): string {
            RecipientNotificationsCache::invalidate(1);

            return 'antigo';
        });

        $this->assertSame('novo', RecipientNotificationsCache::remember(1, [], fn (): string => 'novo'));
    }

    public function test_new_notification_keeps_the_inbox_cache_of_other_recipients(): void
    {
        foreach ([1, 2] as $id) {
            Cache::tags(["recipient:{$id}"])->put('inbox', 'em cache');
        }

        $this->createNotification();

        $this->assertNull(Cache::tags(['recipient:1'])->get('inbox'));
        $this->assertSame('em cache', Cache::tags(['recipient:2'])->get('inbox'));
    }

    public function test_api_answers_from_the_database_when_the_cache_is_down(): void
    {
        $this->createNotification();
        $id = $this->recipientRow()->id;

        Exceptions::fake();
        config(['cache.default' => 'redis', 'database.redis.cache.host' => '127.0.0.1', 'database.redis.cache.port' => 1]);

        $this->assertSame(1, $this->list()['total']);
        $this->patchJson("/api/v1/notifications/notification-recipient/{$id}/mark-as-viewed")->assertNoContent();

        $this->assertNotNull($this->recipientRow()->viewed_at);
        Exceptions::assertReportedCount(2);
    }

    public function test_scheduled_notification_appears_in_the_inbox_on_time_with_warm_cache(): void
    {
        $this->createNotification(['scheduled_date' => '2027-01-05']);

        foreach (['2027-01-05 06:58:00' => 0, '2027-01-05 07:00:00' => 1] as $time => $total) {
            $this->travelTo($time);

            $this->assertCount($total, $this->inbox()->notificationRecipients, $time);
        }
    }

    public function test_inbox_filter_does_not_affect_other_computers_of_the_recipient(): void
    {
        $this->createNotification();
        $this->createNotification();
        NotificationRecipient::query()->firstOrFail()->markAsRead();

        $filtered = $this->inbox()->dispatch(FilterEvent::UPDATED, ['read_status', 'unread']);

        $this->assertCount(1, $filtered->notificationRecipients);
        $this->assertCount(2, $this->inbox()->notificationRecipients);

        $filtered->dispatch(FilterEvent::RESETED);

        $this->assertCount(2, $filtered->notificationRecipients);
    }

    private function inbox(): Testable
    {
        return Livewire::test(Index::class, ['recipient' => 1, 'category' => 1]);
    }

    /** @param  array<string, mixed>  $attributes */
    private function createNotification(array $attributes = []): string
    {
        return $this->postJson('/api/v1/notifications', [
            'title' => 'Título',
            'content' => 'Conteúdo',
            'category_id' => 1,
            'user_id' => 1,
            'recipient_ids' => [1],
            ...$attributes,
        ])->assertCreated()->json('data.uuid');
    }

    private function recipientRow(): NotificationRecipient
    {
        return NotificationRecipient::query()->where('recipient_id', 1)->sole();
    }

    /** @return array{status: string, data: list<array<string, mixed>>, total: int} */
    private function list(int $recipientId = 1, string $query = ''): array
    {
        return $this->getJson("/api/v1/notifications/recipient/{$recipientId}{$query}")->assertOk()->json();
    }
}
