<?php

use Inertia\Testing\AssertableInertia;

it('uses the shop theme on shop pages only', function (string $url, int $status, bool $isShop) {
    $response = $this->get($url)->assertStatus($status);

    $isShop
        ? $response->assertSee('<body class="storefront">', false)
        : $response->assertDontSee('class="storefront"', false);
})->with([
    'home' => ['/', 200, true],
    'customer login' => ['/login', 200, true],
    'unknown shop page' => ['/no-such-page', 404, true],
    'admin login' => ['/admin/login', 200, false],
    'unknown admin page' => ['/admin/no-such-page', 404, false],
]);

it('renders the error page for an unknown URL without shared data', function () {
    $this->get('/no-such-page')->assertNotFound()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Error')
            ->where('status', 404)
            ->missing('auth')
            ->missing('shop'));
});
