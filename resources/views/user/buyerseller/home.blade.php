@extends('layouts.app')
@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('asset/css/buyerseller/home.css') }}">


<!-- ================= 1. HERO & LIVE SPOTLIGHT ================= -->
<section class="hero-section py-5">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <div class="badge-pill mb-3">
          <span class="live-dot"></span> CURATED CERTIFIED LUXURY ASSETS
        </div>
        <h1 class="display-3 luxury-heading mb-3">
          Bid. Win. <span class="italic-accent">Own.</span>
        </h1>
        <p class="hero-lead text-secondary mb-4">
          Discover certified timepieces, classic automobiles, fine art, and storied collectibles. Place verified bids in real time with peerless provenance and bank-grade escrow security.
        </p>

        <!-- Search Bar -->
        <div class="search-box p-2 mb-3">
          <div class="input-group">
            <span class="input-group-text bg-transparent border-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" class="form-control border-0" placeholder="Search lot name, artisan, era, or reference...">
            <button class="btn btn-teal px-4 rounded-pill">Search</button>
          </div>
        </div>


        <!-- Hero Buttons -->
        <div class="d-flex gap-3 mb-5">
          <a href="#live-section" class="btn btn-teal btn-lg rounded-pill px-4">Explore Auctions <i class="bi bi-arrow-right ms-2"></i></a>
          <a href="#seller-studio" class="btn btn-outline-dark btn-lg rounded-pill px-4">Start Selling</a>
        </div>

        <!-- Trust Counters -->
        <div class="row border-top pt-4 text-center text-sm-start">
          <div class="col-4">
            <h3 class="fw-bold mb-0">15,000+</h3>
            <p class="text-muted text-xs mb-0">Active Bidders</p>
          </div>
          <div class="col-4 border-start">
            <h3 class="fw-bold mb-0">$48.4M+</h3>
            <p class="text-muted text-xs mb-0">Active Sellers</p>
          </div>
          <div class="col-4 border-start">
            <h3 class="fw-bold mb-0">100%</h3>
            <p class="text-muted text-xs mb-0">Verified Authenticity</p>
          </div>
        </div>
      </div>

      <!-- Spotlight Card -->
<div class="col-lg-5">
  @if($highlightAuction)
    <div class="spotlight-card rounded-4 p-3 shadow-lg border bg-white">
      <div class="position-relative overflow-hidden rounded-3 mb-3">
        <img src="{{ asset('storage/' . $highlightAuction->main_image) }}"
             class="w-100 spotlight-img"
             alt="{{ $highlightAuction->name }}"
             style="height: 280px; object-fit: cover;">

        <div class="badge-overlay-top d-flex justify-content-between align-items-center">
          @if($isHighlightLive)
            <span class="badge bg-danger rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1">
              <span class="live-dot-white"></span> LIVE AUCTION
            </span>
          @else
            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold">
              <i class="bi bi-calendar-event me-1"></i> UPCOMING NEXT
            </span>
          @endif

          <span class="badge bg-dark bg-opacity-75 rounded-pill">
            <i class="bi bi-shield-check text-success me-1"></i> Authenticated
          </span>
        </div>

        <div class="timer-overlay rounded-pill px-3 py-1">
          @if($isHighlightLive)
            <i class="bi bi-stopwatch text-warning me-1"></i>
            <span class="countdown" data-endtime="{{ $highlightAuction->end_time }}">00h : 00m : 00s</span>
          @else
            <i class="bi bi-calendar-check text-warning me-1"></i>
            <span>Starts {{ \Carbon\Carbon::parse($highlightAuction->start_time, 'Asia/Kolkata')->format('d M, h:i A') }}</span>
          @endif
        </div>
      </div>

      <div class="p-2">
        <div class="d-flex justify-content-between text-xs text-muted mb-1 text-uppercase">
          <span class="fw-semibold">{{ optional($highlightAuction->category)->name ?? 'AUCTION ERA PRESTIGE' }}</span>
          @if($isHighlightLive)
            <span class="text-success"><i class="bi bi-graph-up"></i> {{ $highlightAuction->bids_count ?? 0 }} Bids</span>
          @else
            <span class="text-warning-emphasis"><i class="bi bi-clock-history"></i> Starting Soon</span>
          @endif
        </div>

        <h5 class="fw-bold mb-3 text-truncate" title="{{ $highlightAuction->name }}">
          {{ $highlightAuction->name }}
        </h5>

        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
          <div>
            <span class="text-xs text-muted d-block">
              {{ $isHighlightLive ? 'CURRENT BID' : 'STARTING BID' }}
            </span>
            <span class="fs-4 fw-bold text-teal">
              ₹{{ number_format($highlightAuction->current_bid ?? $highlightAuction->starting_price, 2) }}
            </span>
          </div>

          <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary rounded-circle icon-btn">
              <i class="bi bi-heart"></i>
            </button>

            @if($isHighlightLive)
              <button class="btn btn-teal rounded-pill px-4"
                      onclick="openBidModal('{{ addslashes($highlightAuction->name) }}', '{{ $highlightAuction->current_bid ?? $highlightAuction->starting_price }}')">
                Bid Now
              </button>
            @else
              <button class="btn btn-outline-secondary rounded-pill px-4" disabled>
                Starting Soon
              </button>
            @endif
          </div>
        </div>
      </div>
    </div>
  @else
    {{-- Kono live ba upcoming auction na thakle --}}
    <div class="spotlight-card rounded-4 p-5 shadow-lg border bg-white text-center">
      <i class="bi bi-box-seam text-muted" style="font-size: 3rem;"></i>
      <h5 class="fw-bold mt-3 text-muted">No Active Auctions Right Now</h5>
      <p class="text-muted text-sm mb-0">New curated lots will be announced shortly.</p>
    </div>
  @endif
</div>
    </div>
  </div>
</section>

<!-- ================= 2. REDESIGNED SELLER PRODUCT LISTING STUDIO ================= -->

