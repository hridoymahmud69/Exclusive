<?php

use App\Enums\AdminRole;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

function customersFrom(int $daysAgo, int $count = 1): void
{
    User::factory($count)->create(['created_at' => today()->subDays($daysAgo)->addHours(12)]);
}

it('counts customers only, over the right periods', function () {
    $this->travelTo('2026-12-25 15:00');
    customersFrom(daysAgo: 0, count: 2);
    customersFrom(daysAgo: 29);
    customersFrom(daysAgo: 30);
    customersFrom(daysAgo: 59);
    customersFrom(daysAgo: 60);
    customersFrom(daysAgo: 89);
    customersFrom(daysAgo: 90);
    User::factory()->unverified()->create(['created_at' => today()->subYear()]);

    $this->actingAs(admin(AdminRole::Support), 'admin')->get('/admin')
        ->assertInertia(fn (AssertableInertia $page) => $page->component('SuperAdmin/Dashboard')
            ->where('stats', ['total' => 9, 'verified' => 8, 'last_30_days' => 3, 'previous_30_days' => 2])
            ->has('signups', 90)
            ->where('signups.0', ['date' => '2026-09-27', 'customers' => 1])
            ->where('signups.1', ['date' => '2026-09-28', 'customers' => 0])
            ->where('signups.89', ['date' => '2026-12-25', 'customers' => 2]));
});

it('works with no customers at all', function () {
    $this->actingAs(admin(AdminRole::Support), 'admin')->get('/admin')
        ->assertInertia(fn (AssertableInertia $page) => $page->where('stats.total', 0)->has('signups', 90));
});

it('never sends customer details', function () {
    $customer = User::factory()->create(['name' => 'Private Person']);

    $this->actingAs(admin(AdminRole::Support), 'admin')->get('/admin')
        ->assertOk()->assertDontSee($customer->email)->assertDontSee('Private Person');
});

it('needs the dashboard permission', function () {
    admin(AdminRole::Support);

    $this->actingAs(User::factory()->admin()->create(), 'admin')->get('/admin')->assertForbidden();
});
