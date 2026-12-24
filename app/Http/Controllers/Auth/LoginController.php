<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Area;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Support\GuardSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

abstract class LoginController extends Controller
{
    protected Area $area;

    public function create(): Response
    {
        return Inertia::render($this->area->page('Auth/Login'));
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate($this->area);

        GuardSession::started($request, $this->area);

        return redirect()->to(GuardSession::intendedUrl($request, $this->area));
    }

    public function destroy(Request $request): RedirectResponse
    {
        GuardSession::end($request, $this->area);

        return to_route($this->area->route('login'));
    }
}
