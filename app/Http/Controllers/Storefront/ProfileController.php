<?php

namespace App\Http\Controllers\Storefront;

use App\Enums\Area;
use App\Http\Controllers\Controller;
use App\Http\Requests\Storefront\ProfileUpdateRequest;
use App\Support\GuardSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function edit(Request $request): Response
    {
        return Inertia::render('Storefront/Profile', [
            'emailVerified' => $request->user()->hasVerifiedEmail(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user()->fill($request->safe()->only(['name', 'email']));

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return to_route('profile.edit')->with('status', 'Your profile is saved.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'string', 'current_password:web']]);

        $user = $request->user();

        GuardSession::end($request, Area::Storefront);
        $user->delete();

        return to_route('home');
    }
}
