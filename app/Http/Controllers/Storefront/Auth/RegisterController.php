<?php

namespace App\Http\Controllers\Storefront\Auth;

use App\Enums\Area;
use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Support\GuardSession;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class RegisterController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Storefront/Auth/Register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = new User($request->safe()->only(['name', 'email', 'password']));
        $user->type = UserType::Customer;
        $user->save();

        event(new Registered($user));

        Auth::guard('web')->login($user);
        GuardSession::started($request, Area::Storefront);

        return to_route('verification.notice');
    }
}
