@extends('layouts.app')

@section('title', 'Applicants for ' . $job->title . ' - JobsGet')

@section('content')
    <div class="mb-3">
        <a href="{{ route('employer.dashboard') }}" class="text-decoration-none text-brand">
            <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
        </a>
    </div>

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Applicants: {{ $job->title }}</h4>
            <p class="text-muted small mb-0">
                <i class="bi bi-geo-alt me-1"></i>{{ $job->location }} &middot; {{ $job->job_type }}
            </p>
        </div>
        <span class="badge bg-primary fs-6">{{ $applications->total() }} Total</span>
    </div>

    @if($applications->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-people fs-1 text-muted"></i>
                <h5 class="mt-3">No applicants yet</h5>
                <p class="text-muted mb-0">When job seekers apply for this position, they will appear here.</p>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Applicant Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Applied Date</th>
                            <th>Resume</th>
                            <th>Cover Letter</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($applications as $application)
                            <tr>
                                <td class="fw-semibold">{{ $application->user->name }}</td>
                                <td>
                                    <a href="mailto:{{ $application->user->email }}" class="text-decoration-none">
                                        {{ $application->user->email }}
                                    </a>
                                </td>
                                <td>{{ $application->phone }}</td>
                                <td class="text-muted small">{{ $application->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ asset('storage/' . $application->resume) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-file-earmark-text me-1"></i>View Resume
                                    </a>
                                </td>
                                <td style="max-width: 280px;">
                                    @if($application->cover_letter)
                                        <span class="small text-muted">{{ $application->cover_letter }}</span>
                                    @else
                                        <span class="text-muted small">&mdash;</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $applications->links() }}
        </div>
    @endif
@endsection
