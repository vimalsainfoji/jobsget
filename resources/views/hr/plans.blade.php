@extends('layouts.app')

@section('title', 'Subscription Plans - JobsGet')

@section('content')
    <div class="mb-3">
        <a href="{{ route('hr.dashboard') }}" class="text-decoration-none text-brand">
            <i class="bi bi-arrow-left me-1"></i>Back to HR Dashboard
        </a>
    </div>

    <div class="text-center mb-4">
        <h3 class="fw-bold mb-1">Choose an HR Subscription Plan</h3>
        <p class="text-muted">Purchase a plan using our dummy payment gateway to unlock job posting.</p>
    </div>

    @if($activeSubscription)
        <div class="alert alert-info d-flex justify-content-between align-items-center mb-4">
            <div>
                <i class="bi bi-check-circle-fill me-2"></i>
                Current active plan: <strong>{{ $activeSubscription->plan->name }}</strong>
                ({{ $activeSubscription->remainingJobs() }} job posts remaining until {{ $activeSubscription->expires_at->format('d M Y') }}).
            </div>
            <a href="{{ route('hr.jobs.create') }}" class="btn btn-primary btn-sm">Post a Job Now</a>
        </div>
    @endif

    <div class="row g-4 justify-content-center">
        @foreach($plans as $plan)
            <div class="col-md-6 col-lg-4">
                <div class="card border shadow-sm h-100 {{ $loop->iteration === 2 ? 'border-primary' : '' }}">
                    <div class="card-body p-4 d-flex flex-column">
                        @if($loop->iteration === 2)
                            <span class="badge bg-primary align-self-start mb-2">Most Popular</span>
                        @endif
                        <h5 class="fw-bold">{{ $plan->name }}</h5>
                        <div class="my-3">
                            <span class="fs-2 fw-bold text-brand">&#8377;{{ number_format($plan->price, 0) }}</span>
                            <span class="text-muted small">/ {{ $plan->duration_days }} days</span>
                        </div>
                        <p class="text-muted small">{{ $plan->description }}</p>

                        <ul class="list-unstyled small mb-4">
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                Post up to <strong>{{ $plan->job_limit }}</strong> jobs
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                Valid for <strong>{{ $plan->duration_days }} days</strong>
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                Applicant resume downloads included
                            </li>
                        </ul>

                        <div class="mt-auto d-grid">
                            <a href="{{ route('hr.subscription.checkout', $plan) }}" class="btn btn-primary fw-semibold">
                                Buy Plan &amp; Continue <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
