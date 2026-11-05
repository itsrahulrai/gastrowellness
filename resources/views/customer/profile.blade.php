@extends('layouts.app')

@section('title', 'Profile Settings - ' . setting('site_name', 'GastroWellness'))

@push('styles')
<style>
.kpv-btn-outline-forest {
    color: #053D2E !important;
    border: 1.5px solid #053D2E !important;
    background-color: transparent !important;
    transition: all 0.2s ease-in-out !important;
}
.kpv-btn-outline-forest:hover,
.kpv-btn-outline-forest:focus,
.kpv-btn-outline-forest:active {
    color: #FFFFFF !important;
    background-color: #053D2E !important;
    border-color: #053D2E !important;
}
.kpv-btn-outline-forest:hover *,
.kpv-btn-outline-forest:focus *,
.kpv-btn-outline-forest:active * {
    color: #FFFFFF !important;
}
</style>
@endpush

@section('content')

{{-- Breadcrumbs Bar --}}
<div class="kpv-account-breadcrumb">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i>Home</a>
                <span class="text-muted font-11">&rsaquo;</span>
                <a href="{{ route('account.dashboard') }}">My Account</a>
                <span class="text-muted font-11">&rsaquo;</span>
                <span class="text-success fw-bold">Profile Settings</span>
            </div>
            <a href="{{ route('shop') }}" class="text-success text-decoration-none fw-bold font-12 d-none d-sm-inline-flex align-items-center gap-1">
                <i class="bi bi-bag"></i> Continue Shopping
            </a>
        </div>
    </div>
</div>

