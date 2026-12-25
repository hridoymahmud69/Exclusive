<?php

namespace App\Providers;

use App\Enums\AdminPermission;
use App\Models\User;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->configureUserProviders();
        $this->configureAuthorization();
        $this->configureRateLimits();

        // Browser tests check the built assets, even while `npm run dev` is running.
        if ($this->app->environment('e2e')) {
            Vite::useHotFile(storage_path('framework/vite-e2e.hot'));
        }

        Route::bind('admin', fn (string $id) => User::query()->admins()->findOrFail($id));
    }

    /**
     * Both guards load the User model, but each can only ever find active accounts of its own
     * type. This covers login, session restore, "remember me" and password resets alike.
     */
    private function configureUserProviders(): void
    {
        Auth::provider('typed-eloquent', fn (Application $app, array $config) => (new EloquentUserProvider($app['hash'], $config['model']))
            ->withQuery(fn ($query) => $query->where('type', $config['type'])->where('is_active', true)));
    }

    /**
     * Super-admins hold every admin permission, but only while logged in through the admin guard.
     * Policies still run for them, so rules such as "not your own account" keep applying.
     */
    private function configureAuthorization(): void
    {
        Gate::before(function (User $user, string $ability) {
            if (AdminPermission::tryFrom($ability) === null) {
                return null;
            }

            return Auth::guard('admin')->user()?->is($user) && $user->isActiveSuperAdmin() ? true : null;
        });
    }

    private function configureRateLimits(): void
    {
        // Live validation sends a request per field, so it gets more room than real submissions.
        RateLimiter::for('auth-forms', fn (Request $request) => $request->isAttemptingPrecognition()
            ? Limit::perMinute(60)->by('precognition|'.$request->ip())
            : Limit::perMinute(10)->by($request->path().'|'.$request->ip()));
    }
}
