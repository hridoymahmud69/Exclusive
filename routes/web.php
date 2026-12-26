<?php

use App\Http\Controllers\Storefront\ProfileController;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Support\Facades\Route;

/*
 * Shop pages. Login, registration and other auth routes are in auth.php.
 */

Route::inertia('/', 'Storefront/Home')->name('home');

Route::middleware(['auth:web', 'auth.session', 'verified'])->group(function () {
    Route::inertia('account', 'Storefront/Account')->name('account');
});

// Open to unverified customers too, so they can correct a mistyped email address.
Route::middleware(['auth:web', 'auth.session'])->group(function () {
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::middleware('throttle:auth-forms')->group(function () {
        Route::patch('profile', [ProfileController::class, 'update'])
            ->middleware(HandlePrecognitiveRequests::class)->name('profile.update');
        Route::delete('profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});
