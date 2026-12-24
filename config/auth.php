<?php

use App\Enums\UserType;
use App\Models\User;

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'customers',
    ],

    /*
     * Two independent logins that share the User model. Each provider only finds
     * active accounts of its own type; see AppServiceProvider::configureUserProviders().
     */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'customers',
        ],
        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],
    ],

    'providers' => [
        'customers' => [
            'driver' => 'typed-eloquent',
            'model' => User::class,
            'type' => UserType::Customer->value,
        ],
        'admins' => [
            'driver' => 'typed-eloquent',
            'model' => User::class,
            'type' => UserType::Admin->value,
        ],
    ],

    // Minutes a reset link stays valid, and seconds to wait before requesting another.
    'passwords' => [
        'customers' => [
            'provider' => 'customers',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
        'admins' => [
            'provider' => 'admins',
            'table' => 'admin_password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

    // Read only by SuperAdminSeeder. Remove the password from the environment once it has run.
    'super_admin' => [
        'name' => env('SUPER_ADMIN_NAME'),
        'email' => env('SUPER_ADMIN_EMAIL'),
        'password' => env('SUPER_ADMIN_PASSWORD'),
    ],

];
