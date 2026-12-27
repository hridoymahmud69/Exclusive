<?php

use App\Http\Controllers\SuperAdmin\AdminController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Support\Facades\Route;

/*
 * Admin panel routes. Login, logout and password routes are in auth.php.
 * Prefixed with /admin and named admin.* in bootstrap/app.php.
 *
 * Everything here needs auth:admin first, because a permission check alone
 * does not prove which guard the user logged in through.
 */

Route::middleware(['auth:admin', 'auth.session'])->group(function () {
    Route::get('/', DashboardController::class)->middleware('permission:dashboard.view,admin')->name('dashboard');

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
