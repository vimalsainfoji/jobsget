<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HrController extends Controller
{
    /**
     * Get the authenticated HR user or abort with 403.
     */
    private function currentHr(): User
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user || ! $user->isHr()) {
            abort(403, 'Only HR accounts can access this page.');
        }

        return $user;
    }

    /**
     * Ensure the authenticated HR user owns the given job.
     */
    private function ensureJobOwner(Job $job): void
    {
        $user = $this->currentHr();

        if ($job->user_id !== $user->id) {
            abort(403, 'You are not authorized to access this job.');
        }
    }

    /**
     * Show the HR dashboard with subscription status and posted jobs.
     */
    public function dashboard(): View
    {
        $user = $this->currentHr();
        $activeSubscription = $user->activeSubscription();
        $subscriptions = $user->subscriptions()->with('plan')->latest()->get();
        $jobs = $user->jobs()->withCount('applications')->latest()->paginate(10);

        return view('hr.dashboard', [
            'activeSubscription' => $activeSubscription,
            'subscriptions' => $subscriptions,
            'jobs' => $jobs,
        ]);
    }

    /**
     * Show subscription plans for HR to purchase before posting jobs.
     */
    public function plans(): View
    {
        $user = $this->currentHr();

        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('price')
            ->get();

        return view('hr.plans', [
            'plans' => $plans,
            'activeSubscription' => $user->activeSubscription(),
        ]);
    }

    /**
     * Show the dummy payment checkout page for a subscription plan.
     */
    public function checkout(SubscriptionPlan $plan): View
    {
        $this->currentHr();

        if (! $plan->is_active) {
            abort(404);
        }

        return view('hr.checkout', [
            'plan' => $plan,
            'paymentMethods' => Subscription::PAYMENT_METHODS,
        ]);
    }

    /**
     * Process a dummy payment and activate the HR subscription plan.
     */
    public function purchase(Request $request, SubscriptionPlan $plan): RedirectResponse
    {
        $user = $this->currentHr();

        if (! $plan->is_active) {
            abort(404);
        }

        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(Subscription::PAYMENT_METHODS)],
            'card_number' => ['required_if:payment_method,Dummy Card', 'nullable', 'string', 'min:12', 'max:25'],
            'card_expiry' => ['required_if:payment_method,Dummy Card', 'nullable', 'string', 'max:10'],
            'card_cvv' => ['required_if:payment_method,Dummy Card', 'nullable', 'string', 'min:3', 'max:4'],
            'upi_id' => ['required_if:payment_method,Dummy UPI', 'nullable', 'string', 'max:100'],
            'bank_name' => ['required_if:payment_method,Dummy NetBanking', 'nullable', 'string', 'max:100'],
        ], [
            'card_number.required_if' => 'Please enter a dummy card number.',
            'card_expiry.required_if' => 'Please enter card expiry (MM/YY).',
            'card_cvv.required_if' => 'Please enter a 3-digit dummy CVV.',
            'upi_id.required_if' => 'Please enter a dummy UPI ID.',
            'bank_name.required_if' => 'Please select a bank.',
        ]);

        // Expire any previous active subscriptions before activating the new one
        $user->subscriptions()
            ->where('status', 'active')
            ->update(['status' => 'replaced']);

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'subscription_plan_id' => $plan->id,
            'payment_method' => $validated['payment_method'],
            'transaction_id' => 'TXN-' . strtoupper(Str::random(10)),
            'amount' => $plan->price,
            'payment_status' => 'paid',
            'jobs_used' => 0,
            'starts_at' => now(),
            'expires_at' => now()->addDays($plan->duration_days),
            'status' => 'active',
        ]);

        return redirect()
            ->route('hr.jobs.create')
            ->with('success', "Dummy payment successful ({$subscription->transaction_id})! {$plan->name} activated. You can now post your job.");
    }

    /**
     * Show the Post Job form (requires an active subscription plan first).
     */
    public function create(): View|RedirectResponse
    {
        $user = $this->currentHr();

        $activeSubscription = $user->activeSubscription();

        if (! $activeSubscription) {
            return redirect()
                ->route('hr.subscription.plans')
                ->with('error', 'Please purchase a subscription plan first before posting a job.');
        }

        return view('hr.create', [
            'jobTypes' => Job::JOB_TYPES,
            'activeSubscription' => $activeSubscription,
        ]);
    }

    /**
     * Store a newly created job listing and consume 1 job credit.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $this->currentHr();

        $activeSubscription = $user->activeSubscription();

        if (! $activeSubscription) {
            return redirect()
                ->route('hr.subscription.plans')
                ->with('error', 'Your subscription plan is inactive or job limit is reached. Please purchase a plan.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'job_type' => ['required', Rule::in(Job::JOB_TYPES)],
            'salary' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:20'],
        ]);

        $user->jobs()->create([
            'title' => $validated['title'],
            'company' => $user->company_name ?: $user->name,
            'location' => $validated['location'],
            'job_type' => $validated['job_type'],
            'salary' => $validated['salary'] ?? null,
            'description' => $validated['description'],
        ]);

        $activeSubscription->increment('jobs_used');

        return redirect()
            ->route('hr.dashboard')
            ->with('success', 'Job posted successfully!');
    }

    /**
     * Delete an HR job posting and its uploaded resumes.
     */
    public function destroy(Job $job): RedirectResponse
    {
        $this->ensureJobOwner($job);

        foreach ($job->applications as $application) {
            if ($application->resume) {
                Storage::disk('public')->delete($application->resume);
            }
        }

        $job->delete();

        return redirect()
            ->route('hr.dashboard')
            ->with('success', 'Job deleted successfully.');
    }

    /**
     * Display applicants for a specific job owned by the HR user.
     */
    public function applicants(Job $job): View
    {
        $this->ensureJobOwner($job);

        $applications = $job->applications()
            ->with('user')
            ->latest()
            ->paginate(10);

        return view('hr.applicants', [
            'job' => $job,
            'applications' => $applications,
        ]);
    }
}
