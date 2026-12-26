<?php

use App\Enums\AdminRole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

it('shows the profile page to customers only', function () {
    $this->get('/profile')->assertRedirect('/login');

    loginAs(admin(AdminRole::SuperAdmin), '/admin/login');
    $this->get('/profile')->assertRedirect('/login');

    loginAs(User::factory()->unverified()->create(), '/login');
    $this->get('/profile')->assertOk();
});

it('updates the details and asks for a changed email to be verified again', function () {
    $user = User::factory()->create();
    loginAs($user, '/login');

    $this->patch('/profile', ['name' => 'New Name', 'email' => $user->email])->assertRedirect('/profile');
    expect($user->refresh()->name)->toBe('New Name')->and($user->hasVerifiedEmail())->toBeTrue();

    $this->patch('/profile', ['name' => 'New Name', 'email' => 'new@example.com', 'type' => 'admin']);
    expect($user->refresh()->email)->toBe('new@example.com')
        ->and($user->hasVerifiedEmail())->toBeFalse()
        ->and($user->isAdmin())->toBeFalse();
});

it('refuses an email that is already taken', function () {
    User::factory()->create(['email' => 'taken@example.com']);
    loginAs(User::factory()->create(), '/login');

    $this->patch('/profile', ['name' => 'Sam', 'email' => 'taken@example.com'])->assertSessionHasErrors('email');
});

it('changes the password, keeps this login and ends the others', function () {
    $user = User::factory()->create();
    loginAs($user, '/login');
    $this->get('/profile')->assertOk();
    $otherDevice = session()->all();

    $change = ['password' => 'new-secret-1', 'password_confirmation' => 'new-secret-1'];

    $this->put('/password', [...$change, 'current_password' => 'wrong'])->assertSessionHasErrors('current_password');
    $this->put('/password', [...$change, 'current_password' => 'password'])->assertRedirect('/profile');
    expect(Hash::check('new-secret-1', $user->refresh()->password))->toBeTrue();

    nextRequest();
    $this->get('/profile')->assertOk();

    session()->flush();
    nextRequest();
    $this->withSession($otherDevice)->get('/profile')->assertRedirect('/login');
});

it('deletes the account only with the right password and keeps the admin login', function () {
    $user = User::factory()->create();
    loginAs($user, '/login');
    loginAs(admin(AdminRole::SuperAdmin), '/admin/login');

    $this->delete('/profile', ['password' => 'wrong'])->assertSessionHasErrors('password');
    expect($user->fresh())->not->toBeNull();

    $this->delete('/profile', ['password' => 'password'])->assertRedirect('/');
    expect($user->fresh())->toBeNull();

    nextRequest();
    $this->get('/profile')->assertRedirect('/login');
    nextRequest();
    $this->get('/admin')->assertOk();
});

it('confirms the password, and forgets that at the next login', function () {
    Route::middleware(['web', 'auth:web', 'password.confirm'])->get('/sensitive', fn () => 'secret');
    $user = User::factory()->create();
    loginAs($user, '/login');

    $this->get('/sensitive')->assertRedirect('/confirm-password');
    $this->get('/confirm-password')->assertOk();
    $this->post('/confirm-password', ['password' => 'wrong'])->assertSessionHasErrors('password');
    $this->post('/confirm-password', ['password' => 'password'])->assertRedirect('/sensitive');
    $this->get('/sensitive')->assertOk();

    $this->post('/logout');
    loginAs($user, '/login');
    $this->get('/sensitive')->assertRedirect('/confirm-password');
});
