@extends('layouts.app')

@section('title', 'Post a Job - JobsGet')

@section('content')
    <div class="mb-3">
        <a href="{{ route('hr.dashboard') }}" class="text-decoration-none text-brand">
            <i class="bi bi-arrow-left me-1"></i>Back to HR Dashboard
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="alert alert-success small d-flex justify-content-between align-items-center mb-3">
                <span>
                    <i class="bi bi-patch-check-fill me-1"></i>
                    Active Plan: <strong>{{ $activeSubscription->plan->name }}</strong>
                    ({{ $activeSubscription->remainingJobs() }} job posts remaining)
                </span>
                <span class="text-muted">Expires {{ $activeSubscription->expires_at->format('d M Y') }}</span>
            </div>

            <div class="card border shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-1">Post a New Job</h4>
                    <p class="text-muted small mb-4">Fill in the job details below to publish your listing.</p>

                    <form action="{{ route('hr.jobs.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Company Name</label>
                            <input
                                type="text"
                                class="form-control bg-light"
                                value="{{ auth()->user()->company_name ?: auth()->user()->name }}"
                                readonly
                            >
                            <div class="form-text">Automatically filled from your HR profile.</div>
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold">Job Title <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                id="title"
                                name="title"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title') }}"
                                placeholder="e.g. Laravel Backend Developer"
                            >
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="location" class="form-label fw-semibold">Location <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    id="location"
                                    name="location"
                                    class="form-control @error('location') is-invalid @enderror"
                                    value="{{ old('location') }}"
                                    placeholder="e.g. Bengaluru, Karnataka"
                                >
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="job_type" class="form-label fw-semibold">Job Type <span class="text-danger">*</span></label>
                                <select
                                    id="job_type"
                                    name="job_type"
                                    class="form-select @error('job_type') is-invalid @enderror"
                                >
                                    <option value="">Select job type</option>
                                    @foreach($jobTypes as $type)
                                        <option value="{{ $type }}" @selected(old('job_type') === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                                @error('job_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="salary" class="form-label fw-semibold">Salary (Optional)</label>
                            <input
                                type="text"
                                id="salary"
                                name="salary"
                                class="form-control @error('salary') is-invalid @enderror"
                                value="{{ old('salary') }}"
                                placeholder="e.g. ₹25,000 - ₹40,000 a month"
                            >
                            @error('salary')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold">Job Description <span class="text-danger">*</span></label>
                            <textarea
                                id="description"
                                name="description"
                                rows="6"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Describe the role, responsibilities, and required skills..."
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('hr.dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary fw-semibold">
                                <i class="bi bi-check-lg me-1"></i>Publish Job
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
