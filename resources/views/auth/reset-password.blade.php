@extends('layouts.app')

@section('title', 'Reset Password')
@section('meta_robots', 'noindex, nofollow')

@section('content')
    <div class="login-page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="login-card">

                        <div class="text-center mb-4">
                            <h3 class="login-title">Reset Password</h3>
                            <p class="login-subtitle">
                                Create a strong new password for your account.
                            </p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 rounded-4 py-2 font-14">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">

                            <div class="mb-3">
                                <label class="login-label">Email Address</label>
                                <div class="login-input-wrap">
                                    <i class="bi bi-envelope"></i>
                                    <input type="email" name="email" value="{{ old('email', $email) }}" required
                                        placeholder="Enter your email" class="form-control login-input">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="login-label">New Password</label>
                                <div class="login-input-wrap">
                                    <i class="bi bi-lock"></i>
                                    <input type="password" name="password" required autofocus minlength="8"
                                        placeholder="Minimum 8 characters" class="form-control login-input">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="login-label">Confirm New Password</label>
                                <div class="login-input-wrap">
                                    <i class="bi bi-lock-fill"></i>
                                    <input type="password" name="password_confirmation" required minlength="8"
                                        placeholder="Re-enter new password" class="form-control login-input">
                                </div>
                            </div>

                            <button type="submit" class="login-btn">
                                Reset Password
                                <i class="bi bi-check2-circle ms-2"></i>
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
