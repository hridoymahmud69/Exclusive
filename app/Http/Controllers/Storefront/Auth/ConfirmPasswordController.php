<?php

namespace App\Http\Controllers\Storefront\Auth;

use App\Enums\Area;
use App\Http\Controllers\Controller;
use App\Support\GuardSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Where Laravel's `password.confirm` middleware sends a customer. Do not use that middleware
 * on admin routes: its confirmation is not tied to a guard.
 */
class ConfirmPasswordController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Storefront/Auth/ConfirmPassword');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'string', 'current_password:web']]);

        $request->session()->passwordConfirmed();

        return redirect()->to(GuardSession::intendedUrl($request, Area::Storefront));
    }
}
