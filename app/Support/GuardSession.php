<?php

namespace App\Support;

use App\Enums\Area;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Inertia\Inertia;

/**
 * Session handling for two guards that share one cookie: each may only touch its own state.
 */
class GuardSession
{
    /**
     * Call straight after a successful login.
     */
    public static function started(Request $request, Area $area): void
    {
        // A hash left by a previous login on this guard would make AuthenticateGuardSession reject this one.
        $request->session()->forget(['password_hash_'.$area->guard(), 'auth.password_confirmed_at']);
        $request->session()->regenerate();
    }

    public static function end(Request $request, Area $area): void
    {
        Auth::guard($area->guard())->logout();

        // Not invalidate(): that would log out the other guard too.
        $request->session()->forget(['password_hash_'.$area->guard(), 'auth.password_confirmed_at']);
        $request->session()->regenerate(destroy: true);
        $request->session()->regenerateToken();

        // Makes pages kept by the browser unreadable, so the Back button cannot show private data.
        Inertia::clearHistory();
    }

    /**
     * Where the visitor was heading before login, ignoring a URL that belongs to the other area.
     */
    public static function intendedUrl(Request $request, Area $area): string
    {
        $url = $request->session()->pull('url.intended');

        if (! is_string($url)) {
            return $area->home();
        }

        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');

        return Str::is(['admin', 'admin/*'], $path) === ($area === Area::Admin) ? $url : $area->home();
    }
}
