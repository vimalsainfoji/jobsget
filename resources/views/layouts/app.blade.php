<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JobsGet - Your Next Job Starts Here')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: @yield('body_bg', '#f3f2f1');
            color: #2d2d2d;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
        }

        .navbar-brand {
            color: #2557a7 !important;
            font-weight: 800;
            font-size: 1.6rem;
            letter-spacing: -0.7px;
        }

        .nav-link-active {
            color: #2557a7 !important;
            font-weight: 600;
            border-bottom: 2px solid #2557a7;
        }

        .btn-primary {
            background-color: #2557a7;
            border-color: #2557a7;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: #1d4485;
            border-color: #1d4485;
        }

        .btn-outline-primary {
            color: #2557a7;
            border-color: #2557a7;
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus {
            background-color: #2557a7;
            border-color: #2557a7;
        }

        .text-brand {
            color: #2557a7;
        }

        .indeed-search-bar {
            background: #ffffff;
            border: 1px solid #949494;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .indeed-search-bar .form-control,
        .indeed-search-bar .form-select {
            border: none;
            box-shadow: none;
        }

        .indeed-logged-bg {
            background: radial-gradient(circle at 12% 0%, #e8f0fe 0%, #f3f7ff 28%, #ffffff 60%);
        }

        .job-card {
            border: 1px solid #d4d2d0;
            border-radius: 10px;
            cursor: pointer;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .job-card:hover {
            border-color: #2557a7;
            box-shadow: 0 2px 10px rgba(37, 87, 167, 0.1);
        }

        .job-card.active-job-card {
            border: 2px solid #2557a7;
            box-shadow: 0 3px 12px rgba(37, 87, 167, 0.14);
        }

        .job-detail-sticky {
            position: sticky;
            top: 84px;
            max-height: calc(100vh - 104px);
            overflow-y: auto;
            border: 1px solid #d4d2d0;
            border-radius: 10px;
        }

        .pill-badge-green {
            background-color: #e6f4ea;
            color: #137333;
            font-weight: 600;
            font-size: 0.78rem;
            padding: 4px 10px;
            border-radius: 6px;
        }

        .pill-badge-blue {
            background-color: #e8f0fe;
            color: #2557a7;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 3px 8px;
            border-radius: 4px;
        }

        .page-link {
            color: #2557a7;
        }

        .page-item.active .page-link {
            background-color: #2557a7;
            border-color: #2557a7;
        }
    </style>
</head>
<body class="@yield('body_class')">
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-1 me-4" href="{{ route('home') }}">
                <span>jobsget</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') && !request()->boolean('browse') ? 'nav-link-active' : '' }}" href="{{ route('home') }}">
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->boolean('browse') ? 'nav-link-active' : '' }}" href="{{ route('home', ['browse' => 1]) }}">
                            Browse Jobs
                        </a>
                    </li>

                    @auth
                        @if(auth()->user()->isUser())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('applications.my') ? 'nav-link-active' : '' }}" href="{{ route('applications.my') }}">
                                    My Applications
                                </a>
                            </li>
                        @elseif(auth()->user()->isHr())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('hr.dashboard') ? 'nav-link-active' : '' }}" href="{{ route('hr.dashboard') }}">
                                    HR Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('hr.subscription.*') ? 'nav-link-active' : '' }}" href="{{ route('hr.subscription.plans') }}">
                                    Subscription Plans
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('hr.jobs.create') ? 'nav-link-active' : '' }}" href="{{ route('hr.jobs.create') }}">
                                    Post a Job
                                </a>
                            </li>
                        @elseif(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'nav-link-active' : '' }}" href="{{ route('admin.dashboard') }}">
                                    Admin Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.users') ? 'nav-link-active' : '' }}" href="{{ route('admin.users') }}">
                                    Users
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.jobs') ? 'nav-link-active' : '' }}" href="{{ route('admin.jobs') }}">
                                    All Jobs
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.plans') ? 'nav-link-active' : '' }}" href="{{ route('admin.plans') }}">
                                    Plans
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.subscriptions') ? 'nav-link-active' : '' }}" href="{{ route('admin.subscriptions') }}">
                                    Payments
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <div class="d-flex align-items-center gap-3">
                    @guest
                        <a href="{{ route('login') }}" class="text-decoration-none fw-semibold text-brand">
                            Sign in
                        </a>
                        <span class="text-muted d-none d-lg-inline">|</span>
                        <a href="{{ route('hire') }}" class="text-decoration-none text-dark small fw-semibold">
                            Employers / Post Job
                        </a>
                    @else
                        <div class="d-flex align-items-center gap-2">
                            @if(auth()->user()->isUser())
                                <a href="{{ route('applications.my') }}" class="btn btn-light btn-sm border-0" title="My Applications">
                                    <i class="bi bi-bookmark-fill text-dark"></i>
                                </a>
                            @endif
                            <span class="small text-muted">
                                <i class="bi bi-person-fill text-dark me-1"></i>
                                <strong>{{ auth()->user()->name }}</strong>
                                <span class="badge bg-light text-dark border ms-1">{{ strtoupper(auth()->user()->role) }}</span>
                            </span>
                            <span class="text-muted d-none d-sm-inline">|</span>
                            @if(auth()->user()->isHr())
                                <a href="{{ route('hr.jobs.create') }}" class="text-decoration-none text-dark small fw-semibold d-none d-md-inline">
                                    Post Job
                                </a>
                            @endif
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary btn-sm">
                                    Logout
                                </button>
                            </form>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main class="@yield('main_padding', 'py-4')">
        @yield('hero')
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="bg-white border-top py-3 mt-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-muted small">
            <div class="d-flex flex-wrap gap-3">
                <a href="{{ route('home', ['browse' => 1]) }}" class="text-decoration-none text-muted">Browse jobs</a>
                <a href="{{ route('hire') }}" class="text-decoration-none text-muted">Employers / Post a job</a>
                <a href="{{ route('login') }}" class="text-decoration-none text-muted">Sign in</a>
            </div>
            <span>&copy; {{ date('Y') }} JobsGet &middot; Simple Job Portal</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
