<?php

use App\Http\Controllers\Storefront\Auth\ForgotPasswordController;
use App\Http\Controllers\Storefront\Auth\LoginController;
use App\Http\Controllers\Storefront\Auth\RegisterController;
use App\Http\Controllers\Storefront\Auth\ResetPasswordController;
use App\Http\Controllers\Storefront\Auth\VerifyEmailController;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Storefront/Home')->name('home');

Route::middleware('guest:web')->group(function () {
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::get('forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::get('reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');

    Route::middleware(HandlePrecognitiveRequests::class)->group(function () {
        Route::post('login', [LoginController::class, 'store'])->name('login.store');

        Route::middleware('throttle:auth-forms')->group(function () {
            Route::post('register', [RegisterController::class, 'store'])->name('register.store');
            Route::post('forgot-password', [ForgotPasswordController::class, 'store'])->name('password.email');
            Route::post('reset-password', [ResetPasswordController::class, 'store'])->name('password.store');
        });
    });
});

Route::middleware(['auth:web', 'auth.session'])->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('verify-email', [VerifyEmailController::class, 'notice'])->name('verification.notice');
    Route::post('verify-email', [VerifyEmailController::class, 'send'])
        ->middleware('throttle:6,1')->name('verification.send');
    Route::get('verify-email/{id}/{hash}', [VerifyEmailController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');

    Route::inertia('account', 'Storefront/Account')->middleware('verified')->name('account');
});
