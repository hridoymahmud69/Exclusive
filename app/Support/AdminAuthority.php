<?php

namespace App\Support;

use App\Enums\AdminPermission;
use App\Enums\AdminRole;
use App\Models\User;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Role;

/**
 * Decides what one administrator may do to another, so nobody can hand out
 * or take over more access than they hold themselves.
 */
class AdminAuthority
{
    /**
     * @return Collection<int, string>
     */
    public static function permissionsOf(User $admin): Collection
    {
        return $admin->isActiveSuperAdmin()
            ? collect(AdminPermission::cases())->map->value
            : $admin->getAllPermissions()->pluck('name')->values();
    }

    /**
     * Names of the roles this administrator may give to someone else.
     *
     * @return Collection<int, string>
     */
    public static function assignableRoles(User $actor): Collection
    {
        $roles = Role::query()->where('guard_name', 'admin')->with('permissions')->orderBy('id')->get();

        if (! $actor->isActiveSuperAdmin()) {
            $held = self::permissionsOf($actor);

            $roles = $roles->filter(fn (Role $role) => $role->name !== AdminRole::SuperAdmin->value
                && $role->permissions->pluck('name')->diff($held)->isEmpty());
        }

        return $roles->pluck('name')->values();
    }

    public static function canManage(User $actor, User $target): bool
    {
        if (! $target->isAdmin() || $actor->is($target)) {
            return false;
        }

        if ($actor->isActiveSuperAdmin()) {
            return true;
        }

        return ! $target->hasRole(AdminRole::SuperAdmin->value)
            && $target->getAllPermissions()->pluck('name')->diff(self::permissionsOf($actor))->isEmpty();
    }
}
