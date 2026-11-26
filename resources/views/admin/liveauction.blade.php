@extends('layouts.adminapp')

@section('content')

<link rel="stylesheet" href="{{asset('asset/css/admin/liveauction.css')}}">
<div class="container-fluid p-4">

    <!-- Page Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                Live Auctions
                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fs-6 px-3 py-1 d-inline-flex align-items-center gap-2">
                    <span class="live-dot"></span> LIVE
                </span>
            </h3>
            <p class="text-muted small mb-0">Monitor currently active auction lots and real-time closing timers.</p>
        </div>
    </div>

    <!-- 3 Summary KPI Cards -->
    <div class="row g-3 mb-4">
        <!-- Total Live Lots -->
        <div class="col-xl-4 col-md-6">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Total Live Lots</span>
                        <h3 class="fw-bold text-success mb-0 mt-1">{{ $totalLive ?? $products->total() }}</h3>
                    </div>
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="fa-solid fa-tower-broadcast"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ending Today -->
        <div class="col-xl-4 col-md-6">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Ending Today</span>
                        <h3 class="fw-bold text-warning mb-0 mt-1">{{ $endingToday ?? 0 }}</h3>
                    </div>
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ending Within 1 Hour -->
        <div class="col-xl-4 col-md-12">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Ending Within 1 Hour</span>
                        <h3 class="fw-bold text-danger mb-0 mt-1">{{ $endingSoon ?? 0 }}</h3>
                    </div>
                    <div class="stat-icon bg-danger-subtle text-danger">
                        <i class="fa-solid fa-fire"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="card premium-card shadow-sm bg-white">
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <h6 class="fw-bold text-dark mb-0">
                <i class="fa-solid fa-gavel text-teal me-2"></i>Currently Running Lots
            </h6>

            <!-- Search Input -->
            <div class="input-group" style="max-width: 280px;">
                <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3">
                    <i class="fa-solid fa-magnifying-glass text-muted small"></i>
                </span>
                <input type="text" id="searchInput" class="form-control bg-light border-start-0 rounded-end-pill ps-1 small" placeholder="Search product or seller...">
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table premium-table mb-0" id="liveTable">
                    <thead>
                        <tr>
                            <th class="ps-4">Sl No.</th>
                            <th>Product</th>
                            <th>Seller</th>
                            <th>Starting / Current Bid</th>
                            <th>Auction Schedule</th>
                            <th>Ends In</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $index => $product)
                        @php
                            $galleryUrls = [];
                            $imageFields = ['main_image', 'image_1', 'image_2', 'image_3'];

                            foreach ($imageFields as $field) {
                                if (!empty($product->$field)) {
                                    $galleryUrls[] = asset('storage/' . $product->$field);
                                }
                            }
                        @endphp
                        <tr>
                            <td class="ps-4 fw-semibold text-muted">
                                {{ $products->firstItem() + $index }}
                            </td>

                            <!-- Product Info -->
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ asset('storage/'.$product->main_image) }}"
                                         alt="{{ $product->title }}"
                                         class="product-thumb shadow-sm">
                                    <div>
                                        <h6 class="mb-1 fw-bold text-dark">{{ Str::limit($product->title, 32) }}</h6>
                                        <span class="badge bg-light text-secondary border fw-medium" style="font-size: 0.72rem;">
                                            <i class="fa-solid fa-tag me-1 text-teal"></i>{{ optional($product->category)->name ?? 'Uncategorized' }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <!-- Seller Info -->
                            <td>
                                <div class="fw-semibold text-dark small">{{ optional($product->seller)->name ?? 'Unknown Seller' }}</div>
                                <small class="text-muted" style="font-size: 0.78rem;">{{ optional($product->seller)->email ?? '' }}</small>
                            </td>

                            <!-- Starting / Current Bid -->
                            <td>
                                <div class="fw-bold text-teal fs-6">
                                    ₹{{ number_format($product->current_price ?? $product->starting_price, 2) }}
                                </div>
                                @if(!empty($product->current_price) && $product->current_price > $product->starting_price)
                                    <small class="text-muted" style="font-size: 0.75rem;">
                                        Base: ₹{{ number_format($product->starting_price, 2) }}
                                    </small>
                                @endif
                            </td>

                            <!-- Auction Schedule -->
                            <td>
                                <div class="small mb-1">
                                    <i class="fa-regular fa-calendar-check text-success me-1"></i>
                                    <span class="fw-medium text-muted">{{ \Carbon\Carbon::parse($product->start_time)->format('d M Y, h:i A') }}</span>
                                </div>
                                <div class="small">
                                    <i class="fa-regular fa-calendar-xmark text-danger me-1"></i>
                                    <span class="fw-medium text-dark">{{ \Carbon\Carbon::parse($product->end_time)->format('d M Y, h:i A') }}</span>
                                </div>
                            </td>

                            <!-- Live Closing Countdown -->
                            <td>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-2 countdown-badge live-end-countdown"
                                      data-end="{{ \Carbon\Carbon::parse($product->end_time)->toIso8601String() }}">
                                    <i class="fa-regular fa-clock me-1"></i> Calculating...
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="text-end pe-4">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <!-- View Icon Button -->
                                    <button type="button"
                                        class="action-icon-btn btn-icon-view view-product-btn"
                                        title="View Details"
                                        data-title="{{ $product->title }}"
                                        data-image="{{ asset('storage/'.$product->main_image) }}"
                                        data-gallery='@json($galleryUrls)'
                                        data-category="{{ optional($product->category)->name ?? 'Uncategorized' }}"
                                        data-condition="{{ $product->condition ?? 'N/A' }}"
                                        data-seller-name="{{ optional($product->seller)->name ?? 'Unknown Seller' }}"
                                        data-seller-email="{{ optional($product->seller)->email ?? 'N/A' }}"
                                        data-price="₹{{ number_format($product->current_price ?? $product->starting_price, 2) }}"
                                        data-start="{{ \Carbon\Carbon::parse($product->start_time)->format('d M Y, h:i A') }}"
                                        data-end="{{ \Carbon\Carbon::parse($product->end_time)->format('d M Y, h:i A') }}"
                                        data-description="{{ $product->description ?? 'No description provided.' }}">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-gavel fa-3x mb-3 opacity-50"></i>
                                <h6 class="fw-bold">No live auctions right now</h6>
                                <p class="small mb-0">Currently active auction lots will appear here automatically.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination Footer -->
        @if($products->hasPages())
        <div class="card-footer bg-white border-top py-3 px-4">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

<!-- View Product Details Modal -->
<div class="modal fade" id="viewProductModal" tabindex="-1" aria-labelledby="viewProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px; overflow: hidden;">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark" id="viewProductModalLabel">
                    <i class="fa-solid fa-box-open text-teal me-2"></i>Live Lot Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <!-- Main Image & Gallery Column -->
                    <div class="col-md-5 text-center">
                        <a id="modalMainImageLink" href="#" target="_blank" title="Click to open full size">
                            <img id="modalProductImage" src="" alt="Product Image"
                                 class="img-fluid rounded-4 shadow-sm border w-100"
                                 style="height: 260px; object-fit: cover; cursor: zoom-in;">
                        </a>

                        <!-- Gallery Thumbnails Container -->
                        <div id="modalGalleryThumbs" class="d-flex flex-wrap  gap-2 mt-3"></div>

                        <div class="mt-3">
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2 d-inline-flex align-items-center gap-2">
                                <span class="live-dot"></span> Live Now
                            </span>
                        </div>
                    </div>

                    <!-- Product Details Column -->
                    <div class="col-md-7" style="min-width: 0;">
                        <span class="badge bg-light text-secondary border mb-2" id="modalProductCategory"></span>
                        <h4 class="fw-bold text-dark mb-2" id="modalProductTitle" style="overflow-wrap: anywhere;"></h4>
                        <h5 class="fw-bold text-teal mb-3" id="modalProductPrice"></h5>

                        <div class="row g-2 small mb-3">
                            <div class="col-6">
                                <span class="text-muted d-block">Condition</span>
                                <span class="fw-semibold text-dark text-capitalize" id="modalProductCondition"></span>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block">Seller</span>
                                <span class="fw-semibold text-dark d-block" id="modalSellerName"></span>
                                <span class="text-muted" style="font-size: 0.78rem; overflow-wrap: anywhere;" id="modalSellerEmail"></span>
                            </div>
                            <div class="col-6 mt-2">
                                <span class="text-muted d-block">Started At</span>
                                <span class="fw-medium text-success" id="modalStartTime"></span>
                            </div>
                            <div class="col-6 mt-2">
                                <span class="text-muted d-block">Ends At</span>
                                <span class="fw-medium text-danger" id="modalEndTime"></span>
                            </div>
                        </div>

                        <div class="border-top pt-3">
                            <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Description</span>
                            <p class="text-secondary small mb-0 modal-description-box" id="modalProductDescription"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-top px-4 py-3">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="{{asset('asset/js/admin/liveauction.js')}}"></script>
@endsection