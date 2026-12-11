@extends('layouts.app')

@section('title', 'Subscription Plans - Admin - JobsGet')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manage Subscription Plans</h4>
            <p class="text-muted small mb-0">Create, edit, or toggle HR hiring subscription plans.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-speedometer2 me-1"></i>Back to Analytics
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-plus-circle text-brand me-1"></i>Create New Plan</h5>
                    <form action="{{ route('admin.plans.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Plan Name</label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. Premium Plan">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label for="price" class="form-label fw-semibold">Price (&#8377;)</label>
                                <input type="number" step="0.01" id="price" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" placeholder="999">
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-6">
                                <label for="duration_days" class="form-label fw-semibold">Days</label>
                                <input type="number" id="duration_days" name="duration_days" class="form-control @error('duration_days') is-invalid @enderror" value="{{ old('duration_days', 30) }}">
                                @error('duration_days')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="job_limit" class="form-label fw-semibold">Job Post Limit</label>
                            <input type="number" id="job_limit" name="job_limit" class="form-control @error('job_limit') is-invalid @enderror" value="{{ old('job_limit', 5) }}">
                            @error('job_limit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Description</label>
                            <textarea id="description" name="description" rows="2" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary fw-semibold">Add Plan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Plan</th>
                                <th>Price</th>
                                <th>Limits</th>
                                <th>Sales</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($plans as $plan)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-semibold">{{ $plan->name }}</div>
                                        <div class="small text-muted">{{ $plan->description }}</div>
                                    </td>
                                    <td class="fw-bold text-brand">&#8377;{{ number_format($plan->price, 0) }}</td>
                                    <td class="small">
                                        <div><strong>{{ $plan->job_limit }}</strong> jobs</div>
                                        <div class="text-muted">{{ $plan->duration_days }} days</div>
                                    </td>
                                    <td class="small">
                                        <div>{{ $plan->subscriptions_count }} orders</div>
                                        <div class="text-success fw-semibold">&#8377;{{ number_format($plan->subscriptions_sum_amount ?? 0, 0) }}</div>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill {{ $plan->is_active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                                            {{ $plan->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-inline-flex gap-2">
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-secondary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editPlanModal{{ $plan->id }}"
                                            >
                                                Edit
                                            </button>
                                            <form action="{{ route('admin.plans.toggle', $plan) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm {{ $plan->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}">
                                                    {{ $plan->is_active ? 'Disable' : 'Enable' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- Edit Plan Modal --}}
                                <div class="modal fade" id="editPlanModal{{ $plan->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content rounded-4 border-0">
                                            <form action="{{ route('admin.plans.update', $plan) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">Edit {{ $plan->name }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Plan Name</label>
                                                        <input type="text" name="name" class="form-control" value="{{ $plan->name }}" required>
                                                    </div>
                                                    <div class="row g-2 mb-3">
                                                        <div class="col-4">
                                                            <label class="form-label fw-semibold">Price (&#8377;)</label>
                                                            <input type="number" step="0.01" name="price" class="form-control" value="{{ $plan->price }}" required>
                                                        </div>
                                                        <div class="col-4">
                                                            <label class="form-label fw-semibold">Days</label>
                                                            <input type="number" name="duration_days" class="form-control" value="{{ $plan->duration_days }}" required>
                                                        </div>
                                                        <div class="col-4">
                                                            <label class="form-label fw-semibold">Job Limit</label>
                                                            <input type="number" name="job_limit" class="form-control" value="{{ $plan->job_limit }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="mb-0">
                                                        <label class="form-label fw-semibold">Description</label>
                                                        <textarea name="description" rows="2" class="form-control">{{ $plan->description }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary btn-sm fw-semibold">Save Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
