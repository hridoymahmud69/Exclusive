<?php

namespace App\Enums;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

/**
 * The two halves of the application, each with its own guard, password broker, routes and pages.
 */
enum Area
{
    case Storefront;
    case Admin;

    public static function fromRequest(Request $request): self
    {
        return $request->is('admin', 'admin/*') ? self::Admin : self::Storefront;
    }

    public function guard(): string
    {
        return $this === self::Admin ? 'admin' : 'web';
    }

    public function broker(): string
    {
        return $this === self::Admin ? 'admins' : 'customers';
    }

    public function route(string $name): string
    {
        return $this === self::Admin ? "admin.{$name}" : $name;
    }

    public function page(string $name): string
    {
        return ($this === self::Admin ? 'SuperAdmin' : 'Storefront')."/{$name}";
    }

    public function home(): string
    {
        return $this === self::Admin ? route('admin.dashboard') : route('account');
    }

    public function passwordRule(): Password
    {
        // Any 8 characters will do while developing, such as 12345678. The real rules apply everywhere else.
        if (app()->isLocal()) {
            return Password::min(8);
        }

        return $this === self::Admin
            ? Password::min(12)->mixedCase()->numbers()
            : Password::min(8)->letters()->numbers();
    }
}
