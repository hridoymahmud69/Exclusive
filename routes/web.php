<?php

use Illuminate\Support\Facades\Route;

/*
 * Shop pages. Login, registration and other auth routes are in auth.php.
 */

Route::inertia('/', 'Storefront/Home')->name('home');

Route::middleware(['auth:web', 'auth.session', 'verified'])->group(function () {
    Route::inertia('account', 'Storefront/Account')->name('account');
});
