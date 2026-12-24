<?php

use App\Enums\AdminRole;
use App\Models\User;
use App\Notifications\AdminResetPassword;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

const NEW_PASSWORD = 'Brand-New-Pass-1';

function resetWith(string $path, User $user, string $token)
{
    return test()->post($path, [
        'token' => $token, 'email' => $user->email,
        'password' => NEW_PASSWORD, 'password_confirmation' => NEW_PASSWORD,
    ]);
}

it('emails a link that points at the right area', function () {
    Notification::fake();
    $customer = User::factory()->create();
    $admin = admin(AdminRole::Support);

    $this->post('/forgot-password', ['email' => $customer->email]);
    $this->post('/admin/forgot-password', ['email' => $admin->email]);

    Notification::assertSentTo($customer, ResetPassword::class,
        fn ($mail) => str_contains($mail->toMail($customer)->actionUrl, url('/reset-password/')));
    Notification::assertSentTo($admin, AdminResetPassword::class,
        fn ($mail) => str_contains($mail->toMail($admin)->actionUrl, url('/admin/reset-password/')));
});

it('sends nothing for an account of the other type, but answers the same', function () {
    Notification::fake();
    $customer = User::factory()->create();
    $admin = admin(AdminRole::Support);

    $this->post('/admin/forgot-password', ['email' => $customer->email])->assertSessionHas('status');
    $this->post('/forgot-password', ['email' => $admin->email])->assertSessionHas('status');

    Notification::assertNothingSent();
});

it('resets a password with its own broker', function (string $broker, string $path, string $login) {
    $user = $broker === 'admins' ? admin(AdminRole::Support) : User::factory()->create();

    resetWith($path, $user, Password::broker($broker)->createToken($user))->assertRedirect($login);

    expect(Hash::check(NEW_PASSWORD, $user->fresh()->password))->toBeTrue();
})->with([['customers', '/reset-password', '/login'], ['admins', '/admin/reset-password', '/admin/login']]);

it('refuses a token from the other broker', function (string $broker, string $path) {
    $user = $broker === 'admins' ? admin(AdminRole::Support) : User::factory()->create();

    resetWith($path, $user, Password::broker($broker)->createToken($user))->assertSessionHasErrors('email');

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
})->with([['customers', '/admin/reset-password'], ['admins', '/reset-password']]);

it('holds administrators to a stronger password', function () {
    $admin = admin(AdminRole::Support);

    $this->post('/admin/reset-password', [
        'token' => Password::broker('admins')->createToken($admin), 'email' => $admin->email,
        'password' => 'secret-123', 'password_confirmation' => 'secret-123',
    ])->assertSessionHasErrors('password');
});