<section class="seller-studio-wrapper py-5 bg-light border-top border-bottom" id="seller-studio">
  <div class="container">

    <!-- Header & Trust Bar -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-2">
      <div>
        <div class="d-inline-flex align-items-center gap-2 badge-pill mb-2">
          <span class="live-dot"></span> LUXURY AUCTION CREATION STUDIO
        </div>
        <h2 class="luxury-heading display-6 mb-1">List a Product for Auction</h2>
        <p class="text-secondary text-sm mb-0">List your luxury lot in 3 simple steps.</p>
      </div>
      <div class="d-flex align-items-center gap-2 mt-3 mt-md-0">
        <span class="badge bg-white text-dark border px-3 py-2 rounded-pill shadow-sm">
          <i class="bi bi-shield-lock-fill text-teal me-1"></i> Escrow Secured
        </span>
        <span class="badge bg-teal-subtle text-teal border border-teal px-3 py-2 rounded-pill">
          <i class="bi bi-patch-check-fill me-1"></i> Verified Seller
        </span>
      </div>
    </div>

    <div class="row g-4">
      <!-- ============================== -->
      <!-- Left Column: Step-by-Step Form -->
      <!-- ============================== -->
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 form-section-card bg-white">

          <!-- Stepper Navigation -->
          <ul class="nav nav-pills nav-fill mb-4 studio-wizard-stepper border-bottom pb-3" id="sellerStudioWizard" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active text-xs fw-bold rounded-pill" id="step1-tab" data-bs-toggle="pill" data-bs-target="#step1" type="button" role="tab" disabled>
                <i class="bi bi-box-seam me-1"></i> 1. Basic Info & Media
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link text-xs fw-bold rounded-pill" id="step2-tab" data-bs-toggle="pill" data-bs-target="#step2" type="button" role="tab" disabled>
                <i class="bi bi-tags me-1"></i> 2. Pricing & Details
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link text-xs fw-bold rounded-pill" id="step3-tab" data-bs-toggle="pill" data-bs-target="#step3" type="button" role="tab" disabled>
                <i class="bi bi-rocket-takeoff me-1"></i> 3. Schedule & Launch
              </button>
            </li>
          </ul>

          <!-- Form Starts Here -->
          <form action="{{route('products.store')}}" method="POST" enctype="multipart/form-data" id="auctionWizardForm" onsubmit="return validateFinalStep(event)">
            @csrf
            <div class="tab-content" id="wizardContent">

              <!-- STEP 1: Basic Info & Media -->
              <div class="tab-pane fade show active" id="step1" role="tabpanel" tabindex="0">
                <h6 class="fw-bold mb-3"><i class="bi bi-info-circle text-teal me-2"></i>Product Essentials</h6>

                <div class="mb-3">
                  <label class="form-label text-xs fw-bold text-uppercase tracking-wider" for="title">Product Title <span class="text-danger">*</span></label>
                  <input type="text" name="title" class="form-control form-control-lg fs-6" id="title" placeholder="e.g. 1958 Rolex Submariner 'Big Crown'" value="{{ old('title') }}" maxlength="255" required>
                </div>

                <div class="row g-3 mb-4">
                  <div class="col-md-6">
                    <label class="form-label text-xs fw-bold text-uppercase tracking-wider" for="category_id">Category <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-select" id="category_id" required>

                      <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>Select Category...</option>


                      @foreach($categories as $category)
                      <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                      </option>
                      @endforeach

                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label text-xs fw-bold text-uppercase tracking-wider" for="condition">Condition <span class="text-danger">*</span></label>
                    <select name="condition" class="form-select" id="condition" required>
                      <option value="" disabled {{ old('condition') ? '' : 'selected' }}>Select Condition...</option>
                      <option value="NEW" {{ old('condition') == 'NEW' ? 'selected' : '' }}>New (Museum Grade)</option>
                      <option value="USED" {{ old('condition') == 'USED' ? 'selected' : '' }}>Used (Pre-owned)</option>
                      <option value="REFURBISHED" {{ old('condition') == 'REFURBISHED' ? 'selected' : '' }}>Refurbished (Restored)</option>
                    </select>
                  </div>
                </div>

                <h6 class="fw-bold mb-3 border-top pt-3"><i class="bi bi-images text-teal me-2"></i>Product Media</h6>
                <div class="row g-3">

                  <!-- Main Image Dropzone -->
                  <div class="col-md-5">
                    <div class="upload-dropzone position-relative rounded-3 text-center border border-2 border-dashed bg-light h-100 overflow-hidden" id="mainImageContainer" style="min-height: 180px;">

                      <div id="mainImagePlaceholder" class="p-4 w-100 h-100 d-flex flex-column justify-content-center align-items-center" onclick="document.getElementById('main_image').click()">
                        <i class="bi bi-image text-teal fs-3 mb-2 d-block"></i>
                        <span class="text-sm fw-bold">Main Cover Image <span class="text-danger">*</span></span>
                        <small class="text-muted text-xs d-block mt-1">Required (Max 5MB)</small>
                      </div>

                      <div id="mainImagePreviewArea" class="d-none position-absolute top-0 start-0 w-100 h-100">
                        <img id="mainImageThumb" src="" alt="Preview" class="w-100 h-100 object-fit-cover">
                        <button type="button" class="btn btn-danger btn-sm position-absolute shadow" style="top: 10px; right: 10px; border-radius: 50%;" onclick="removeMainImage(event)">
                          <i class="bi bi-trash"></i>
                        </button>
                      </div>

                      <!-- Note: Browsers do not allow setting 'value' for file inputs due to security. Users will need to reselect images if validation fails. -->
                      <input type="file" name="main_image" id="main_image" class="d-none" accept="image/*" required>
                    </div>
                  </div>

                  <!-- Gallery Images Dropzone -->
                  <div class="col-md-7">
                    <div class="upload-dropzone rounded-3 text-center p-4 border border-2 border-dashed bg-light h-100" onclick="document.getElementById('gallery_images').click()">
                      <i class="bi bi-images text-secondary fs-3 mb-2 d-block"></i>
                      <span class="text-sm fw-bold">Gallery Images (Optional)</span>
                      <small class="text-muted text-xs d-block mt-1">Upload up to 3 details/hallmark shots</small>
                      <input type="file" name="gallery_images[]" id="gallery_images" class="d-none" accept="image/*" multiple max="3">
                    </div>
                    <!-- Gallery Previews -->
                    <div id="galleryPreviewContainer" class="d-flex gap-2 mt-2 flex-wrap"></div>
                  </div>

                </div>

                <div class="text-end mt-4 pt-3 border-top">
                  <button type="button" class="btn btn-teal rounded-pill px-4" onclick="validateAndNext('step1', 'step2-tab')">Next: Pricing <i class="bi bi-arrow-right ms-1"></i></button>
                </div>
              </div>

              <!-- STEP 2: Pricing & Details -->
              <div class="tab-pane fade" id="step2" role="tabpanel" tabindex="0">
                <h6 class="fw-bold mb-3"><i class="bi bi-tags text-teal me-2"></i>Pricing Setup</h6>

                <div class="row g-3 mb-4">
                  <div class="col-md-4">
                    <label class="form-label text-xs fw-bold text-uppercase tracking-wider">Starting Bid ($) <span class="text-danger">*</span></label>
                    <input type="number" name="starting_price" class="form-control" id="starting_price" placeholder="e.g. 5000" step="0.01" value="{{ old('starting_price') }}" required>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label text-xs fw-bold text-uppercase tracking-wider">Secret Reserve ($)</label>
                    <input type="number" name="reserve_price" class="form-control" id="reserve_price" placeholder="Optional" step="0.01" value="{{ old('reserve_price') }}">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label text-xs fw-bold text-uppercase tracking-wider text-teal">Bid Increment ($) <span class="text-danger">*</span></label>
                    <input type="number" name="bid_increment" class="form-control border-teal" id="bid_increment" placeholder="e.g. 100" step="0.01" value="{{ old('bid_increment') }}" required>
                  </div>
                </div>

                <h6 class="fw-bold mb-3 border-top pt-3"><i class="bi bi-card-text text-teal me-2"></i>Product Description</h6>
                <div class="mb-3">
                  <label class="form-label text-xs fw-bold text-uppercase tracking-wider">Detailed History & Specs <span class="text-danger">*</span></label>
                  <textarea name="description" class="form-control" id="description" rows="5" placeholder="Detail the item's history, specifications, and provenance..." required>{{ old('description') }}</textarea>
                </div>

                <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                  <button type="button" class="btn btn-outline-secondary rounded-pill px-4" onclick="document.getElementById('step1-tab').removeAttribute('disabled'); document.getElementById('step1-tab').click();"><i class="bi bi-arrow-left me-1"></i> Back</button>
                  <button type="button" class="btn btn-teal rounded-pill px-4" onclick="validateAndNext('step2', 'step3-tab')">Next: Schedule <i class="bi bi-arrow-right ms-1"></i></button>
                </div>
              </div>

              <!-- STEP 3: Schedule & Launch -->
              <div class="tab-pane fade" id="step3" role="tabpanel" tabindex="0">
                <h6 class="fw-bold mb-3"><i class="bi bi-calendar-event text-teal me-2"></i>Auction Duration</h6>

                <div class="row g-4 mb-4">
                  <div class="col-md-6">
                    <div class="p-3 bg-light rounded-4 border h-100">
                      <label class="form-label text-xs fw-bold text-uppercase tracking-wider text-teal"><i class="bi bi-play-circle me-1"></i> Starts At <span class="text-danger">*</span></label>
                      <input type="datetime-local" name="start_time" class="form-control" id="start_time" value="{{ old('start_time') }}" required>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="p-3 bg-light rounded-4 border h-100">
                      <label class="form-label text-xs fw-bold text-uppercase tracking-wider text-danger"><i class="bi bi-flag me-1"></i> Ends At <span class="text-danger">*</span></label>
                      <input type="datetime-local" name="end_time" class="form-control" id="end_time" value="{{ old('end_time') }}" required>
                    </div>
                  </div>
                </div>

                <div class="form-check mt-3">
                  <input class="form-check-input" type="checkbox" id="termsCheck" required>
                  <label class="form-check-label text-xs text-muted" for="termsCheck">
                    I agree to the <a href="#" class="text-teal text-decoration-none">Seller Master Agreement</a> and platform policies.
                  </label>
                </div>

                <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                  <button type="button" class="btn btn-outline-secondary rounded-pill px-4" onclick="document.getElementById('step2-tab').removeAttribute('disabled'); document.getElementById('step2-tab').click();"><i class="bi bi-arrow-left me-1"></i> Back</button>

                  <button type="submit" class="btn btn-teal rounded-pill px-5 fw-bold shadow-sm">
                    <i class="bi bi-rocket-takeoff-fill me-2"></i> Publish Auction
                  </button>
                </div>
              </div>

            </div>
          </form>
        </div>
      </div>

      <!-- ============================== -->
      <!-- Right Column: Live Preview     -->
      <!-- ============================== -->
      <div class="col-lg-4">
        <div class="sticky-top" style="top: 100px; z-index: 1;">
          <div class="card border rounded-4 shadow-sm overflow-hidden mb-3 bg-white">
            <div class="card-header bg-white border-bottom py-2 px-3 d-flex justify-content-between align-items-center">
              <span class="text-xxs fw-bold text-uppercase text-muted tracking-wider"><i class="bi bi-eye text-teal me-1"></i> Live Preview</span>
            </div>

            <!-- Live Image Preview -->
            <div class="position-relative overflow-hidden bg-light" style="height: 220px;">
              <img id="previewImgMain" src="" alt="" style="width: 100%; height: 100%; object-fit: cover; display: none;">
              <div id="previewImgPlaceholder" class="d-flex align-items-center justify-content-center h-100 text-muted">
                <i class="bi bi-image fs-1"></i>
              </div>
            </div>

            <div class="p-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-teal-subtle text-teal border border-teal rounded-pill" id="previewCat">Category</span>
                <span class="badge bg-light text-dark border rounded-pill text-xs" id="previewCondition"><i class="bi bi-star"></i> Condition</span>
              </div>

              <h5 class="fw-bold mb-3 text-truncate" id="previewTitle" style="min-height: 24px;">Your Product Title...</h5>

              <div class="p-3 bg-light rounded-3 border">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="text-xs fw-bold text-muted text-uppercase">Starting Bid</span>
                  <span class="fs-4 fw-bold text-teal" id="previewPrice">$0.00</span>
                </div>

                <!-- Auction Timing -->
                <div class="border-top pt-2 mt-2">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-xs text-muted"><i class="bi bi-play-circle text-teal me-1"></i> Starts:</span>
                    <span class="text-xs fw-bold text-dark" id="previewStartTime">Not set</span>
                  </div>
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="text-xs text-muted"><i class="bi bi-flag text-danger me-1"></i> Ends:</span>
                    <span class="text-xs fw-bold text-dark" id="previewEndTime">Not set</span>
                  </div>
                </div>

                <!-- Dynamic Countdown Timer Area -->
                <div class="mt-3 p-2 bg-dark rounded-3 text-center d-none" id="previewTimerBox">
                  <span class="text-xxs text-uppercase text-light tracking-wider d-block mb-1" id="timerLabel">Starts In</span>
                  <div class="d-flex justify-content-center gap-2 text-white fs-5 fw-bold" style="font-family: monospace;">
                    <div><span id="timerDays">00</span><small class="text-xxs text-muted d-block" style="line-height: 0.5;">D</small></div>:
                    <div><span id="timerHours">00</span><small class="text-xxs text-muted d-block" style="line-height: 0.5;">H</small></div>:
                    <div><span id="timerMins">00</span><small class="text-xxs text-muted d-block" style="line-height: 0.5;">M</small></div>:
                    <div><span id="timerSecs">00</span><small class="text-xxs text-muted d-block" style="line-height: 0.5;">S</small></div>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= 3. LIVE AUCTIONS ================= -->
