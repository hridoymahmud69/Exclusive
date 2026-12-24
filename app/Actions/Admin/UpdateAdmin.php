<?php

namespace App\Actions\Admin;

use App\Enums\AdminRole;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpdateAdmin
{
    /**
     * @throws ValidationException
     */
    public function handle(User $admin, string $name, string $role, bool $isActive): void
    {
        DB::transaction(function () use ($admin, $name, $role, $isActive) {
            // Locking these rows stops two super-admins from disabling each other at the same moment.
            $superAdmins = User::query()->activeSuperAdmins()->lockForUpdate()->pluck('id');

            $staysSuperAdmin = $isActive && $role === AdminRole::SuperAdmin->value;

            if (! $staysSuperAdmin && $superAdmins->all() === [$admin->id]) {
                throw ValidationException::withMessages([
                    'role' => 'The last active super-admin cannot be disabled or lose the role.',
                ]);
            }

            $admin->name = $name;
            $admin->is_active = $isActive;
            $admin->save();
            $admin->syncRoles($role);
        });
    }
}
