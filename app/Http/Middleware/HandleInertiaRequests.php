<?php

namespace App\Http\Middleware;

use App\Enums\Area;
use App\Support\AdminAuthority;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    /**
     * Each area only ever sees its own guard's user.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $area = Area::fromRequest($request);

        return [
            ...parent::share($request),
            'auth' => function () use ($request, $area) {
                $user = $request->user($area->guard());

                return [
                    'user' => $user?->only(['id', 'name', 'email']),
                    'permissions' => $user && $area === Area::Admin ? AdminAuthority::permissionsOf($user) : [],
                ];
            },
            'flash' => fn () => [
                'status' => $request->session()->get('status'),
                'error' => $request->session()->get('error'),
            ],
        ];
    }

    /**
     * Sent once and then remembered by the browser. Everything here is public, so list each setting by name.
     *
     * @return array<string, callable>
     */
    public function shareOnce(Request $request): array
    {
        return [
            'shop' => fn () => ['name' => config('shop.name')],
        ];
    }
}
