<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\CreateAdmin;
use App\Actions\Admin\UpdateAdmin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAdminRequest;
use App\Http\Requests\Admin\UpdateAdminRequest;
use App\Models\User;
use App\Support\AdminAuthority;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class AdminController extends Controller
{
    public function index(Request $request): Response
    {
        $actor = $request->user('admin');

        return Inertia::render('Admin/Admins/Index', [
            'admins' => User::query()->admins()->with(['roles.permissions', 'permissions'])->orderBy('name')->paginate(20)
                ->through(fn (User $admin) => [
                    ...$this->present($admin),
                    'can_update' => $actor->can('update', $admin),
                ]),
        ]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('Admin/Admins/Create', [
            'roles' => AdminAuthority::assignableRoles($request->user('admin')),
        ]);
    }

    public function store(StoreAdminRequest $request, CreateAdmin $createAdmin): RedirectResponse
    {
        $admin = $createAdmin->handle(...$request->safe()->only(['name', 'email', 'role']));

        return to_route('admin.admins.index')
            ->with('status', "{$admin->name} was added and emailed a link to set a password.");
    }

    public function edit(Request $request, User $admin): Response
    {
        Gate::authorize('update', $admin);

        return Inertia::render('Admin/Admins/Edit', [
            'admin' => $this->present($admin),
            'roles' => AdminAuthority::assignableRoles($request->user('admin')),
        ]);
    }

    public function update(UpdateAdminRequest $request, User $admin, UpdateAdmin $updateAdmin): RedirectResponse
    {
        $updateAdmin->handle(
            $admin,
            $request->validated('name'),
            $request->validated('role'),
            $request->boolean('is_active'),
        );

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
