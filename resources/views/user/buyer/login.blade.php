@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('asset/css/buyer/login.css') }}">

<div class="auction-login-wrapper py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card shadow-sm border-0 rounded-4 auction-card">
                    <div class="card-body p-4 p-md-5">

                        {{-- Header / Brand with AuctionEra Logo --}}
                        <div class="text-center mb-4">
                            <a href="{{ url('/home') }}" class="d-inline-block mb-3">
                                <img src="{{ asset('asset/image/logo.png') }}"
                                    alt="AuctionEra Logo"
                                    class="img-fluid auction-brand-logo">
                            </a>
                            <h3 class="fw-bold text-auction-dark mb-1">Welcome to AuctionEra</h3>
                            <p class="text-muted small">Select your portal and sign in to continue</p>
                        </div>

                        {{-- Role Selector Tabs (User vs Admin) --}}
                        <div class="auction-role-switcher p-1 rounded-3 mb-4 d-flex">
                            <button type="button" class="btn role-btn flex-fill active" id="btnUser" onclick="setRole('user')">
                                <i class="bi bi-person-fill me-1"></i> User
                            </button>
                            <button type="button" class="btn role-btn flex-fill" id="btnAdmin" onclick="setRole('admin')">
                                <i class="bi bi-shield-lock-fill me-1"></i> Admin
                            </button>
                        </div>

                        {{-- Session Status Alert --}}
                        @if (session('status'))
                        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        {{-- Error Alert --}}
                        @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        <form method="POST" action="{{ route('loginuser') }}" id="loginForm">
                            @csrf

                            {{-- Role Tracker --}}
                            <input type="hidden" name="role_type" id="role_type" value="user">

                            {{-- Email Address --}}
                            <div class="mb-3">
                                <label for="email" class="form-label text-secondary fw-semibold small">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted">
                                        <i class="fa-solid fa-envelope"></i>
                                    </span>
                                    <input
                                        id="email"
                                        type="email"
                                        class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror"
                                        name="email"
                                        value="{{ old('email') }}"
                                        required
                                        autocomplete="email"
                                        autofocus
                                        placeholder="name@example.com">
                                    @error('email')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Password --}}
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="password" class="form-label text-secondary fw-semibold small mb-0">Password</label>
                                    @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-decoration-none small text-auction-teal fw-semibold">
                                        Forgot Password?
                                    </a>
                                    @endif
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted">
                                        <i class="fa-solid fa-lock"></i>
                                    </span>
                                    <input
                                        id="password"
                                        type="password"
                                        class="form-control border-start-0 ps-0 @error('password') is-invalid @enderror"
                                        name="password"
                                        required
                                        autocomplete="current-password"
                                        placeholder="••••••••">
                                    @error('password')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Remember Me --}}
                            <div class="mb-4 form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-muted small" for="remember">
                                    Keep me signed in
                                </label>
                            </div>

                            {{-- Dynamic Submit Button --}}
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-auction-teal btn-lg shadow-sm fw-semibold" id="submitBtn">
                                    Sign In as User
                                </button>
                            </div>

                            {{-- Register Link --}}
                            @if (Route::has('register'))
                            <div class="text-center mt-4 pt-2 border-top" id="registerSection">
                                <p class="text-muted small mb-0">
                                    Don't have an AuctionEra account?
                                    <a href="{{ route('register') }}" class="fw-semibold text-decoration-none text-auction-teal">
                                        Register here
                                    </a>
                                </p>
                            </div>
                            @endif

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="{{ asset('asset/js/buyer/login.js') }}"></script>
@endsection