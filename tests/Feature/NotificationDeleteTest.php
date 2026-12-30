<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Notification\Delete;
use App\Models\Category;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class NotificationDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_deletes_and_sees_only_the_success_message(): void
    {
        $owner = User::factory()->create();
        $notification = $this->createNotification($owner);

        Livewire::actingAs($owner)->test(Delete::class, ['notification' => $notification])->call('delete');

        $this->assertModelMissing($notification);
        $this->assertSame(['Opa!'], $this->toastTitles());
    }

    public function test_denied_delete_keeps_the_notification_and_shows_only_the_warning(): void
    {
        $notification = $this->createNotification(User::factory()->create());

        Livewire::actingAs(User::factory()->create())
            ->test(Delete::class, ['notification' => $notification])
            ->call('delete');

        $this->assertModelExists($notification);
        $this->assertSame(['Ops!'], $this->toastTitles());
    }

    private function createNotification(User $owner): Notification
    {
        Category::query()->forceCreate(['id' => 1, 'name' => 'Avisos']);

        $notification = (new Notification)->forceFill([
            'uuid' => (string) Str::uuid(),
            'title' => 'Aviso',
            'content' => 'Conteúdo',
            'user_id' => $owner->id,
            'category_id' => 1,
        ]);
        $notification->saveQuietly();

        return $notification->fresh();
    }

    /** @return list<string> */
    private function toastTitles(): array
    {
        return array_column(session('filament.notifications', []), 'title');
    }
}
