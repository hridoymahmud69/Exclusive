<?php

use App\Enums\AdminRole;
use App\Enums\UserType;
use App\Models\User;
use App\Notifications\AdminInvitation;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia;
use Spatie\Permission\Models\Role;

beforeEach(fn () => Notification::fake());

function newAdmin(string $role): array
{
    return ['name' => 'New Admin', 'email' => 'new@example.com', 'role' => $role];
}

function changes(User $admin, array $changes): array
{
    return ['name' => $admin->name, 'role' => $admin->roles->first()->name, 'is_active' => true, ...$changes];
}

it('lets a super-admin add an administrator, who gets a link to set a password', function () {
    $this->actingAs(admin(AdminRole::SuperAdmin), 'admin')
        ->post('/admin/admins', newAdmin('manager'))->assertRedirect('/admin/admins');

    $created = User::firstWhere('email', 'new@example.com');
    expect($created->type)->toBe(UserType::Admin)->and($created->hasRole('manager'))->toBeTrue();
    Notification::assertSentTo($created, AdminInvitation::class,
        fn ($mail) => str_contains($mail->toMail($created)->actionUrl, url('/admin/reset-password/')));
});

it('refuses an administrator without the permission', function () {
    $target = admin(AdminRole::Support);
    $this->actingAs(admin(AdminRole::Support), 'admin');

    $this->get('/admin')->assertOk();
    $this->get('/admin/admins')->assertForbidden();
    $this->get('/admin/admins/create')->assertForbidden();
    $this->post('/admin/admins', newAdmin('support'))->assertForbidden();
    $this->get("/admin/admins/{$target->id}/edit")->assertForbidden();
    $this->put("/admin/admins/{$target->id}", changes($target, []))->assertForbidden();
});

it('needs the admin guard even for a user who holds the permission', function () {
    $this->actingAs(admin(AdminRole::SuperAdmin), 'web')->get('/admin/admins')->assertRedirect('/admin/login');
});

it('gives super-admins every permission only on the admin guard', function () {
    $admin = admin(AdminRole::SuperAdmin);
    expect($admin->can('admins.view'))->toBeFalse();

    $this->actingAs($admin, 'admin');
    expect($admin->can('admins.view'))->toBeTrue();
});

it('stops a manager from creating or promoting a super-admin', function () {
    $target = admin(AdminRole::Support);
    $this->actingAs(admin(AdminRole::Manager), 'admin');

    $this->post('/admin/admins', newAdmin('super-admin'))->assertSessionHasErrors('role');
    $this->put("/admin/admins/{$target->id}", changes($target, ['role' => 'super-admin']))->assertSessionHasErrors('role');
    $this->put("/admin/admins/{$target->id}", changes($target, ['role' => 'manager']))->assertSessionHasNoErrors();

    expect($target->fresh()->hasRole('manager'))->toBeTrue();
});

it('stops an administrator from granting permissions they lack', function () {
    $actor = admin(AdminRole::Support);
    Role::findByName('support', 'admin')->givePermissionTo('admins.create');

    $this->actingAs($actor->fresh(), 'admin');

    $this->post('/admin/admins', newAdmin('manager'))->assertSessionHasErrors('role');
    $this->post('/admin/admins', newAdmin('support'))->assertSessionHasNoErrors();
});

it('stops a manager from editing a super-admin, and anyone from editing themselves', function () {
    $super = admin(AdminRole::SuperAdmin);
    $manager = admin(AdminRole::Manager);

    $this->actingAs($manager, 'admin');
    $this->put("/admin/admins/{$super->id}", changes($super, ['is_active' => false]))->assertForbidden();
    $this->put("/admin/admins/{$manager->id}", changes($manager, []))->assertForbidden();

    $this->actingAs($super, 'admin');
    $this->put("/admin/admins/{$super->id}", changes($super, ['role' => 'support']))->assertForbidden();
});

it('protects the last active super-admin', function (string $role, bool $active) {
    $super = admin(AdminRole::SuperAdmin);
    $actor = admin(AdminRole::SuperAdmin);
    $this->actingAs($actor, 'admin');
    $update = fn () => $this->put("/admin/admins/{$super->id}", changes($super, ['role' => $role, 'is_active' => $active]));

    // Disabled by someone else while their own request was already running.
    User::whereKey($actor->id)->update(['is_active' => false]);
    $update()->assertSessionHasErrors(['role' => 'The last active super-admin cannot be disabled or lose the role.']);
    expect($super->fresh()->isActiveSuperAdmin())->toBeTrue();

    User::whereKey($actor->id)->update(['is_active' => true]);
    $update()->assertSessionHasNoErrors();
    expect($super->fresh()->isActiveSuperAdmin())->toBeFalse();
})->with([['manager', true], ['super-admin', false]]);

it('cannot reach customers through admin management', function () {
    $customer = User::factory()->create();

    $this->actingAs(admin(AdminRole::SuperAdmin), 'admin');
    $this->get("/admin/admins/{$customer->id}/edit")->assertNotFound();
    $this->put("/admin/admins/{$customer->id}", ['name' => 'X', 'role' => 'manager', 'is_active' => true])->assertNotFound();
    $this->get('/admin/admins')->assertInertia(fn (AssertableInertia $page) => $page
        ->component('SuperAdmin/Admins/Index')->has('admins.data', 1)->where('admins.data.0.can_update', false));
});

it('validates live without creating an administrator', function () {
    $this->actingAs(admin(AdminRole::SuperAdmin), 'admin')->withPrecognition()
        ->postJson('/admin/admins', newAdmin('manager'))->assertSuccessfulPrecognition();

    expect(User::where('email', 'new@example.com')->exists())->toBeFalse();
});
