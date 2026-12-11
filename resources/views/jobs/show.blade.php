@extends('layouts.app')

@section('title', $job->title . ' - JobsGet')

@section('content')
    <div class="mb-3">
        <a href="{{ route('home', ['browse' => 1]) }}" class="text-decoration-none text-brand">
            <i class="bi bi-arrow-left me-1"></i>Back to Jobs
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border shadow-sm">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-2">{{ $job->title }}</h2>

                    <div class="d-flex flex-wrap align-items-center gap-3 text-muted mb-3">
                        <span><i class="bi bi-building me-1"></i>{{ $job->company }}</span>
                        <span><i class="bi bi-geo-alt me-1"></i>{{ $job->location }}</span>
                        <span><i class="bi bi-clock me-1"></i>Posted {{ $job->created_at->diffForHumans() }}</span>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="pill-badge-green">{{ $job->job_type }}</span>
                        @if($job->salary)
                            <span class="pill-badge-green">
                                <i class="bi bi-cash-stack me-1"></i>{{ $job->salary }}
                            </span>
                        @endif
                    </div>

                    <hr>

                    <h5 class="fw-bold mb-3">Job Description</h5>
                    <div class="text-body" style="line-height: 1.7;">
                        {!! nl2br(e($job->description)) !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Apply for this Job</h5>

                    @guest
                        <p class="text-muted">Sign in with your job seeker account to submit an application.</p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('jobs.apply.start', $job) }}" class="btn btn-primary fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Sign in to apply
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-sm">
                                New to JobsGet? Register
                            </a>
                        </div>
                    @elseif(auth()->user()->isHr() || auth()->user()->isAdmin())
                        <div class="alert alert-warning mb-0">
                            <i class="bi bi-info-circle me-1"></i>
                            {{ strtoupper(auth()->user()->role) }} accounts cannot apply for jobs.
                        </div>
                        @if(auth()->user()->isHr() && $job->user_id === auth()->id())
                            <div class="d-grid mt-3">
                                <a href="{{ route('hr.jobs.applicants', $job) }}" class="btn btn-outline-primary btn-sm">
                                    View Applicants for This Job
                                </a>
                            </div>
                        @endif
                    @elseif($alreadyApplied)
                        <div class="alert alert-success mb-3">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            You have already applied for this job.
                        </div>
                        <div class="d-grid">
                            <a href="{{ route('applications.my') }}" class="btn btn-outline-primary btn-sm">
                                View My Applications
                            </a>
                        </div>
                    @else
                        <form action="{{ route('jobs.apply', $job) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="phone" class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone') }}"
                                    placeholder="+91 98765 43210"
                                >
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="resume" class="form-label fw-semibold">Resume (PDF/DOC, max 2MB) <span class="text-danger">*</span></label>
                                <input
                                    type="file"
                                    id="resume"
                                    name="resume"
                                    accept=".pdf,.doc,.docx"
                                    class="form-control @error('resume') is-invalid @enderror"
                                >
                                @error('resume')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="cover_letter" class="form-label fw-semibold">Cover Letter (Optional)</label>
                                <textarea
                                    id="cover_letter"
                                    name="cover_letter"
                                    rows="4"
                                    class="form-control @error('cover_letter') is-invalid @enderror"
                                    placeholder="Briefly describe why you are a good fit for this role..."
                                >{{ old('cover_letter') }}</textarea>
                                @error('cover_letter')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary fw-semibold">
                                    <i class="bi bi-send me-1"></i>Submit Application
                                </button>
                            </div>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </div>
@endsection
