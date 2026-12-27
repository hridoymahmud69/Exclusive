<?php

use App\Http\Controllers\Storefront\Auth as Storefront;
use App\Http\Controllers\SuperAdmin\Auth as SuperAdmin;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Support\Facades\Route;

/*
 * Login, logout, registration, password and email verification routes for both guards.
 * Shop pages are in web.php and admin panel pages are in super_admin.php.
 */

/*
|--------------------------------------------------------------------------
| guest:admin - administrators who are not logged in
|--------------------------------------------------------------------------
| There is no registration route: administrators are added from the panel.
*/

Route::middleware('guest:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [SuperAdmin\LoginController::class, 'create'])->name('login');
    Route::get('forgot-password', [SuperAdmin\ForgotPasswordController::class, 'create'])->name('password.request');
    Route::get('reset-password/{token}', [SuperAdmin\ResetPasswordController::class, 'create'])->name('password.reset');

    Route::middleware(HandlePrecognitiveRequests::class)->group(function () {
        Route::post('login', [SuperAdmin\LoginController::class, 'store'])->name('login.store');

        Route::middleware('throttle:auth-forms')->group(function () {
            Route::post('forgot-password', [SuperAdmin\ForgotPasswordController::class, 'store'])->name('password.email');
            Route::post('reset-password', [SuperAdmin\ResetPasswordController::class, 'store'])->name('password.store');
        });
    });
});

/*
|--------------------------------------------------------------------------
| auth:admin - logged-in administrators
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:admin', 'auth.session'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('logout', [SuperAdmin\LoginController::class, 'destroy'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| guest:web - customers who are not logged in
|--------------------------------------------------------------------------
*/

Route::middleware('guest:web')->group(function () {
    Route::get('register', [Storefront\RegisterController::class, 'create'])->name('register');
    Route::get('login', [Storefront\LoginController::class, 'create'])->name('login');
    Route::get('forgot-password', [Storefront\ForgotPasswordController::class, 'create'])->name('password.request');
    Route::get('reset-password/{token}', [Storefront\ResetPasswordController::class, 'create'])->name('password.reset');

    Route::middleware(HandlePrecognitiveRequests::class)->group(function () {
        Route::post('login', [Storefront\LoginController::class, 'store'])->name('login.store');

        Route::middleware('throttle:auth-forms')->group(function () {
            Route::post('register', [Storefront\RegisterController::class, 'store'])->name('register.store');
            Route::post('forgot-password', [Storefront\ForgotPasswordController::class, 'store'])->name('password.email');
            Route::post('reset-password', [Storefront\ResetPasswordController::class, 'store'])->name('password.store');
        });
    });
});

/*
|--------------------------------------------------------------------------
| auth:web - logged-in customers
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:web', 'auth.session'])->group(function () {
    Route::post('logout', [Storefront\LoginController::class, 'destroy'])->name('logout');

    Route::get('verify-email', [Storefront\VerifyEmailController::class, 'notice'])->name('verification.notice');
    Route::post('verify-email', [Storefront\VerifyEmailController::class, 'send'])
        ->middleware('throttle:6,1')->name('verification.send');
    Route::get('verify-email/{id}/{hash}', [Storefront\VerifyEmailController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');

    Route::get('confirm-password', [Storefront\ConfirmPasswordController::class, 'create'])->name('password.confirm');

    Route::middleware('throttle:auth-forms')->group(function () {
        Route::post('confirm-password', [Storefront\ConfirmPasswordController::class, 'store'])->name('password.confirm.store');
        Route::put('password', [Storefront\PasswordController::class, 'update'])->name('password.update');
    });
});
