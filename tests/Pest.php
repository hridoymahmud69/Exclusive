<?php

use App\Enums\AdminRole;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class)->in('Feature');

function admin(AdminRole $role): User
{
    if (! Role::query()->exists()) {
        test()->seed(RolesAndPermissionsSeeder::class);
    }

    return User::factory()->admin($role)->create();
}

/** Forget users held in memory, so the next request must restore them from the session. */
function nextRequest(): void
{
    Auth::forgetGuards();
    Auth::shouldUse('web');
}

/** Log in through the real form. */
function loginAs(User $user, string $path): void
{
    nextRequest();
    test()->post($path, ['email' => $user->email, 'password' => 'password'])->assertSessionHasNoErrors()->assertRedirect();
    nextRequest();
}