<section class="live-auctions py-5" id="live-section">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-5">
      <div>
        <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1 text-xs mb-2">HAPPENING RIGHT NOW</span>
        <h2 class="luxury-heading mb-1">Live Auctions</h2>
        <p class="text-muted text-sm mb-0">Watch, bid, and win live global lots with real-time audio bidding & instant settlement.</p>
      </div>
      <div class="d-flex flex-wrap gap-2 mb-4">
        {{-- All Button (Default Active) --}}
        <button type="button" class="btn btn-sm rounded-pill px-3 categorybutton active" onclick="filterAuctions('all', this)">
          All
        </button>

        {{-- Dynamic Categories --}}
        @foreach($categories as $category)
        <button type="button" class="btn btn-sm rounded-pill px-3 categorybutton" onclick="filterAuctions('{{ $category->id }}', this)">
          {{ $category->name }}
        </button>
        @endforeach
      </div>
    </div>

    <div class="row g-4" id="productGrid">
      @forelse($liveProducts as $product)
      <!-- Dynamic Live Lot -->
      <div class="col-lg-3 col-md-6 product-item" data-category="{{ $product->category_id }}">
        <div class="lot-card rounded-4 border overflow-hidden bg-white shadow-sm h-100 d-flex flex-column">
          <div class="position-relative overflow-hidden">
            <img src="{{ asset('storage/' . $product->main_image) }}"
              class="w-100 lot-img"
              alt="{{ $product->name }}"
              style="height: 250px; object-fit: cover;">

            <span class="badge bg-danger rounded-pill position-absolute top-0 start-0 m-3 px-2 py-1 text-xs shadow-sm d-inline-flex align-items-center gap-1">
              <span class="live-dot-white"></span> LIVE
            </span>

            <button class="btn btn-light rounded-circle position-absolute top-0 end-0 m-3 fav-btn shadow-sm" style="width: 35px; height: 35px; padding: 0;">
              <i class="bi bi-heart"></i>
            </button>

            {{-- Countdown Timer Badge --}}
            <div class="lot-timer-badge position-absolute bottom-0 end-0 m-3 bg-dark bg-opacity-75 text-white rounded-pill px-3 py-1 text-sm shadow-sm">
              <i class="bi bi-stopwatch text-warning me-1"></i>
              <span class="countdown fw-medium" data-endtime="{{ $product->end_time }}">00h : 00m : 00s</span>
            </div>
          </div>

          <div class="p-3 d-flex flex-column flex-grow-1">
            <span class="text-xs text-muted d-block mb-1 text-uppercase fw-bold">
              {{ optional($product->category)->name ?? 'GENERAL AUCTION' }}
            </span>
            <h6 class="fw-bold mb-3 text-truncate" title="{{ $product->name }}">{{ $product->name }}</h6>

            <div class="d-flex justify-content-between align-items-center mb-3 mt-auto">
              <div>
                <span class="text-xs text-muted d-block">CURRENT BID</span>
                <span class="fw-bold text-teal fs-5" style="color: #20c997;">₹{{ number_format($product->current_bid ?? $product->starting_price, 2) }}</span>
              </div>
              <div class="text-end text-xs text-muted">
                <div class="text-success fw-medium"><i class="bi bi-graph-up me-1"></i> {{ $product->bids_count ?? 0 }} Bids</div>
              </div>
            </div>

            <button class="btn w-100 rounded-pill py-2 fw-bold text-white shadow-sm" style="background-color: #20c997; border: none; transition: 0.3s;"
              onclick="openBidModal('{{ addslashes($product->name) }}', '{{ $product->current_bid ?? $product->starting_price }}')"
              onmouseover="this.style.backgroundColor='#118a66'"
              onmouseout="this.style.backgroundColor='#20c997'">
              Place Bid
            </button>
          </div>
        </div>
      </div>
      @empty
      <!-- Server Empty State -->
      <div class="col-12 text-center py-5">
        <div class="p-5 bg-light rounded-4 border dashed-border">
          <i class="bi bi-box-seam text-muted" style="font-size: 3rem;"></i>
          <h5 class="mt-3 text-muted fw-bold">No Live Auctions Right Now</h5>
          <p class="text-muted small mb-0">Check back later for exciting new lots!</p>
        </div>
      </div>
      @endforelse

      <!-- Filter Empty State (d-none remove kore style="display: none;" dewa hoyeche) -->
      <div id="noCategoryProducts" class="col-12 text-center py-5" style="display: none;">
        <div class="p-5 bg-light rounded-4 border dashed-border">
          <i class="bi bi-funnel text-muted" style="font-size: 3rem;"></i>
          <h5 class="mt-3 text-muted fw-bold">No Live Auctions in This Category</h5>
          <p class="text-muted small mb-0">Try selecting another category or click "All".</p>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ================= 4. FEATURED AUCTIONS ================= -->
