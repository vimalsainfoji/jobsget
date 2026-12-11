@extends('layouts.app')

@section('title', 'Employer Dashboard - JobsGet')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Employer Dashboard</h4>
            <p class="text-muted small mb-0">
                <i class="bi bi-building me-1"></i>{{ auth()->user()->company_name ?: auth()->user()->name }}
            </p>
        </div>
        <a href="{{ route('employer.jobs.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Post a New Job
        </a>
    </div>

    @if($jobs->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-briefcase fs-1 text-muted"></i>
                <h5 class="mt-3">No jobs posted yet</h5>
                <p class="text-muted mb-3">Create your first job listing to start receiving applications.</p>
                <a href="{{ route('employer.jobs.create') }}" class="btn btn-primary btn-sm">Post a Job</a>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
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
                                    <a href="{{ route('employer.jobs.applicants', $job) }}" class="badge bg-primary text-decoration-none">
                                        {{ $job->applications_count }} {{ \Illuminate\Support\Str::plural('Applicant', $job->applications_count) }}
                                    </a>
                                </td>
                                <td class="text-muted small">{{ $job->created_at->diffForHumans() }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('employer.jobs.applicants', $job) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-people me-1"></i>Applicants
                                        </a>
                                        <form action="{{ route('employer.jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this job?');">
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

        <div class="mt-4 d-flex justify-content-center">
            {{ $jobs->links() }}
        </div>
    @endif
@endsection
