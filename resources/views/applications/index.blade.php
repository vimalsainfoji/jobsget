@extends('layouts.app')

@section('title', 'My Applications - JobsGet')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">My Applications</h4>
            <p class="text-muted small mb-0">Track the jobs you have applied for.</p>
        </div>
        <a href="{{ route('home', ['browse' => 1]) }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-search me-1"></i>Browse Jobs
        </a>
    </div>

    @if($applications->isEmpty())
        <div class="card border shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-file-earmark-text fs-1 text-muted"></i>
                <h5 class="mt-3">You haven't applied to any jobs yet</h5>
                <p class="text-muted mb-3">Explore open positions and submit your first application.</p>
                <a href="{{ route('home', ['browse' => 1]) }}" class="btn btn-primary btn-sm">Find Jobs</a>
            </div>
        </div>
    @else
        <div class="card border shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Location</th>
                            <th>Type</th>
                            <th>Applied On</th>
                            <th>Resume</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($applications as $application)
                            <tr>
                                <td>
                                    <a href="{{ route('jobs.show', $application->job) }}" class="fw-semibold text-decoration-none text-brand">
                                        {{ $application->job->title }}
                                    </a>
                                </td>
                                <td>{{ $application->job->company }}</td>
                                <td class="text-muted">{{ $application->job->location }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $application->job->job_type }}</span>
                                </td>
                                <td class="text-muted small">{{ $application->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ asset('storage/' . $application->resume) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-file-earmark-arrow-down me-1"></i>View
                                    </a>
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