<section class="featured-auctions py-5 bg-light border-top">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
      <div>
        <span class="text-teal text-uppercase fw-semibold text-xs tracking-wider">Exclusive Certified Catalogs</span>
        <h2 class="luxury-heading mb-1">Featured Auctions</h2>
        <p class="text-muted text-sm mb-0">Curated upcoming lots assembled by top sellers. Mark your calendar before bidding opens.</p>
      </div>

      {{-- Filter Buttons --}}
      <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-teal btn-sm rounded-pill px-3 featured-filter-btn categorybutton " onclick="filterFeatured('all', this)">All</button>
        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 featured-filter-btn categorybutton" onclick="filterFeatured('today', this)">Today</button>
        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 featured-filter-btn categorybutton" onclick="filterFeatured('week', this)">This Week</button>
      </div>
    </div>

    @php
      $now = \Carbon\Carbon::now('Asia/Kolkata');
      $nextWeek = $now->copy()->addDays(7);
    @endphp

    <div class="row g-4" id="featuredGrid">
      @forelse($featuredProducts as $product)
        @php
          $startTime = \Carbon\Carbon::parse($product->start_time, 'Asia/Kolkata');
          $isToday = $startTime->isToday() ? 'yes' : 'no';
          $isThisWeek = $startTime->lte($nextWeek) ? 'yes' : 'no';
        @endphp

        <div class="col-lg-3 col-md-6 featured-item"
             data-today="{{ $isToday }}"
             data-week="{{ $isThisWeek }}">
          <div class="featured-card rounded-4 bg-white border p-3 h-100 d-flex flex-column shadow-sm">
            <div class="position-relative mb-3 rounded-3 overflow-hidden">
              <img src="{{ asset('storage/' . $product->main_image) }}"
                   class="w-100 feat-img"
                   alt="{{ $product->name }}"
                   style="height: 220px; object-fit: cover;">

              <span class="badge bg-warning text-dark position-absolute bottom-0 end-0 m-2 rounded-pill text-xs shadow-sm">
                <i class="bi bi-calendar-event me-1"></i> {{ $startTime->format('d M, h:i A') }}
              </span>
            </div>

            <span class="text-xs text-muted d-block text-uppercase fw-bold">
              LOT {{ $product->id }} • {{ optional($product->category)->name ?? 'GENERAL' }}
            </span>
            <h6 class="fw-bold mb-1 text-truncate" title="{{ $product->name }}">{{ $product->name }}</h6>
            <div class="text-xs text-muted mb-3">
              Starts {{ $startTime->diffForHumans($now) }}
            </div>

            <div class="d-flex justify-content-between align-items-end pt-2 border-top mt-auto">
              <div>
                <span class="text-xs text-muted d-block">STARTING BID</span>
                <span class="fw-bold text-dark fs-6">₹{{ number_format($product->starting_price, 2) }}</span>
              </div>
              <button class="btn btn-outline-warning btn-sm rounded-pill px-3" >
                Starting Soon
              </button>
            </div>
          </div>
        </div>
      @empty
        <!-- Server Empty State -->
        <div class="col-12 text-center py-5">
          <div class="p-5 bg-white rounded-4 border dashed-border">
            <i class="bi bi-calendar-event text-muted" style="font-size: 3rem;"></i>
            <h5 class="mt-3 text-muted fw-bold">No Upcoming Auctions Right Now</h5>
            <p class="text-muted small mb-0">Check back later for exciting new lots!</p>
          </div>
        </div>
      @endforelse

      <!-- Filter Empty State -->
      <div id="noFeaturedProducts" class="col-12 text-center py-5" style="display: none;">
        <div class="p-5 bg-white rounded-4 border dashed-border">
          <i class="bi bi-funnel text-muted" style="font-size: 3rem;"></i>
          <h5 class="mt-3 text-muted fw-bold">No Upcoming Auctions Found</h5>
          <p class="text-muted small mb-0">Try selecting another filter or click "All".</p>
        </div>
      </div>
    </div>

    <div class="text-center mt-5">
      <a href="#live-section" class="btn btn-outline-dark rounded-pill px-4">Explore All Lots in Auction Era <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
  </div>
