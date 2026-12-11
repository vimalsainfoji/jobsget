@extends('layouts.app')

@section('title', 'JobsGet for Employers - Hire Great Candidates')
@section('body_bg', '#ffffff')
@section('main_padding', 'pb-5 pt-0')

@section('hero')
    {{-- Screenshot 1: Deep Navy Curved Hero Banner --}}
    <section class="position-relative overflow-hidden mb-5" style="background-color: #ffffff;">
        <div class="container-fluid px-0">
            <div class="position-relative mx-auto" style="max-width: 1440px;">
                <div class="row g-0 align-items-center">
                    <div class="col-lg-7 text-white p-4 p-md-5 position-relative" style="background-color: #003a9b; border-bottom-right-radius: 220px; border-bottom-left-radius: 60px; min-height: 430px; z-index: 2;">
                        <div class="py-3 px-md-4" style="max-width: 540px;">
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <span class="text-uppercase fw-semibold small" style="letter-spacing: 1.5px; opacity: 0.9;">
                                    JOBSGET FOR EMPLOYERS
                                </span>
                                <a href="{{ route('home') }}" class="text-white text-decoration-none small fw-semibold" style="opacity: 0.9;">
                                    For jobseekers <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>

                            <h1 class="display-5 fw-normal mb-3" style="line-height: 1.15;">
                                Let's hire your<br>
                                next great<br>
                                candidate. <em class="fst-italic">Fast.</em>
                            </h1>

                            <p class="mb-4" style="opacity: 0.92; font-size: 1.05rem;">
                                No matter the skills, experience or qualifications you're looking for, you'll find the right people here.
                            </p>

                            <div class="d-flex flex-wrap gap-3 align-items-center">
                                @guest
                                    <a href="{{ route('register', ['role' => 'hr']) }}" class="btn btn-lg px-4 fw-semibold border-0" style="background-color: #dfa34d; color: #1f1f1f;">
                                        Post a job
                                    </a>
                                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                                        Sign in
                                    </a>
                                @elseif(auth()->user()->isHr())
                                    <a href="{{ route('hr.jobs.create') }}" class="btn btn-lg px-4 fw-semibold border-0" style="background-color: #dfa34d; color: #1f1f1f;">
                                        Post a job
                                    </a>
                                    <a href="{{ route('hr.dashboard') }}" class="btn btn-outline-light btn-lg px-4">
                                        HR Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('home') }}" class="btn btn-lg px-4 fw-semibold border-0" style="background-color: #dfa34d; color: #1f1f1f;">
                                        Back to Home
                                    </a>
                                @endguest
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5 d-none d-lg-flex align-items-center justify-content-center p-4" style="background-color: #f3f2f1; min-height: 430px;">
                        <div class="card border-0 shadow rounded-4 w-100" style="max-width: 400px;">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 52px; height: 52px; background-color: #003a9b;">
                                        HR
                                    </div>
                                    <div>
                                        <div class="fw-bold fs-6">Employer Hiring Portal</div>
                                        <div class="small text-muted">Active candidates across India</div>
                                    </div>
                                </div>
                                <div class="p-3 rounded-3 mb-3" style="background-color: #f8f9fa;">
                                    <div class="small fw-semibold mb-2 text-dark">Quick Hiring Checklist</div>
                                    <div class="small text-muted mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Create HR Account</div>
                                    <div class="small text-muted mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Activate Subscription Plan</div>
                                    <div class="small text-muted"><i class="bi bi-check-circle-fill text-success me-2"></i>Publish Job &amp; Review Resumes</div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center small text-muted">
                                    <span><i class="bi bi-shield-check text-brand me-1"></i>Verified Resumes</span>
                                    <a href="{{ route('home') }}" class="text-brand text-decoration-none fw-semibold">Back to Home</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('content')
    {{-- Screenshot 2: Manage your hiring from start to finish --}}
    <section class="py-4 mb-5">
        <div class="text-center mb-5">
            <h2 class="fw-normal display-6 mb-3" style="color: #2d2d2d;">Manage your hiring from start to finish</h2>
            <div class="mx-auto" style="width: 64px; height: 3px; background-color: #2557a7;"></div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <h5 class="fw-bold mb-2">Post a job</h5>
                <p class="text-muted small mb-0" style="line-height: 1.65;">
                    Get started with a job post. Reach thousands of active job seekers looking for Full-time, Part-time, Internship, and Contract roles.
                </p>
            </div>
            <div class="col-md-6 col-lg-3">
                <h5 class="fw-bold mb-2">Find quality applicants</h5>
                <p class="text-muted small mb-0" style="line-height: 1.65;">
                    Collect phone numbers, cover letters, and PDF/DOC resumes directly on JobsGet to quickly shortlist potential candidates.
                </p>
            </div>
            <div class="col-md-6 col-lg-3">
                <h5 class="fw-bold mb-2">Make connections</h5>
                <p class="text-muted small mb-0" style="line-height: 1.65;">
                    Track applicants per job opening from your centralized HR dashboard without extra apps to download.
                </p>
            </div>
            <div class="col-md-6 col-lg-3">
                <h5 class="fw-bold mb-2">Hire confidently</h5>
                <p class="text-muted small mb-0" style="line-height: 1.65;">
                    Pick a flexible subscription plan that fits your hiring goals and scale your team with ease.
                </p>
            </div>
        </div>
    </section>

    {{-- Screenshot 3: Your dashboard features --}}
    <section class="py-4 mb-5">
        <div class="mb-4">
            <h2 class="fw-normal display-6 mb-3" style="color: #2d2d2d;">Your dashboard features</h2>
            <div style="width: 64px; height: 3px; background-color: #2557a7;"></div>
        </div>

        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <div class="accordion accordion-flush border-top border-bottom" id="dashboardFeaturesAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-semibold px-0 bg-transparent text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#featureOne" aria-expanded="true">
                                Manage your jobs
                            </button>
                        </h2>
                        <div id="featureOne" class="accordion-collapse collapse show" data-bs-parent="#dashboardFeaturesAccordion">
                            <div class="accordion-body px-0 pt-0 text-muted small" style="line-height: 1.65;">
                                Your HR dashboard helps you keep up with your hiring priorities. Post new jobs, monitor remaining plan credits, and manage applications easily.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold px-0 bg-transparent text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#featureTwo" aria-expanded="false">
                                Choose who moves forward
                            </button>
                        </h2>
                        <div id="featureTwo" class="accordion-collapse collapse" data-bs-parent="#dashboardFeaturesAccordion">
                            <div class="accordion-body px-0 pt-0 text-muted small" style="line-height: 1.65;">
                                View every applicant's contact info, cover letter, and uploaded resume directly from the job's applicants table.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold px-0 bg-transparent text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#featureThree" aria-expanded="false">
                                Simple subscription plans
                            </button>
                        </h2>
                        <div id="featureThree" class="accordion-collapse collapse" data-bs-parent="#dashboardFeaturesAccordion">
                            <div class="accordion-body px-0 pt-0 text-muted small" style="line-height: 1.65;">
                                Purchase a subscription plan first using Dummy Card, Dummy UPI, or Dummy NetBanking and start posting immediately.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="rounded-3 p-4 p-md-5 mx-auto" style="background-color: #824618; max-width: 520px;">
                    <div class="card border-0 rounded-3 shadow-sm mb-3">
                        <div class="card-body p-3 p-md-4">
                            <div class="fw-bold small mb-3">Requirements</div>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge rounded-2 px-2 py-2" style="background-color: #e8f0fe; color: #2557a7;">Skill: Laravel</span>
                                <span class="badge rounded-2 px-2 py-2 bg-light text-dark border">Skill: Bootstrap 5</span>
                                <span class="badge rounded-2 px-2 py-2" style="background-color: #e8f0fe; color: #2557a7;">Skill: MySQL</span>
                                <span class="badge rounded-2 px-2 py-2" style="background-color: #e8f0fe; color: #2557a7;">Location: India / Remote</span>
                                <span class="badge rounded-2 px-2 py-2 bg-light text-dark border">Resume PDF / DOC</span>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 rounded-3 shadow-sm">
                        <div class="card-body p-3 p-md-4">
                            <div class="fw-bold small mb-2">Candidates</div>
                            <div class="divide-y small">
                                <div class="d-flex justify-content-between py-2 border-bottom">
                                    <span>Rajesh Verma</span>
                                    <i class="bi bi-three-dots text-muted"></i>
                                </div>
                                <div class="d-flex justify-content-between py-2 border-bottom">
                                    <span>Anamika Singh</span>
                                    <i class="bi bi-three-dots text-muted"></i>
                                </div>
                                <div class="d-flex justify-content-between pt-2">
                                    <span>Ketan Sharma</span>
                                    <i class="bi bi-three-dots text-muted"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Employer Subscription Plans --}}
    @if($plans->isNotEmpty())
        <section class="py-4 mb-5">
            <div class="text-center mb-4">
                <h2 class="fw-normal display-6 mb-2" style="color: #2d2d2d;">Subscription plans for HR</h2>
                <p class="text-muted small">Purchase a plan first to unlock job posting (dummy payment supported).</p>
            </div>

            <div class="row g-4 justify-content-center">
                @foreach($plans as $plan)
                    <div class="col-md-6 col-lg-4">
                        <div class="card border shadow-sm h-100 rounded-3 {{ $loop->iteration === 2 ? 'border-primary' : '' }}">
                            <div class="card-body p-4 d-flex flex-column">
                                @if($loop->iteration === 2)
                                    <span class="badge bg-primary align-self-start mb-2">Recommended</span>
                                @endif
                                <h5 class="fw-bold mb-1">{{ $plan->name }}</h5>
                                <div class="my-2">
                                    <span class="fs-2 fw-bold text-brand">&#8377;{{ number_format($plan->price, 0) }}</span>
                                    <span class="text-muted small">/ {{ $plan->duration_days }} days</span>
                                </div>
                                <p class="text-muted small mb-3">{{ $plan->description }}</p>

                                <ul class="list-unstyled small mb-4">
                                    <li class="mb-1"><i class="bi bi-check2 text-success me-1"></i>Post up to <strong>{{ $plan->job_limit }}</strong> jobs</li>
                                    <li class="mb-1"><i class="bi bi-check2 text-success me-1"></i>Valid for <strong>{{ $plan->duration_days }} days</strong></li>
                                </ul>

                                <div class="mt-auto d-grid">
                                    @auth
                                        @if(auth()->user()->isHr())
                                            <a href="{{ route('hr.subscription.checkout', $plan) }}" class="btn btn-primary fw-semibold">
                                                Buy {{ $plan->name }}
                                            </a>
                                        @else
                                            <a href="{{ route('home') }}" class="btn btn-outline-primary fw-semibold">
                                                Back to Home
                                            </a>
                                        @endif
                                    @else
                                        <a href="{{ route('register', ['role' => 'hr']) }}" class="btn btn-primary fw-semibold">
                                            Get Started
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Screenshot 4: FAQ Section + Help Strip --}}
    <section class="py-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h4 class="fw-bold mb-3">Frequently asked questions</h4>
                <div class="accordion accordion-flush border-top border-bottom" id="hireFaqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold px-0 bg-transparent text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How do I post a job on JobsGet?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#hireFaqAccordion">
                            <div class="accordion-body px-0 pt-0 text-muted small">
                                Register an HR account with your company name, purchase a subscription plan using the dummy checkout, and then submit your job listing from the HR dashboard.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold px-0 bg-transparent text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                How do I manage or cancel my post?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#hireFaqAccordion">
                            <div class="accordion-body px-0 pt-0 text-muted small">
                                Visit your HR Dashboard anytime to view applicants for each job or delete a job posting with one click.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold px-0 bg-transparent text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                How does the subscription dummy payment work?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#hireFaqAccordion">
                            <div class="accordion-body px-0 pt-0 text-muted small">
                                Choose Dummy Card, Dummy UPI, or Dummy NetBanking on checkout. No real payment is processed; your subscription activates immediately with a generated transaction ID.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rounded-3 p-4 p-md-5 border" style="background-color: #f3f2f1;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h5 class="fw-bold mb-1">We're here to help</h5>
                <p class="text-muted small mb-0">Ready to find your next candidate or return to the job board?</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline-primary bg-white fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i>Back to Home
                </a>
                @guest
                    <a href="{{ route('register', ['role' => 'hr']) }}" class="btn btn-primary fw-semibold">
                        Post a job
                    </a>
                @elseif(auth()->user()->isHr())
                    <a href="{{ route('hr.jobs.create') }}" class="btn btn-primary fw-semibold">
                        Post a job
                    </a>
                @endguest
            </div>
        </div>
    </section>
@endsection
