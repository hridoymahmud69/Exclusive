<?php

use App\Enums\AdminRole;
use App\Models\User;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia;

it('shares nothing private with a guest', function () {
    config(['shop' => ['name' => 'Exclusive', 'secret' => 'hidden']]);

    $this->get('/')->assertInertia(fn (AssertableInertia $page) => $page
        ->where('auth', ['user' => null, 'permissions' => []])
        ->where('flash', ['status' => null, 'error' => null])
        ->where('shop', ['name' => 'Exclusive']));
});

it('gives each area only its own user', function () {
    $customer = User::factory()->create();
    $admin = admin(AdminRole::Support);
    loginAs($customer, '/login');
    loginAs($admin, '/admin/login');

    $this->get('/account')->assertInertia(fn (AssertableInertia $page) => $page
        ->where('auth', ['user' => $customer->only(['id', 'name', 'email']), 'permissions' => []]));
    nextRequest();
    $this->get('/admin')->assertInertia(fn (AssertableInertia $page) => $page
        ->where('auth', ['user' => $admin->only(['id', 'name', 'email']), 'permissions' => ['dashboard.view']]));
});

it('does not send the shop settings again once the browser has them', function () {
    $response = $this->get('/');
    $version = $response->inertiaPage()['version'];

    $this->get('/', ['X-Inertia' => 'true', 'X-Inertia-Version' => $version, 'X-Inertia-Except-Once-Props' => 'shop'])
        ->assertOk()
        ->assertJsonMissingPath('props.shop')
        ->assertJsonPath('props.auth.user', null);
});

it('shows an expired page as an error', function () {
    Route::middleware('web')->post('/expired', fn () => throw new TokenMismatchException);

    $this->from('/login')->post('/expired')->assertRedirect('/login')->assertSessionHas('error')->assertSessionMissing('status');
    $this->get('/login')->assertInertia(fn (AssertableInertia $page) => $page
        ->where('flash.error', 'The page expired, please try again.'));
});

it('encrypts browser history and clears it on logout', function (string $login, string $logout) {
    loginAs($login === '/login' ? User::factory()->create() : admin(AdminRole::SuperAdmin), $login);

    $this->post($logout)->assertRedirect($login);
    $page = $this->get($login)->inertiaPage();

    expect($page['encryptHistory'])->toBeTrue()->and($page['clearHistory'])->toBeTrue()
        ->and($this->get($login)->inertiaPage())->not->toHaveKey('clearHistory');
})->with([['/login', '/logout'], ['/admin/login', '/admin/logout']]);
