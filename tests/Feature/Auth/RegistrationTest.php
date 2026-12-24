<?php

use App\Enums\UserType;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Inertia\Testing\AssertableInertia;

beforeEach(fn () => $this->details = [
    'name' => 'Sam', 'email' => 'sam@example.com', 'password' => 'secret-123', 'password_confirmation' => 'secret-123',
]);

it('registers a customer and asks them to verify their email', function () {
    Notification::fake();

    $this->post('/register', $this->details)->assertRedirect('/verify-email');

    $user = User::sole();
    $this->assertAuthenticatedAs($user, 'web');
    $this->assertGuest('admin');
    Notification::assertSentTo($user, VerifyEmail::class);
    $this->get('/account')->assertRedirect('/verify-email');
});

it('always creates a customer, whatever is submitted', function () {
    $this->post('/register', [...$this->details, 'type' => 'admin', 'is_active' => false, 'role' => 'super-admin']);

    $user = User::sole();
    expect($user->type)->toBe(UserType::Customer)
        ->and($user->is_active)->toBeTrue()
        ->and($user->roles)->toBeEmpty();
});

it('does not mass-assign type or is_active', function () {
    $user = new User(['type' => 'admin', 'is_active' => false]);

    expect($user->type)->toBe(UserType::Customer)->and($user->is_active)->toBeTrue();
});

it('has no administrator registration', function () {
    $this->get('/admin/register')->assertNotFound();
    $this->post('/admin/register', $this->details)->assertNotFound();
});

it('validates live without creating anything', function () {
    $this->withPrecognition()
        ->withHeader('Precognition-Validate-Only', 'email')
        ->postJson('/register', ['email' => 'nope'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('email')
        ->assertJsonMissingValidationErrors('name');

    expect(User::count())->toBe(0);
});

it('verifies an email through the signed link', function () {
    $user = User::factory()->unverified()->create();
    $url = URL::temporarySignedRoute('verification.verify', now()->addHour(), [
        'id' => $user->id, 'hash' => sha1($user->email),
    ]);

    $this->actingAs($user, 'web')->get($url)->assertRedirect('/account');

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
});

it('does not expose admin routes to the storefront', function () {
    $this->get('/')->assertOk()->assertDontSee('admin.admins')
        ->assertInertia(fn (AssertableInertia $page) => $page->component('Storefront/Home')->where('auth.user', null));
    $this->get('/admin/login')->assertOk()->assertSee('admin.admins');
});
