<?php

namespace App\Http\Middleware;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Session\Middleware\AuthenticateSession;

/**
 * Ends a login once the account's password has changed. Laravel's version flushes the
 * whole session, which here would also log out the other guard sharing the cookie.
 */
class AuthenticateGuardSession extends AuthenticateSession
{
    protected function logout($request)
    {
        $guard = $this->auth->getDefaultDriver();

        $this->guard()->logoutCurrentDevice();
        $request->session()->forget("password_hash_{$guard}");

        throw new AuthenticationException('Unauthenticated.', [$guard], $this->redirectTo($request));
    }
}
