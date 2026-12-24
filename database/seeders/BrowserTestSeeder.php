<?php

namespace Database\Seeders;

use App\Enums\AdminRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Accounts with known passwords for the Playwright suite. Never for a real database.
 */
class BrowserTestSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('e2e')) {
            throw new RuntimeException('BrowserTestSeeder only runs in the e2e environment.');
        }

        $this->call(RolesAndPermissionsSeeder::class);

        User::factory()->create(['name' => 'Casey Customer', 'email' => 'customer@example.com']);
        User::factory()->admin(AdminRole::SuperAdmin)->create(['name' => 'Robin Root', 'email' => 'super@example.com']);
        User::factory()->admin(AdminRole::Support)->create(['name' => 'Sasha Support', 'email' => 'support@example.com']);
    }
}
