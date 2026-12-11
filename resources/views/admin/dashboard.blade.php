@extends('layouts.app')

@section('title', 'Admin Dashboard - JobsGet')

@section('content')
    {{-- Digital Gradient Header Banner --}}
    <div class="rounded-4 p-4 mb-4 text-white shadow-sm" style="background: linear-gradient(135deg, #0b2d6b 0%, #2557a7 60%, #3b76d8 100%);">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-pill mb-2 small" style="background: rgba(255, 255, 255, 0.16);">
                    <i class="bi bi-speedometer2"></i>
                    <span>JobsGet Command Center</span>
                </div>
                <h3 class="fw-bold mb-1">Admin Analytics Dashboard</h3>
                <p class="mb-0 small" style="opacity: 0.88;">
                    Real-time portal metrics, hiring trends, user growth, and subscription revenue.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.users') }}" class="btn btn-light btn-sm fw-semibold text-brand px-3">
                    <i class="bi bi-people me-1"></i>Users
                </a>
                <a href="{{ route('admin.jobs') }}" class="btn btn-light btn-sm fw-semibold text-brand px-3">
                    <i class="bi bi-briefcase me-1"></i>Jobs
                </a>
                <a href="{{ route('admin.plans') }}" class="btn btn-light btn-sm fw-semibold text-brand px-3">
                    <i class="bi bi-layers me-1"></i>Plans
                </a>
                <a href="{{ route('admin.subscriptions') }}" class="btn btn-warning btn-sm fw-semibold text-dark px-3">
                    <i class="bi bi-credit-card me-1"></i>Payments
                </a>
            </div>
        </div>
    </div>

    {{-- Digital KPI Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small fw-semibold">Job Seekers</span>
                        <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: #e8f0fe; color: #2557a7;">
                            <i class="bi bi-person-badge"></i>
                        </span>
                    </div>
                    <div class="fs-3 fw-bold text-dark">{{ number_format($stats['users']) }}</div>
                    <div class="small text-muted">Registered users</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small fw-semibold">HR Accounts</span>
                        <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: #ede9fe; color: #6d28d9;">
                            <i class="bi bi-building"></i>
                        </span>
                    </div>
                    <div class="fs-3 fw-bold text-dark">{{ number_format($stats['hrs']) }}</div>
                    <div class="small text-muted">Hiring companies</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small fw-semibold">Posted Jobs</span>
                        <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: #e0f2fe; color: #0284c7;">
                            <i class="bi bi-briefcase-fill"></i>
                        </span>
                    </div>
                    <div class="fs-3 fw-bold text-dark">{{ number_format($stats['jobs']) }}</div>
                    <div class="small text-muted">Live job listings</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small fw-semibold">Applications</span>
                        <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: #fef3c7; color: #d97706;">
                            <i class="bi bi-file-earmark-check"></i>
                        </span>
                    </div>
                    <div class="fs-3 fw-bold text-dark">{{ number_format($stats['applications']) }}</div>
                    <div class="small text-muted">Candidate applies</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small fw-semibold">Active Plans</span>
                        <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: #dcfce7; color: #15803d;">
                            <i class="bi bi-patch-check-fill"></i>
                        </span>
                    </div>
                    <div class="fs-3 fw-bold text-success">{{ number_format($stats['active_subscriptions']) }}</div>
                    <div class="small text-muted">Active HR plans</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small fw-semibold">Total Revenue</span>
                        <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: #dcfce7; color: #15803d;">
                            <i class="bi bi-currency-rupee"></i>
                        </span>
                    </div>
                    <div class="fs-3 fw-bold text-success">&#8377;{{ number_format($stats['revenue'], 0) }}</div>
                    <div class="small text-muted">Subscription sales</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 1 Charts: 14-Day Activity Trend + Jobs by Type --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0">Jobs &amp; Applications Trend (Last 14 Days)</h6>
                        <span class="text-muted small">Daily new job postings vs candidate applications</span>
                    </div>
                    <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill px-3 py-2">Live Data</span>
                </div>
                <div class="card-body p-4">
                    <div style="height: 290px;">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h6 class="fw-bold mb-0">Jobs by Type</h6>
                    <span class="text-muted small">Distribution across job categories</span>
                </div>
                <div class="card-body p-4 d-flex align-items-center justify-content-center">
                    <div style="height: 270px; width: 100%;">
                        <canvas id="jobTypeChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 2 Charts: Top Hiring Cities + Plan Revenue --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h6 class="fw-bold mb-0">Top Hiring Locations</h6>
                    <span class="text-muted small">Cities with the highest number of job openings</span>
                </div>
                <div class="card-body p-4">
                    <div style="height: 250px;">
                        <canvas id="locationsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h6 class="fw-bold mb-0">Subscription Revenue by Plan</h6>
                    <span class="text-muted small">Total earnings generated per HR plan (&#8377;)</span>
                </div>
                <div class="card-body p-4">
                    <div style="height: 250px;">
                        <canvas id="planRevenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 3: Recent Jobs & Recent Payments --}}
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0">Recent Job Postings</h6>
                        <span class="text-muted small">Latest roles added by HR teams</span>
                    </div>
                    <a href="{{ route('admin.jobs') }}" class="btn btn-outline-primary btn-sm">View all</a>
                </div>
                <div class="table-responsive px-3 pb-3">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Job</th>
                                <th>Company</th>
                                <th>Type</th>
                                <th class="text-end">Applicants</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentJobs as $job)
                                <tr>
                                    <td>
                                        <a href="{{ route('jobs.show', $job) }}" class="text-decoration-none fw-semibold text-brand">
                                            {{ $job->title }}
                                        </a>
                                        <div class="small text-muted">{{ $job->location }}</div>
                                    </td>
                                    <td class="small">{{ $job->company }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $job->job_type }}</span></td>
                                    <td class="text-end">
                                        <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill px-2">
                                            {{ $job->applications_count }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No jobs posted yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0">Recent Subscription Payments</h6>
                        <span class="text-muted small">Latest dummy checkout transactions</span>
                    </div>
                    <a href="{{ route('admin.subscriptions') }}" class="btn btn-outline-primary btn-sm">View all</a>
                </div>
                <div class="table-responsive px-3 pb-3">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>HR / Company</th>
                                <th>Plan</th>
                                <th>Method</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentSubscriptions as $sub)
                                <tr>
                                    <td>
                                        <div class="small fw-semibold">{{ $sub->user->company_name ?: $sub->user->name }}</div>
                                        <div class="font-monospace text-muted" style="font-size: 0.72rem;">{{ $sub->transaction_id }}</div>
                                    </td>
                                    <td><span class="badge bg-light text-dark border">{{ $sub->plan->name }}</span></td>
                                    <td class="small text-muted">{{ $sub->payment_method }}</td>
                                    <td class="text-end fw-bold text-success small">&#8377;{{ number_format($sub->amount, 0) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No subscription payments yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        const chartData = @json($charts);

        // 1. Jobs & Applications Trend (Area Line Chart)
        new Chart(document.getElementById('trendChart'), {
            type: 'line',
            data: {
                labels: chartData.trendLabels,
                datasets: [
                    {
                        label: 'Jobs Posted',
                        data: chartData.jobsTrend,
                        borderColor: '#2557a7',
                        backgroundColor: 'rgba(37, 87, 167, 0.12)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2.5,
                        pointRadius: 3,
                    },
                    {
                        label: 'Applications',
                        data: chartData.appsTrend,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.12)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2.5,
                        pointRadius: 3,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top', align: 'end' }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                    x: { grid: { display: false } }
                }
            }
        });

        // 2. Jobs by Type (Doughnut Chart)
        new Chart(document.getElementById('jobTypeChart'), {
            type: 'doughnut',
            data: {
                labels: chartData.jobTypeLabels,
                datasets: [{
                    data: chartData.jobTypeCounts,
                    backgroundColor: ['#2557a7', '#10b981', '#f59e0b', '#6366f1'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        // 3. Top Hiring Locations (Horizontal Bar Chart)
        new Chart(document.getElementById('locationsChart'), {
            type: 'bar',
            data: {
                labels: chartData.locationLabels,
                datasets: [{
                    label: 'Job Openings',
                    data: chartData.locationCounts,
                    backgroundColor: '#3b76d8',
                    borderRadius: 6,
                    maxBarThickness: 26
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, ticks: { precision: 0 } },
                    y: { grid: { display: false } }
                }
            }
        });

        // 4. Subscription Revenue by Plan (Bar Chart)
        new Chart(document.getElementById('planRevenueChart'), {
            type: 'bar',
            data: {
                labels: chartData.planLabels,
                datasets: [{
                    label: 'Revenue (₹)',
                    data: chartData.planRevenue,
                    backgroundColor: ['#60a5fa', '#2557a7', '#10b981'],
                    borderRadius: 8,
                    maxBarThickness: 48
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
@endpush
