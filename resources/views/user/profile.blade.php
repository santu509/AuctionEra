@extends('layouts.app')

@section('content')
<style>
    .profile-header {
        background: linear-gradient(135deg, #118a66 0%, #20c997 100%);
        padding: 70px 0 50px;
        border-radius: 0 0 40px 40px;
        margin-bottom: 50px;
        position: relative;
    }

    .back-btn {
        position: absolute;
        top: 20px;
        left: 20px;
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.5);
        backdrop-filter: blur(5px);
        border-radius: 30px;
        padding: 8px 20px;
        font-weight: 500;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .back-btn:hover {
        background: #fff;
        color: #118a66;
    }

    .profile-avatar-wrapper {
        position: relative;
        width: 160px;
        height: 160px;
        margin: -100px auto 20px;
    }

    .profile-avatar {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border: 6px solid #fff;
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
    }

    .avatar-upload-btn {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: #20c997;
        color: white;
        border-radius: 50%;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: 3px solid #fff;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .avatar-upload-btn:hover {
        background: #118a66;
        transform: scale(1.1);
    }

    .form-control {
        border-radius: 10px;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        background-color: #fcfcfc;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: #20c997;
        box-shadow: 0 0 0 0.25rem rgba(32, 201, 151, 0.15);
        background-color: #fff;
    }

    .section-title {
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px dashed #eee;
    }

    .icon-teal {
        color: #20c997;
    }

    .cursor-pointer {
        cursor: pointer;
    }
</style>

<!-- Header Section -->
<div class="profile-header text-center">
    <!-- Back to Home Button -->
    <a href="{{ route('UserHome') }}" class="back-btn shadow-sm">
        <i class="fa-solid fa-arrow-left me-2"></i> Back to Home
    </a>

    <h2 class="text-white fw-bold display-6">My Profile</h2>
    <p class="text-white-50 fs-6">Manage your personal details, security, and shipping address</p>
</div>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            {{-- Success & Error Messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-4" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-4" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow border-0 rounded-4" style="background: rgba(255, 255, 255, 0.95);">
                <div class="card-body p-4 p-md-5">

                    <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Profile Image Section -->
                        <div class="profile-avatar-wrapper text-center">
                            <img id="avatarPreview"
                                src="{{ $user->profile_image ? asset('uploads/profiles/' . $user->profile_image) : asset('asset/image/default-avatar.png') }}"
                                alt="Profile Image"
                                class="rounded-circle profile-avatar bg-light">

                            <label for="profile_image" class="avatar-upload-btn" title="Upload New Picture">
                                <i class="fa-solid fa-camera"></i>
                            </label>
                            <input type="file" name="profile_image" id="profile_image" class="d-none" accept="image/*" onchange="previewImage(event)">
                        </div>
                        @error('profile_image')
                        <div class="text-danger text-center small mt-2 fw-bold">{{ $message }}</div>
                        @enderror

                        <div class="text-center mb-5">
                            <h3 class="fw-bold text-dark mb-1">{{ $user->name }}</h3>
                            <span class="badge rounded-pill text-bg-light border px-3 py-2 text-secondary shadow-sm">
                                <i class="fa-solid fa-user-shield icon-teal me-1"></i> {{ ucfirst($user->role) }} Account
                            </span>
                        </div>

                        <!-- Personal Details -->
                        <h5 class="section-title"><i class="fa-regular fa-id-card me-2 icon-teal"></i> Personal Information</h5>
                        <div class="row g-4 mb-5">
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control fw-medium shadow-sm @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Email Address <small>(Read-only)</small></label>
                                <input type="email" class="form-control bg-light text-secondary shadow-sm" value="{{ $user->email }}" readonly>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label text-muted small fw-bold">Phone Number</label>
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-phone icon-teal"></i></span>
                                    <input type="text" name="phone" class="form-control border-start-0 ps-0 fw-medium @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" placeholder="+91 xxxxx xxxxx">
                                </div>
                                @error('phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <!-- Security / Password Change -->
                        <h5 class="section-title"><i class="fa-solid fa-lock me-2 icon-teal"></i> Security <small class="text-muted fw-normal">(Leave blank if you don't want to change)</small></h5>
                        <div class="row g-4 mb-5 bg-light p-3 rounded-4 border">
                           
                            <div class="col-md-4">
                                <label class="form-label text-muted small fw-bold">New Password</label>
                                <div class="input-group shadow-sm">
                                    <input type="password" name="password" id="password" class="form-control border-end-0" placeholder="Enter new password" autocomplete="new-password">
                                    <span class="input-group-text bg-white cursor-pointer" onclick="togglePassword('password', this)">
                                        <i class="fa-solid fa-eye-slash text-muted"></i>
                                    </span>
                                </div>
                                @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted small fw-bold">Confirm New Password</label>
                                <div class="input-group shadow-sm">
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control border-end-0" placeholder="Confirm new password" autocomplete="new-password">
                                    <span class="input-group-text bg-white cursor-pointer" onclick="togglePassword('password_confirmation', this)">
                                        <i class="fa-solid fa-eye-slash text-muted"></i>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Shipping Address -->
                        <h5 class="section-title"><i class="fa-solid fa-truck-fast me-2 icon-teal"></i> Shipping Address</h5>
                        <div class="row g-4">
                            <div class="col-12">
                                <label class="form-label text-muted small fw-bold">Street Address</label>
                                <textarea name="address" class="form-control shadow-sm fw-medium @error('address') is-invalid @enderror" rows="2" placeholder="House/Flat No, Street, Landmark">{{ old('address', optional($user->address)->address) }}</textarea>
                                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">State / Province</label>
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-map-location-dot icon-teal"></i></span>
                                    <input type="text" name="state" class="form-control border-start-0 ps-0 fw-medium @error('state') is-invalid @enderror" value="{{ old('state', optional($user->address)->state) }}" placeholder="e.g. West Bengal">
                                </div>
                                @error('state') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Zip / Postal Code</label>
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-envelopes-bulk icon-teal"></i></span>
                                    <input type="text" name="zip_code" class="form-control border-start-0 ps-0 fw-medium @error('zip_code') is-invalid @enderror" value="{{ old('zip_code', optional($user->address)->zip_code) }}" placeholder="e.g. 700001">
                                </div>
                                @error('zip_code') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-end mt-5 pt-4 border-top">
                            <button type="submit" class="btn btn-lg px-5 rounded-pill fw-bold text-white shadow" style="background-color: #20c997; border: none; transition: transform 0.2s;">
                                Save All Changes <i class="fa-solid fa-paper-plane ms-2"></i>
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script>
    // Image Preview Script
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function() {
            var output = document.getElementById('avatarPreview');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    // Password Show/Hide Toggle Script
    function togglePassword(inputId, iconElement) {
        const input = document.getElementById(inputId);
        const icon = iconElement.querySelector('i');
        
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye', 'icon-teal');
        } else {
            input.type = "password";
            icon.classList.remove('fa-eye', 'icon-teal');
            icon.classList.add('fa-eye-slash');
        }
    }
</script>
@endsection