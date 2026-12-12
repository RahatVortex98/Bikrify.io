<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\CrmController;
use App\Models\Customer;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Prospect;
use App\Models\Service;
use App\Models\Subscriber;
use Carbon\CarbonImmutable;

class DashboardController extends Controller
{
    private const TZ = 'Asia/Dhaka';

    public function __invoke()
    {
        $now = CarbonImmutable::now(self::TZ);
        $months = collect(range(5, 0))->map(fn ($back) => $now->startOfMonth()->subMonths($back));
        $since = $months->first();

        // Grouped in PHP so the same code works on MySQL and SQLite.
        $revenue = Payment::where('paid_on', '>=', $since->toDateString())->get(['amount', 'paid_on'])
            ->groupBy(fn ($p) => substr((string) $p->paid_on, 0, 7))->map->sum('amount');
        $leads = Lead::where('created_at', '>=', $since->utc())->get(['created_at'])
            ->groupBy(fn ($l) => $l->created_at->timezone(self::TZ)->format('Y-m'))->map->count();
        $series = fn ($values) => $months->map(fn ($m) => [
            'label' => $m->format('M'),
            'long' => $m->format('F Y'),
            'value' => (int) ($values[$m->format('Y-m')] ?? 0),
        ])->all();

        $stages = CrmController::STAGES + ['won' => 'Won (customers)'];
        $stageCounts = Prospect::selectRaw('stage, count(*) as total')->groupBy('stage')->pluck('total', 'stage');

        $customers = Customer::get();
        $today = $now->toDateString();
        $soon = $now->addDays(7)->toDateString();
        $due = $customers->filter(fn ($c) => $c->plan === 'monthly' && $c->paid_until && $c->paid_until->toDateString() <= $soon)
            ->sortBy('paid_until')->values();

        return view('admin.dashboard', [
            'revenue' => $series($revenue),
            'leads' => $series($leads),
            'pipeline' => collect($stages)->map(fn ($label, $key) => ['label' => $label, 'value' => (int) ($stageCounts[$key] ?? 0)])->values()->all(),
            'interests' => Lead::selectRaw("coalesce(nullif(service, ''), 'Not stated') as label, count(*) as value")
                ->groupBy('label')->orderByDesc('value')->limit(5)->get()->toArray(),
            'activeCustomers' => $customers->where('status', 'active')->count(),
            'suspendedCustomers' => $customers->where('status', '!=', 'active')->count(),
            'recurring' => $customers->where('plan', 'monthly')->where('status', 'active')->sum('monthly_fee'),
            'overdue' => $due->filter(fn ($c) => $c->paid_until->toDateString() < $today)->count(),
            'due' => $due->take(6),
            'today' => $today,
            'newLeads' => Lead::where('status', 'new')->count(),
            'recentLeads' => Lead::latest()->take(6)->get(),
            'content' => [
                'Published posts' => Post::published()->count(),
                'Inactive, draft or scheduled' => Post::count() - Post::published()->count(),
                'Published services' => Service::where('is_published', true)->count(),
                'Newsletter subscribers' => Subscriber::count(),
            ],
        ]);
    }
}
