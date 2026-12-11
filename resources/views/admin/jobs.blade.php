@extends('layouts.app')

@section('title', 'Manage Jobs - Admin - JobsGet')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">All Posted Jobs</h4>
            <p class="text-muted small mb-0">{{ $jobs->total() }} {{ \Illuminate\Support\Str::plural('job', $jobs->total()) }} in database</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-speedometer2 me-1"></i>Back to Analytics
        </a>
    </div>

    {{-- Search & Job Type Filter --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form action="{{ route('admin.jobs') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by job title, company, or location..."
                            value="{{ request('search') }}"
                        >
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="job_type" class="form-select">
                        <option value="">All Job Types</option>
                        @foreach($jobTypes as $type)
                            <option value="{{ $type }}" @selected(request('job_type') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1 fw-semibold">Filter</button>
                    @if(request()->filled('search') || request()->filled('job_type'))
                        <a href="{{ route('admin.jobs') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Job Title</th>
                        <th>Company</th>
                        <th>HR Owner</th>
                        <th>Location</th>
                        <th>Type</th>
                        <th>Applicants</th>
                        <th>Posted</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jobs as $job)
                        <tr>
                            <td class="ps-4">
                                <a href="{{ route('jobs.show', $job) }}" class="fw-semibold text-decoration-none text-brand">
                                    {{ $job->title }}
                                </a>
                            </td>
                            <td class="small">{{ $job->company }}</td>
                            <td class="small text-muted">{{ $job->user->name }}</td>
                            <td class="small text-muted">{{ $job->location }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $job->job_type }}</span></td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill px-2">
                                    {{ $job->applications_count }}
                                </span>
                            </td>
                            <td class="small text-muted">{{ $job->created_at->diffForHumans() }}</td>
                            <td class="text-end pe-4">
                                <form action="{{ route('admin.jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Delete this job posting?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">No matching jobs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $jobs->links() }}
    </div>
@endsection
