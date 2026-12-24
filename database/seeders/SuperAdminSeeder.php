<?php

namespace Database\Seeders;

use App\Enums\AdminRole;
use App\Enums\Area;
use App\Enums\UserType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RuntimeException;

/**
 * Creates the first super-admin from SUPER_ADMIN_* environment variables. Run it explicitly:
 * php artisan db:seed --class=SuperAdminSeeder
 */
class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        if (User::query()->admins()->role(AdminRole::SuperAdmin->value)->exists()) {
            $this->command?->info('A super-admin already exists. Nothing to do.');

            return;
        }

        $validator = Validator::make(config('auth.super_admin'), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'password' => ['required', 'string', Area::Admin->passwordRule()],
        ]);

        if ($validator->fails()) {
            throw new RuntimeException('Check the SUPER_ADMIN_* variables: '.implode(' ', $validator->errors()->all()));
        }

        $attributes = $validator->validated();

        DB::transaction(function () use ($attributes) {
            $admin = new User($attributes);
            $admin->type = UserType::Admin;
            $admin->email_verified_at = now();
            $admin->save();
            $admin->assignRole(AdminRole::SuperAdmin->value);
        });

        $this->command?->info("Super-admin {$attributes['email']} created. Now remove SUPER_ADMIN_PASSWORD from the environment.");
    }
}
