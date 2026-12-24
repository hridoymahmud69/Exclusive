<?php

namespace Database\Seeders;

use App\Enums\AdminPermission;
use App\Enums\AdminRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Makes the database match the AdminPermission and AdminRole enums. Safe to rerun on every deploy.
 */
class RolesAndPermissionsSeeder extends Seeder
{
    public function run(PermissionRegistrar $registrar): void
    {
        $registrar->forgetCachedPermissions();

        $names = array_column(AdminPermission::cases(), 'value');

        foreach ($names as $name) {
            Permission::findOrCreate($name, 'admin');
        }

        Permission::query()->where('guard_name', 'admin')->whereNotIn('name', $names)->get()->each->delete();

        foreach (AdminRole::cases() as $role) {
            Role::findOrCreate($role->value, 'admin')
                ->syncPermissions(array_column($role->permissions(), 'value'));
        }

        $registrar->forgetCachedPermissions();
    }
}
