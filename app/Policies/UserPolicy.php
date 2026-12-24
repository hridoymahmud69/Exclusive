<?php

namespace App\Policies;

use App\Enums\AdminPermission;
use App\Models\User;
use App\Support\AdminAuthority;

/**
 * Governs administrators managing other administrators.
 */
class UserPolicy
{
    public function create(User $actor): bool
    {
        return $actor->can(AdminPermission::CreateAdmins->value);
    }

    public function update(User $actor, User $target): bool
    {
        return $actor->can(AdminPermission::UpdateAdmins->value)
            && AdminAuthority::canManage($actor, $target);
    }
}
