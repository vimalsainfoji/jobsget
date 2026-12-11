@extends('layouts.app')

@section('title', 'HR Dashboard - JobsGet')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">HR Dashboard</h4>
            <p class="text-muted small mb-0">
                <i class="bi bi-building me-1"></i>{{ auth()->user()->company_name ?: auth()->user()->name }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('hr.subscription.plans') }}" class="btn btn-outline-primary">
                <i class="bi bi-credit-card me-1"></i>Subscription Plans
            </a>
            <a href="{{ route('hr.jobs.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Post a Job
            </a>
        </div>
    </div>

    {{-- Current Subscription Status Card --}}
    <div class="card border shadow-sm mb-4">
        <div class="card-body p-4">
            @if($activeSubscription)
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <span class="badge bg-success mb-2">Active Subscription</span>
                        <h5 class="fw-bold mb-1">{{ $activeSubscription->plan->name }}</h5>
                        <p class="text-muted small mb-0">
                            Job Posts Used: <strong>{{ $activeSubscription->jobs_used }} / {{ $activeSubscription->plan->job_limit }}</strong>
                            &middot; Remaining: <strong>{{ $activeSubscription->remainingJobs() }}</strong>
                            &middot; Expires on: <strong>{{ $activeSubscription->expires_at->format('d M Y') }}</strong>
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('hr.jobs.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle me-1"></i>Post New Job
                        </a>
                        <a href="{{ route('hr.subscription.plans') }}" class="btn btn-outline-secondary btn-sm">
                            Upgrade Plan
                        </a>
                    </div>
                </div>
            @else
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <span class="badge bg-warning text-dark mb-2">No Active Plan</span>
                        <h5 class="fw-bold mb-1">Purchase a Subscription Plan to Post Jobs</h5>
                        <p class="text-muted small mb-0">
                            HR accounts need an active subscription plan before publishing a job listing.
                        </p>
                    </div>
                    <a href="{{ route('hr.subscription.plans') }}" class="btn btn-primary fw-semibold">
                        <i class="bi bi-bag-check me-1"></i>Choose Subscription Plan
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Posted Jobs Table --}}
    <h5 class="fw-bold mb-3">Your Posted Jobs</h5>
    @if($jobs->isEmpty())
        <div class="card border shadow-sm mb-4">
            <div class="card-body text-center py-5">
                <i class="bi bi-briefcase fs-1 text-muted"></i>
                <h5 class="mt-3">No jobs posted yet</h5>
                <p class="text-muted mb-3">Purchase a plan and create your first job listing.</p>
                <a href="{{ route('hr.jobs.create') }}" class="btn btn-primary btn-sm">Post a Job</a>
            </div>
        </div>
    @else
        <div class="card border shadow-sm mb-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Job Title</th>
                            <th>Location</th>
                            <th>Type</th>
                            <th>Applicants</th>
                            <th>Posted</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jobs as $job)
                            <tr>
                                <td>
                                    <a href="{{ route('jobs.show', $job) }}" class="fw-semibold text-decoration-none text-brand">
                                        {{ $job->title }}
                                    </a>
                                </td>
                                <td class="text-muted">{{ $job->location }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $job->job_type }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('hr.jobs.applicants', $job) }}" class="badge bg-primary text-decoration-none">
                                        {{ $job->applications_count }} {{ \Illuminate\Support\Str::plural('Applicant', $job->applications_count) }}
                                    </a>
                                </td>
                                <td class="text-muted small">{{ $job->created_at->diffForHumans() }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('hr.jobs.applicants', $job) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-people me-1"></i>Applicants
                                        </a>
                                        <form action="{{ route('hr.jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this job?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mb-4 d-flex justify-content-center">
            {{ $jobs->links() }}
        </div>
    @endif

    {{-- Recent Subscription History --}}
    @if($subscriptions->isNotEmpty())
        <h5 class="fw-bold mb-3">Subscription &amp; Payment History</h5>
        <div class="card border shadow-sm">
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Transaction ID</th>
                            <th>Plan</th>
                            <th>Payment Method</th>
                            <th>Amount</th>
                            <th>Jobs Used</th>
                            <th>Valid Until</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subscriptions as $sub)
                            <tr>
                                <td class="font-monospace small">{{ $sub->transaction_id }}</td>
                                <td class="fw-semibold">{{ $sub->plan->name }}</td>
                                <td>{{ $sub->payment_method }}</td>
                                <td>&#8377;{{ number_format($sub->amount, 2) }}</td>
                                <td>{{ $sub->jobs_used }} / {{ $sub->plan->job_limit }}</td>
                                <td class="small text-muted">{{ $sub->expires_at->format('d M Y') }}</td>
                                <td>
                                    <span class="badge {{ $sub->isValid() ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $sub->isValid() ? 'Active' : ucfirst($sub->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
