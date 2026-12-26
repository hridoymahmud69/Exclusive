<?php

namespace App\Http\Controllers\Storefront\Auth;

use App\Enums\Area;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PasswordController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password:web'],
            'password' => ['required', 'string', 'confirmed', Area::Storefront->passwordRule()],
        ]);

        // Other devices are logged out by the auth.session middleware.
        $request->user()->update(['password' => $validated['password']]);

        return to_route('profile.edit')->with('status', 'Your password is changed.');
    }
}
