<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Notification;
use App\Models\Recipient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BannerVisibilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-30 10:00:00');

        User::factory()->create(['id' => 1]);
        Category::query()->forceCreate(['id' => 1, 'name' => 'Avisos']);
        Recipient::query()->forceCreate(['id' => 1, 'name' => 'Loja', 'email' => 'loja@example.com']);
    }

    public function test_scheduled_banner_stays_visible_for_24_hours(): void
    {
        $this->createBanner('2027-01-05');

        $this->assertVisibleCountAt([
            '2027-01-05 06:59:59' => 0,
            '2027-01-05 07:00:00' => 1,
            '2027-01-06 00:01:00' => 1,
            '2027-01-06 06:59:59' => 1,
            '2027-01-06 07:00:00' => 0,
        ]);
    }

    public function test_migration_fixes_only_banners_with_wrong_expiration(): void
    {
        $withoutExpiration = $this->createBanner();
        $expiresBeforeSending = $this->createBanner('2027-01-05');
        $alreadyCorrect = $this->createBanner();

        DB::table('notifications')->where('uuid', $withoutExpiration)->update(['expires_at' => null]);
        DB::table('notifications')->where('uuid', $expiresBeforeSending)->update(['expires_at' => '2026-12-31 23:59:59']);
        DB::table('notifications')->where('uuid', $alreadyCorrect)->update(['expires_at' => '2026-12-31 23:59:59']);

        $this->travelTo('2027-01-02 10:00:00');
        (require database_path('migrations/2026_12_30_180000_fix_expires_at_of_existing_banners.php'))->up();

        $this->assertSame('2026-12-31 10:00:00', $this->expirationOf($withoutExpiration));
        $this->assertSame('2027-01-06 07:00:00', $this->expirationOf($expiresBeforeSending));
        $this->assertSame('2026-12-31 23:59:59', $this->expirationOf($alreadyCorrect));
    }

    private function createBanner(?string $scheduledDate = null): string
    {
        return $this->postJson('/api/v1/notifications', [
            'title' => 'Banner',
            'content' => 'Conteúdo',
            'type' => 'banner',
            'category_id' => 1,
            'user_id' => 1,
            'recipient_ids' => [1],
            'scheduled_date' => $scheduledDate,
        ])->assertCreated()->json('data.uuid');
    }

    private function expirationOf(string $uuid): ?string
    {
        return Notification::query()->findOrFail($uuid)->expires_at?->toDateTimeString();
    }

    private function assertVisibleCountAt(array $expected): void
    {
        foreach ($expected as $time => $total) {
            $this->travelTo($time);

            $this->assertSame($total, $this->getJson('/api/v1/notifications/recipient/1')->json('total'), $time);
        }
    }
}
