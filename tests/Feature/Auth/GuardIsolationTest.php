<?php

use App\Enums\AdminRole;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

it('does not let a customer log in as an administrator', function () {
    $customer = User::factory()->create();

    $this->post('/admin/login', ['email' => $customer->email, 'password' => 'password'])
        ->assertSessionHasErrors('email');

    $this->assertGuest('admin');
});

it('does not let an administrator log in as a customer', function () {
    $admin = admin(AdminRole::SuperAdmin);

    $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertSessionHasErrors('email');

    $this->assertGuest('web');
});

it('does not restore a customer id planted in the admin session, or the reverse', function () {
    $customer = User::factory()->create();
    $admin = admin(AdminRole::SuperAdmin);

    $this->withSession([
        Auth::guard('admin')->getName() => $customer->id,
        Auth::guard('web')->getName() => $admin->id,
    ]);
    nextRequest();

    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/account')->assertRedirect('/login');
});

it('sends each kind of visitor to the right login page', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/account')->assertRedirect('/login');
});

it('keeps a customer out of the admin panel', function () {
    loginAs(User::factory()->create(), '/login');

    $this->get('/account')->assertOk();
    nextRequest();
    $this->get('/admin')->assertRedirect('/admin/login');
});

it('keeps the other login when one logs out', function (string $logout, string $ended, string $kept) {
    $customer = User::factory()->create();
    $admin = admin(AdminRole::SuperAdmin);
    loginAs($customer, '/login');
    loginAs($admin, '/admin/login');

    $this->get('/account')->assertOk();
    nextRequest();
    $this->get('/admin')->assertOk();
    nextRequest();

    $this->post($logout)->assertRedirect();
    nextRequest();

    $this->get($kept)->assertOk();
    nextRequest();
    $this->get($ended)->assertRedirect();
})->with([
    'customer' => ['/logout', '/account', '/admin'],
    'administrator' => ['/admin/logout', '/admin', '/account'],
]);

it('lets a different customer log in after a logout in the same session', function () {
    foreach (User::factory(2)->create(['password' => 'password']) as $customer) {
        loginAs($customer, '/login');
        $this->get('/account')->assertOk();
        nextRequest();
        $this->post('/logout');
    }
});

it('ends only the affected login when a password changes', function () {
    $customer = User::factory()->create();
    $admin = admin(AdminRole::SuperAdmin);
    loginAs($customer, '/login');
    loginAs($admin, '/admin/login');
    $this->get('/account')->assertOk();
    nextRequest();
    $this->get('/admin')->assertOk();
    nextRequest();

    $customer->update(['password' => 'something-new-1']);

    $this->get('/account')->assertRedirect('/login');
    nextRequest();
    $this->get('/admin')->assertOk();
});

it('stops a disabled account at once', function (string $login, string $page) {
    $user = $login === '/login' ? User::factory()->create() : admin(AdminRole::SuperAdmin);
    loginAs($user, $login);
    $this->get($page)->assertOk();
    nextRequest();

    $user->forceFill(['is_active' => false])->save();

    $this->get($page)->assertRedirect($login);
    $this->post($login, ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
})->with([['/login', '/account'], ['/admin/login', '/admin']]);

it('ignores an intended url from the other area', function () {
    $this->get('/admin')->assertRedirect('/admin/login');

    $customer = User::factory()->create();
    $this->post('/login', ['email' => $customer->email, 'password' => 'password'])->assertRedirect('/account');
});

it('locks out further attempts after five failures, even with the right password', function (string $login, string $guard) {
    $user = $guard === 'admin' ? admin(AdminRole::Support) : User::factory()->create();

    foreach (range(1, 5) as $_) {
        $this->post($login, ['email' => $user->email, 'password' => 'wrong']);
    }

    $this->post($login, ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
    $this->assertGuest($guard);
})->with([['/login', 'web'], ['/admin/login', 'admin']]);
