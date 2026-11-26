@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('asset/css/buyer/register.css') }}">

<div class="auction-register-wrapper">
  <div class="container py-5">
    <div class="glass-container">
      <div class="row g-0">

        <!-- Left Side: Brand & Feature Showcase Panel -->
        <div class="col-lg-5 live-preview-panel d-flex flex-column justify-content-between p-4 p-md-5">

          <!-- Top Left Logo Section -->
          <div class="brand-showcase mb-4">
            <div class="d-flex align-items-center gap-3 mb-3">

              <div class="brand-identity">
                <h4 class="fw-bold mb-0 text-white tracking-wide">AUCTION<span class="text-teal">ERA</span></h4>
                <small class="text-white-50 text-xs">Real-Time Bidding Platform</small>
              </div>
            </div>

            <h3 class="preview-heading mt-4">Bid, Win &amp; Trade with Trust.</h3>
            <p class="preview-subtext">Join India's premier multi-vendor auction ecosystem. Access verified lots and dynamic competitive auctions.</p>
          </div>

          <!-- Feature Highlights & Live Market Metrics -->
          <div class="features-showcase my-auto">
            <div class="feature-item d-flex align-items-start gap-3 mb-3">
              <div class="feature-icon-box">
                <i class="fa-solid fa-bolt text-teal"></i>
              </div>
              <div>
                <h6 class="text-white fw-bold mb-1">Instant Real-Time Bids</h6>
                <p class="text-white-50 small mb-0">Microsecond sync prevents snipe-bidding latency.</p>
              </div>
            </div>

            <div class="feature-item d-flex align-items-start gap-3 mb-3">
              <div class="feature-icon-box">
                <i class="fa-solid fa-shield-check text-teal"></i>
              </div>
              <div>
                <h6 class="text-white fw-bold mb-1">Escrow Protection</h6>
                <p class="text-white-50 small mb-0">Secured transaction handling for buyers and sellers.</p>
              </div>
            </div>

            <div class="feature-item d-flex align-items-start gap-3 mb-3">
              <div class="feature-icon-box">
                <i class="fa-solid fa-chart-line text-teal"></i>
              </div>
              <div>
                <h6 class="text-white fw-bold mb-1">Transparent Analytics</h6>
                <p class="text-white-50 small mb-0">Track bidding trends, hammer prices, and past records.</p>
              </div>
            </div>

            <!-- Stats Grid -->
            <div class="row g-2 pt-3 border-top border-light border-opacity-10 mt-3 text-center">
              <div class="col-4">
                <h5 class="fw-bold text-white mb-0">10K+</h5>
                <span class="text-xs text-white-50">Active Lots</span>
              </div>
              <div class="col-4 border-start border-end border-light border-opacity-10">
                <h5 class="fw-bold text-white mb-0">99.8%</h5>
                <span class="text-xs text-white-50">Verified</span>
              </div>
              <div class="col-4">
                <h5 class="fw-bold text-white mb-0">₹0</h5>
                <span class="text-xs text-white-50">Listing Fee</span>
              </div>
            </div>
          </div>

          <!-- Bottom SSL Notice -->
          <div class="preview-footer pt-4 border-top border-light border-opacity-10 d-flex align-items-center gap-2">
            <i class="fa-solid fa-lock text-teal"></i>
            <span class="small text-white-50">256-Bit SSL Encrypted Verification</span>
          </div>

        </div>

        <!-- Right Side: Interactive Registration Form -->
        <div class="col-lg-7 form-panel p-4 p-md-5">
          <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data" id="registrationForm" novalidate>
            @csrf

            <div class="form-intro mb-4">
              <h2 class="fw-bolder form-title">Create an Account</h2>
              <p class="text-muted small">Select your path and complete the registration details.</p>
            </div>

            <!-- Role Selector -->
            <div class="segmented-role-control mb-4">

              <input type="radio"
                name="is_seller"
                id="role_buyer"
                value="0"
                class="role-pill-input"
                {{ old('is_seller', '0') == '0' ? 'checked' : '' }}
                required>

              <label for="role_buyer" class="role-pill-label">
                <i class="fa-solid fa-gavel me-2"></i>
                Buyer
              </label>


              <input type="radio"
                name="is_seller"
                id="role_buyer_seller"
                value="1"
                class="role-pill-input"
                {{ old('is_seller') == '1' ? 'checked' : '' }}>

              <label for="role_buyer_seller" class="role-pill-label">
                <i class="fa-solid fa-store me-2"></i>
                Buyer + Seller
              </label>

            </div>

            <!-- Profile Image Upload Area -->
            <div class="d-flex align-items-center gap-3 p-3 upload-card-wrapper mb-4" id="dropZone">
              <input type="file" id="profile_image" name="profile_image" class="d-none" accept="image/png, image/jpeg, image/webp">
              <div class="avatar-ring-drop">
                <img id="imagePreview" src="https://ui-avatars.com/api/?name=Add&background=e2e8f0&color=64748b" alt="Avatar Preview">
                <div class="drop-overlay">
                  <i class="fa-solid fa-camera"></i>
                </div>
              </div>
              <div class="flex-grow-1">
                <span class="fw-semibold d-block text-dark small mb-1">Profile Photo</span>
                <span class="text-muted text-xs d-block">Drag &amp; drop photo here or <span class="text-teal cursor-pointer fw-bold" id="triggerFile">Browse</span></span>
              </div>
              <button type="button" class="btn btn-sm btn-light border-0 d-none text-danger" id="removePhotoBtn">
                <i class="fa-solid fa-trash-can"></i>
              </button>
            </div>
            @error('profile_image') <small class="text-danger d-block mb-3">{{ $message }}</small> @enderror

            <!-- Name Input -->
            <div class="floating-group mb-3">
              <input type="text" class="custom-floating-input @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder=" " required autocomplete="off">
              <label for="name" class="floating-label">Full Name *</label>
              <i class="fa-solid fa-user floating-icon"></i>
              <div class="invalid-feedback">Full name is required.</div>
              @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Email & Phone -->
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <div class="floating-group">
                  <input type="email" class="custom-floating-input @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder=" " required>
                  <label for="email" class="floating-label">Email Address *</label>
                  <i class="fa-solid fa-envelope floating-icon"></i>
                  <div class="invalid-feedback">Valid email required.</div>
                  @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="floating-group">
                  <input type="tel" class="custom-floating-input @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder=" ">
                  <label for="phone" class="floating-label">Phone Number</label>
                  <i class="fa-solid fa-phone floating-icon"></i>
                  @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
              </div>
            </div>

            <!-- Password Fields -->
            <div class="row g-3 mb-2">
              <div class="col-md-6">
                <div class="floating-group">
                  <input type="password" class="custom-floating-input @error('password') is-invalid @enderror" id="password" name="password" minlength="8" placeholder=" " required>
                  <label for="password" class="floating-label">Password *</label>
                  <i class="fa-solid fa-lock floating-icon"></i>
                  <button class="btn-toggle-eye" type="button" id="togglePasswordBtn">
                    <i class="fa-regular fa-eye" id="togglePassIcon"></i>
                  </button>
                  <div class="invalid-feedback">Minimum 8 characters.</div>
                  @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="floating-group">
                  <input type="password" class="custom-floating-input" id="password_confirmation" name="password_confirmation" minlength="8" placeholder=" " required>
                  <label for="password_confirmation" class="floating-label">Confirm Password *</label>
                  <i class="fa-solid fa-shield-halved floating-icon"></i>
                  <div class="invalid-feedback" id="confirmPassError">Passwords do not match.</div>
                </div>
              </div>
            </div>

            <!-- Password Strength Bar -->
            <div class="password-meter-wrap mb-4">
              <div class="meter-bar">
                <div class="meter-fill" id="meterFill"></div>
              </div>
              <span class="meter-text text-xs text-muted" id="meterText">Strength: None</span>
            </div>

            <!-- Terms & Conditions Checkbox -->
            <div class="form-check custom-terms-check mb-4">
              <input class="form-check-input" type="checkbox" id="termsCheck" required>
              <label class="form-check-label text-muted small" for="termsCheck">
                I agree to the <a href="#" class="text-teal text-decoration-none fw-semibold">Auction Terms</a> and <a href="#" class="text-teal text-decoration-none fw-semibold">Privacy Policy</a>.
              </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-auction-action w-100 py-3">
              <span>Register to AuctionEra</span>
              <i class="fa-solid fa-arrow-right ms-2"></i>
            </button>
          </form>

          <!-- Footer Link -->
          <div class="text-center mt-4">
            <p class="text-muted small mb-0">Already have an account? <a href="{{route('userlogin')}}" class="fw-bold text-teal text-decoration-none">Log in here</a></p>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
<script src="{{ asset('asset/js/buyer/register.js') }}"></script>
@endsection