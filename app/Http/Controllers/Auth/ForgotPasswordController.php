<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Area;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Inertia\Inertia;
use Inertia\Response;

abstract class ForgotPasswordController extends Controller
{
    protected Area $area;

    public function create(): Response
    {
        return Inertia::render($this->area->page('Auth/ForgotPassword'));
    }

    public function store(ForgotPasswordRequest $request): RedirectResponse
    {
        Password::broker($this->area->broker())->sendResetLink($request->only('email'));

        // Same answer either way, so this form cannot be used to discover accounts.
        return back()->with('status', 'If that account exists, a password link is on its way.');
    }
}