<div class="kpv-dashboard-wrapper">
    <div class="container">

        {{-- Mobile Scrollable Nav Bar (Visible on mobile only) --}}
        @include('customer.partials.mobile_nav', ['activeNav' => 'profile'])

        <div class="row g-4">
            
            {{-- Left Column: Desktop Sidebar --}}
            <div class="col-lg-3 d-none d-lg-block">
                @include('customer.partials.sidebar', ['activeNav' => 'profile'])
            </div>

            {{-- Right Column: Profile Content --}}
            <div class="col-lg-9">
                
                {{-- Session Alerts --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 mb-4 shadow-sm d-flex align-items-center gap-2" role="alert" style="background:#E8F5EE; color:#053D2E;">
                        <i class="bi bi-check-circle-fill font-18 text-success"></i>
                        <span>{{ session('success') }}</span>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 mb-4 shadow-sm" role="alert">
                        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Please fix the following errors:</div>
                        <ul class="mb-0 ps-3 font-13">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Personal Information Card --}}
                <div class="bg-white rounded-4 border p-3 p-md-4 mb-4 shadow-sm">
                    <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
                        <div>
                            <h5 class="fw-bold mb-0 text-dark font-18 d-flex align-items-center gap-2">
                                <i class="bi bi-person-circle text-success"></i> Personal Information
                            </h5>
                            <small class="text-muted font-12">Update your personal details and profile picture</small>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('account.profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Modern Avatar Section --}}
                        <div class="kpv-avatar-upload-box d-flex align-items-center justify-content-between flex-wrap gap-3 p-3 p-md-4 rounded-4 mb-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="kpv-avatar-preview-wrap">
                                    <img src="{{ $user->avatar_url }}" id="avatar-preview" alt="{{ $user->name }}" class="kpv-avatar-img">
                                    <label for="avatar-input" class="kpv-avatar-cam-badge" title="Change Photo">
                                        <i class="bi bi-camera-fill"></i>
                                    </label>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1 font-15 text-dark">{{ $user->name }}</h6>
                                    <span class="badge rounded-pill font-11 px-2 py-1" style="background: #E8F5EE; color: #053D2E;">
                                        <i class="fa-solid fa-circle-check me-1 text-success"></i> Customer Profile
                                    </span>
                                    <small class="text-muted font-11 d-block mt-1">
                                        <i class="bi bi-info-circle me-1"></i> Recommended: Square JPG or PNG up to 1MB
                                    </small>
                                </div>
                            </div>
                            <div>
                                <label for="avatar-input" class="btn btn-sm kpv-btn-outline-forest rounded-3 px-3 py-2 font-12 fw-bold d-inline-flex align-items-center gap-2" style="cursor: pointer;">
                                    <i class="bi bi-upload"></i> Upload New Photo
                                </label>
                                <input type="file" id="avatar-input" name="avatar" class="d-none" accept="image/*" onchange="previewAvatar(this)">
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label font-13 fw-semibold text-dark d-flex align-items-center gap-1">
                                    <i class="bi bi-person text-muted"></i> Full Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name" class="form-control kpv-input font-13" value="{{ old('name', $user->name) }}" placeholder="Your full name" required>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label font-13 fw-semibold text-dark d-flex align-items-center gap-1">
                                    <i class="bi bi-envelope text-muted"></i> Email Address
                                </label>
                                <div class="position-relative">
                                    <input type="email" class="form-control kpv-input font-13" value="{{ $user->email }}" disabled title="Email cannot be changed directly">
                                    <span class="position-absolute end-0 top-50 translate-middle-y me-3 text-muted font-12" title="Locked identifier">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>
                                </div>
                                <small class="text-muted font-11">Primary account identifier (cannot be changed)</small>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label font-13 fw-semibold text-dark d-flex align-items-center gap-1">
                                    <i class="bi bi-telephone text-muted"></i> Phone Number
                                </label>
                                <div class="kpv-phone-wrapper">
                                    <span class="kpv-phone-code">+91</span>
                                    <input type="tel" name="phone" class="kpv-phone-field" value="{{ old('phone', preg_replace('/^\+?91/', '', $user->phone)) }}" placeholder="10-digit mobile number" maxlength="10">
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label font-13 fw-semibold text-dark d-flex align-items-center gap-1">
                                    <i class="bi bi-calendar-event text-muted"></i> Date of Birth
                                </label>
                                <input type="date" name="dob" class="form-control kpv-input font-13" value="{{ old('dob', $user->dob?->format('Y-m-d')) }}">
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label font-13 fw-semibold text-dark d-flex align-items-center gap-1">
                                    <i class="bi bi-gender-ambiguous text-muted"></i> Gender
                                </label>
                                <select name="gender" class="form-select kpv-select font-13">
                                    <option value="">Prefer not to say</option>
                                    <option value="male" {{ (old('gender', $user->gender) === 'male') ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ (old('gender', $user->gender) === 'female') ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ (old('gender', $user->gender) === 'other') ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top text-end">
                            <button type="submit" class="btn btn-success rounded-3 px-4 py-2 font-13 fw-bold d-inline-flex align-items-center gap-2" style="background:#053D2E; border-color:#053D2E; box-shadow: 0 2px 8px rgba(5,61,46,0.2);">
                                <i class="bi bi-check-circle-fill"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Change Password Card --}}
                <div class="bg-white rounded-4 border p-3 p-md-4 shadow-sm">
                    <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
                        <div>
                            <h5 class="fw-bold mb-0 text-dark font-18 d-flex align-items-center gap-2">
                                <i class="bi bi-shield-lock text-success"></i> Security & Password
                            </h5>
                            <small class="text-muted font-12">Manage your account authentication and password</small>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('account.password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label font-13 fw-semibold text-dark d-flex align-items-center gap-1">
                                    <i class="bi bi-key text-muted"></i> Current Password <span class="text-danger">*</span>
                                </label>
                                <div class="position-relative">
                                    <input type="password" name="current_password" id="current_password" class="form-control kpv-input font-13 pe-5" placeholder="••••••••" required>
                                    <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y text-muted text-decoration-none pe-3" onclick="togglePasswordVisibility('current_password', this)" tabindex="-1">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label font-13 fw-semibold text-dark d-flex align-items-center gap-1">
                                    <i class="bi bi-shield-plus text-muted"></i> New Password <span class="text-danger">*</span>
                                </label>
                                <div class="position-relative">
                                    <input type="password" name="password" id="password" class="form-control kpv-input font-13 pe-5" placeholder="Min. 8 characters" required minlength="8">
                                    <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y text-muted text-decoration-none pe-3" onclick="togglePasswordVisibility('password', this)" tabindex="-1">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label font-13 fw-semibold text-dark d-flex align-items-center gap-1">
                                    <i class="bi bi-shield-check text-muted"></i> Confirm Password <span class="text-danger">*</span>
                                </label>
                                <div class="position-relative">
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control kpv-input font-13 pe-5" placeholder="Re-enter password" required>
                                    <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y text-muted text-decoration-none pe-3" onclick="togglePasswordVisibility('password_confirmation', this)" tabindex="-1">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top text-end">
                            <button type="submit" class="btn kpv-btn-outline-forest rounded-3 px-4 py-2 font-13 fw-bold d-inline-flex align-items-center gap-2">
                                <i class="bi bi-shield-lock-fill"></i> Update Password
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </div>

    </div>
</div>

@push('scripts')
<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('avatar-preview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}

function togglePasswordVisibility(fieldId, btn) {
    const input = document.getElementById(fieldId);
    if (!input) return;
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        if (icon) {
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        }
    } else {
        input.type = 'password';
        if (icon) {
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
}
</script>
@endpush

@endsection
