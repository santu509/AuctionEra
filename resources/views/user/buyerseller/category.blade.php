@extends('layouts.app')

@section('content')
<div class="ae-cat-page">

  <!-- ================= 1. HERO HEADER ================= -->
  <section class="ae-cat-hero py-4 py-md-5">
    <div class="container position-relative z-1">
      <div class="row align-items-center g-4">
        <div class="col-lg-8">
          <span class="ae-hero-badge text-uppercase fw-semibold mb-3 d-inline-flex align-items-center gap-2">
            <i class="bi bi-grid-1x2-fill"></i> Marketplace Directory
          </span>
          <h1 class="display-6 fw-bold text-white mb-2">Explore Classified Categories</h1>
          <p class="text-white-50 mb-0" style="max-width: 600px;">
            Browse authenticated auction lots classified across specialized categories—track live bidding, upcoming releases, and archived sales.
          </p>
        </div>

        <!-- Right Stats Box -->
        <div class="col-lg-4">
          <div class="ae-hero-stats d-flex align-items-center justify-content-around p-3 rounded-4">
            <div class="text-center px-2">
              <div class="fs-3 fw-bold text-white">{{ $categories->count() }}</div>
              <div class="small text-white-50">Categories</div>
            </div>
            <div class="vr bg-white opacity-25"></div>
            <div class="text-center px-2">
              <div class="fs-3 fw-bold text-teal-light">{{ $totalProducts }}</div>
              <div class="small text-white-50">Total Products</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= 1B. HORIZONTAL CATEGORY CARDS CAROUSEL ================= -->
  @if($categories->isNotEmpty())
    <section class="ae-cat-showcase py-4 bg-white border-bottom">
      <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
          <div>
            <h2 class="h5 fw-bold text-dark mb-0">Browse by Category</h2>
            <p class="text-muted small mb-0 d-none d-sm-block">Select a category card to filter auction lots below.</p>
            <p class="text-muted small mb-0 d-sm-none">Swipe horizontally to browse categories.</p>
          </div>

          <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <span id="aeCatSliderCounter" class="ae-slider-counter d-md-none">
              1 / {{ $categories->count() }}
            </span>
            <button type="button" id="aeCatPrevBtn" class="ae-cat-nav-btn" aria-label="Previous categories">
              <i class="bi bi-chevron-left"></i>
            </button>
            <button type="button" id="aeCatNextBtn" class="ae-cat-nav-btn" aria-label="Next categories">
              <i class="bi bi-chevron-right"></i>
            </button>
          </div>
        </div>

        <div id="aeCatSliderTrack" class="ae-cat-slider-track" role="region" aria-label="Auction categories">
          @foreach($categories as $category)
            <button type="button"
              class="ae-cat-slider-card text-start {{ $selectedCategoryId == $category->id ? 'active' : '' }}"
              data-category="cat-{{ $category->id }}">
              <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <div class="ae-block-icon rounded-circle d-inline-flex align-items-center justify-content-center">
                  @if(!empty($category->image))
                    <img src="{{ asset('uploads/profiles/' . $category->image) }}" alt="{{ $category->name }}" class="ae-cat-img">
                  @else
                    <i class="{{ $category->icon ?? 'bi bi-grid' }} fs-4"></i>
                  @endif
                </div>
                <span class="ae-count-tag">
                  {{ $category->products_count }} {{ $category->products_count == 1 ? 'Lot' : 'Lots' }}
                </span>
              </div>

              <h3 class="h6 fw-bold text-dark mb-1 text-truncate">{{ $category->name }}</h3>
              <p class="text-muted small mb-0 ae-cat-card-desc">
                {{ $category->description ?: 'Curated and verified auction items under ' . $category->name . '.' }}
              </p>
            </button>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  <!-- ================= 2. CLASSIFIER FILTER & SEARCH BAR ================= -->
  <section class="ae-filter-bar sticky-top bg-white border-bottom shadow-sm py-3">
    <div class="container">
      <div class="row g-2 g-lg-3 align-items-center">

        <!-- Category Pills (Horizontal Scrollable) -->
        <div class="col-12 col-lg-7">
          <div class="d-flex align-items-center gap-2 overflow-auto ae-pills-scroll pb-1">
            <button type="button"
              class="ae-filter-pill {{ empty($selectedCategoryId) ? 'active' : '' }}"
              data-category="all">
              All Categories <span class="ms-1 opacity-75">({{ $totalProducts }})</span>
            </button>

            @foreach($categories as $category)
              <button type="button"
                class="ae-filter-pill {{ $selectedCategoryId == $category->id ? 'active' : '' }}"
                data-category="cat-{{ $category->id }}">
                {{ $category->name }} <span class="ms-1 opacity-75">({{ $category->products_count }})</span>
              </button>
            @endforeach
          </div>
        </div>

        <!-- Status Filter + Search Input -->
        <div class="col-12 col-lg-5">
          <div class="ae-controls-wrap d-flex flex-column flex-sm-row gap-2 justify-content-lg-end">
            <select id="aeStatusFilter" class="form-select form-select-sm ae-select-input" aria-label="Filter by auction status">
              <option value="all">All Status</option>
              <option value="live">Live Auctions</option>
              <option value="upcoming">Upcoming</option>
              <option value="ended">Ended / Past</option>
            </select>

            <div class="input-group input-group-sm ae-search-group">
              <span class="input-group-text bg-light border-end-0 text-muted">
                <i class="bi bi-search"></i>
              </span>
              <input
                type="search"
                id="aeProductSearch"
                class="form-control bg-light border-start-0 border-end-0 shadow-none"
                placeholder="Search products, keywords..."
                autocomplete="off"
                aria-label="Search auction products">
              <button
                type="button"
                id="aeClearSearch"
                class="input-group-text bg-light border-start-0 text-muted d-none"
                aria-label="Clear search">
                <i class="bi bi-x-lg" style="font-size: 0.72rem;"></i>
              </button>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= 3. PRODUCTS CATALOG SECTION ================= -->
  <section class="py-4 py-md-5" id="aeCatalogSection">
    <div class="container">

      <!-- Active Search / Filter Feedback -->
      <div id="aeSearchMeta" class="d-none align-items-center justify-content-between flex-wrap gap-2 mb-4 px-3 py-2 rounded-3 bg-white border">
        <span class="small text-muted" id="aeSearchMetaText"></span>
        <button type="button" id="aeQuickResetBtn" class="btn btn-link btn-sm text-teal text-decoration-none fw-semibold p-0">
          Clear filters
        </button>
      </div>

      <!-- ===== 3A. UNIFIED "ALL CATEGORIES" PAGINATED VIEW ===== -->
      <div id="aeAllCategoriesView" class="{{ empty($selectedCategoryId) && $categories->isNotEmpty() ? '' : 'd-none' }}">
        <div class="ae-all-header d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 p-md-4 rounded-4 mb-4">
          <div class="d-flex align-items-center gap-3 min-w-0">
            <div class="ae-block-icon rounded-circle d-inline-flex align-items-center justify-content-center">
              <i class="bi bi-collection-fill fs-5"></i>
            </div>
            <div class="min-w-0">
              <div class="d-flex align-items-center gap-2 flex-wrap">
                <h3 class="h4 fw-bold mb-0 text-dark">All Auction Lots</h3>
                <span id="aeAllRangeBadge" class="ae-count-tag">Showing 0 lots</span>
              </div>
              <p class="text-muted small mb-0 mt-1">
                Browse verified lots across every category in one unified view.
              </p>
            </div>
          </div>

          <!-- Top Left / Right Navigation Arrows -->
          <div id="aeAllNavTop" class="ae-all-nav-controls d-none align-items-center gap-2 flex-shrink-0">
            <span id="aeAllPageLabelTop" class="ae-page-pill">Page 1 of 1</span>
            <button type="button" id="aeAllPrevBtn" class="ae-all-nav-btn" aria-label="Previous products">
              <i class="bi bi-chevron-left"></i>
            </button>
            <button type="button" id="aeAllNextBtn" class="ae-all-nav-btn" aria-label="Next products">
              <i class="bi bi-chevron-right"></i>
            </button>
          </div>
        </div>

        <!-- Unified Grid: 4x2 Desktop (8), 2x2 Tablet (4), 1x1 Mobile (1) -->
        <div id="aeAllProductsGrid" class="ae-all-products-grid" aria-live="polite"></div>

        <!-- Bottom Left / Right Navigation Bar -->
        <div id="aeAllNavBottom" class="ae-all-nav-bottom d-none align-items-center justify-content-between flex-wrap gap-3 mt-4 pt-3 border-top">
          <span id="aeAllPageSummaryBottom" class="small text-muted fw-medium"></span>
          <div class="d-flex align-items-center gap-2">
            <button type="button" id="aeAllPrevBtnBottom" class="ae-all-nav-btn-wide" aria-label="Previous products">
              <i class="bi bi-chevron-left"></i>
              <span>Previous</span>
            </button>
            <span id="aeAllPageLabelBottom" class="ae-page-pill">1 / 1</span>
            <button type="button" id="aeAllNextBtnBottom" class="ae-all-nav-btn-wide" aria-label="Next products">
              <span>Next</span>
              <i class="bi bi-chevron-right"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- ===== 3B. CATEGORY-SPECIFIC SECTIONS (WHEN A SPECIFIC CATEGORY IS SELECTED) ===== -->
      <div id="aeCategorySectionsWrap" class="{{ empty($selectedCategoryId) && $categories->isNotEmpty() ? 'd-none' : '' }}">
        @forelse($categories as $category)
          <div class="ae-category-block mb-5 {{ !empty($selectedCategoryId) && $selectedCategoryId != $category->id ? 'd-none' : '' }}"
               data-block-category="cat-{{ $category->id }}">

            <!-- Category Section Header -->
            <div class="ae-block-header d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 p-md-4 rounded-4 mb-4">
              <div class="d-flex align-items-center gap-3 min-w-0">
                <div class="ae-block-icon rounded-circle d-inline-flex align-items-center justify-content-center">
                  @if(!empty($category->image))
                    <img src="{{ asset('uploads/profiles/' . $category->image) }}" alt="{{ $category->name }}" class="ae-cat-img">
                  @else
                    <i class="{{ $category->icon ?? 'bi bi-grid' }} fs-4"></i>
                  @endif
                </div>
                <div class="min-w-0">
                  <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h3 class="h4 fw-bold mb-0 text-dark">{{ $category->name }}</h3>
                    <span class="ae-count-tag">
                      {{ $category->products_count }} {{ $category->products_count == 1 ? 'Product' : 'Products' }}
                    </span>
                  </div>
                  <p class="text-muted small mb-0 mt-1">
                    {{ $category->description ?: 'Curated and verified auction items under ' . $category->name . '.' }}
                  </p>
                </div>
              </div>

              <!-- Mobile-Only Top Left / Right Navigation Arrows (Per Category) -->
              <div class="ae-cat-mobile-nav-top d-none align-items-center gap-2 flex-shrink-0">
                <span class="ae-page-pill ae-cat-page-label-top">1 / 1</span>
                <button type="button" class="ae-all-nav-btn ae-cat-prev-btn" aria-label="Previous product in {{ $category->name }}">
                  <i class="bi bi-chevron-left"></i>
                </button>
                <button type="button" class="ae-all-nav-btn ae-cat-next-btn" aria-label="Next product in {{ $category->name }}">
                  <i class="bi bi-chevron-right"></i>
                </button>
              </div>
            </div>

            <!-- Products Grid Under This Category -->
            @if($category->products->isNotEmpty())
              <div class="row g-3 g-md-4 ae-products-grid" aria-live="polite">
                @foreach($category->products as $product)
                  @php
                    $startTime = \Carbon\Carbon::parse($product->start_time, 'Asia/Kolkata');
                    $endTime   = \Carbon\Carbon::parse($product->end_time, 'Asia/Kolkata');

                    if ($product->status === 'ACTIVE' && $startTime <= $currentTime && $endTime >= $currentTime) {
                        $auctionState = 'live';
                        $stateLabel   = 'Live Now';
                    } elseif ($product->status === 'ACTIVE' && $startTime > $currentTime) {
                        $auctionState = 'upcoming';
                        $stateLabel   = 'Upcoming';
                    } else {
                        $auctionState = 'ended';
                        $stateLabel   = 'Ended';
                    }

                    $productName        = $product->title ?? $product->name ?? 'Untitled Lot';
                    $productPrice       = $product->current_bid ?? $product->starting_price ?? $product->base_price ?? 0;
                    $startingPrice      = $product->starting_price ?? $product->base_price ?? $productPrice;
                    $productImg         = $product->main_image ?? null;
                    $productDescription = trim(strip_tags((string) ($product->description ?? ''))) ?: 'No additional description is available for this auction lot.';

                    // Collect main image + optional gallery images safely
                    $modalImages = [];
                    if (!empty($productImg)) {
                        $modalImages[] = asset('storage/' . $productImg);
                    }
                    $extraImages = $product->images ?? $product->gallery ?? null;
                    if (is_string($extraImages)) {
                        $decodedImages = json_decode($extraImages, true);
                        if (is_array($decodedImages)) {
                            $extraImages = $decodedImages;
                        }
                    }
                    if (is_iterable($extraImages)) {
                        foreach ($extraImages as $imgItem) {
                            $imgPath = is_string($imgItem)
                                ? $imgItem
                                : (is_array($imgItem)
                                    ? ($imgItem['image'] ?? $imgItem['path'] ?? $imgItem['url'] ?? null)
                                    : ($imgItem->image ?? $imgItem->path ?? $imgItem->image_path ?? null));
                            if (!empty($imgPath)) {
                                $resolvedUrl = str_starts_with($imgPath, 'http')
                                    ? $imgPath
                                    : asset('storage/' . ltrim($imgPath, '/'));
                                if (!in_array($resolvedUrl, $modalImages, true)) {
                                    $modalImages[] = $resolvedUrl;
                                }
                            }
                        }
                    }

                    // Comprehensive search index
                    $searchKeywords = implode(' ', array_filter([
                        $productName,
                        $category->name ?? '',
                        $productDescription,
                        $stateLabel,
                        $auctionState === 'upcoming' ? 'coming soon' : '',
                        $auctionState,
                        $product->keywords ?? null,
                        $product->tags ?? null,
                        $product->brand ?? null,
                    ]));
                  @endphp

                  <div class="col-12 col-sm-6 col-lg-4 col-xl-3 ae-product-col"
                       data-product-id="{{ $product->id }}"
                       data-status="{{ $auctionState }}"
                       data-title="{{ strtolower($productName) }}"
                       data-search="{{ strtolower($searchKeywords) }}">
                    <div class="ae-prod-card h-100 d-flex flex-column justify-content-between">

                      <div>
                        <!-- Product Image + Status Badge + Favorite Button -->
                        <div class="ae-prod-img-wrap position-relative">
                          @if(!empty($productImg))
                            <img src="{{ asset('storage/' . $productImg) }}" alt="{{ $productName }}" class="ae-prod-img" loading="lazy">
                          @else
                            <div class="ae-prod-placeholder d-flex flex-column align-items-center justify-content-center text-muted">
                              <i class="bi bi-image fs-2 mb-1"></i>
                              <span class="small">No Image</span>
                            </div>
                          @endif

                          <!-- Dynamic Status Badge (Top-Left) -->
                          <span class="ae-state-badge ae-state-{{ $auctionState }}">
                            @if($auctionState === 'live')
                              <span class="ae-pulse-dot me-1"></span>
                            @endif
                            {{ $stateLabel }}
                          </span>

                          <!-- Favorite Heart Button (Top-Right) -->
                          <button type="button"
                            class="ae-fav-btn"
                            data-product-id="{{ $product->id }}"
                            aria-label="Add {{ $productName }} to favorites"
                            aria-pressed="false"
                            title="Add to Favorites">
                            <i class="bi bi-heart"></i>
                          </button>
                        </div>

                        <!-- Product Details -->
                        <div class="p-3">
                          <span class="ae-prod-cat-tag text-uppercase">{{ $category->name }}</span>
                          <h6 class="fw-bold text-dark mt-1 mb-2 ae-prod-title">{{ $productName }}</h6>

                          <div class="d-flex align-items-center justify-content-between gap-2 pt-2 border-top">
                            <div class="min-w-0">
                              <small class="text-muted d-block" style="font-size: 0.7rem;">
                                {{ $auctionState === 'live' ? 'Current Bid' : ($auctionState === 'upcoming' ? 'Starting Bid' : 'Final / Base Price') }}
                              </small>
                              <span class="fw-bold text-teal fs-6">₹{{ number_format($productPrice, 2) }}</span>
                            </div>

                            <div class="text-end flex-shrink-0">
                              <small class="text-muted d-block" style="font-size: 0.7rem;">
                                {{ $auctionState === 'upcoming' ? 'Starts' : ($auctionState === 'live' ? 'Ends' : 'Closed') }}
                              </small>
                              <span class="small fw-semibold text-dark">
                                {{ $auctionState === 'upcoming' ? $startTime->format('d M, h:i A') : $endTime->format('d M, Y') }}
                              </span>
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- Card Action Footer -->
                      <div class="px-3 pb-3">
                        @if($auctionState === 'live')
                          <a href="#" class="btn w-100 btn-sm fw-semibold ae-btn-live">
                            <i class="bi bi-hammer me-1"></i> Place Bid
                          </a>
                        @else
                          <button type="button"
                            class="btn w-100 btn-sm fw-semibold ae-btn-outline ae-view-details-btn"
                            data-name="{{ $productName }}"
                            data-category="{{ $category->name }}"
                            data-description="{{ $productDescription }}"
                            data-starting-price="₹{{ number_format($startingPrice, 2) }}"
                            data-status-key="{{ $auctionState }}"
                            data-status-label="{{ $auctionState === 'upcoming' ? 'Coming Soon' : 'Ended' }}"
                            data-start-time="{{ $startTime->format('d M Y, h:i A') }}"
                            data-end-time="{{ $endTime->format('d M Y, h:i A') }}"
                            data-images="{{ json_encode($modalImages) }}">
                            @if($auctionState === 'upcoming')
                              <i class="bi bi-eye me-1"></i> View Lot
                            @else
                              <i class="bi bi-eye me-1"></i> View Details
                            @endif
                          </button>
                        @endif
                      </div>

                    </div>
                  </div>
                @endforeach
              </div>

              <!-- Mobile-Only Bottom Left / Right Navigation Bar (Per Category) -->
              <div class="ae-cat-mobile-nav-bottom d-none align-items-center justify-content-between flex-wrap gap-3 mt-4 pt-3 border-top">
                <span class="small text-muted fw-medium ae-cat-page-summary-bottom"></span>
                <div class="d-flex align-items-center gap-2">
                  <button type="button" class="ae-all-nav-btn-wide ae-cat-prev-btn-bottom" aria-label="Previous product in {{ $category->name }}">
                    <i class="bi bi-chevron-left"></i>
                    <span>Previous</span>
                  </button>
                  <span class="ae-page-pill ae-cat-page-label-bottom">1 / 1</span>
                  <button type="button" class="ae-all-nav-btn-wide ae-cat-next-btn-bottom" aria-label="Next product in {{ $category->name }}">
                    <span>Next</span>
                    <i class="bi bi-chevron-right"></i>
                  </button>
                </div>
              </div>
            @else
              <!-- Empty Products State for This Category -->
              <div class="text-center py-4 px-3 bg-white rounded-4 border border-dashed">
                <i class="bi bi-box2 text-muted fs-3 d-block mb-1"></i>
                <p class="text-muted small mb-0">No products listed under <strong>{{ $category->name }}</strong> yet.</p>
              </div>
            @endif

          </div>
        @empty
          <div class="text-center py-5 bg-white rounded-4 border">
            <i class="bi bi-folder-x fs-1 text-muted d-block mb-2"></i>
            <h5 class="fw-bold">No Categories Found</h5>
            <p class="text-muted small mb-0">Active categories will appear here once added.</p>
          </div>
        @endforelse
      </div>

      <!-- Empty Filter / Search Result Message -->
      <div id="aeNoMatchBox" class="text-center py-5 px-3 bg-white rounded-4 border d-none">
        <i class="bi bi-search fs-1 text-muted d-block mb-2"></i>
        <h6 class="fw-bold text-dark mb-1" id="aeNoMatchTitle">No Matching Products Found</h6>
        <p id="aeNoMatchDesc" class="text-muted small mb-3">Try changing the category, status filter, or search keyword.</p>
        <button type="button" id="aeResetFilters" class="btn btn-sm ae-btn-live px-4 rounded-pill">Reset Filters</button>
      </div>

    </div>
  </section>

  <!-- ================= 4. AUCTION DETAILS MODAL (READ-ONLY) ================= -->
  <div class="modal fade" id="aeAuctionDetailsModal" tabindex="-1" aria-labelledby="aeModalProductName" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">

        <div class="modal-header ae-modal-header border-bottom bg-info">
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <span id="aeModalCategory" class="ae-prod-cat-tag text-uppercase"></span>
            <span id="aeModalStatusBadge" class="ae-state-badge position-static"></span>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body p-3 p-md-4">
          <div class="row g-4">
            <!-- Left: Product Image Gallery -->
            <div class="col-12 col-md-5">
              <div class="ae-modal-img-stage rounded-4 overflow-hidden bg-light d-flex align-items-center justify-content-center">
                <img id="aeModalMainImg" src="" alt="Product image" class="ae-modal-main-img d-none">
                <div id="aeModalImgPlaceholder" class="text-center text-muted p-4 d-none">
                  <i class="bi bi-image fs-1 d-block mb-1"></i>
                  <span class="small">No Image Available</span>
                </div>
              </div>
              <div id="aeModalThumbs" class="d-flex gap-2 mt-2 overflow-auto pb-1 d-none"></div>
            </div>

            <!-- Right: Complete Read-Only Details -->
            <div class="col-12 col-md-7">
              <h4 id="aeModalProductName" class="fw-bold text-dark mb-2"></h4>

              <div class="ae-modal-price-box p-3 rounded-3 mb-3">
                <span class="text-muted d-block" style="font-size: 0.75rem;">Starting Price</span>
                <span id="aeModalStartingPrice" class="fs-4 fw-bold text-teal"></span>
              </div>

              <div class="mb-3">
                <h6 class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.08em;">
                  Description
                </h6>
                <p id="aeModalDescription" class="text-secondary small mb-0 ae-modal-desc"></p>
              </div>

              <div class="row g-2 pt-2 border-top">
                <div class="col-6">
                  <div class="ae-modal-meta-item p-2 rounded-3">
                    <small class="text-muted d-block" style="font-size: 0.7rem;">Auction Status</small>
                    <span id="aeModalStatusText" class="small fw-semibold text-dark"></span>
                  </div>
                </div>
                <div class="col-6">
                  <div class="ae-modal-meta-item p-2 rounded-3">
                    <small class="text-muted d-block" style="font-size: 0.7rem;">Start Time</small>
                    <span id="aeModalStartTime" class="small fw-semibold text-dark"></span>
                  </div>
                </div>
                <div class="col-12">
                  <div class="ae-modal-meta-item p-2 rounded-3">
                    <small class="text-muted d-block" style="font-size: 0.7rem;">End Time</small>
                    <span id="aeModalEndTime" class="small fw-semibold text-dark"></span>
                  </div>
                </div>
              </div>

              <div class="ae-readonly-note d-flex align-items-center gap-2 mt-3 p-2 px-3 rounded-3 small">
                <i class="bi bi-info-circle-fill text-teal flex-shrink-0"></i>
                <span>View-only lot summary. Bidding is unavailable for this auction status.</span>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer border-top bg-light">
          <button type="button"
    class="btn btn-sm px-4"
    style="background:#dc2626; color:#fff; border:1px solid #dc2626; border-radius:8px; font-weight:600; transition:all 0.25s ease;"
    data-bs-dismiss="modal">
    Close
