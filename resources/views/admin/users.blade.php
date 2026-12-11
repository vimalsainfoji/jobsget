@extends('layouts.app')

@section('title', 'Manage Users - Admin - JobsGet')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manage Users</h4>
            <p class="text-muted small mb-0">{{ $users->total() }} {{ \Illuminate\Support\Str::plural('account', $users->total()) }} found</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-speedometer2 me-1"></i>Back to Analytics
        </a>
    </div>

    {{-- Search & Role Filter --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form action="{{ route('admin.users') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by name, email, or company..."
                            value="{{ request('search') }}"
                        >
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select">
                        <option value="">All Roles</option>
                        <option value="user" @selected(request('role') === 'user')>Job Seeker (User)</option>
                        <option value="hr" @selected(request('role') === 'hr')>HR / Recruiter</option>
                        <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1 fw-semibold">Filter</button>
                    @if(request()->filled('search') || request()->filled('role'))
                        <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary">Reset</a>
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
                        <th class="ps-4">User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Company</th>
                        <th>Joined</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2">
                                    <div
                                        class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                                        style="width: 34px; height: 34px; font-size: 0.82rem; background-color: {{ $user->isAdmin() ? '#dc3545' : ($user->isHr() ? '#2557a7' : '#0d9488') }};"
                                    >
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <span class="fw-semibold">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="small">{{ $user->email }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $user->isAdmin() ? 'bg-danger-subtle text-danger-emphasis' : ($user->isHr() ? 'bg-primary-subtle text-primary-emphasis' : 'bg-secondary-subtle text-secondary-emphasis') }} px-3">
                                    {{ strtoupper($user->role) }}
                                </span>
                            </td>
                            <td class="text-muted small">{{ $user->company_name ?? '—' }}</td>
                            <td class="small text-muted">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="text-end pe-4">
                                @if(!$user->isAdmin() && $user->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user account?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="badge bg-light text-muted border">Protected</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">No matching users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $users->links() }}
    </div>
@endsection