</section>

<!-- ================= 5. BROWSE CATEGORIES ================= -->
<section class="ae-categories-section py-5">
  <div class="container">
    <!-- Section Header (Clean, without diamond/star icon) -->
    <div class="text-center mb-4 mb-md-5">
      <span class="ae-section-badge text-uppercase fw-semibold">Curated Specialization</span>
      <h2 class="luxury-heading mt-2 mb-2">Browse Categories</h2>
      <p class="text-muted mx-auto ae-section-subtitle">
        Explore specialized marketplace verticals curated by international specialists and certified appraisers.
      </p>
    </div>

    <!-- Category Cards Grid (Desktop) / Horizontal Slider (Mobile) -->
    <div class="row g-3 g-md-4 ae-category-slider">
      @forelse($categories as $category)
        <div class="col-lg-4 col-md-6 ae-slide-item">
          <div class="ae-premium-card h-100 d-flex flex-column justify-content-between position-relative">
            
            <!-- Luxury Background Number Watermark -->
            <span class="ae-card-watermark" aria-hidden="true">
              {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
            </span>

            <!-- Card Body -->
            <div class="ae-card-body position-relative z-1">
              <!-- Top Row: Original Circular Icon & Live Count Pill -->
              <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
                <div class="ae-icon-box rounded-circle d-inline-flex align-items-center justify-content-center">
                  @if(!empty($category->image))
                    <img src="{{ asset('uploads/categories/' . $category->image) }}" alt="{{ $category->name }}" class="ae-cat-img">
                  @else
                    <i class="{{ $category->icon ?? 'bi bi-grid' }} fs-4"></i>
                  @endif
                </div>

                <span class="ae-status-pill d-inline-flex align-items-center gap-2">
                  <span class="ae-live-dot"></span>
                  <span>{{ $category->products_count ?? 0 }} {{ ($category->products_count ?? 0) == 1 ? 'Lot' : 'Lots' }} Active</span>
                </span>
              </div>

              <!-- Title & Full Description -->
              <h5 class="ae-card-title fw-bold mb-2">{{ $category->name }}</h5>
              <p class="ae-card-desc text-muted mb-0">
                {{ $category->description ?: 'Explore verified, authenticated auction lots curated by international specialists in this category.' }}
              </p>
            </div>

            <!-- Full Card Clickable Link (Without "Explore Products" text) -->
            <a href="{{ route('categories.browse', $category->id) }}" class="stretched-link" aria-label="{{ $category->name }}"></a>

          </div>
        </div>
      @empty
        <div class="col-12">
          <div class="text-center py-5 bg-white rounded-4 border shadow-sm">
            <i class="bi bi-folder2-open fs-1 text-muted mb-2 d-block"></i>
            <h6 class="fw-semibold text-dark mb-1">No Categories Available</h6>
            <p class="text-muted small mb-0">New curated categories will appear here soon.</p>
          </div>
        </div>
      @endforelse
    </div>

      <!-- Subtle Swipe Hint (Mobile Only) -->
      @if($categories->count() > 1)
        <div class="d-flex d-md-none align-items-center justify-content-center gap-2 mt-2 text-muted small">
          <span>Swipe sideways to explore</span>
          <i class="bi bi-arrow-right text-teal"></i>
        </div>
      @endif

    <!-- Bottom "Explore Categories" Button -->
    <div class="text-center mt-4 mt-md-5">
      <a href="{{ route('categories.browse') }}" class="ae-explore-all-btn d-inline-flex align-items-center gap-2 text-decoration-none fw-semibold">
        <span>Explore Categories</span>
        <i class="bi bi-arrow-right"></i>
      </a>
    </div>
  </div>
</section>

<!-- ================= 6. WHY CHOOSE AUCTIONERA ================= -->
<section class="trust-section py-5 bg-light border-top">
  <div class="container">
    <div class="text-center mb-5">
      <span class="text-teal text-uppercase fw-semibold text-xs tracking-wider">Uncompromising Security</span>
      <h2 class="luxury-heading">Why Choose AuctionEra?</h2>
      <p class="text-muted text-sm">Setting the gold standard in online luxury auction integrity, authentication, and security.</p>
    </div>

    <div class="row g-4">
      <div class="col-lg-3 col-md-6">
        <div class="p-4 bg-white rounded-4 border h-100">
          <div class="cat-icon-wrap rounded-circle mb-3"><i class="bi bi-person-check text-teal fs-4"></i></div>
          <h6 class="fw-bold mb-2">Verified Sellers</h6>
          <p class="text-muted text-xs mb-3">Rigorous identity checks, corporate provenance audits, and background financial screening on every seller.</p>
          <span class="text-xs text-teal fw-semibold">Tier-1 Registered Sellers</span>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="p-4 bg-white rounded-4 border h-100">
          <div class="cat-icon-wrap rounded-circle mb-3"><i class="bi bi-shield-lock text-teal fs-4"></i></div>
          <h6 class="fw-bold mb-2">Secure Escrow Payments</h6>
          <p class="text-muted text-xs mb-3">Your funds stay in neutral custody until successful delivery, white-glove inspection, and full physical sign-off.</p>
          <span class="text-xs text-teal fw-semibold">100% Escrow Protection</span>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="p-4 bg-white rounded-4 border h-100">
          <div class="cat-icon-wrap rounded-circle mb-3"><i class="bi bi-broadcast text-teal fs-4"></i></div>
          <h6 class="fw-bold mb-2">Transparent Bidding</h6>
          <p class="text-muted text-xs mb-3">Real-time ledger latency with zero hidden bots, anti-sniping protection, and live auditable bid logs.</p>
          <span class="text-xs text-teal fw-semibold">Zero-Snipe Engine</span>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="p-4 bg-white rounded-4 border h-100">
          <div class="cat-icon-wrap rounded-circle mb-3"><i class="bi bi-patch-check text-teal fs-4"></i></div>
          <h6 class="fw-bold mb-2">Authenticity Checks</h6>
          <p class="text-muted text-xs mb-3">Double-blind certified expert appraisals and blockchain certificates issued on every won lot.</p>
          <span class="text-xs text-teal fw-semibold">Lifetime Provenance Guarantee</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= 7. HOW IT WORKS ================= -->
<section class="how-it-works py-5">
  <div class="container">
    <div class="text-center mb-5">
      <span class="text-teal text-uppercase fw-semibold text-xs tracking-wider">Seamless Bidding Acquisition</span>
      <h2 class="luxury-heading">How AuctionEra Works</h2>
      <p class="text-muted text-sm">A seamless, secure, and prestigious bidding experience designed for discerning collectors.</p>
    </div>

    <div class="row g-4 align-items-center">
      <div class="col-md-4">
        <div class="p-4 bg-white rounded-4 border text-center">
          <div class="step-circle mx-auto mb-3">01</div>
          <h5 class="fw-bold mb-2">Create an Account</h5>
          <p class="text-muted text-xs mb-3">Register in minutes with verified credentials, complete identity audit, and display your deposit clearance.</p>
          <span class="badge bg-light text-success border"><i class="bi bi-check2"></i> Instant ID Approval</span>
        </div>
      </div>

      <div class="col-md-4">
        <div class="p-4 bg-teal-subtle rounded-4 border-teal text-center shadow-sm">
          <div class="step-circle step-circle-active mx-auto mb-3">02</div>
          <h5 class="fw-bold text-teal mb-2">Place Your Bid</h5>
          <p class="text-dark text-xs mb-3">Enter high-speed live competition directly from mobile or desktop with automated proxy bidding.</p>
          <span class="badge bg-teal text-white"><i class="bi bi-lightning-charge"></i> Zero Latency Real-Time Sync</span>
        </div>
      </div>

      <div class="col-md-4">
        <div class="p-4 bg-white rounded-4 border text-center">
          <div class="step-circle mx-auto mb-3">03</div>
          <h5 class="fw-bold mb-2">Win & Purchase</h5>
          <p class="text-muted text-xs mb-3">Ensure authenticated ownership with insured white-glove transport, escrow payment clearance, and title transfer.</p>
          <span class="badge bg-light text-success border"><i class="bi bi-shield-check"></i> 100% Guaranteed Authenticity</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= 8. RECENTLY SOLD ================= -->
<section class="recently-sold py-5 bg-light border-top">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4">
      <div>
        <span class="text-teal text-uppercase fw-semibold text-xs tracking-wider">Market Benchmark</span>
        <h2 class="luxury-heading mb-1">Recently Sold</h2>
        <p class="text-muted text-sm mb-0">Historic real hammer prices realized on recently concluded AuctionEra showcase auctions.</p>
      </div>
      <a href="#" class="btn btn-outline-secondary btn-sm rounded-pill">100% Archive Transparency</a>
    </div>

    <div class="row g-4">
      <!-- Sold 1 -->
      <div class="col-lg-4 col-md-6">
        <div class="bg-white rounded-4 border overflow-hidden">
          <div class="position-relative">
            <img src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?q=80&w=1000&auto=format&fit=crop" class="w-100 sold-img" alt="Sapphire Necklace">
            <span class="badge bg-dark rounded-pill position-absolute top-0 start-0 m-3"><i class="bi bi-check-circle text-success me-1"></i> Auction Completed</span>
            <span class="badge bg-light text-dark position-absolute bottom-0 end-0 m-3">Sold 3 Days ago</span>
          </div>
          <div class="p-3">
            <span class="text-xs text-muted d-block">HIGH JEWELRY • LOT #3114</span>
            <h6 class="fw-bold mb-1">42.5 Carat Art Deco Sapphire & Diamond Platinum Necklace</h6>
            <p class="text-xs text-muted mb-3">Cartier Paris, circa 1934, documented provenance from private collection.</p>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
              <div>
                <span class="text-xs text-muted d-block">HAMMER PRICE</span>
                <span class="fs-5 fw-bold text-dark">$310,000</span>
              </div>
              <span class="text-xs text-teal fw-semibold">24 Bids</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Sold 2 -->
      <div class="col-lg-4 col-md-6">
        <div class="bg-white rounded-4 border overflow-hidden">
          <div class="position-relative">
            <img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?q=80&w=1000&auto=format&fit=crop" class="w-100 sold-img" alt="Leica Camera">
            <span class="badge bg-dark rounded-pill position-absolute top-0 start-0 m-3"><i class="bi bi-check-circle text-success me-1"></i> Auction Completed</span>
            <span class="badge bg-light text-dark position-absolute bottom-0 end-0 m-3">Sold 5 Days ago</span>
          </div>
          <div class="p-3">
            <span class="text-xs text-muted d-block">PHOTOGRAPHY & OPTICS • LOT #1842</span>
            <h6 class="fw-bold mb-1">1954 Leica M3 Black Paint 'Vintage Rangefinder'</h6>
            <p class="text-xs text-muted mb-3">Comes complete with original 50mm f/1.4 Summilux and original box.</p>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
              <div>
                <span class="text-xs text-muted d-block">HAMMER PRICE</span>
                <span class="fs-5 fw-bold text-dark">$74,500</span>
              </div>
              <span class="text-xs text-teal fw-semibold">37 Bids</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Sold 3 -->
      <div class="col-lg-4 col-md-6">
        <div class="bg-white rounded-4 border overflow-hidden">
          <div class="position-relative">
            <img src="https://images.unsplash.com/photo-1579783902614-a3fb3927b675?q=80&w=1000&auto=format&fit=crop" class="w-100 sold-img" alt="Painting">
            <span class="badge bg-dark rounded-pill position-absolute top-0 start-0 m-3"><i class="bi bi-check-circle text-success me-1"></i> Auction Completed</span>
            <span class="badge bg-light text-dark position-absolute bottom-0 end-0 m-3">Sold 1 Week ago</span>
          </div>
          <div class="p-3">
            <span class="text-xs text-muted d-block">MODERN FINE ART • LOT #2175</span>
            <h6 class="fw-bold mb-1">"Symphony of Matter" Striped & Wood Canvas by J.P. Vance</h6>
            <p class="text-xs text-muted mb-3">Exhibited at Basel Biennale 1968, verified certificate & provenance.</p>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
              <div>
                <span class="text-xs text-muted d-block">HAMMER PRICE</span>
                <span class="fs-5 fw-bold text-dark">$187,000</span>
              </div>
              <span class="text-xs text-teal fw-semibold">19 Bids</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= 9. CONSIGNMENT VALUATION BANNER ================= -->
<section class="consignment-section py-5">
  <div class="container">
    <div class="bg-teal-gradient rounded-5 p-5 text-dark">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <span class="badge bg-white text-teal rounded-pill px-3 py-1 text-xs mb-3">PRIVATE CONSIGNMENTS & EXCLUSIVE LOTS</span>
          <h2 class="display-6 luxury-heading mb-3">Have Something Valuable to Sell?</h2>
          <p class="text-secondary mb-4">Turn your valuable heirlooms into opportunities with AuctionEra. Our global network of verified high-net-worth collectors and premier consignment specialists ensures optimal realized value for your rarest possessions.</p>

          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <div class="p-3 bg-white rounded-3 border">
                <div class="fs-5 fw-bold text-teal">0%</div>
                <div class="text-xs text-muted">Consignment Fee for select premier items</div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="p-3 bg-white rounded-3 border">
                <div class="fs-5 fw-bold text-teal">140+</div>
                <div class="text-xs text-muted">Countries with active verified buyers</div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="p-3 bg-white rounded-3 border">
                <div class="fs-5 fw-bold text-teal">24 Hour</div>
                <div class="text-xs text-muted">Fast Appraisal turnaround estimation</div>
              </div>
            </div>
          </div>

          <div class="d-flex gap-3">
            <a href="#seller-studio" class="btn btn-teal rounded-pill px-4">Start Selling</a>
            <button class="btn btn-outline-dark rounded-pill px-4">Learn More</button>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="consignment-img-card rounded-4 overflow-hidden border shadow position-relative">
            <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=1000&auto=format&fit=crop" class="w-100" alt="Specialist Appraisal">
            <div class="p-3 bg-dark bg-opacity-75 text-white d-flex justify-content-between align-items-center position-absolute bottom-0 w-100">
              <span class="text-xs">Complimentary White-Glove Appraisal</span>
              <span class="badge bg-teal">Book Specialist Call</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= 10. FINAL CTA ================= -->
<section class="final-cta py-5 text-center">
  <div class="container py-4">
    <span class="text-teal text-uppercase fw-semibold text-xs tracking-wider">Begin Your Journey</span>
    <h2 class="display-5 luxury-heading mb-3 mt-1">Your Next Great Find Is Waiting.</h2>
    <p class="text-muted mx-auto mb-4" style="max-width: 600px;">
      Discover unique items, place your bid, and make it yours. Join our global community of passionate collectors and private connoisseurs.
    </p>
    <div class="d-flex justify-content-center gap-3">
      <a href="#live-section" class="btn btn-teal btn-lg rounded-pill px-5">Explore Auctions</a>
      <a href="#seller-studio" class="btn btn-outline-dark btn-lg rounded-pill px-5">Get Lot Valuation</a>
    </div>
  </div>
</section>

<!-- ================= BID MODAL ================= -->
<div class="modal fade" id="bidModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold" id="bidModalTitle">Place Your Bid</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="text-xs text-muted mb-3" id="bidModalItem">Selected Lot Item</p>
        <div class="p-3 bg-light rounded-3 mb-3">
          <span class="text-xs text-muted d-block">Current Standing Bid</span>
          <span class="fs-4 fw-bold text-teal" id="bidModalCurrent">$0</span>
        </div>
        <div class="mb-3">
          <label class="form-label text-xs fw-semibold">YOUR BID AMOUNT (USD)</label>
          <div class="input-group">
            <span class="input-group-text">$</span>
            <input type="number" id="userBidAmount" class="form-control" placeholder="Enter amount higher than current">
          </div>
          <small class="text-muted text-xs mt-1 d-block">Minimum increment is +$5,000</small>
        </div>
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" id="modalEscrowCheck" checked>
          <label class="form-check-label text-xs text-muted" for="modalEscrowCheck">
            I authorize pre-approval hold on my linked verified account.
          </label>
        </div>
        <button type="button" class="btn btn-teal w-100 rounded-pill py-2" onclick="confirmBid()">Confirm Bid with Escrow Guarantee</button>
      </div>
    </div>
  </div>
</div>

  <script>
function filterAuctions(categoryId, clickedBtn) {
  // 1. Active button update
  document.querySelectorAll('.categorybutton').forEach(btn => btn.classList.remove('active'));
  clickedBtn.classList.add('active');

  const products = document.querySelectorAll('.product-item');
  const noCategoryMsg = document.getElementById('noCategoryProducts');
  let visibleCount = 0;

  // 2. Show/Hide products
  products.forEach(item => {
    const itemCat = item.getAttribute('data-category');
    if (categoryId === 'all' || itemCat == categoryId) {
      item.style.display = 'block';
      visibleCount++;
    } else {
      item.style.display = 'none';
    }
  });

  // 3. Empty message show/hide
  if (noCategoryMsg) {
    if (products.length > 0 && visibleCount === 0) {
      noCategoryMsg.style.display = 'block';
    } else {
      noCategoryMsg.style.display = 'none';
    }
  }
}
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // 1. Elements
    const titleInput = document.getElementById('title');
    const priceInput = document.getElementById('starting_price');
    const catDropdown = document.getElementById('category_id');
    const conditionDropdown = document.getElementById('condition');
    const mainImageInput = document.getElementById('main_image');
    const startTimeInput = document.getElementById('start_time');
    const endTimeInput = document.getElementById('end_time');

    const previewTitle = document.getElementById('previewTitle');
    const previewPrice = document.getElementById('previewPrice');
    const previewCat = document.getElementById('previewCat');
    const previewCondition = document.getElementById('previewCondition');
    const previewImg = document.getElementById('previewImgMain');
    const previewImgPlaceholder = document.getElementById('previewImgPlaceholder');
    const previewStartTime = document.getElementById('previewStartTime');
    const previewEndTime = document.getElementById('previewEndTime');

    // 2. Text Update
    function updateLivePreview() {
      previewTitle.innerText = titleInput.value ? titleInput.value : 'Your Product Title...';
      let priceVal = parseFloat(priceInput.value);
      previewPrice.innerText = !isNaN(priceVal) ? '$' + priceVal.toLocaleString('en-US', {
        minimumFractionDigits: 2
      }) : '$0.00';
      previewCat.innerText = catDropdown.value ? catDropdown.options[catDropdown.selectedIndex].text : 'Category';
      previewCondition.innerHTML = conditionDropdown.value ? '<i class="bi bi-star-fill text-warning"></i> ' + conditionDropdown.options[conditionDropdown.selectedIndex].text : '<i class="bi bi-star"></i> Condition';
    }

    titleInput.addEventListener('input', updateLivePreview);
    priceInput.addEventListener('input', updateLivePreview);
    catDropdown.addEventListener('change', updateLivePreview);
    conditionDropdown.addEventListener('change', updateLivePreview);

    // 3. Main Image Upload
    mainImageInput.addEventListener('change', function(event) {
      const file = event.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById('mainImageThumb').src = e.target.result;
          document.getElementById('mainImagePlaceholder').classList.add('d-none');
          document.getElementById('mainImagePlaceholder').classList.remove('d-flex');
          document.getElementById('mainImagePreviewArea').classList.remove('d-none');

          previewImg.src = e.target.result;
          previewImg.style.display = 'block';
          previewImgPlaceholder.style.display = 'none';
          previewImgPlaceholder.classList.remove('d-flex');
        }
        reader.readAsDataURL(file);
      }
    });

    // 4. Gallery Images Upload
    const galleryInput = document.getElementById('gallery_images');
    const galleryContainer = document.getElementById('galleryPreviewContainer');
    let galleryDataTransfer = new DataTransfer();

    galleryInput.addEventListener('change', function(event) {
      const files = event.target.files;
      if (galleryDataTransfer.items.length + files.length > 3) {
        alert('You can only upload a maximum of 3 gallery images.');
        galleryInput.value = '';
        return;
      }
      for (let i = 0; i < files.length; i++) {
        galleryDataTransfer.items.add(files[i]);
      }
      galleryInput.files = galleryDataTransfer.files;
      renderGalleryPreviews();
    });

    function renderGalleryPreviews() {
      galleryContainer.innerHTML = '';
      const files = galleryInput.files;
      for (let i = 0; i < files.length; i++) {
        const file = files[i];
        const reader = new FileReader();
        reader.onload = function(e) {
          const imgBox = document.createElement('div');
          imgBox.className = 'position-relative border rounded-2 overflow-hidden shadow-sm';
          imgBox.style.width = '70px';
          imgBox.style.height = '70px';
          imgBox.innerHTML = `
                    <img src="${e.target.result}" class="w-100 h-100 object-fit-cover">
                    <button type="button" class="btn btn-danger btn-sm position-absolute d-flex align-items-center justify-content-center p-0" 
                            style="top: 2px; right: 2px; width: 20px; height: 20px; border-radius: 50%; font-size: 10px;" 
                            onclick="removeGalleryImage(${i}, event)"><i class="bi bi-x"></i></button>
                `;
          galleryContainer.appendChild(imgBox);
        }
        reader.readAsDataURL(file);
      }
    }

    window.removeMainImage = function(event) {
      event.stopPropagation();
      mainImageInput.value = "";
      document.getElementById('mainImageThumb').src = "";
      document.getElementById('mainImagePreviewArea').classList.add('d-none');
      document.getElementById('mainImagePlaceholder').classList.remove('d-none');
      document.getElementById('mainImagePlaceholder').classList.add('d-flex');
      previewImg.src = '';
      previewImg.style.display = 'none';
      previewImgPlaceholder.style.display = 'flex';
      previewImgPlaceholder.classList.add('d-flex');
    };

    window.removeGalleryImage = function(index, event) {
      event.stopPropagation();
      const dt = new DataTransfer();
      const files = galleryInput.files;
      for (let i = 0; i < files.length; i++) {
        if (i !== index) dt.items.add(files[i]);
      }
      galleryDataTransfer = dt;
      galleryInput.files = galleryDataTransfer.files;
      renderGalleryPreviews();
    };

    // 5. Date & Time Config
    function formatDateTimeForPreview(dateString) {
      if (!dateString) return "Not set";
      const dateObj = new Date(dateString);
      return dateObj.toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      });
    }

    let now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    startTimeInput.min = now.toISOString().slice(0, 16);

    startTimeInput.addEventListener('change', function() {
      endTimeInput.min = this.value;
      previewStartTime.innerText = formatDateTimeForPreview(this.value);
    });
    endTimeInput.addEventListener('change', function() {
      previewEndTime.innerText = formatDateTimeForPreview(this.value);
    });

    // 6. Dynamic Countdown Timer (Preview Form)
    const timerBox = document.getElementById('previewTimerBox');
    const timerLabel = document.getElementById('timerLabel');
    const tDays = document.getElementById('timerDays');
    const tHours = document.getElementById('timerHours');
    const tMins = document.getElementById('timerMins');
    const tSecs = document.getElementById('timerSecs');
    let countdownInterval;

    function updateLiveTimer() {
      if (countdownInterval) clearInterval(countdownInterval);
      const startVal = startTimeInput.value;
      const endVal = endTimeInput.value;

      if (startVal && endVal) {
        timerBox.classList.remove('d-none');
        const startDate = new Date(startVal).getTime();
        const endDate = new Date(endVal).getTime();

        countdownInterval = setInterval(function() {
          const now = new Date().getTime();
          let targetDate;

          if (now < startDate) {
            targetDate = startDate;
            timerLabel.innerText = "STARTS IN";
            timerLabel.classList.remove('text-warning');
            timerLabel.classList.add('text-light');
          } else if (now >= startDate && now < endDate) {
            targetDate = endDate;
            timerLabel.innerText = "ENDS IN";
            timerLabel.classList.remove('text-light');
            timerLabel.classList.add('text-warning');
          } else {
            clearInterval(countdownInterval);
            timerLabel.innerText = "AUCTION ENDED";
            tDays.innerText = "00";
            tHours.innerText = "00";
            tMins.innerText = "00";
            tSecs.innerText = "00";
            return;
          }

          const distance = targetDate - now;
          const days = Math.floor(distance / (1000 * 60 * 60 * 24));
          const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
          const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
          const seconds = Math.floor((distance % (1000 * 60)) / 1000);

          tDays.innerText = String(days).padStart(2, '0');
          tHours.innerText = String(hours).padStart(2, '0');
          tMins.innerText = String(minutes).padStart(2, '0');
          tSecs.innerText = String(seconds).padStart(2, '0');
        }, 1000);
      } else {
        timerBox.classList.add('d-none');
      }
    }

    startTimeInput.addEventListener('change', updateLiveTimer);
    endTimeInput.addEventListener('change', updateLiveTimer);
  });

  // 7. Validation Functions
  function validateAndNext(currentStepId, nextTabId) {
    const currentStep = document.getElementById(currentStepId);
    const requiredFields = currentStep.querySelectorAll('[required]');
    let isValid = true;
    for (let i = 0; i < requiredFields.length; i++) {
      if (!requiredFields[i].checkValidity()) {
        requiredFields[i].reportValidity();
        isValid = false;
        break;
      }
    }
    if (isValid) {
      const nextTabBtn = document.getElementById(nextTabId);
      nextTabBtn.removeAttribute('disabled');
      nextTabBtn.click();
    }
  }

  function validateFinalStep(event) {
    const startVal = document.getElementById('start_time').value;
    const endVal = document.getElementById('end_time').value;

    if (startVal && endVal) {
      const start = new Date(startVal);
      const end = new Date(endVal);
      const now = new Date();

      if (start < now) {
        alert("Start time cannot be in the past! Please select a valid time.");
        event.preventDefault();
        return false;
      }
      if (end <= start) {
        alert("End time must be after the Start time!");
        event.preventDefault();
        return false;
      }
      const diffDays = Math.abs(end - start) / (1000 * 60 * 60 * 24);
      if (diffDays > 7) {
        alert("Auction duration cannot exceed 7 days! Please adjust the End Time.");
        event.preventDefault();
        return false;
      }
    }
    return true;
  }

  // 8. Live Auction Product Card Countdown Timers
  document.addEventListener('DOMContentLoaded', function() {
    const cardTimers = document.querySelectorAll('.countdown');

    function updateCardTimers() {
      const now = new Date().getTime();

      cardTimers.forEach(timer => {
        const rawTime = timer.getAttribute('data-endtime');
        if (!rawTime) return;

        const endTime = new Date(rawTime.replace(' ', 'T')).getTime();
        const distance = endTime - now;

        if (isNaN(endTime)) {
          timer.innerText = "Invalid Time";
          return;
        }

        if (distance <= 0) {
          timer.innerText = "Ended";
          return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        const h = String(hours + (days * 24)).padStart(2, '0');
        const m = String(minutes).padStart(2, '0');
        const s = String(seconds).padStart(2, '0');

        timer.innerText = `${h}h : ${m}m : ${s}s`;
      });
    }

    if (cardTimers.length > 0) {
      updateCardTimers();
      setInterval(updateCardTimers, 1000);
    }
  });
</script>

<script>
function filterFeatured(filterType, clickedBtn) {
  // 1. Active button style toggle
  document.querySelectorAll('.featured-filter-btn').forEach(btn => {
    btn.classList.remove('btn-teal');
    btn.classList.add('btn-outline-secondary');
  });
  clickedBtn.classList.remove('btn-outline-secondary');
  clickedBtn.classList.add('btn-teal');

  const items = document.querySelectorAll('.featured-item');
  const noMsg = document.getElementById('noFeaturedProducts');
  let visibleCount = 0;

  // 2. Show/Hide cards
  items.forEach(item => {
    const isToday = item.getAttribute('data-today');
    const isThisWeek = item.getAttribute('data-week');

    if (
      filterType === 'all' ||
      (filterType === 'today' && isToday === 'yes') ||
      (filterType === 'week' && isThisWeek === 'yes')
    ) {
      item.style.display = 'block';
      visibleCount++;
    } else {
      item.style.display = 'none';
    }
  });

  // 3. Empty state toggle
  if (noMsg) {
    noMsg.style.display = (items.length > 0 && visibleCount === 0) ? 'block' : 'none';
  }
}
</script>
<!-- Custom JS -->
<script src="{{ asset('asset/js/buyerseller/home.js') }}"></script>
@endsection