<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Enums\AdminRole;
use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\StoreAdminRequest;
use App\Http\Requests\SuperAdmin\UpdateAdminRequest;
use App\Models\User;
use App\Notifications\AdminInvitation;
use App\Support\AdminAuthority;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AdminController extends Controller
{
    public function index(Request $request): Response
    {
        $actor = $request->user('admin');

        return Inertia::render('SuperAdmin/Admins/Index', [
            'admins' => User::query()->admins()->with(['roles.permissions', 'permissions'])->orderBy('name')->paginate(20)
                ->through(fn (User $admin) => [
                    ...$this->present($admin),
                    'can_update' => $actor->can('update', $admin),
                ]),
        ]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('SuperAdmin/Admins/Create', [
            'roles' => AdminAuthority::assignableRoles($request->user('admin')),
        ]);
    }

    /**
     * The account gets an unusable random password; its owner sets a real one from the emailed link.
     */
    public function store(StoreAdminRequest $request): RedirectResponse
    {
        $admin = DB::transaction(function () use ($request) {
            $admin = new User([...$request->safe()->only(['name', 'email']), 'password' => Str::random(64)]);
            $admin->type = UserType::Admin;
            $admin->save();
            $admin->assignRole($request->validated('role'));

            return $admin;
        });

        $admin->notify(new AdminInvitation(Password::broker('admins')->createToken($admin)));

        return to_route('admin.admins.index')
            ->with('status', "{$admin->name} was added and emailed a link to set a password.");
    }

    public function edit(Request $request, User $admin): Response
    {
        Gate::authorize('update', $admin);

        return Inertia::render('SuperAdmin/Admins/Edit', [
            'admin' => $this->present($admin),
            'roles' => AdminAuthority::assignableRoles($request->user('admin')),
        ]);
    }

    public function update(UpdateAdminRequest $request, User $admin): RedirectResponse
    {
        DB::transaction(function () use ($request, $admin) {
            $role = $request->validated('role');
            $isActive = $request->boolean('is_active');

            // Locking these rows stops two super-admins from disabling each other at the same moment.
            $superAdmins = User::query()->activeSuperAdmins()->lockForUpdate()->pluck('id');

            $staysSuperAdmin = $isActive && $role === AdminRole::SuperAdmin->value;

            if (! $staysSuperAdmin && $superAdmins->all() === [$admin->id]) {
                throw ValidationException::withMessages([
                    'role' => 'The last active super-admin cannot be disabled or lose the role.',
                ]);
            }

            $admin->name = $request->validated('name');
            $admin->is_active = $isActive;
            $admin->save();
            $admin->syncRoles($role);
        });

        return to_route('admin.admins.index')->with('status', "{$admin->name} was updated.");
    }

    /**
     * @return array<string, mixed>
     */
    private function present(User $admin): array
    {
        return [
            'id' => $admin->id,
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => $admin->roles->first()?->name,
            'is_active' => $admin->is_active,
        ];
    }
}
