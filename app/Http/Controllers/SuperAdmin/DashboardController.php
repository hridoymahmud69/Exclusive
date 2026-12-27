<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    private const CHART_DAYS = 90;

    /**
     * Every admin role can open this page, so it only ever receives totals, never customer details.
     */
    public function __invoke(): Response
    {
        $signups = $this->dailySignups();
        $customers = User::query()->where('type', UserType::Customer);

        return Inertia::render('SuperAdmin/Dashboard', [
            'stats' => [
                'total' => (clone $customers)->count(),
                'verified' => (clone $customers)->whereNotNull('email_verified_at')->count(),
                'last_30_days' => $signups->slice(-30)->sum('customers'),
                'previous_30_days' => $signups->slice(-60, 30)->sum('customers'),
            ],
            'signups' => $signups,
        ]);
    }

    /**
     * New customers per day, oldest first and ending today. Days without any count as zero.
     *
     * @return Collection<int, array{date: string, customers: int}>
     */
    private function dailySignups(): Collection
    {
        $start = today()->subDays(self::CHART_DAYS - 1);

        $counts = User::query()
            ->where('type', UserType::Customer)
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        return collect(range(0, self::CHART_DAYS - 1))->map(function (int $offset) use ($start, $counts) {
            $date = $start->copy()->addDays($offset)->toDateString();

            return ['date' => $date, 'customers' => (int) $counts->get($date, 0)];
        });
    }
}
