@extends('layouts.app')

@section('title', 'Sign In - JobsGet')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card border shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-1">Sign in to JobsGet</h4>
                    <p class="text-muted small mb-4">Access your User, HR, or Admin account.</p>

                    <form action="{{ route('login') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email Address</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="you@example.com"
                                autofocus
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Enter your password"
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-4">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember" @checked(old('remember'))>
                            <label class="form-check-label small" for="remember">Keep me signed in</label>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary fw-semibold">Sign In</button>
                        </div>

                        <p class="text-center text-muted small mb-0">
                            Don't have an account?
                            <a href="{{ route('register') }}" class="text-decoration-none text-brand fw-semibold">Register</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
