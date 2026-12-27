<?php

use App\Enums\AdminPermission;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Database\Seeders\SuperAdminSeeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    config(['auth.super_admin' => ['name' => 'Root', 'email' => 'root@example.com', 'password' => 'Str0ng-Password-1']]);
});

it('syncs roles and permissions on the admin guard, repeatedly', function () {
    Permission::create(['name' => 'old.permission', 'guard_name' => 'admin']);

    $this->seed(RolesAndPermissionsSeeder::class);

    expect(Permission::pluck('name')->sort()->values()->all())
        ->toBe(collect(AdminPermission::cases())->pluck('value')->sort()->values()->all())
        ->and(Role::count())->toBe(3)
        ->and(Permission::where('guard_name', '!=', 'admin')->count() + Role::where('guard_name', '!=', 'admin')->count())->toBe(0);
});

it('creates one super-admin and then does nothing', function () {
    $this->seed(SuperAdminSeeder::class);
    config(['auth.super_admin.email' => 'second@example.com', 'auth.super_admin.password' => 'An0ther-Password']);
    $this->seed(SuperAdminSeeder::class);

    $admin = User::sole();
    expect($admin->isActiveSuperAdmin())->toBeTrue()
        ->and($admin->email)->toBe('root@example.com')
        ->and(Hash::check('Str0ng-Password-1', $admin->password))->toBeTrue();
});

it('refuses missing or weak details without revealing the password', function (string $key, ?string $value) {
    config(["auth.super_admin.{$key}" => $value]);

    try {
        $this->seed(SuperAdminSeeder::class);
        $this->fail('The seeder should have stopped.');
    } catch (RuntimeException $e) {
        expect($e->getMessage())->toContain('SUPER_ADMIN_')->not->toContain($value ?? 'Str0ng-Password-1');
    }

    expect(User::count())->toBe(0);
})->with([['name', null], ['email', null], ['password', null], ['password', 'weakpass']]);

it('will not turn a customer into the super-admin', function () {
    User::factory()->create(['email' => 'root@example.com']);

    expect(fn () => $this->seed(SuperAdminSeeder::class))->toThrow(RuntimeException::class);
});

it('accepts a simple 8-digit password only in the local environment', function () {
    config(['auth.super_admin.password' => '12345678']);
    expect(fn () => $this->seed(SuperAdminSeeder::class))->toThrow(RuntimeException::class);

    app()->detectEnvironment(fn () => 'local');
    $this->seed(SuperAdminSeeder::class);

    expect(User::sole()->isActiveSuperAdmin())->toBeTrue();
});
