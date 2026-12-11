<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Ensure the authenticated user has the admin role.
     */
    private function ensureAdmin(): void
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user || ! $user->isAdmin()) {
            abort(403, 'Only administrators can access this page.');
        }
    }

    /**
     * Display the modern digital admin overview dashboard with chart analytics.
     */
    public function dashboard(): View
    {
        $this->ensureAdmin();

        $startDate = now()->subDays(13)->startOfDay();

        $jobsByDay = Job::select(DB::raw('DATE(created_at) as day'), DB::raw('COUNT(*) as total'))
            ->where('created_at', '>=', $startDate)
            ->groupBy('day')
            ->pluck('total', 'day');

        $appsByDay = Application::select(DB::raw('DATE(created_at) as day'), DB::raw('COUNT(*) as total'))
            ->where('created_at', '>=', $startDate)
            ->groupBy('day')
            ->pluck('total', 'day');

        $trendLabels = [];
        $jobsTrend = [];
        $appsTrend = [];

        for ($i = 13; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $key = $date->format('Y-m-d');
            $trendLabels[] = $date->format('d M');
            $jobsTrend[] = (int) ($jobsByDay[$key] ?? 0);
            $appsTrend[] = (int) ($appsByDay[$key] ?? 0);
        }

        $jobTypeRaw = Job::select('job_type', DB::raw('COUNT(*) as total'))
            ->groupBy('job_type')
            ->pluck('total', 'job_type');

        $jobTypeCounts = [];
        foreach (Job::JOB_TYPES as $type) {
            $jobTypeCounts[] = (int) ($jobTypeRaw[$type] ?? 0);
        }

        $topLocations = Job::select('location', DB::raw('COUNT(*) as total'))
            ->groupBy('location')
            ->orderByDesc('total')
            ->take(6)
            ->pluck('total', 'location');

        $planStats = SubscriptionPlan::withCount('subscriptions')
            ->withSum('subscriptions', 'amount')
            ->orderBy('price')
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                'users' => User::where('role', 'user')->count(),
                'hrs' => User::where('role', 'hr')->count(),
                'jobs' => Job::count(),
                'applications' => Application::count(),
                'active_subscriptions' => Subscription::where('status', 'active')
                    ->where('expires_at', '>', now())
                    ->count(),
                'revenue' => Subscription::where('payment_status', 'paid')->sum('amount'),
            ],
            'charts' => [
                'trendLabels' => $trendLabels,
                'jobsTrend' => $jobsTrend,
                'appsTrend' => $appsTrend,
                'jobTypeLabels' => Job::JOB_TYPES,
                'jobTypeCounts' => $jobTypeCounts,
                'locationLabels' => $topLocations->keys()->values()->all(),
                'locationCounts' => $topLocations->values()->map(fn ($v) => (int) $v)->all(),
                'planLabels' => $planStats->pluck('name')->values()->all(),
                'planRevenue' => $planStats->pluck('subscriptions_sum_amount')->map(fn ($v) => (float) ($v ?? 0))->all(),
            ],
            'recentJobs' => Job::with('user')->withCount('applications')->latest()->take(5)->get(),
            'recentSubscriptions' => Subscription::with(['user', 'plan'])->latest()->take(5)->get(),
        ]);
    }

    /**
     * List all registered users with search and role filter.
     */
    public function users(Request $request): View
    {
        $this->ensureAdmin();

        $query = User::query()->latest();

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && in_array($request->input('role'), ['user', 'hr', 'admin'], true)) {
            $query->where('role', $request->input('role'));
        }

        $users = $query->paginate(12)->withQueryString();

        return view('admin.users', [
            'users' => $users,
        ]);
    }

    /**
     * Delete a user account (excluding admins and current user).
     */
    public function destroyUser(User $user): RedirectResponse
    {
        $this->ensureAdmin();

        if ($user->id === Auth::id() || $user->isAdmin()) {
            return back()->with('error', 'Admin accounts cannot be deleted.');
        }

        $user->delete();

        return back()->with('success', 'User removed successfully.');
    }

    /**
     * List all posted jobs across all HR accounts with search and type filter.
     */
    public function jobs(Request $request): View
    {
        $this->ensureAdmin();

        $query = Job::with('user')->withCount('applications')->latest();

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('job_type') && in_array($request->input('job_type'), Job::JOB_TYPES, true)) {
            $query->where('job_type', $request->input('job_type'));
        }

        $jobs = $query->paginate(12)->withQueryString();

        return view('admin.jobs', [
            'jobs' => $jobs,
            'jobTypes' => Job::JOB_TYPES,
        ]);
    }

    /**
     * Delete any job listing as admin.
     */
    public function destroyJob(Job $job): RedirectResponse
    {
        $this->ensureAdmin();

        foreach ($job->applications as $application) {
            if ($application->resume) {
                Storage::disk('public')->delete($application->resume);
            }
        }

        $job->delete();

        return back()->with('success', 'Job deleted successfully.');
    }

    /**
     * List subscription plans and allow creating/editing plans.
     */
    public function plans(): View
    {
        $this->ensureAdmin();

        return view('admin.plans', [
            'plans' => SubscriptionPlan::withCount('subscriptions')
                ->withSum('subscriptions', 'amount')
                ->orderBy('price')
                ->get(),
        ]);
    }

    /**
     * Create a new subscription plan.
     */
    public function storePlan(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:1'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'job_limit' => ['required', 'integer', 'min:1', 'max:500'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        SubscriptionPlan::create([
            ...$validated,
            'is_active' => true,
        ]);

        return back()->with('success', 'Subscription plan created successfully.');
    }

    /**
     * Update an existing subscription plan.
     */
    public function updatePlan(Request $request, SubscriptionPlan $plan): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:1'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'job_limit' => ['required', 'integer', 'min:1', 'max:500'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $plan->update($validated);

        return back()->with('success', "{$plan->name} updated successfully.");
    }

    /**
     * Toggle a subscription plan active/inactive.
     */
    public function togglePlan(SubscriptionPlan $plan): RedirectResponse
    {
        $this->ensureAdmin();

        $plan->update(['is_active' => ! $plan->is_active]);

        return back()->with('success', 'Subscription plan status updated.');
    }

    /**
     * View all subscription payment transactions with search and payment method filter.
     */
    public function subscriptions(Request $request): View
    {
        $this->ensureAdmin();

        $query = Subscription::with(['user', 'plan'])->latest();

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('company_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('payment_method') && in_array($request->input('payment_method'), Subscription::PAYMENT_METHODS, true)) {
            $query->where('payment_method', $request->input('payment_method'));
        }

        $subscriptions = $query->paginate(12)->withQueryString();

        return view('admin.subscriptions', [
            'subscriptions' => $subscriptions,
            'paymentMethods' => Subscription::PAYMENT_METHODS,
            'totalRevenue' => Subscription::where('payment_status', 'paid')->sum('amount'),
            'activeCount' => Subscription::where('status', 'active')->where('expires_at', '>', now())->count(),
            'totalTransactions' => Subscription::count(),
        ]);
    }
}
