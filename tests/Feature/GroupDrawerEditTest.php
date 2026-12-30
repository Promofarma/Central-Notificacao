<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\GroupStatus;
use App\Livewire\Group\Drawer\Edit;
use App\Models\Group;
use App\Models\Recipient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class GroupDrawerEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_updates_name_and_recipients(): void
    {
        $owner = $this->createUserWithPermission();
        $group = $this->createGroup($owner);

        Livewire::actingAs($owner)
            ->test(Edit::class)
            ->dispatch('open-drawer', id: $group->id)
            ->set('data.name', 'Novo nome')
            ->set('data.recipients', ['2'])
            ->call('handleOnSubmit')
            ->assertHasNoErrors();

        $this->assertSame('Novo nome', $group->refresh()->name);
        $this->assertSame([2], $group->recipients->modelKeys());
    }

    public function test_opening_a_group_of_another_user_returns_403(): void
    {
        $group = $this->createGroup(User::factory()->create());

        Livewire::actingAs($this->createUserWithPermission())
            ->test(Edit::class)
            ->dispatch('open-drawer', id: $group->id)
            ->assertForbidden();
    }

    public function test_owner_without_permission_changes_neither_name_nor_recipients(): void
    {
        $owner = User::factory()->create();
        $group = $this->createGroup($owner);

        Livewire::actingAs($owner)
            ->test(Edit::class)
            ->dispatch('open-drawer', id: $group->id)
            ->set('data.name', 'Novo nome')
            ->set('data.recipients', ['2'])
            ->call('handleOnSubmit');

        $this->assertSame('Grupo', $group->refresh()->name);
        $this->assertSame([1], $group->recipients->modelKeys());
    }

    private function createUserWithPermission(): User
    {
        Permission::findOrCreate('update group');

        return User::factory()->create()->givePermissionTo('update group');
    }

    private function createGroup(User $owner): Group
    {
        foreach ([1, 2] as $id) {
            Recipient::query()->forceCreate(['id' => $id, 'name' => "Loja {$id}", 'email' => "loja{$id}@example.com"]);
        }

        $group = (new Group)->forceFill(['name' => 'Grupo', 'status' => GroupStatus::ACTIVE, 'user_id' => $owner->id]);
        $group->saveQuietly();
        $group->recipients()->attach(1);

        return $group;
    }
}
