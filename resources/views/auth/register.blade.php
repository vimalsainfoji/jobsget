@extends('layouts.app')

@section('title', 'Register - JobsGet')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card border shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-1">Create your account</h4>
                    <p class="text-muted small mb-4">Join JobsGet as a Job Seeker (User) or an HR / Employer.</p>

                    <form action="{{ route('register') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Full Name</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                placeholder="Enter your full name"
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email Address</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="you@example.com"
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label fw-semibold">Account Role</label>
                            <select
                                id="role"
                                name="role"
                                class="form-select @error('role') is-invalid @enderror"
                            >
                                <option value="user" @selected(old('role', request('role', 'user')) === 'user')>Job Seeker (User)</option>
                                <option value="hr" @selected(old('role', request('role', 'user')) === 'hr')>HR / Recruiter (Post Jobs)</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 d-none" id="companyNameGroup">
                            <label for="company_name" class="form-label fw-semibold">Company Name</label>
                            <input
                                type="text"
                                id="company_name"
                                name="company_name"
                                class="form-control @error('company_name') is-invalid @enderror"
                                value="{{ old('company_name') }}"
                                placeholder="e.g. TechNova Pvt Ltd"
                            >
                            @error('company_name')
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
                                placeholder="Minimum 6 characters"
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Re-enter your password"
                            >
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary fw-semibold">Create Account</button>
                        </div>

                        <p class="text-center text-muted small mb-0">
                            Already have an account?
                            <a href="{{ route('login') }}" class="text-decoration-none text-brand fw-semibold">Sign in</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const roleSelect = document.getElementById('role');
            const companyGroup = document.getElementById('companyNameGroup');

            function toggleCompanyField() {
                if (roleSelect.value === 'hr') {
                    companyGroup.classList.remove('d-none');
                } else {
                    companyGroup.classList.add('d-none');
                }
            }

            roleSelect.addEventListener('change', toggleCompanyField);
            toggleCompanyField();
        })();
    </script>
@endpush
