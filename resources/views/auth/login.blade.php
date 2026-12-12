@extends('layouts.app')

@section('title', 'Login')
@section('meta_robots', 'noindex, nofollow')

@section('content')

    <div class="login-page">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-4 col-md-6">

                    <div class="login-card">

                        {{-- Heading --}}
                        <div class="text-center mb-4">

                            <h3 class="login-title">
                                Sign In
                            </h3>

                            <p class="login-subtitle">
                                Access your account to continue
                            </p>

                        </div>



                        {{-- Status / Error --}}
                        @if (session('status'))
                            <div class="alert alert-success border-0 rounded-4 py-2 font-14">
                                <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 rounded-4 py-2">
                                {{ $errors->first() }}
                            </div>
                        @endif



                        {{-- Form --}}
                        <form method="POST" action="{{ route('login') }}">

                            @csrf


                            {{-- Email or Phone --}}
                            <div class="mb-3">

                                <label class="login-label">
                                    Email or Phone Number
                                </label>

                                <div class="login-input-wrap">

                                    <i class="bi bi-person"></i>

                                    <input type="text" name="login" value="{{ old('login', old('email')) }}" required autofocus
                                        placeholder="Enter email or phone number" class="form-control login-input">

                                </div>

                            </div>



                            {{-- Password --}}
                            <div class="mb-3">

                                <label class="login-label">
                                    Password
                                </label>

                                <div class="login-input-wrap">

                                    <i class="bi bi-lock"></i>

                                    <input type="password" name="password" required placeholder="Enter password"
                                        class="form-control login-input">

                                </div>

                            </div>



                            {{-- Remember --}}
                            <div class="d-flex justify-content-between align-items-center mb-4">

                                <div class="form-check">

                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">

                                    <label class="form-check-label" for="remember">

                                        Remember me

                                    </label>

                                </div>

                                <a href="{{ route('password.request') }}" class="login-link" style="font-size: 0.85rem;">
                                    Forgot Password?
                                </a>

                            </div>



                            {{-- Button --}}
                            <button type="submit" class="login-btn">

                                Sign In

                                <i class="bi bi-arrow-right ms-2"></i>

                            </button>

                        </form>



                        {{-- Bottom --}}
                        <div class="text-center mt-4">

                            {{-- <a href="{{ route('login.otp') }}" class="login-link">

                                Login with OTP

                            </a> --}}

                            <div class="mt-2 login-bottom-text">

                                Don’t have an account?

                                <a href="{{ route('register') }}" class="login-link">

                                    Create Account

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
