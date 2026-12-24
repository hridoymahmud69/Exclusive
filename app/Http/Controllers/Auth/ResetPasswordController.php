<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Area;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

abstract class ResetPasswordController extends Controller
{
    protected Area $area;

    public function create(Request $request, string $token): Response
    {
        return Inertia::render($this->area->page('Auth/ResetPassword'), [
            'token' => $token,
            'email' => $request->string('email')->toString(),
        ]);
    }

    public function store(ResetPasswordRequest $request): RedirectResponse
    {
        $status = Password::broker($this->area->broker())->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                    // The link arrived by email, so the address is proven.
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();

                event(new PasswordReset($user));
            },
        );

        if ($status !== Password::PASSWORD_RESET) {
            // One message for every failure, so an unknown email looks the same as a bad token.
            throw ValidationException::withMessages(['email' => __(Password::INVALID_TOKEN)]);
        }

        return to_route($this->area->route('login'))->with('status', __($status));
    }
}
