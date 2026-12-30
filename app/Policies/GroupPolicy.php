<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Group;
use App\Models\User;

final class GroupPolicy
{
    public function update(User $user, Group $group): bool
    {
        return $group->user()->is($user);
    }
}