</button>
        </div>

      </div>
    </div>
  </div>

</div>

<style>
  .ae-cat-page {
    background-color: #f8fafc;
    min-height: 100vh;
    overflow-x: clip;
  }

  .min-w-0 {
    min-width: 0;
  }

  /* Hero Section */
  .ae-cat-hero {
    background: linear-gradient(135deg, #0f172a 0%, #115e59 65%, #0d9488 100%);
  }

  .ae-hero-badge {
    font-size: 0.72rem;
    letter-spacing: 0.12em;
    color: #5eead4;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 0.35rem 0.9rem;
    border-radius: 50px;
  }

  .ae-hero-stats {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.18);
  }

  .text-teal-light {
    color: #5eead4;
  }

  .text-teal {
    color: #0d9488;
  }

  /* Category Cards Horizontal Carousel & Pagination Controls */
  .ae-cat-nav-btn,
  .ae-all-nav-btn {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    border: 1px solid rgba(15, 23, 42, 0.14);
    background: #ffffff;
    color: #0f172a;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    cursor: pointer;
  }

  .ae-cat-nav-btn:hover:not(:disabled),
  .ae-all-nav-btn:hover:not(:disabled) {
    border-color: #0d9488;
    background: #f0fdfa;
    color: #0f766e;
    box-shadow: 0 4px 12px rgba(13, 148, 136, 0.16);
  }

  .ae-cat-nav-btn:disabled,
  .ae-all-nav-btn:disabled,
  .ae-all-nav-btn-wide:disabled {
    opacity: 0.38;
    cursor: not-allowed;
    pointer-events: none;
  }

  .ae-all-nav-btn-wide {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.45rem 0.95rem;
    border-radius: 50px;
    border: 1px solid rgba(15, 23, 42, 0.14);
    background: #ffffff;
    color: #0f172a;
    font-size: 0.82rem;
    font-weight: 600;
    transition: all 0.2s ease;
    cursor: pointer;
  }

  .ae-all-nav-btn-wide:hover:not(:disabled) {
    border-color: #0d9488;
    background: #f0fdfa;
    color: #0f766e;
    box-shadow: 0 4px 12px rgba(13, 148, 136, 0.15);
  }

  .ae-slider-counter,
  .ae-page-pill {
    font-size: 0.78rem;
    font-weight: 600;
    color: #475569;
    background: #f1f5f9;
    padding: 0.3rem 0.75rem;
    border-radius: 50px;
    white-space: nowrap;
  }

  .ae-cat-slider-track {
    display: flex;
    gap: 1rem;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scroll-behavior: smooth;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
    padding: 4px 0 8px;
  }

  .ae-cat-slider-track::-webkit-scrollbar {
    display: none;
  }

  /* Mobile: strictly 1 category card visible at a time */
  .ae-cat-slider-card {
    flex: 0 0 100%;
    max-width: 100%;
    scroll-snap-align: start;
    scroll-snap-stop: always;
    background: #ffffff;
    border: 1px solid rgba(15, 23, 42, 0.1);
    border-radius: 16px;
    padding: 1.15rem;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease;
    cursor: pointer;
  }

  .ae-cat-slider-card:hover {
    transform: translateY(-3px);
    border-color: rgba(13, 148, 136, 0.45);
    box-shadow: 0 10px 24px rgba(13, 148, 136, 0.1);
  }

  .ae-cat-slider-card.active {
    border-color: #0d9488;
    background: #f0fdfa;
    box-shadow: 0 8px 22px rgba(13, 148, 136, 0.16);
  }

  .ae-cat-card-desc {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.45;
  }

  /* Tablet: 2 category cards visible */
  @media (min-width: 768px) {
    .ae-cat-slider-card {
      flex: 0 0 calc((100% - 1rem) / 2);
      max-width: calc((100% - 1rem) / 2);
    }
  }

  /* Desktop: maximum 4 category cards visible at a time */
  @media (min-width: 992px) {
    .ae-cat-slider-card {
      flex: 0 0 calc((100% - 3rem) / 4);
      max-width: calc((100% - 3rem) / 4);
    }
  }

  /* Sticky Filter Bar */
  .ae-filter-bar {
    z-index: 1010;
  }

  .ae-pills-scroll {
    scrollbar-width: none;
    -webkit-overflow-scrolling: touch;
  }

  .ae-pills-scroll::-webkit-scrollbar {
    display: none;
  }

  .ae-filter-pill {
    border: 1px solid rgba(15, 23, 42, 0.12);
    background: #ffffff;
    color: #334155;
    font-size: 0.82rem;
    font-weight: 600;
    padding: 0.45rem 1rem;
    border-radius: 50px;
    white-space: nowrap;
    flex-shrink: 0;
    transition: all 0.22s ease;
  }

  .ae-filter-pill:hover {
    border-color: #0d9488;
    color: #0f766e;
  }

  .ae-filter-pill.active {
    background: #0d9488;
    border-color: #0d9488;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(13, 148, 136, 0.25);
  }

  .ae-select-input {
    width: 100%;
    border-radius: 50px;
    font-size: 0.82rem;
  }

  .ae-search-group {
    width: 100%;
    border: 1px solid #e2e8f0;
    border-radius: 50px !important;
    overflow: hidden;
    background: #f8fafc;
    transition: all 0.25s ease;
  }

  .ae-search-group .input-group-text,
  .ae-search-group .form-control {
    border-radius: 0 !important;
    background: #f8fafc !important;
  }

  .ae-search-group .form-control {
    min-width: 0;
    padding: 0.55rem 0.4rem;
    font-size: 0.85rem;
  }

  .ae-search-group .form-control:focus {
    box-shadow: none !important;
  }

  .ae-search-group:focus-within {
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
  }

  .ae-search-group .input-group-text {
    padding: 0.55rem 0.85rem;
  }

  .ae-search-group #aeClearSearch {
    cursor: pointer;
  }

  .ae-search-group #aeClearSearch:hover {
    color: #dc2626 !important;
  }

  @media (min-width: 576px) {
    .ae-select-input {
      max-width: 160px;
    }

    .ae-search-group {
      max-width: 260px;
    }
  }

  @media (min-width: 992px) {
    .ae-select-input {
      max-width: 155px;
    }

    .ae-search-group {
      max-width: 235px;
    }
  }

  /* Unified All Categories Header & Responsive Grid */
  .ae-all-header,
  .ae-block-header {
    background: #ffffff;
    border: 1px solid rgba(13, 148, 136, 0.18);
    border-left: 5px solid #0d9488;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
  }

  .ae-all-products-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 1.25rem;
    align-items: stretch;
  }

  /* Override Bootstrap col-* widths only inside unified All Categories grid */
  .ae-all-products-grid > .ae-product-col {
    width: 100% !important;
    max-width: 100% !important;
    flex: none !important;
    padding: 0 !important;
    margin: 0 !important;
  }

  /* Individual Category Mobile Layout: Match All Categories Mobile View (1 centered card at a time) */
  @media (max-width: 767.98px) {
    .ae-category-block .ae-products-grid {
      display: grid;
      grid-template-columns: minmax(0, 1fr);
      gap: 1.25rem;
      align-items: stretch;
      margin-left: 0;
      margin-right: 0;
      --bs-gutter-x: 0;
      --bs-gutter-y: 0;
    }

    .ae-category-block .ae-products-grid > .ae-product-col {
      width: 100% !important;
      max-width: 100% !important;
      flex: none !important;
      padding: 0 !important;
      margin: 0 !important;
    }
  }

  /* Hide per-category mobile nav on tablet and desktop */
  @media (min-width: 768px) {
    .ae-cat-mobile-nav-top,
    .ae-cat-mobile-nav-bottom {
      display: none !important;
    }

    .ae-all-products-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 1.5rem;
    }
  }

  /* Desktop: 4 columns × 2 rows (8 products per page) */
  @media (min-width: 992px) {
    .ae-all-products-grid {
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 1.5rem;
    }
  }

  /* Smooth fade animation on page change */
  .ae-all-products-grid.ae-grid-fade,
  .ae-category-block .ae-products-grid.ae-grid-fade {
    animation: aeGridFadeIn 0.24s ease;
  }

  @keyframes aeGridFadeIn {
    from {
      opacity: 0;
      transform: translateY(6px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @media (prefers-reduced-motion: reduce) {
    .ae-all-products-grid.ae-grid-fade,
    .ae-category-block .ae-products-grid.ae-grid-fade {
      animation: none;
    }
  }

  .ae-block-icon {
    width: 50px;
    height: 50px;
    background: rgba(13, 148, 136, 0.1);
    color: #0d9488;
    flex-shrink: 0;
  }

  .ae-cat-img {
    width: 26px;
    height: 26px;
    object-fit: contain;
  }

  .ae-count-tag {
    font-size: 0.74rem;
    font-weight: 600;
    color: #0f766e;
    background: #f0fdfa;
    border: 1px solid rgba(13, 148, 136, 0.2);
    padding: 0.22rem 0.7rem;
    border-radius: 50px;
    white-space: nowrap;
  }

  /* Product Card */
  .ae-prod-card {
    background: #ffffff;
    border: 1px solid rgba(15, 23, 42, 0.08);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
    transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
  }

  .ae-prod-card:hover {
    transform: translateY(-5px);
    border-color: rgba(13, 148, 136, 0.35);
    box-shadow: 0 16px 32px rgba(13, 148, 136, 0.12);
  }

  .ae-prod-img-wrap {
    height: 195px;
    background: #f1f5f9;
    overflow: hidden;
  }

  .ae-prod-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.35s ease;
  }

  .ae-prod-card:hover .ae-prod-img {
    transform: scale(1.05);
  }

  .ae-prod-placeholder {
    width: 100%;
    height: 100%;
  }

  /* =========================================
     AUCTION STATUS BADGES
  ========================================= */
  .ae-state-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    padding: 0.32rem 0.8rem;
    border-radius: 50px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    z-index: 2;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    white-space: nowrap;
  }

  /* LIVE STATUS - RED */
  .ae-state-live {
    background: #dc2626;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.35);
  }

  .ae-pulse-dot {
    width: 7px;
    height: 7px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #ffffff;
    box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7);
    animation: ae-live-pulse 1.5s infinite;
  }

  @keyframes ae-live-pulse {
    0% {
      box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7);
    }
    70% {
      box-shadow: 0 0 0 6px rgba(255, 255, 255, 0);
    }
    100% {
      box-shadow: 0 0 0 0 rgba(255, 255, 255, 0);
    }
  }

  /* UPCOMING STATUS - BLUE */
  .ae-state-upcoming {
    background: #0284c7;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3);
  }

  /* ENDED STATUS - AMBER / YELLOW */
  .ae-state-ended {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fcd34d;
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
  }

  @media (prefers-reduced-motion: reduce) {
    .ae-pulse-dot {
      animation: none;
    }
  }

  /* Favorite Button (Top-Right of Product Image) */
  .ae-fav-btn {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 3;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 1px solid rgba(15, 23, 42, 0.08);
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(6px);
    color: #475569;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
    transition: transform 0.2s ease, background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    cursor: pointer;
  }

  .ae-fav-btn:hover {
    transform: scale(1.08);
    color: #e11d48;
    background: #ffffff;
  }

  .ae-fav-btn.is-favorited {
    background: #fff1f2;
    border-color: #fda4af;
    color: #e11d48;
  }

  .ae-fav-btn:active {
    transform: scale(0.94);
  }

  .ae-prod-cat-tag {
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    color: #0d9488;
    display: block;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .ae-prod-title {
    font-size: 0.96rem;
    line-height: 1.4;
    min-height: 2.8em;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    word-break: break-word;
  }

  .ae-btn-live {
    background: linear-gradient(135deg, #0d9488, #0f766e);
    color: #ffffff;
    border: none;
    border-radius: 10px;
    padding: 0.5rem;
  }

  .ae-btn-live:hover {
    color: #ffffff;
    opacity: 0.94;
  }

  .ae-btn-outline {
    background: #f0fdfa;
    color: #0f766e;
    border: 1px solid rgba(13, 148, 136, 0.25);
    border-radius: 10px;
    padding: 0.5rem;
  }

  .ae-btn-outline:hover {
    background: #0d9488;
    color: #ffffff;
  }

  /* Read-Only Auction Details Modal */
  .ae-modal-header {
    background: #f8fafc;
  }

  .ae-modal-img-stage {
    height: 260px;
    border: 1px solid rgba(15, 23, 42, 0.08);
  }

  .ae-modal-main-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .ae-modal-thumb {
    width: 56px;
    height: 56px;
    border-radius: 10px;
    object-fit: cover;
    border: 2px solid transparent;
    cursor: pointer;
    flex-shrink: 0;
    opacity: 0.72;
    transition: all 0.2s ease;
  }

  .ae-modal-thumb:hover,
  .ae-modal-thumb.active {
    border-color: #0d9488;
    opacity: 1;
  }

  .ae-modal-price-box {
    background: #f0fdfa;
    border: 1px solid rgba(13, 148, 136, 0.2);
  }

  .ae-modal-meta-item {
    background: #f8fafc;
    border: 1px solid rgba(15, 23, 42, 0.06);
  }

  .ae-modal-desc {
    line-height: 1.6;
    white-space: pre-line;
    word-break: break-word;
  }

  .ae-readonly-note {
    background: #f0fdfa;
    color: #0f766e;
    border: 1px solid rgba(13, 148, 136, 0.2);
  }
</style>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const categoryPills        = document.querySelectorAll('.ae-filter-pill');
    const categoryCards        = document.querySelectorAll('.ae-cat-slider-card');
    const statusSelect         = document.getElementById('aeStatusFilter');
    const searchInput          = document.getElementById('aeProductSearch');
    const clearSearchBtn       = document.getElementById('aeClearSearch');
    const searchGroup          = searchInput ? searchInput.closest('.ae-search-group') : null;
    const categorySectionsWrap = document.getElementById('aeCategorySectionsWrap');
    const categoryBlocks       = document.querySelectorAll('.ae-category-block');
    const noMatchBox           = document.getElementById('aeNoMatchBox');
    const noMatchTitle         = document.getElementById('aeNoMatchTitle');
    const noMatchDesc          = document.getElementById('aeNoMatchDesc');
    const resetBtn             = document.getElementById('aeResetFilters');
    const quickResetBtn        = document.getElementById('aeQuickResetBtn');
    const searchMeta           = document.getElementById('aeSearchMeta');
    const searchMetaText       = document.getElementById('aeSearchMetaText');

    // Unified All Categories View elements
    const allViewWrap          = document.getElementById('aeAllCategoriesView');
    const allProductsGrid      = document.getElementById('aeAllProductsGrid');
    const allRangeBadge        = document.getElementById('aeAllRangeBadge');
    const allNavTop            = document.getElementById('aeAllNavTop');
    const allNavBottom         = document.getElementById('aeAllNavBottom');
    const allPrevBtn           = document.getElementById('aeAllPrevBtn');
    const allNextBtn           = document.getElementById('aeAllNextBtn');
    const allPrevBtnBottom     = document.getElementById('aeAllPrevBtnBottom');
    const allNextBtnBottom     = document.getElementById('aeAllNextBtnBottom');
    const allPageLabelTop      = document.getElementById('aeAllPageLabelTop');
    const allPageLabelBottom   = document.getElementById('aeAllPageLabelBottom');
    const allPageSummaryBottom = document.getElementById('aeAllPageSummaryBottom');

    let activeCategory = document.querySelector('.ae-filter-pill.active')?.dataset.category || 'all';
    let currentViewMode = null; // 'all' | 'category'
    let currentPage = 1;
    let allMatchedEntries = [];

    function isMobileViewport() {
      return window.innerWidth < 768;
    }

    function getAllViewPageSize() {
      const width = window.innerWidth;
      if (width < 768) return 1;  // Mobile: 1 card at a time (1 column)
      if (width < 992) return 4;  // Tablet: 2 columns × 2 rows
      return 8;                   // Desktop: 4 columns × 2 rows
    }

    let lastPageSize = getAllViewPageSize();
    let lastWasMobile = isMobileViewport();

    /* ================= 0. INDEX EXISTING PRODUCT CARDS & PER-CATEGORY MOBILE STATE ================= */
    const allProductEntries = [];
    const uniqueProductEntries = [];
    const seenProductIds = new Set();
    const categoryMobileState = new Map();

    categoryBlocks.forEach(block => {
      const originGrid = block.querySelector('.ae-products-grid');

      const state = {
        grid: originGrid,
        currentPage: 1,
        matchedCols: [],
        navTop: block.querySelector('.ae-cat-mobile-nav-top'),
        navBottom: block.querySelector('.ae-cat-mobile-nav-bottom'),
        prevBtnTop: block.querySelector('.ae-cat-prev-btn'),
        nextBtnTop: block.querySelector('.ae-cat-next-btn'),
        prevBtnBottom: block.querySelector('.ae-cat-prev-btn-bottom'),
        nextBtnBottom: block.querySelector('.ae-cat-next-btn-bottom'),
        labelTop: block.querySelector('.ae-cat-page-label-top'),
        labelBottom: block.querySelector('.ae-cat-page-label-bottom'),
        summaryBottom: block.querySelector('.ae-cat-page-summary-bottom'),
      };
      categoryMobileState.set(block, state);

      if (!originGrid) return;

      originGrid.querySelectorAll('.ae-product-col').forEach(col => {
        const productId = String(col.dataset.productId || '');
        const entry = { el: col, originGrid, productId };
        allProductEntries.push(entry);

        // Deduplicate products across categories for the unified All Categories view
        if (productId) {
          if (seenProductIds.has(productId)) return;
          seenProductIds.add(productId);
        }
        uniqueProductEntries.push(entry);
      });
    });

    function mountAllCategoriesGrid() {
      if (!allProductsGrid || currentViewMode === 'all') return;
      uniqueProductEntries.forEach(entry => {
        allProductsGrid.appendChild(entry.el);
      });
      currentViewMode = 'all';
    }

    function restoreCategoryGrids() {
      if (currentViewMode === 'category') return;
      allProductEntries.forEach(entry => {
        entry.originGrid.appendChild(entry.el);
      });
      currentViewMode = 'category';
    }

    /* ================= 1. CATEGORY CAROUSEL CONTROLS ================= */
    const sliderTrack   = document.getElementById('aeCatSliderTrack');
    const prevBtn       = document.getElementById('aeCatPrevBtn');
    const nextBtn       = document.getElementById('aeCatNextBtn');
    const sliderCounter = document.getElementById('aeCatSliderCounter');

    function updateSliderControls() {
      if (!sliderTrack || !prevBtn || !nextBtn) return;

      const maxScroll = Math.max(0, sliderTrack.scrollWidth - sliderTrack.clientWidth);
      const isScrollable = maxScroll > 4;

      prevBtn.classList.toggle('d-none', !isScrollable);
      nextBtn.classList.toggle('d-none', !isScrollable);

      prevBtn.disabled = sliderTrack.scrollLeft <= 4;
      nextBtn.disabled = sliderTrack.scrollLeft >= maxScroll - 4;

      if (sliderCounter && categoryCards.length > 0) {
        const cardWidth = categoryCards[0].getBoundingClientRect().width + 16;
        const activeIndex = Math.min(
          categoryCards.length,
          Math.max(1, Math.round(sliderTrack.scrollLeft / Math.max(cardWidth, 1)) + 1)
        );
        sliderCounter.textContent = `${activeIndex} / ${categoryCards.length}`;
      }
    }

    if (sliderTrack && prevBtn && nextBtn) {
      const scrollStep = () => {
        if (window.innerWidth < 768 && categoryCards.length > 0) {
          return categoryCards[0].getBoundingClientRect().width + 16;
        }
        return sliderTrack.clientWidth;
      };

      prevBtn.addEventListener('click', () => {
        sliderTrack.scrollBy({ left: -scrollStep(), behavior: 'smooth' });
      });

      nextBtn.addEventListener('click', () => {
        sliderTrack.scrollBy({ left: scrollStep(), behavior: 'smooth' });
      });

      sliderTrack.addEventListener('scroll', updateSliderControls, { passive: true });
      window.addEventListener('resize', updateSliderControls);
      updateSliderControls();
    }

    /* ================= 2A. ALL CATEGORIES PAGINATION RENDERER ================= */
    function renderAllCategoriesPage(animate = false) {
      if (!allViewWrap || !allProductsGrid) return;

      const pageSize   = getAllViewPageSize();
      const totalItems = allMatchedEntries.length;
      const totalPages = Math.max(1, Math.ceil(totalItems / pageSize));

      currentPage = Math.min(Math.max(1, currentPage), totalPages);

      const startIdx = (currentPage - 1) * pageSize;
      const endIdx   = Math.min(startIdx + pageSize, totalItems);
      const visibleSet = new Set(allMatchedEntries.slice(startIdx, endIdx).map(e => e.el));

      uniqueProductEntries.forEach(entry => {
        entry.el.classList.toggle('d-none', !visibleSet.has(entry.el));
      });

      if (animate) {
        allProductsGrid.classList.remove('ae-grid-fade');
        void allProductsGrid.offsetWidth;
        allProductsGrid.classList.add('ae-grid-fade');
      }

      if (totalItems === 0) {
        allViewWrap.classList.add('d-none');
        return;
      }

      allViewWrap.classList.remove('d-none');

      const rangeText = startIdx + 1 === endIdx
        ? `Showing ${endIdx} of ${totalItems}`
        : `Showing ${startIdx + 1}–${endIdx} of ${totalItems}`;

      if (allRangeBadge) {
        allRangeBadge.textContent = `${rangeText} ${totalItems === 1 ? 'Lot' : 'Lots'}`;
      }

      const showNav = totalPages > 1;
      [allNavTop, allNavBottom].forEach(navEl => {
        if (!navEl) return;
        navEl.classList.toggle('d-none', !showNav);
        navEl.classList.toggle('d-flex', showNav);
      });

      if (showNav) {
        const isFirst = currentPage <= 1;
        const isLast  = currentPage >= totalPages;

        [allPrevBtn, allPrevBtnBottom].forEach(btn => {
          if (btn) btn.disabled = isFirst;
        });

        [allNextBtn, allNextBtnBottom].forEach(btn => {
          if (btn) btn.disabled = isLast;
        });

        if (allPageLabelTop) {
          allPageLabelTop.textContent = pageSize === 1
            ? `${currentPage} / ${totalPages}`
            : `Page ${currentPage} of ${totalPages}`;
        }

        if (allPageLabelBottom) {
          allPageLabelBottom.textContent = `${currentPage} / ${totalPages}`;
        }

        if (allPageSummaryBottom) {
          allPageSummaryBottom.textContent = `${rangeText} auction ${totalItems === 1 ? 'lot' : 'lots'}`;
        }
      }
    }

    function navigateAllPage(delta, scrollToGrid = false) {
      if (activeCategory !== 'all') return;
      const pageSize   = getAllViewPageSize();
      const totalPages = Math.max(1, Math.ceil(allMatchedEntries.length / pageSize));
      const targetPage = currentPage + delta;

      if (targetPage < 1 || targetPage > totalPages) return;

      currentPage = targetPage;
      renderAllCategoriesPage(true);

      if (scrollToGrid && allViewWrap) {
        const filterBar = document.querySelector('.ae-filter-bar');
        const offset = (filterBar ? filterBar.offsetHeight : 72) + 16;
        const topPos = allViewWrap.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top: Math.max(0, topPos), behavior: 'smooth' });
      }
    }

    if (allPrevBtn) allPrevBtn.addEventListener('click', () => navigateAllPage(-1, false));
    if (allNextBtn) allNextBtn.addEventListener('click', () => navigateAllPage(1, false));
    if (allPrevBtnBottom) allPrevBtnBottom.addEventListener('click', () => navigateAllPage(-1, true));
    if (allNextBtnBottom) allNextBtnBottom.addEventListener('click', () => navigateAllPage(1, true));

    // Mobile swipe support on the 1-card All Categories grid
    if (allProductsGrid) {
      let touchStartX = 0;
      let touchStartY = 0;

      allProductsGrid.addEventListener('touchstart', (e) => {
        if (!isMobileViewport() || activeCategory !== 'all') return;
        touchStartX = e.changedTouches[0].clientX;
        touchStartY = e.changedTouches[0].clientY;
      }, { passive: true });

      allProductsGrid.addEventListener('touchend', (e) => {
        if (!isMobileViewport() || activeCategory !== 'all') return;
        const dx = e.changedTouches[0].clientX - touchStartX;
        const dy = e.changedTouches[0].clientY - touchStartY;
        if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.4) {
          navigateAllPage(dx < 0 ? 1 : -1, false);
        }
      }, { passive: true });
    }

    /* ================= 2B. PER-CATEGORY INDEPENDENT MOBILE PAGINATION ================= */
    function renderCategoryBlockPage(block, animate = false) {
      const state = categoryMobileState.get(block);
      if (!state || !state.grid) return;

      const allCols    = state.grid.querySelectorAll('.ae-product-col');
      const totalItems = state.matchedCols.length;
      const mobile     = isMobileViewport();

      // Tablet & Desktop: preserve full responsive grid with all matching products visible
      if (!mobile) {
        const matchedSet = new Set(state.matchedCols);
        allCols.forEach(col => {
          col.classList.toggle('d-none', !matchedSet.has(col));
        });

        [state.navTop, state.navBottom].forEach(navEl => {
          if (!navEl) return;
          navEl.classList.add('d-none');
          navEl.classList.remove('d-flex');
        });
        return;
      }

      // Mobile: display strictly 1 product card at a time with independent Left/Right arrows
      const totalPages = Math.max(1, totalItems);
      state.currentPage = Math.min(Math.max(1, state.currentPage), totalPages);

      const activeCol = state.matchedCols[state.currentPage - 1] || null;
      allCols.forEach(col => {
        col.classList.toggle('d-none', col !== activeCol);
      });

      if (animate && activeCol) {
        state.grid.classList.remove('ae-grid-fade');
        void state.grid.offsetWidth;
        state.grid.classList.add('ae-grid-fade');
      }

      const showNav = totalItems > 1;
      [state.navTop, state.navBottom].forEach(navEl => {
        if (!navEl) return;
        navEl.classList.toggle('d-none', !showNav);
        navEl.classList.toggle('d-flex', showNav);
      });

      if (showNav) {
        const isFirst = state.currentPage <= 1;
        const isLast  = state.currentPage >= totalItems;

        [state.prevBtnTop, state.prevBtnBottom].forEach(btn => {
          if (btn) btn.disabled = isFirst;
        });

        [state.nextBtnTop, state.nextBtnBottom].forEach(btn => {
          if (btn) btn.disabled = isLast;
        });

        if (state.labelTop) {
          state.labelTop.textContent = `${state.currentPage} / ${totalItems}`;
        }

        if (state.labelBottom) {
          state.labelBottom.textContent = `${state.currentPage} / ${totalItems}`;
        }

        if (state.summaryBottom) {
          state.summaryBottom.textContent = `Showing ${state.currentPage} of ${totalItems} auction ${totalItems === 1 ? 'lot' : 'lots'}`;
        }
      }
    }

    function navigateCategoryBlock(block, delta, scrollToBlock = false) {
      const state = categoryMobileState.get(block);
      if (!state || !isMobileViewport()) return;

      const totalItems = state.matchedCols.length;
      const targetPage = state.currentPage + delta;
      if (targetPage < 1 || targetPage > totalItems) return;

      state.currentPage = targetPage;
      renderCategoryBlockPage(block, true);

      if (scrollToBlock) {
        const filterBar = document.querySelector('.ae-filter-bar');
        const offset = (filterBar ? filterBar.offsetHeight : 72) + 16;
        const topPos = block.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top: Math.max(0, topPos), behavior: 'smooth' });
      }
    }

    // Bind independent arrow clicks and touch swipe for each category section
    categoryBlocks.forEach(block => {
      const state = categoryMobileState.get(block);
      if (!state) return;

      if (state.prevBtnTop) state.prevBtnTop.addEventListener('click', () => navigateCategoryBlock(block, -1, false));
      if (state.nextBtnTop) state.nextBtnTop.addEventListener('click', () => navigateCategoryBlock(block, 1, false));
      if (state.prevBtnBottom) state.prevBtnBottom.addEventListener('click', () => navigateCategoryBlock(block, -1, true));
      if (state.nextBtnBottom) state.nextBtnBottom.addEventListener('click', () => navigateCategoryBlock(block, 1, true));

      if (state.grid) {
        let touchStartX = 0;
        let touchStartY = 0;

        state.grid.addEventListener('touchstart', (e) => {
          if (!isMobileViewport() || activeCategory === 'all') return;
          touchStartX = e.changedTouches[0].clientX;
          touchStartY = e.changedTouches[0].clientY;
        }, { passive: true });

        state.grid.addEventListener('touchend', (e) => {
          if (!isMobileViewport() || activeCategory === 'all') return;
          const dx = e.changedTouches[0].clientX - touchStartX;
          const dy = e.changedTouches[0].clientY - touchStartY;
          if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.4) {
            navigateCategoryBlock(block, dx < 0 ? 1 : -1, false);
          }
        }, { passive: true });
      }
    });

    // Keep both All Categories and individual category views aligned on resize
    window.addEventListener('resize', () => {
      const nextPageSize = getAllViewPageSize();
      const nowMobile    = isMobileViewport();

      if (nextPageSize !== lastPageSize) {
        const firstVisibleIdx = (currentPage - 1) * lastPageSize;
        lastPageSize = nextPageSize;
        if (activeCategory === 'all') {
          currentPage = Math.floor(firstVisibleIdx / lastPageSize) + 1;
          renderAllCategoriesPage(false);
        }
      }

      if (nowMobile !== lastWasMobile) {
        lastWasMobile = nowMobile;
        if (activeCategory !== 'all') {
          categoryBlocks.forEach(block => {
            if (!block.classList.contains('d-none')) {
              renderCategoryBlockPage(block, false);
            }
          });
        }
      }
    });

    /* ================= 3. CATEGORY SYNC + FILTER & SEARCH ENGINE ================= */
    function syncCategoryUI(selectedCat) {
      activeCategory = selectedCat;

      categoryPills.forEach(pill => {
        pill.classList.toggle('active', pill.dataset.category === activeCategory);
      });

      categoryCards.forEach(card => {
        card.classList.toggle('active', card.dataset.category === activeCategory);
      });
    }

    function updateClearButton() {
      if (!searchInput || !clearSearchBtn || !searchGroup) return;
      const hasValue = searchInput.value.trim().length > 0;
      clearSearchBtn.classList.toggle('d-none', !hasValue);
      searchGroup.classList.toggle('has-clear', hasValue);
    }

    function matchesFilters(col, selectedStatus, searchTokens) {
      const prodStatus = col.dataset.status || '';
      const haystack   = (col.dataset.search || col.dataset.title || '').toLowerCase();

      const matchesStatus = (selectedStatus === 'all' || selectedStatus === prodStatus);
      const matchesSearch = searchTokens.length === 0 || searchTokens.every(token => haystack.includes(token));
      return matchesStatus && matchesSearch;
    }

    function updateSearchFeedback(isFiltering, totalMatches, rawSearch) {
      if (!searchMeta || !searchMetaText) return;

      if (isFiltering && totalMatches > 0) {
        const label = totalMatches === 1 ? 'product' : 'products';
        const queryNote = rawSearch ? ` for "${rawSearch}"` : '';
        searchMetaText.textContent = `Showing ${totalMatches} matching ${label}${queryNote}.`;
        searchMeta.classList.remove('d-none');
        searchMeta.classList.add('d-flex');
      } else {
        searchMeta.classList.add('d-none');
        searchMeta.classList.remove('d-flex');
      }
    }

    function filterCatalog(resetPage = true) {
      const selectedStatus = statusSelect ? statusSelect.value : 'all';
      const rawSearch      = searchInput ? searchInput.value.trim() : '';
      const searchTokens   = rawSearch.toLowerCase().split(/\s+/).filter(Boolean);
      const isFiltering    = selectedStatus !== 'all' || searchTokens.length > 0;

      if (resetPage) {
        currentPage = 1;
      }

      // ===== MODE A: ALL CATEGORIES (UNIFIED PAGINATED GRID) =====
      if (activeCategory === 'all' && categoryBlocks.length > 0) {
        if (categorySectionsWrap) categorySectionsWrap.classList.add('d-none');
        mountAllCategoriesGrid();

        allMatchedEntries = uniqueProductEntries.filter(entry =>
          matchesFilters(entry.el, selectedStatus, searchTokens)
        );

        renderAllCategoriesPage(false);
        updateSearchFeedback(isFiltering, allMatchedEntries.length, rawSearch);

        const showEmpty = allMatchedEntries.length === 0;
        if (noMatchBox) {
          noMatchBox.classList.toggle('d-none', !showEmpty);
          if (showEmpty) {
            if (noMatchTitle) {
              noMatchTitle.textContent = isFiltering ? 'No Matching Products Found' : 'No Products Available';
            }
            if (noMatchDesc) {
              noMatchDesc.textContent = rawSearch
                ? `No auction lots matched "${rawSearch}". Try a different keyword or reset your filters.`
                : (isFiltering
                    ? 'Try changing the status filter or search keyword.'
                    : 'Auction lots will appear here once listed.');
            }
            if (resetBtn) resetBtn.classList.toggle('d-none', !isFiltering);
          }
        }
        return;
      }

      // ===== MODE B: SPECIFIC CATEGORY (DESKTOP/TABLET GRID + MOBILE 1-CARD PAGINATION) =====
      if (allViewWrap) allViewWrap.classList.add('d-none');
      if (categorySectionsWrap) categorySectionsWrap.classList.remove('d-none');
      restoreCategoryGrids();

      let visibleBlocksCount   = 0;
      let visibleProductsTotal = 0;

      categoryBlocks.forEach(block => {
        const blockCat   = block.dataset.blockCategory;
        const matchesCat = (activeCategory === 'all' || activeCategory === blockCat);

        if (!matchesCat) {
          block.classList.add('d-none');
          return;
        }

        const state = categoryMobileState.get(block);
        const productCols = block.querySelectorAll('.ae-product-col');
        const matchedCols = [];

        productCols.forEach(col => {
          if (matchesFilters(col, selectedStatus, searchTokens)) {
            matchedCols.push(col);
          }
        });

        const visibleProductsInBlock = matchedCols.length;
        visibleProductsTotal += visibleProductsInBlock;

        if (state) {
          state.matchedCols = matchedCols;
          if (resetPage) {
            state.currentPage = 1;
          }
        }

        if (isFiltering && visibleProductsInBlock === 0) {
          block.classList.add('d-none');
        } else {
          block.classList.remove('d-none');
          renderCategoryBlockPage(block, false);
          visibleBlocksCount++;
        }
      });

      updateSearchFeedback(isFiltering, visibleProductsTotal, rawSearch);

      const showEmpty = categoryBlocks.length > 0 && (visibleBlocksCount === 0 || (isFiltering && visibleProductsTotal === 0));
      if (noMatchBox) {
        noMatchBox.classList.toggle('d-none', !showEmpty);
        if (showEmpty) {
          if (noMatchTitle) noMatchTitle.textContent = 'No Matching Products Found';
          if (noMatchDesc) {
            noMatchDesc.textContent = rawSearch
              ? `No auction lots matched "${rawSearch}". Try a different keyword or reset your filters.`
              : 'Try changing the category, status filter, or search keyword.';
          }
          if (resetBtn) resetBtn.classList.remove('d-none');
        }
      }
    }

    function resetAllFilters() {
      syncCategoryUI('all');
      if (statusSelect) statusSelect.value = 'all';
      if (searchInput) searchInput.value = '';
      updateClearButton();
      filterCatalog(true);
    }

    categoryPills.forEach(pill => {
      pill.addEventListener('click', function () {
        syncCategoryUI(this.dataset.category);
        filterCatalog(true);
      });
    });

    categoryCards.forEach(card => {
      card.addEventListener('click', function () {
        const clickedCat = this.dataset.category;
        syncCategoryUI(activeCategory === clickedCat ? 'all' : clickedCat);
        filterCatalog(true);
      });
    });

    if (statusSelect) {
      statusSelect.addEventListener('change', () => filterCatalog(true));
    }

    if (searchInput) {
      const onSearchUpdate = () => {
        updateClearButton();
        filterCatalog(true);
      };
      searchInput.addEventListener('input', onSearchUpdate);
      searchInput.addEventListener('search', onSearchUpdate);
    }

    if (clearSearchBtn && searchInput) {
      clearSearchBtn.addEventListener('click', function () {
        searchInput.value = '';
        updateClearButton();
        filterCatalog(true);
        searchInput.focus();
      });
    }

    if (resetBtn) resetBtn.addEventListener('click', resetAllFilters);
    if (quickResetBtn) quickResetBtn.addEventListener('click', resetAllFilters);

    /* ================= 4. AUCTION DETAILS MODAL (READ-ONLY) ================= */
    const modalEl             = document.getElementById('aeAuctionDetailsModal');
    const modalCategory       = document.getElementById('aeModalCategory');
    const modalStatusBadge    = document.getElementById('aeModalStatusBadge');
    const modalProductName    = document.getElementById('aeModalProductName');
    const modalStartingPrice  = document.getElementById('aeModalStartingPrice');
    const modalDescription    = document.getElementById('aeModalDescription');
    const modalStatusText     = document.getElementById('aeModalStatusText');
    const modalStartTime      = document.getElementById('aeModalStartTime');
    const modalEndTime        = document.getElementById('aeModalEndTime');
    const modalMainImg        = document.getElementById('aeModalMainImg');
    const modalImgPlaceholder = document.getElementById('aeModalImgPlaceholder');
    const modalThumbs         = document.getElementById('aeModalThumbs');

    function openDetailsModal(triggerBtn) {
      if (!modalEl) return;

      const statusKey   = triggerBtn.dataset.statusKey || 'ended';
      const statusLabel = triggerBtn.dataset.statusLabel || 'Ended';
      const productName = triggerBtn.dataset.name || 'Untitled Lot';

      modalCategory.textContent      = triggerBtn.dataset.category || '';
      modalProductName.textContent   = productName;
      modalStartingPrice.textContent = triggerBtn.dataset.startingPrice || '₹0.00';
      modalDescription.textContent   = triggerBtn.dataset.description || 'No description available.';
      modalStatusText.textContent    = statusLabel;
      modalStartTime.textContent     = triggerBtn.dataset.startTime || '—';
      modalEndTime.textContent       = triggerBtn.dataset.endTime || '—';

      modalStatusBadge.className   = `ae-state-badge position-static ae-state-${statusKey}`;
      modalStatusBadge.textContent = statusLabel;

      let images = [];
      try {
        images = JSON.parse(triggerBtn.dataset.images || '[]');
      } catch (e) {
        images = [];
      }

      modalThumbs.innerHTML = '';

      if (images.length > 0) {
        modalMainImg.src = images[0];
        modalMainImg.alt = productName;
        modalMainImg.classList.remove('d-none');
        modalImgPlaceholder.classList.add('d-none');

        if (images.length > 1) {
          images.forEach((imgUrl, idx) => {
            const thumb = document.createElement('img');
            thumb.src = imgUrl;
            thumb.alt = `${productName} image ${idx + 1}`;
            thumb.className = `ae-modal-thumb ${idx === 0 ? 'active' : ''}`;
            thumb.addEventListener('click', () => {
              modalMainImg.src = imgUrl;
              modalThumbs.querySelectorAll('.ae-modal-thumb').forEach(t => t.classList.remove('active'));
              thumb.classList.add('active');
            });
            modalThumbs.appendChild(thumb);
          });
          modalThumbs.classList.remove('d-none');
        } else {
          modalThumbs.classList.add('d-none');
        }
      } else {
        modalMainImg.src = '';
        modalMainImg.classList.add('d-none');
        modalImgPlaceholder.classList.remove('d-none');
        modalThumbs.classList.add('d-none');
      }

      if (window.bootstrap && window.bootstrap.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }
    }

    document.querySelectorAll('.ae-view-details-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        openDetailsModal(this);
      });
    });

    /* ================= 5. FAVORITE BUTTON TOGGLE (PERSISTENT) ================= */
    const FAV_STORAGE_KEY = 'ae_favorite_products';

    function loadFavorites() {
      try {
        const parsed = JSON.parse(localStorage.getItem(FAV_STORAGE_KEY) || '[]');
        return new Set(Array.isArray(parsed) ? parsed.map(String) : []);
      } catch (e) {
        return new Set();
      }
    }

    function saveFavorites(favSet) {
      try {
        localStorage.setItem(FAV_STORAGE_KEY, JSON.stringify(Array.from(favSet)));
      } catch (e) {
        // Ignore storage quota / private-mode restrictions
      }
    }

    function applyFavoriteState(btn, isFav) {
      const icon = btn.querySelector('i');
      btn.classList.toggle('is-favorited', isFav);
      btn.setAttribute('aria-pressed', isFav ? 'true' : 'false');
      btn.setAttribute('title', isFav ? 'Remove from Favorites' : 'Add to Favorites');
      if (icon) {
        icon.classList.toggle('bi-heart-fill', isFav);
        icon.classList.toggle('bi-heart', !isFav);
      }
    }

    const favorites = loadFavorites();

    document.querySelectorAll('.ae-fav-btn').forEach(btn => {
      const productId = String(btn.dataset.productId || '');
      applyFavoriteState(btn, favorites.has(productId));

      btn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();

        if (!productId) return;

        if (favorites.has(productId)) {
          favorites.delete(productId);
          applyFavoriteState(btn, false);
        } else {
          favorites.add(productId);
          applyFavoriteState(btn, true);
        }

        saveFavorites(favorites);
      });
    });

    // Run initial filter & view sync
    updateClearButton();
    filterCatalog(true);
  });
</script>
@endsection