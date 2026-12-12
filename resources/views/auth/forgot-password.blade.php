@extends('layouts.app')

@section('title', 'Forgot Password')
@section('meta_robots', 'noindex, nofollow')

@section('content')
    <div class="login-page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="login-card">

                        <div class="text-center mb-4">
                            <h3 class="login-title">Forgot Password</h3>
                            <p class="login-subtitle">
                                Enter your email or phone number and we will send a password reset link to your registered email.
                            </p>
                        </div>

                        @if (session('status'))
                            <div class="alert alert-success border-0 rounded-4 py-2 font-14">
                                <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 rounded-4 py-2 font-14">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf

                            <div class="mb-4">
                                <label class="login-label">Email or Phone Number</label>
                                <div class="login-input-wrap">
                                    <i class="bi bi-envelope"></i>
                                    <input type="text" name="login" value="{{ old('login') }}" required autofocus
                                        placeholder="Enter email or phone number" class="form-control login-input">
                                </div>
                            </div>

                            <button type="submit" class="login-btn">
                                Send Reset Link
                                <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <div class="login-bottom-text">
                                Remember your password?
                                <a href="{{ route('login') }}" class="login-link">Back to Sign In</a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
