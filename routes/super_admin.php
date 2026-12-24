<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\ResetPasswordController;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Support\Facades\Route;

/*
 * Prefixed with /admin and named admin.* in bootstrap/app.php.
 *
 * Everything past login needs auth:admin first, because a permission check alone
 * does not prove which guard the user logged in through. There is no registration route.
 */

Route::middleware('guest:admin')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::get('forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::get('reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');

    Route::middleware(HandlePrecognitiveRequests::class)->group(function () {
        Route::post('login', [LoginController::class, 'store'])->name('login.store');

        Route::middleware('throttle:auth-forms')->group(function () {
            Route::post('forgot-password', [ForgotPasswordController::class, 'store'])->name('password.email');
            Route::post('reset-password', [ResetPasswordController::class, 'store'])->name('password.store');
        });
    });
});

Route::middleware(['auth:admin', 'auth.session'])->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::inertia('/', 'Admin/Dashboard')->middleware('permission:dashboard.view,admin')->name('dashboard');

    Route::controller(AdminController::class)->prefix('admins')->name('admins.')->group(function () {
        Route::get('/', 'index')->middleware('permission:admins.view,admin')->name('index');

        Route::middleware('permission:admins.create,admin')->group(function () {
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->middleware(HandlePrecognitiveRequests::class)->name('store');
        });

        Route::middleware('permission:admins.update,admin')->group(function () {
            Route::get('{admin}/edit', 'edit')->whereNumber('admin')->name('edit');
            Route::put('{admin}', 'update')->whereNumber('admin')
                ->middleware(HandlePrecognitiveRequests::class)->name('update');
        });
    });
});
