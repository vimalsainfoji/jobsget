@extends('layouts.app')

@section('title', 'JobsGet - Find Jobs')

@php
    $showGuestLanding = !auth()->check() && !$hasSearch;
@endphp

@section('body_bg', '#ffffff')
@section('body_class', $showGuestLanding ? '' : 'indeed-logged-bg')

@section('content')
    {{-- Centered Indeed-style Search Bar --}}
    <div class="row justify-content-center mb-4">
        <div class="col-lg-10 col-xl-9">
            <form action="{{ route('home') }}" method="GET" id="jobSearchForm" class="indeed-search-bar p-2">
                <input type="hidden" name="browse" value="1">
                <div class="row g-2 align-items-center">
                    <div class="col-md-4 border-end-md position-relative">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-0 text-dark">
                                <i class="bi bi-search"></i>
                            </span>
                            <input
                                type="text"
                                name="what"
                                id="searchWhat"
                                class="form-control"
                                autocomplete="off"
                                placeholder="Job title, keywords, or company"
                                value="{{ request('what') }}"
                            >
                        </div>
                        <div id="whatSuggestions" class="list-group position-absolute start-0 end-0 shadow rounded-3 mt-2 d-none" style="z-index: 1050; max-height: 280px; overflow-y: auto;"></div>
                    </div>

                    <div class="col-md-4 border-end-md position-relative">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-0 text-dark">
                                <i class="bi bi-geo-alt-fill"></i>
                            </span>
                            <input
                                type="text"
                                name="where"
                                id="searchWhere"
                                class="form-control"
                                autocomplete="off"
                                placeholder='City, state, or "Remote"'
                                value="{{ request('where') }}"
                            >
                        </div>
                        <div id="whereSuggestions" class="list-group position-absolute start-0 end-0 shadow rounded-3 mt-2 d-none" style="z-index: 1050; max-height: 280px; overflow-y: auto;"></div>
                    </div>

                    <div class="col-md-2">
                        <select name="job_type" id="searchJobType" class="form-select">
                            <option value="">All Types</option>
                            @foreach($jobTypes as $type)
                                <option value="{{ $type }}" @selected(request('job_type') === $type)>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-primary fw-bold py-2">
                            Find jobs
                        </button>
                    </div>
                </div>
            </form>

            @if(request()->filled('what') || request()->filled('where') || request()->filled('job_type'))
                <div class="mt-2 d-flex justify-content-between align-items-center small">
                    <span class="text-muted" id="filterStatusText">Showing filtered jobs ({{ $jobs->total() }} found)</span>
                    <a href="{{ route('home', ['browse' => 1]) }}" class="text-decoration-none text-brand fw-semibold">Clear filters</a>
                </div>
            @endif
        </div>
    </div>

    @if($showGuestLanding)
        {{-- Screenshot 1: Without Login Hero Landing --}}
        <div class="text-center py-5 my-3">
            <div class="mb-2">
                <span class="fw-bold text-brand" style="font-size: 3.1rem; letter-spacing: -1.5px;">jobsget</span>
            </div>
            <h2 class="fw-bold mb-2" style="color: #2d2d2d;">Your next job starts here</h2>
            <p class="text-muted mb-4">
                Create an account or sign in to see your personalised job recommendations.
            </p>

            <div class="d-flex justify-content-center gap-2 mb-4">
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4 fw-semibold">
                    Get Started <i class="bi bi-arrow-right ms-1"></i>
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg px-4 fw-semibold">
                    Sign in
                </a>
            </div>

            <div class="small text-muted mt-4">
                <p class="mb-1">
                    Hiring for your company?
                    <a href="{{ route('hire') }}" class="text-brand text-decoration-none fw-semibold">Employers / Post a job</a>
                </p>
                <a href="{{ route('home', ['browse' => 1]) }}" class="text-decoration-none text-dark fw-semibold">
                    Browse all {{ $jobs->total() }} open jobs <i class="bi bi-chevron-down small"></i>
                </a>
            </div>
        </div>
    @else
        {{-- Screenshot 2: Indeed-style Split-Pane Feed with Sticky Detail & Infinite Scroll --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-3">
            <div>
                @auth
                    <h4 class="fw-bold mb-1">Welcome, {{ auth()->user()->name }}</h4>
                @endauth
                <h5 class="fw-bold text-dark mb-0">Jobs for you</h5>
                <p class="text-muted small mb-0" id="jobsCountText">
                    {{ $jobs->total() }} {{ \Illuminate\Support\Str::plural('job', $jobs->total()) }} available
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2" id="jobTypeChips">
                <button
                    type="button"
                    data-type=""
                    class="btn btn-sm job-type-chip {{ !request('job_type') ? 'btn-primary' : 'btn-outline-secondary bg-white' }}"
                >
                    All
                </button>
                @foreach($jobTypes as $type)
                    <button
                        type="button"
                        data-type="{{ $type }}"
                        class="btn btn-sm job-type-chip {{ request('job_type') === $type ? 'btn-primary' : 'btn-outline-secondary bg-white' }}"
                    >
                        {{ $type }}
                    </button>
                @endforeach
            </div>
        </div>

        <div id="emptyJobsState" class="card border shadow-sm {{ $jobs->isEmpty() ? '' : 'd-none' }}">
            <div class="card-body text-center py-5">
                <i class="bi bi-search fs-1 text-muted"></i>
                <h5 class="mt-3 fw-bold">Not available</h5>
                <p class="text-muted mb-3">No matching jobs are currently available. Try another keyword, city, or job type.</p>
                <a href="{{ route('home', ['browse' => 1]) }}" class="btn btn-outline-primary btn-sm">View All Available Jobs</a>
            </div>
        </div>

        <div class="row g-4 {{ $jobs->isEmpty() ? 'd-none' : '' }}" id="jobsSplitLayout">
            {{-- Left Column: Full-Page Scroll (No inner scrollbar, No bottom pagination bar) --}}
            <div class="col-lg-5">
                <div class="d-flex flex-column gap-3" id="jobCardsContainer">
                    @foreach($jobs as $job)
                        @php
                            $isSelected = $selectedJob && $selectedJob->id === $job->id;
                            $isApplied = in_array($job->id, $appliedJobIds, true);
                            $isNew = $job->created_at->gt(now()->subDays(2));
                        @endphp
                        <div
                            class="card job-card bg-white p-3 {{ $isSelected ? 'active-job-card' : '' }}"
                            data-job-id="{{ $job->id }}"
                            onclick="selectJobCard({{ $job->id }})"
                        >
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="pill-badge-blue">Easily apply</span>
                                    @if($isNew)
                                        <span class="badge bg-danger-subtle text-danger-emphasis">New</span>
                                    @endif
                                    @if($isApplied)
                                        <span class="badge bg-success-subtle text-success-emphasis">Applied</span>
                                    @endif
                                </div>
                                <i class="bi bi-bookmark text-muted"></i>
                            </div>

                            <h6 class="fw-bold mb-1 text-dark">{{ $job->title }}</h6>
                            <div class="small text-dark">{{ $job->company }}</div>
                            <div class="small text-muted mb-2">{{ $job->location }}</div>

                            <div class="d-flex flex-wrap gap-2 mb-2">
                                @if($job->salary)
                                    <span class="pill-badge-green">
                                        <i class="bi bi-check-lg me-1"></i>{{ $job->salary }}
                                    </span>
                                @endif
                                <span class="pill-badge-green">
                                    <i class="bi bi-check-lg me-1"></i>{{ $job->job_type }}
                                </span>
                            </div>

                            <p class="small text-muted mb-2">
                                {{ \Illuminate\Support\Str::limit($job->description, 95) }}
                            </p>

                            <div class="d-flex justify-content-between align-items-center small text-muted">
                                <span>Posted {{ $job->created_at->diffForHumans() }}</span>
                                <a href="{{ route('jobs.show', $job) }}" class="text-brand text-decoration-none fw-semibold" onclick="event.stopPropagation();">
                                    Full page <i class="bi bi-box-arrow-up-right small"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Auto-load Sentinel for Infinite Scroll --}}
                <div id="loadMoreSentinel" class="text-center py-4 text-muted small">
                    @if($jobs->hasMorePages())
                        <div id="loadingSpinner" class="d-inline-flex align-items-center gap-2">
                            <span class="spinner-border spinner-border-sm text-brand" role="status"></span>
                            <span>Loading more jobs...</span>
                        </div>
                    @else
                        <span>All matching jobs loaded</span>
                    @endif
                </div>
            </div>

            {{-- Right Column: Sticky Job Detail Panel (stays pinned in place while scrolling left list) --}}
            <div class="col-lg-7">
                <div class="card job-detail-sticky bg-white shadow-sm" id="jobDetailPane">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-1" id="detailTitle">{{ $selectedJob?->title }}</h4>
                        <div class="text-dark fw-medium mb-1" id="detailCompany">{{ $selectedJob?->company }}</div>
                        <div class="text-muted small mb-1" id="detailLocation">{{ $selectedJob?->location }}</div>
                        <div class="text-muted small mb-3" id="detailType">{{ $selectedJob?->job_type }}</div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mb-4" id="detailActionWrap">
                            @if($selectedJob)
                                @guest
                                    <a href="{{ route('jobs.apply.start', $selectedJob) }}" id="detailApplyBtn" class="btn btn-primary fw-semibold px-4">
                                        Sign in to apply
                                    </a>
                                @elseif(auth()->user()->isUser())
                                    @if(in_array($selectedJob->id, $appliedJobIds, true))
                                        <a href="{{ route('jobs.show', $selectedJob) }}" id="detailApplyBtn" class="btn btn-success fw-semibold px-4">
                                            <i class="bi bi-check-circle me-1"></i>Already Applied
                                        </a>
                                    @else
                                        <a href="{{ route('jobs.show', $selectedJob) }}" id="detailApplyBtn" class="btn btn-primary fw-semibold px-4">
                                            Apply now
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('jobs.show', $selectedJob) }}" id="detailApplyBtn" class="btn btn-outline-primary fw-semibold px-4">
                                        View Job Page
                                    </a>
                                @endguest

                                <a href="{{ route('jobs.show', $selectedJob) }}" id="detailOpenLink" class="btn btn-light border" title="Open full job page">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            @else
                                <a href="#" id="detailApplyBtn" class="btn btn-primary fw-semibold px-4">Apply now</a>
                                <a href="#" id="detailOpenLink" class="btn btn-light border" title="Open full job page">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            @endif
                        </div>

                        <hr>

                        <h6 class="fw-bold mb-3">Job details</h6>
                        <div class="d-flex flex-column gap-2 small mb-3">
                            <div>
                                <i class="bi bi-cash-stack me-2 text-muted"></i>
                                <strong>Pay:</strong>
                                <span id="detailSalary">{{ $selectedJob?->salary ?: 'Pay information not provided' }}</span>
                            </div>
                            <div>
                                <i class="bi bi-briefcase me-2 text-muted"></i>
                                <strong>Job type:</strong>
                                <span id="detailTypeText">{{ $selectedJob?->job_type }}</span>
                            </div>
                            <div>
                                <i class="bi bi-geo-alt me-2 text-muted"></i>
                                <strong>Location:</strong>
                                <span id="detailLocationText">{{ $selectedJob?->location }}</span>
                            </div>
                            <div>
                                <i class="bi bi-clock me-2 text-muted"></i>
                                <strong>Posted:</strong>
                                <span id="detailPosted">{{ $selectedJob?->created_at->diffForHumans() }}</span>
                            </div>
                        </div>

                        <hr>

                        <h6 class="fw-bold mb-3">Full job description</h6>
                        <div class="text-body small" id="detailDescription" style="line-height: 1.7; white-space: pre-line;">{{ $selectedJob?->description }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        const baseUrl = @json(route('home'));
        const isFeedActive = {{ $showGuestLanding ? 'false' : 'true' }};

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        // Fast Debounced Autocomplete + Availability Suggestions (What & Where)
        (function setupAutocomplete() {
            let suggestAbort = null;
            let suggestTimer = null;

            function hideAllSuggestions() {
                document.getElementById('whatSuggestions')?.classList.add('d-none');
                document.getElementById('whereSuggestions')?.classList.add('d-none');
            }

            async function loadSuggestions(field, inputEl, boxEl) {
                const q = inputEl.value.trim();

                if (suggestAbort) suggestAbort.abort();
                suggestAbort = new AbortController();

                try {
                    const params = new URLSearchParams({ suggest: '1', field, q });
                    const res = await fetch(`${baseUrl}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' },
                        signal: suggestAbort.signal
                    });
                    const data = await res.json();

                    if (!data.available || (data.items.length === 0 && !data.total)) {
                        boxEl.innerHTML = `
                            <div class="list-group-item text-danger small fw-semibold py-2">
                                <i class="bi bi-x-circle me-1"></i>Not available
                            </div>
                        `;
                        boxEl.classList.remove('d-none');
                        return;
                    }

                    let html = '';
                    if (field === 'what' && q !== '' && typeof data.total === 'number') {
                        html += `
                            <button type="button" class="list-group-item list-group-item-action bg-light d-flex justify-content-between align-items-center small py-2" data-value="${escapeHtml(q)}">
                                <span><i class="bi bi-search me-2 text-brand"></i>Search "<strong>${escapeHtml(q)}</strong>"</span>
                                <span class="badge bg-success-subtle text-success-emphasis">${data.total} available</span>
                            </button>
                        `;
                    }

                    data.items.forEach(item => {
                        html += `
                            <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center small py-2" data-value="${escapeHtml(item.value)}">
                                <span>
                                    <span class="text-dark fw-medium">${escapeHtml(item.label)}</span>
                                    <span class="text-muted ms-1">(${escapeHtml(item.type)})</span>
                                </span>
                                <span class="badge bg-primary-subtle text-primary-emphasis">${item.count} available</span>
                            </button>
                        `;
                    });

                    boxEl.innerHTML = html;
                    boxEl.classList.remove('d-none');

                    boxEl.querySelectorAll('button[data-value]').forEach(btn => {
                        btn.addEventListener('click', () => {
                            inputEl.value = btn.dataset.value;
                            hideAllSuggestions();
                            if (isFeedActive && typeof window.triggerLiveSearch === 'function') {
                                window.triggerLiveSearch();
                            } else {
                                document.getElementById('jobSearchForm').submit();
                            }
                        });
                    });
                } catch (err) {
                    if (err.name !== 'AbortError') {
                        console.error('Suggestion fetch failed:', err);
                    }
                }
            }

            function bindField(inputId, boxId, field) {
                const inputEl = document.getElementById(inputId);
                const boxEl = document.getElementById(boxId);
                if (!inputEl || !boxEl) return;

                inputEl.addEventListener('input', () => {
                    clearTimeout(suggestTimer);
                    suggestTimer = setTimeout(() => loadSuggestions(field, inputEl, boxEl), 120);
                });

                inputEl.addEventListener('focus', () => {
                    loadSuggestions(field, inputEl, boxEl);
                });
            }

            bindField('searchWhat', 'whatSuggestions', 'what');
            bindField('searchWhere', 'whereSuggestions', 'where');

            document.addEventListener('click', (e) => {
                if (!e.target.closest('#jobSearchForm')) {
                    hideAllSuggestions();
                }
            });
        })();
    </script>

    @if(!$showGuestLanding)
        <script>
            const jobsMap = @json($jobsPayload);
            const isGuest = {{ auth()->check() ? 'false' : 'true' }};
            const isUserRole = {{ auth()->check() && auth()->user()->isUser() ? 'true' : 'false' }};

            let hasMore = {{ $jobs->hasMorePages() ? 'true' : 'false' }};
            let nextPage = {{ $jobs->currentPage() + 1 }};
            let isLoading = false;
            let searchAbort = null;
            let liveSearchTimer = null;

            function buildJobCardHtml(job, isSelected) {
                const salaryBadge = job.salary_badge
                    ? `<span class="pill-badge-green"><i class="bi bi-check-lg me-1"></i>${escapeHtml(job.salary_badge)}</span>`
                    : '';
                const newBadge = job.is_new
                    ? `<span class="badge bg-danger-subtle text-danger-emphasis">New</span>`
                    : '';
                const appliedBadge = job.applied
                    ? `<span class="badge bg-success-subtle text-success-emphasis">Applied</span>`
                    : '';

                return `
                    <div class="card job-card bg-white p-3 ${isSelected ? 'active-job-card' : ''}" data-job-id="${job.id}" onclick="selectJobCard(${job.id})">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="d-flex flex-wrap gap-1">
                                <span class="pill-badge-blue">Easily apply</span>
                                ${newBadge}
                                ${appliedBadge}
                            </div>
                            <i class="bi bi-bookmark text-muted"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">${escapeHtml(job.title)}</h6>
                        <div class="small text-dark">${escapeHtml(job.company)}</div>
                        <div class="small text-muted mb-2">${escapeHtml(job.location)}</div>
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            ${salaryBadge}
                            <span class="pill-badge-green"><i class="bi bi-check-lg me-1"></i>${escapeHtml(job.job_type)}</span>
                        </div>
                        <p class="small text-muted mb-2">${escapeHtml(job.short_description)}</p>
                        <div class="d-flex justify-content-between align-items-center small text-muted">
                            <span>Posted ${escapeHtml(job.posted)}</span>
                            <a href="${escapeHtml(job.url)}" class="text-brand text-decoration-none fw-semibold" onclick="event.stopPropagation();">
                                Full page <i class="bi bi-box-arrow-up-right small"></i>
                            </a>
                        </div>
                    </div>
                `;
            }

            function selectJobCard(jobId) {
                const job = jobsMap[jobId];
                if (!job) return;

                document.querySelectorAll('.job-card').forEach(card => card.classList.remove('active-job-card'));
                const selectedCard = document.querySelector(`.job-card[data-job-id="${jobId}"]`);
                if (selectedCard) {
                    selectedCard.classList.add('active-job-card');
                }

                const detailPane = document.getElementById('jobDetailPane');
                if (detailPane) {
                    detailPane.scrollTop = 0;
                }

                document.getElementById('detailTitle').textContent = job.title;
                document.getElementById('detailCompany').textContent = job.company;
                document.getElementById('detailLocation').textContent = job.location;
                document.getElementById('detailType').textContent = job.job_type;
                document.getElementById('detailSalary').textContent = job.salary;
                document.getElementById('detailTypeText').textContent = job.job_type;
                document.getElementById('detailLocationText').textContent = job.location;
                document.getElementById('detailPosted').textContent = job.posted;
                document.getElementById('detailDescription').textContent = job.description;
                document.getElementById('detailOpenLink').href = job.url;

                const applyBtn = document.getElementById('detailApplyBtn');
                if (isGuest) {
                    applyBtn.href = job.apply_url;
                    applyBtn.className = 'btn btn-primary fw-semibold px-4';
                    applyBtn.textContent = 'Sign in to apply';
                } else if (isUserRole) {
                    applyBtn.href = job.url;
                    if (job.applied) {
                        applyBtn.className = 'btn btn-success fw-semibold px-4';
                        applyBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Already Applied';
                    } else {
                        applyBtn.className = 'btn btn-primary fw-semibold px-4';
                        applyBtn.textContent = 'Apply now';
                    }
                } else {
                    applyBtn.href = job.url;
                    applyBtn.className = 'btn btn-outline-primary fw-semibold px-4';
                    applyBtn.textContent = 'View Job Page';
                }
            }

            function buildQueryParams(pageNum, includeAjax = true) {
                const params = new URLSearchParams();
                params.set('browse', '1');
                const what = document.getElementById('searchWhat').value.trim();
                const where = document.getElementById('searchWhere').value.trim();
                const jobType = document.getElementById('searchJobType').value;

                if (what) params.set('what', what);
                if (where) params.set('where', where);
                if (jobType) params.set('job_type', jobType);
                if (pageNum > 1) params.set('page', String(pageNum));
                if (includeAjax) params.set('ajax', '1');
                return params;
            }

            function updateSentinel() {
                const sentinel = document.getElementById('loadMoreSentinel');
                if (!sentinel) return;
                sentinel.innerHTML = hasMore
                    ? `<div class="d-inline-flex align-items-center gap-2"><span class="spinner-border spinner-border-sm text-brand" role="status"></span><span>Loading more jobs...</span></div>`
                    : `<span>All matching jobs loaded</span>`;
            }

            async function fetchJobs(resetList = false) {
                if (!resetList && (isLoading || !hasMore)) return;

                if (resetList && searchAbort) {
                    searchAbort.abort();
                }

                isLoading = true;
                if (resetList) {
                    searchAbort = new AbortController();
                }

                const pageToLoad = resetList ? 1 : nextPage;
                const params = buildQueryParams(pageToLoad, true);

                try {
                    const response = await fetch(`${baseUrl}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' },
                        signal: resetList ? searchAbort.signal : undefined
                    });
                    const data = await response.json();

                    const container = document.getElementById('jobCardsContainer');
                    const splitLayout = document.getElementById('jobsSplitLayout');
                    const emptyState = document.getElementById('emptyJobsState');
                    const countText = document.getElementById('jobsCountText');

                    if (resetList) {
                        container.innerHTML = '';
                        const cleanParams = buildQueryParams(1, false);
                        window.history.replaceState({}, '', `${baseUrl}?${cleanParams.toString()}`);

                        if (data.total === 0) {
                            countText.innerHTML = `<span class="text-danger fw-semibold">Not available (0 jobs found)</span>`;
                            splitLayout.classList.add('d-none');
                            emptyState.classList.remove('d-none');
                        } else {
                            countText.textContent = `${data.total} ${data.total === 1 ? 'job' : 'jobs'} available`;
                            emptyState.classList.add('d-none');
                            splitLayout.classList.remove('d-none');
                        }
                    }

                    data.jobs.forEach((job, idx) => {
                        jobsMap[job.id] = job;
                        const isFirst = resetList && idx === 0;
                        container.insertAdjacentHTML('beforeend', buildJobCardHtml(job, isFirst));
                    });

                    if (resetList && data.jobs.length > 0) {
                        selectJobCard(data.jobs[0].id);
                    }

                    hasMore = data.has_more;
                    nextPage = data.next_page;
                    updateSentinel();
                } catch (err) {
                    if (err.name !== 'AbortError') {
                        console.error('Error loading jobs:', err);
                    }
                } finally {
                    isLoading = false;
                }
            }

            window.triggerLiveSearch = function () {
                const selectedType = document.getElementById('searchJobType').value || '';
                document.querySelectorAll('.job-type-chip').forEach(b => {
                    const isMatch = (b.dataset.type || '') === selectedType;
                    b.classList.toggle('btn-primary', isMatch);
                    b.classList.toggle('btn-outline-secondary', !isMatch);
                    b.classList.toggle('bg-white', !isMatch);
                });
                fetchJobs(true);
            };

            // Instant debounced live search as user types or changes type
            ['searchWhat', 'searchWhere'].forEach(id => {
                document.getElementById(id)?.addEventListener('input', () => {
                    clearTimeout(liveSearchTimer);
                    liveSearchTimer = setTimeout(() => window.triggerLiveSearch(), 200);
                });
            });

            document.getElementById('searchJobType')?.addEventListener('change', () => {
                window.triggerLiveSearch();
            });

            // Live AJAX Search on form submit
            document.getElementById('jobSearchForm').addEventListener('submit', function (e) {
                e.preventDefault();
                document.getElementById('whatSuggestions')?.classList.add('d-none');
                document.getElementById('whereSuggestions')?.classList.add('d-none');
                window.triggerLiveSearch();
            });

            // 1-click Job Type chips without leaving the page
            document.querySelectorAll('.job-type-chip').forEach(btn => {
                btn.addEventListener('click', function () {
                    document.getElementById('searchJobType').value = this.dataset.type || '';
                    window.triggerLiveSearch();
                });
            });

            // Infinite Scroll observer on the bottom sentinel
            const sentinelEl = document.getElementById('loadMoreSentinel');
            if (sentinelEl && 'IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    if (entries[0].isIntersecting && hasMore && !isLoading) {
                        fetchJobs(false);
                    }
                }, { rootMargin: '250px' });

                observer.observe(sentinelEl);
            }
        </script>
    @endif
@endpush
