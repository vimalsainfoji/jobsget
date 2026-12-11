@extends('layouts.app')

@section('title', 'Subscription Payments - Admin - JobsGet')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Subscription Payments</h4>
            <p class="text-muted small mb-0">All dummy checkout transactions across HR accounts.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-speedometer2 me-1"></i>Back to Analytics
        </a>
    </div>

    {{-- Summary Strip --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="small text-muted">Total Revenue</div>
                <div class="fs-4 fw-bold text-success">&#8377;{{ number_format($totalRevenue, 2) }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="small text-muted">Active Subscriptions</div>
                <div class="fs-4 fw-bold text-brand">{{ $activeCount }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="small text-muted">Total Transactions</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalTransactions }}</div>
            </div>
        </div>
    </div>

    {{-- Search & Method Filter --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form action="{{ route('admin.subscriptions') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by transaction ID, company, or HR email..."
                            value="{{ request('search') }}"
                        >
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="payment_method" class="form-select">
                        <option value="">All Payment Methods</option>
                        @foreach($paymentMethods as $method)
                            <option value="{{ $method }}" @selected(request('payment_method') === $method)>{{ $method }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1 fw-semibold">Filter</button>
                    @if(request()->filled('search') || request()->filled('payment_method'))
                        <a href="{{ route('admin.subscriptions') }}" class="btn btn-outline-secondary">Reset</a>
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
                        <th class="ps-4">Transaction ID</th>
                        <th>HR / Company</th>
                        <th>Plan</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Jobs Used</th>
                        <th>Expires</th>
                        <th class="pe-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscriptions as $sub)
                        <tr>
                            <td class="ps-4 font-monospace small">{{ $sub->transaction_id }}</td>
                            <td>
                                <div class="fw-semibold small">{{ $sub->user->company_name ?: $sub->user->name }}</div>
                                <div class="small text-muted">{{ $sub->user->email }}</div>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $sub->plan->name }}</span></td>
                            <td class="small">{{ $sub->payment_method }}</td>
                            <td class="fw-bold text-success small">&#8377;{{ number_format($sub->amount, 2) }}</td>
                            <td class="small">{{ $sub->jobs_used }} / {{ $sub->plan->job_limit }}</td>
                            <td class="small text-muted">{{ $sub->expires_at->format('d M Y') }}</td>
                            <td class="pe-4">
                                <span class="badge rounded-pill {{ $sub->isValid() ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                                    {{ $sub->isValid() ? 'Active' : ucfirst($sub->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">No payments recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $subscriptions->links() }}
    </div>
@endsection
