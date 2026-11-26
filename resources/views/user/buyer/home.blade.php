@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="{{ asset('asset/css/buyer/userhome.css') }}">
<main class="auctionera-homepage">

    <!-- ==================== HERO SECTION ==================== -->
    <section class="ae-hero py-5">
        <div class="container py-lg-4">
            <div class="row align-items-center g-5">

                <!-- Left Hero Content -->
                <div class="col-lg-7">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill hero-live-pill mb-3">
                        <span class="live-dot"></span>
                        <span class="small fw-semibold text-uppercase tracking-wider">42 Live Auctions Happening Now</span>
                    </div>

                    <h1 class="display-3 hero-title fw-bold mb-3">
                        Bid. Win. <span class="fst-italic text-teal">Own.</span>
                    </h1>

                    <p class="hero-subtitle lead text-muted mb-4 pe-lg-4">
                        Discover and bid on authenticated luxury watches, rare supercars, timeless fine art, and certified collectibles curated by certified international specialists.
                    </p>

                    <!-- Search Bar -->
                    <div class="ae-search-card p-2 rounded-4 shadow-sm bg-white mb-4">
                        <form id="heroSearchForm" class="row g-2 align-items-center">
                            <div class="col-12 col-md-5">
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-0 text-muted ps-3">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                    </span>
                                    <input type="text" id="searchInput" class="form-control border-0 shadow-none ps-2" placeholder="Search Rolex, Ferrari, Picasso...">
                                </div>
                            </div>

                            <div class="col-6 col-md-4 border-start-md">
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-0 text-muted ps-2">
                                        <i class="fa-solid fa-layer-group"></i>
                                    </span>
                                    <select id="searchCategory" class="form-select border-0 shadow-none ps-2">
                                        <option value="all" selected>All Categories</option>
                                        <option value="watches">Luxury Watches</option>
                                        <option value="cars">Rare Vehicles</option>
                                        <option value="art">Fine Art</option>
                                        <option value="antiques">Antiques</option>
                                        <option value="jewelry">Fine Jewelry</option>
                                        <option value="collectibles">Collectibles</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <button type="submit" class="btn btn-teal w-100 rounded-3 py-2 fw-semibold">
                                    Search
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Quick Action & Stats -->
                    <div class="d-flex flex-wrap align-items-center gap-4 pt-2">
                        <a href="#live-auctions" class="btn btn-teal px-4 py-2-5 rounded-3 fw-semibold">
                            Explore Auctions
                        </a>
                        <div class="d-flex align-items-center gap-4">
                            <div>
                                <div class="h4 mb-0 fw-bold">$148M+</div>
                                <div class="small text-muted">Auction Volume</div>
                            </div>
                            <div class="vr h-75 my-auto"></div>
                            <div>
                                <div class="h4 mb-0 fw-bold">48k+</div>
                                <div class="small text-muted">Active Bidders</div>
                            </div>
                            <div class="vr h-75 my-auto"></div>
                            <div>
                                <div class="h4 mb-0 fw-bold">99.8%</div>
                                <div class="small text-muted">Verified Provenance</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Hero Spotlight Card -->
                <div class="col-lg-5">
                    <div class="ae-spotlight-card rounded-4 p-3 shadow-lg bg-white position-relative">
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div class="spotlight-thumb rounded-3 overflow-hidden position-relative">
                                    <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=700&q=80" alt="Patek Philippe" class="img-fluid w-100 h-100 object-fit-cover">
                                    <span class="badge bg-dark bg-opacity-75 position-absolute top-2 start-2 small">Lot #084</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="spotlight-thumb rounded-3 overflow-hidden position-relative">
                                    <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=700&q=80" alt="Porsche 911 GT3" class="img-fluid w-100 h-100 object-fit-cover">
                                    <span class="badge bg-teal position-absolute top-2 start-2 small">Top Bid</span>
                                </div>
                            </div>
                        </div>

                        <div class="p-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-danger-subtle text-danger fw-semibold px-2 py-1 rounded-pill small">
                                    <i class="fa-solid fa-circle live-pulse-sm me-1"></i> Ending Soon
                                </span>
                                <span class="small text-muted"><i class="fa-regular fa-clock me-1"></i> <span class="countdown-timer" data-seconds="1940">00h 32m 20s</span></span>
                            </div>
                            <h5 class="fw-bold mb-1">Patek Philippe Grand Complications 5270P</h5>
                            <p class="text-muted small mb-3">Platinum Case &bull; Complete Box &amp; Papers &bull; 2021 Mint</p>

                            <div class="d-flex justify-content-between align-items-end pt-2 border-top">
                                <div>
                                    <span class="text-muted small d-block">Current Leading Bid</span>
                                    <span class="h4 fw-bold text-teal mb-0">$185,000</span>
                                </div>
                                <button class="btn btn-teal px-4 fw-semibold open-bid-modal"
                                    data-lot="Lot #084"
                                    data-title="Patek Philippe Grand Complications 5270P"
                                    data-current="185000">
                                    Bid Now
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==================== LIVE AUCTIONS SECTION ==================== -->
    <section id="live-auctions" class="py-5 bg-white">
        <div class="container py-3">
            <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="live-dot"></span>
                        <span class="text-danger fw-bold text-uppercase small tracking-wider">Happening Now</span>
                    </div>
                    <h2 class="display-6 fw-bold mb-0">Live Auctions</h2>
                </div>
                <a href="#featured-auctions" class="text-teal fw-semibold text-decoration-none d-flex align-items-center gap-1">
                    View All Live <i class="fa-solid fa-arrow-right small"></i>
                </a>
            </div>

            <div class="row g-4" id="liveAuctionGrid">
                <!-- Item 1 -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card ae-auction-card h-100 rounded-4 border-0 shadow-sm overflow-hidden" data-category="watches">
                        <div class="card-img-wrap position-relative">
                            <img src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=600&q=80" alt="Rolex Daytona" class="card-img-top">
                            <span class="badge bg-danger position-absolute top-0 start-0 m-3 rounded-pill px-2 py-1 small z-2 d-inline-flex align-items-center">
                                <i class="fa-solid fa-circle live-pulse-sm me-1"></i>
                                <span>Live</span>
                            </span>
                            <button class="btn-like position-absolute top-3 end-3" aria-label="Save item">
                                <i class="fa-regular fa-heart"></i>
                            </button>
                            <div class="timer-badge position-absolute bottom-2 start-3 rounded-2 px-2 py-1">
                                <i class="fa-regular fa-clock me-1 text-teal"></i> <span class="countdown-timer" data-seconds="1260">00h 21m 00s</span>
                            </div>
                        </div>
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div>
                                <span class="lot-number d-block text-muted small mb-1">Lot #101 &bull; Watches</span>
                                <h6 class="card-title fw-bold mb-2 text-truncate-2">Rolex Cosmograph Daytona 'Zenith' 16520</h6>
                            </div>
                            <div class="pt-3 border-top mt-2">
                                <div class="d-flex justify-content-between align-items-baseline mb-2">
                                    <span class="small text-muted">Current Bid</span>
                                    <span class="fw-bold fs-5 text-dark card-bid" data-amount="34200">$34,200</span>
                                </div>
                                <button class="btn btn-outline-teal w-100 rounded-3 fw-semibold open-bid-modal"
                                    data-lot="Lot #101"
                                    data-title="Rolex Cosmograph Daytona 'Zenith' 16520"
                                    data-current="34200">
                                    Place Bid
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card ae-auction-card h-100 rounded-4 border-0 shadow-sm overflow-hidden" data-category="cars">
                        <div class="card-img-wrap position-relative">
                            <img src="https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=600&q=80" alt="Aston Martin DB5" class="card-img-top">
                            <span class="badge bg-danger position-absolute top-0 start-0 m-3 rounded-pill px-2 py-1 small z-2 d-inline-flex align-items-center">
                                <i class="fa-solid fa-circle live-pulse-sm me-1"></i>
                                <span>Live</span>
                            </span>
                            <button class="btn-like position-absolute top-3 end-3" aria-label="Save item">
                                <i class="fa-regular fa-heart"></i>
                            </button>
                            <div class="timer-badge position-absolute bottom-2 start-3 rounded-2 px-2 py-1">
                                <i class="fa-regular fa-clock me-1 text-teal"></i> <span class="countdown-timer" data-seconds="3420">00h 57m 00s</span>
                            </div>
                        </div>
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div>
                                <span class="lot-number d-block text-muted small mb-1">Lot #102 &bull; Vehicles</span>
                                <h6 class="card-title fw-bold mb-2 text-truncate-2">1964 Aston Martin DB5 Silver Birch Specification</h6>
                            </div>
                            <div class="pt-3 border-top mt-2">
                                <div class="d-flex justify-content-between align-items-baseline mb-2">
                                    <span class="small text-muted">Current Bid</span>
                                    <span class="fw-bold fs-5 text-dark card-bid" data-amount="720000">$720,000</span>
                                </div>
                                <button class="btn btn-outline-teal w-100 rounded-3 fw-semibold open-bid-modal"
                                    data-lot="Lot #102"
                                    data-title="1964 Aston Martin DB5 Silver Birch"
                                    data-current="720000">
                                    Place Bid
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card ae-auction-card h-100 rounded-4 border-0 shadow-sm overflow-hidden" data-category="antiques">
                        <div class="card-img-wrap position-relative">
                            <img src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=600&q=80" alt="Ming Dynasty Porcelain Vase" class="card-img-top">
                            <span class="badge bg-danger position-absolute top-0 start-0 m-3 rounded-pill px-2 py-1 small z-2 d-inline-flex align-items-center">
  <i class="fa-solid fa-circle live-pulse-sm me-1"></i>
  <span>Live</span>
</span>
                            <button class="btn-like position-absolute top-3 end-3" aria-label="Save item">
                                <i class="fa-regular fa-heart"></i>
                            </button>
                            <div class="timer-badge position-absolute bottom-2 start-3 rounded-2 px-2 py-1">
                                <i class="fa-regular fa-clock me-1 text-teal"></i> <span class="countdown-timer" data-seconds="5220">01h 27m 00s</span>
                            </div>
                        </div>
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div>
                                <span class="lot-number d-block text-muted small mb-1">Lot #103 &bull; Antiques</span>
                                <h6 class="card-title fw-bold mb-2 text-truncate-2">Imperial Blue &amp; White Porcelain Vase, Qing Dynasty</h6>
                            </div>
                            <div class="pt-3 border-top mt-2">
                                <div class="d-flex justify-content-between align-items-baseline mb-2">
                                    <span class="small text-muted">Current Bid</span>
                                    <span class="fw-bold fs-5 text-dark card-bid" data-amount="98500">$98,500</span>
                                </div>
                                <button class="btn btn-outline-teal w-100 rounded-3 fw-semibold open-bid-modal"
                                    data-lot="Lot #103"
                                    data-title="Imperial Porcelain Vase Qing Dynasty"
                                    data-current="98500">
                                    Place Bid
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 4 -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card ae-auction-card h-100 rounded-4 border-0 shadow-sm overflow-hidden" data-category="collectibles">
                        <div class="card-img-wrap position-relative">
                            <img src="https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?auto=format&fit=crop&w=600&q=80" alt="Action Comics 1" class="card-img-top">
                          <span class="badge bg-danger position-absolute top-0 start-0 m-3 rounded-pill px-2 py-1 small z-2 d-inline-flex align-items-center">
  <i class="fa-solid fa-circle live-pulse-sm me-1"></i>
  <span>Live</span>
</span>
                            <button class="btn-like position-absolute top-3 end-3" aria-label="Save item">
                                <i class="fa-regular fa-heart"></i>
                            </button>
                            <div class="timer-badge position-absolute bottom-2 start-3 rounded-2 px-2 py-1">
                                <i class="fa-regular fa-clock me-1 text-teal"></i> <span class="countdown-timer" data-seconds="7800">02h 10m 00s</span>
                            </div>
                        </div>
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div>
                                <span class="lot-number d-block text-muted small mb-1">Lot #104 &bull; Collectibles</span>
                                <h6 class="card-title fw-bold mb-2 text-truncate-2">Action Comics #1 CGC 8.5 First Superman Appearance</h6>
                            </div>
                            <div class="pt-3 border-top mt-2">
                                <div class="d-flex justify-content-between align-items-baseline mb-2">
                                    <span class="small text-muted">Current Bid</span>
                                    <span class="fw-bold fs-5 text-dark card-bid" data-amount="3150000">$3,150,000</span>
                                </div>
                                <button class="btn btn-outline-teal w-100 rounded-3 fw-semibold open-bid-modal"
                                    data-lot="Lot #104"
                                    data-title="Action Comics #1 CGC 8.5 Superman"
                                    data-current="3150000">
                                    Place Bid
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== FEATURED AUCTIONS (WITH CATEGORY TABS) ==================== -->
    <section id="featured-auctions" class="py-5 ae-bg-soft">
        <div class="container py-3">
            <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-3">
                <div>
                    <span class="text-uppercase small fw-bold text-muted tracking-wider">Curated Collections</span>
                    <h2 class="display-6 fw-bold mb-0">Featured Auctions</h2>
                </div>

                <!-- Filter Pills -->
                <ul class="nav nav-pills ae-nav-pills gap-2" id="featuredTabs">
                    <li class="nav-item">
                        <button class="nav-link active rounded-pill px-3 py-1-5 filter-btn" data-filter="all">All Lots</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link rounded-pill px-3 py-1-5 filter-btn" data-filter="watches">Watches</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link rounded-pill px-3 py-1-5 filter-btn" data-filter="cars">Supercars</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link rounded-pill px-3 py-1-5 filter-btn" data-filter="art">Fine Art</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link rounded-pill px-3 py-1-5 filter-btn" data-filter="antiques">Antiques</button>
                    </li>
                </ul>
            </div>

            <div class="row g-4" id="featuredGrid">
                <!-- Item 1 -->
                <div class="col-sm-6 col-lg-3 featured-item" data-category="watches">
                    <div class="card ae-auction-card h-100 rounded-4 border-0 shadow-sm bg-white overflow-hidden">
                        <div class="card-img-wrap position-relative">
                            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=600&q=80" alt="Audemars Piguet" class="card-img-top">
                            <span class="badge bg-secondary position-absolute top-3 start-3 rounded-pill px-2 py-1 small">Featured</span>
                            <button class="btn-like position-absolute top-3 end-3" aria-label="Save item"><i class="fa-regular fa-heart"></i></button>
                            <div class="timer-badge position-absolute bottom-2 start-3 rounded-2 px-2 py-1">
                                <i class="fa-regular fa-calendar me-1 text-teal"></i> <span class="countdown-timer" data-seconds="86400">1d 00h 00m</span>
                            </div>
                        </div>
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div>
                                <span class="lot-number d-block text-muted small mb-1">Lot #201 &bull; Watches</span>
                                <h6 class="card-title fw-bold mb-2 text-truncate-2">Audemars Piguet Royal Oak Jumbo Extra-Thin 16202ST</h6>
                            </div>
                            <div class="pt-3 border-top mt-2">
                                <div class="d-flex justify-content-between align-items-baseline mb-2">
                                    <span class="small text-muted">Est. Bid</span>
                                    <span class="fw-bold fs-5 text-dark card-bid" data-amount="68000">$68,000</span>
                                </div>
                                <button class="btn btn-outline-teal w-100 rounded-3 fw-semibold open-bid-modal" data-lot="Lot #201" data-title="Audemars Piguet Royal Oak Jumbo" data-current="68000">Place Bid</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="col-sm-6 col-lg-3 featured-item" data-category="cars">
                    <div class="card ae-auction-card h-100 rounded-4 border-0 shadow-sm bg-white overflow-hidden">
                        <div class="card-img-wrap position-relative">
                            <img src="https://images.unsplash.com/photo-1544829099-b9a0c07fad1a?auto=format&fit=crop&w=600&q=80" alt="Ferrari 250 GT" class="card-img-top">
                            <span class="badge bg-secondary position-absolute top-3 start-3 rounded-pill px-2 py-1 small">Featured</span>
                            <button class="btn-like position-absolute top-3 end-3" aria-label="Save item"><i class="fa-regular fa-heart"></i></button>
                            <div class="timer-badge position-absolute bottom-2 start-3 rounded-2 px-2 py-1">
                                <i class="fa-regular fa-calendar me-1 text-teal"></i> <span class="countdown-timer" data-seconds="112000">1d 07h 06m</span>
                            </div>
                        </div>
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div>
                                <span class="lot-number d-block text-muted small mb-1">Lot #202 &bull; Vehicles</span>
                                <h6 class="card-title fw-bold mb-2 text-truncate-2">1958 Ferrari 250 GT California Spider LWB</h6>
                            </div>
                            <div class="pt-3 border-top mt-2">
                                <div class="d-flex justify-content-between align-items-baseline mb-2">
                                    <span class="small text-muted">Est. Bid</span>
                                    <span class="fw-bold fs-5 text-dark card-bid" data-amount="4250000">$4,250,000</span>
                                </div>
                                <button class="btn btn-outline-teal w-100 rounded-3 fw-semibold open-bid-modal" data-lot="Lot #202" data-title="1958 Ferrari 250 GT California Spider" data-current="4250000">Place Bid</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="col-sm-6 col-lg-3 featured-item" data-category="art">
                    <div class="card ae-auction-card h-100 rounded-4 border-0 shadow-sm bg-white overflow-hidden">
                        <div class="card-img-wrap position-relative">
                            <img src="https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?auto=format&fit=crop&w=600&q=80" alt="Impressionist Painting" class="card-img-top">
                            <span class="badge bg-secondary position-absolute top-3 start-3 rounded-pill px-2 py-1 small">Featured</span>
                            <button class="btn-like position-absolute top-3 end-3" aria-label="Save item"><i class="fa-regular fa-heart"></i></button>
                            <div class="timer-badge position-absolute bottom-2 start-3 rounded-2 px-2 py-1">
                                <i class="fa-regular fa-calendar me-1 text-teal"></i> <span class="countdown-timer" data-seconds="148000">1d 17h 06m</span>
                            </div>
                        </div>
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div>
                                <span class="lot-number d-block text-muted small mb-1">Lot #203 &bull; Art</span>
                                <h6 class="card-title fw-bold mb-2 text-truncate-2">Original Oil on Canvas 'Symphony in Blue & Gold'</h6>
                            </div>
                            <div class="pt-3 border-top mt-2">
                                <div class="d-flex justify-content-between align-items-baseline mb-2">
                                    <span class="small text-muted">Est. Bid</span>
                                    <span class="fw-bold fs-5 text-dark card-bid" data-amount="120000">$120,000</span>
                                </div>
                                <button class="btn btn-outline-teal w-100 rounded-3 fw-semibold open-bid-modal" data-lot="Lot #203" data-title="Original Oil on Canvas Symphony in Blue" data-current="120000">Place Bid</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 4 -->
                <div class="col-sm-6 col-lg-3 featured-item" data-category="antiques">
                    <div class="card ae-auction-card h-100 rounded-4 border-0 shadow-sm bg-white overflow-hidden">
                        <div class="card-img-wrap position-relative">
                            <img src="https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=600&q=80" alt="Bronze Sculpture" class="card-img-top">
                            <span class="badge bg-secondary position-absolute top-3 start-3 rounded-pill px-2 py-1 small">Featured</span>
                            <button class="btn-like position-absolute top-3 end-3" aria-label="Save item"><i class="fa-regular fa-heart"></i></button>
                            <div class="timer-badge position-absolute bottom-2 start-3 rounded-2 px-2 py-1">
                                <i class="fa-regular fa-calendar me-1 text-teal"></i> <span class="countdown-timer" data-seconds="198000">2d 07h 00m</span>
                            </div>
                        </div>
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div>
                                <span class="lot-number d-block text-muted small mb-1">Lot #204 &bull; Antiques</span>
                                <h6 class="card-title fw-bold mb-2 text-truncate-2">18th Century Bronze Roman Gladiator Figurine</h6>
                            </div>
                            <div class="pt-3 border-top mt-2">
                                <div class="d-flex justify-content-between align-items-baseline mb-2">
                                    <span class="small text-muted">Est. Bid</span>
                                    <span class="fw-bold fs-5 text-dark card-bid" data-amount="45000">$45,000</span>
                                </div>
                                <button class="btn btn-outline-teal w-100 rounded-3 fw-semibold open-bid-modal" data-lot="Lot #204" data-title="18th Century Bronze Roman Gladiator" data-current="45000">Place Bid</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== BROWSE CATEGORIES ==================== -->
    <section class="py-5 bg-white">
        <div class="container py-3 text-center">
            <span class="text-uppercase small fw-bold text-teal tracking-wider">Departments</span>
            <h2 class="display-6 fw-bold mb-2">Browse Categories</h2>
            <p class="text-muted mb-5">Explore specialized auction sectors curated by verified industry appraisers.</p>

            <div class="row g-4 text-start">
                <!-- Cat 1 -->
                <div class="col-sm-6 col-lg-4">
                    <a href="#featured-auctions" class="ae-cat-card d-block p-4 rounded-4 text-decoration-none border h-100">
                        <div class="ae-cat-icon mb-3">
                            <i class="fa-solid fa-car"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">Collector Cars</h5>
                        <p class="text-muted small mb-2">Classic sports cars, supercars &amp; vintage rally legends.</p>
                        <span class="text-teal small fw-semibold">142 Active Lots &rarr;</span>
                    </a>
                </div>

                <!-- Cat 2 -->
                <div class="col-sm-6 col-lg-4">
                    <a href="#featured-auctions" class="ae-cat-card d-block p-4 rounded-4 text-decoration-none border h-100">
                        <div class="ae-cat-icon mb-3">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">Luxury Watches</h5>
                        <p class="text-muted small mb-2">Patek Philippe, Rolex, Audemars Piguet &amp; indies.</p>
                        <span class="text-teal small fw-semibold">319 Active Lots &rarr;</span>
                    </a>
                </div>

                <!-- Cat 3 -->
                <div class="col-sm-6 col-lg-4">
                    <a href="#featured-auctions" class="ae-cat-card d-block p-4 rounded-4 text-decoration-none border h-100">
                        <div class="ae-cat-icon mb-3">
                            <i class="fa-solid fa-palette"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">Fine Art</h5>
                        <p class="text-muted small mb-2">Contemporary, Impressionist, modern sculptures &amp; lithographs.</p>
                        <span class="text-teal small fw-semibold">88 Active Lots &rarr;</span>
                    </a>
                </div>

                <!-- Cat 4 -->
                <div class="col-sm-6 col-lg-4">
                    <a href="#featured-auctions" class="ae-cat-card d-block p-4 rounded-4 text-decoration-none border h-100">
                        <div class="ae-cat-icon mb-3">
                            <i class="fa-solid fa-gem"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">Fine Jewelry</h5>
                        <p class="text-muted small mb-2">Natural diamonds, rare rubies, Cartier, Bulgari heritage.</p>
                        <span class="text-teal small fw-semibold">205 Active Lots &rarr;</span>
                    </a>
                </div>

                <!-- Cat 5 -->
                <div class="col-sm-6 col-lg-4">
                    <a href="#featured-auctions" class="ae-cat-card d-block p-4 rounded-4 text-decoration-none border h-100">
                        <div class="ae-cat-icon mb-3">
                            <i class="fa-solid fa-landmark"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">Antiques &amp; History</h5>
                        <p class="text-muted small mb-2">Dynasty ceramics, ancient coinage, royal decorative arts.</p>
                        <span class="text-teal small fw-semibold">94 Active Lots &rarr;</span>
                    </a>
                </div>

                <!-- Cat 6 -->
                <div class="col-sm-6 col-lg-4">
                    <a href="#featured-auctions" class="ae-cat-card d-block p-4 rounded-4 text-decoration-none border h-100">
                        <div class="ae-cat-icon mb-3">
                            <i class="fa-solid fa-box-archive"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">Rare Collectibles</h5>
                        <p class="text-muted small mb-2">First-edition books, graded comics, historical memorabilia.</p>
                        <span class="text-teal small fw-semibold">176 Active Lots &rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== WHY CHOOSE AUCTIONERA? ==================== -->
    <section class="py-5 ae-bg-soft">
        <div class="container py-3">
            <div class="text-center max-w-700 mx-auto mb-5">
                <span class="text-uppercase small fw-bold text-teal tracking-wider">The Standard of Trust</span>
                <h2 class="display-6 fw-bold mb-2">Why Choose AuctionEra?</h2>
                <p class="text-muted">A premier platform engineered for absolute security, buyer confidence, and global prestige.</p>
            </div>

            <div class="row g-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="ae-feature-box p-4 rounded-4 bg-white border h-100">
                        <div class="feature-icon-bubble mb-3 text-teal">
                            <i class="fa-solid fa-certificate"></i>
                        </div>
                        <h5 class="fw-bold mb-2">100% Verified Provenance</h5>
                        <p class="text-muted small mb-0">Every lot undergoes rigorous multi-point physical verification and certificate validation by vetted master appraisers.</p>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="ae-feature-box p-4 rounded-4 bg-white border h-100">
                        <div class="feature-icon-bubble mb-3 text-teal">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Secure Escrow Protection</h5>
                        <p class="text-muted small mb-0">Funds are held in insured tier-1 banking escrow until physical inspection and formal sign-off upon delivery.</p>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="ae-feature-box p-4 rounded-4 bg-white border h-100">
                        <div class="feature-icon-bubble mb-3 text-teal">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Zero-Latency Bidding</h5>
                        <p class="text-muted small mb-0">Real-time socket architecture guarantees instantaneous sub-millisecond bid execution without sniping delays.</p>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="ae-feature-box p-4 rounded-4 bg-white border h-100">
                        <div class="feature-icon-bubble mb-3 text-teal">
                            <i class="fa-solid fa-truck-fast"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Global White-Glove Shipping</h5>
                        <p class="text-muted small mb-0">Fully armored, climate-controlled, customs-cleared transit with end-to-end multi-million dollar transit insurance.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== HOW AUCTIONERA WORKS ==================== -->
    <section class="py-5 bg-white">
        <div class="container py-3">
            <div class="text-center max-w-700 mx-auto mb-5">
                <span class="text-uppercase small fw-bold text-teal tracking-wider">Simple &amp; Transparent</span>
                <h2 class="display-6 fw-bold mb-2">How AuctionEra Works</h2>
                <p class="text-muted">From verification to final delivery, complete your high-value acquisitions in three effortless steps.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="step-card p-4 rounded-4 border text-center h-100">
                        <div class="step-badge rounded-circle mx-auto mb-3">1</div>
                        <h5 class="fw-bold mb-2">Register &amp; Get Verified</h5>
                        <p class="text-muted small mb-0">Create your account and complete identity verification in minutes to access exclusive reserve bidding rooms.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="step-card p-4 rounded-4 border border-teal text-center h-100 step-card-active shadow-sm">
                        <div class="step-badge step-badge-active rounded-circle mx-auto mb-3">2</div>
                        <h5 class="fw-bold mb-2">Place Your Live Bid</h5>
                        <p class="text-muted small mb-0">Participate via live real-time auction or submit incremental proxy max-bids with automated protection limits.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="step-card p-4 rounded-4 border text-center h-100">
                        <div class="step-badge rounded-circle mx-auto mb-3">3</div>
                        <h5 class="fw-bold mb-2">Win &amp; Receive Securely</h5>
                        <p class="text-muted small mb-0">Finalize payment through escrow and receive your fully insured asset delivered directly to your door.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== RECENTLY SOLD ==================== -->
    <section class="py-5 ae-bg-soft">
        <div class="container py-3">
            <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
                <div>
                    <span class="text-uppercase small fw-bold text-muted tracking-wider">Archive</span>
                    <h2 class="display-6 fw-bold mb-0">Recently Sold</h2>
                </div>
                <a href="#featured-auctions" class="text-teal fw-semibold text-decoration-none">
                    Explore Archive <i class="fa-solid fa-arrow-right small"></i>
                </a>
            </div>

            <div class="row g-4">
                <!-- Sold 1 -->
                <div class="col-sm-6 col-lg-4">
                    <div class="card ae-sold-card border-0 rounded-4 shadow-sm bg-white overflow-hidden h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=600&q=80" alt="Diamond Ring" class="card-img-top">
                            <span class="badge bg-success position-absolute top-3 start-3 rounded-pill px-3 py-1">Sold Lot</span>
                        </div>
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-1">5.20ct Vivid Royal Blue Sapphire Ring</h6>
                            <p class="text-muted small mb-2">Lot #089 &bull; Sold on Sept 22, 2026</p>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="text-muted small">Hammer Price</span>
                                <span class="fw-bold fs-5 text-teal">$210,000</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sold 2 -->
                <div class="col-sm-6 col-lg-4">
                    <div class="card ae-sold-card border-0 rounded-4 shadow-sm bg-white overflow-hidden h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=600&q=80" alt="Leica M3" class="card-img-top">
                            <span class="badge bg-success position-absolute top-3 start-3 rounded-pill px-3 py-1">Sold Lot</span>
                        </div>
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-1">1954 Leica M3 Rangefinder Prototype No. 008</h6>
                            <p class="text-muted small mb-2">Lot #073 &bull; Sold on Sept 18, 2026</p>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="text-muted small">Hammer Price</span>
                                <span class="fw-bold fs-5 text-teal">$88,000</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sold 3 -->
                <div class="col-sm-6 col-lg-4">
                    <div class="card ae-sold-card border-0 rounded-4 shadow-sm bg-white overflow-hidden h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1549887534-1541e9326642?auto=format&fit=crop&w=600&q=80" alt="Abstract Canvas" class="card-img-top">
                            <span class="badge bg-success position-absolute top-3 start-3 rounded-pill px-3 py-1">Sold Lot</span>
                        </div>
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-1">Basquiat-Inspired Mixed Media Canvas 1983</h6>
                            <p class="text-muted small mb-2">Lot #065 &bull; Sold on Sept 14, 2026</p>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="text-muted small">Hammer Price</span>
                                <span class="fw-bold fs-5 text-teal">$540,000</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== SELL WITH US / CONSIGNMENT CTA ==================== -->
    <section class="py-5 bg-white">
        <div class="container py-3">
            <div class="ae-seller-banner p-4 p-lg-5 rounded-5 border">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="badge bg-teal-subtle text-teal fw-semibold rounded-pill px-3 py-1-5 mb-3">Consignment &bull; Private Sales</span>
                        <h2 class="display-6 fw-bold mb-3">Have Something Valuable to Sell?</h2>
                        <p class="text-muted lead fs-6 mb-4">Consign with AuctionEra to showcase your prized lots in front of vetted collectors worldwide. Competitive 0% seller commission tiers available for qualifying items.</p>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-circle-check text-teal"></i>
                                    <span class="small fw-semibold">Appraisal within 24-48 Hours</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-circle-check text-teal"></i>
                                    <span class="small fw-semibold">Fully Insured In-House Storage</span>
                                </div>
                            </div>
                        </div>

                        <button class="btn btn-teal px-4 py-2-5 rounded-3 fw-semibold" id="requestValuationBtn">
                            Request Free Valuation
                        </button>
                    </div>

                    <div class="col-lg-5">
                        <div class="seller-image-frame rounded-4 overflow-hidden shadow">
                            <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=800&q=80" alt="Art Appraisal" class="img-fluid w-100 object-fit-cover">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== FINAL CALL TO ACTION ==================== -->
    <section class="py-5 text-center ae-bg-soft">
        <div class="container py-4 max-w-700 mx-auto">
            <h2 class="display-6 fw-bold mb-3">Your Next Great Find Is Waiting.</h2>
            <p class="text-muted mb-4">Join thousands of verified collectors and start bidding on world-class items today.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="#live-auctions" class="btn btn-teal px-4 py-2-5 rounded-3 fw-semibold">
                    Explore Auctions
                </a>
                <a href="#featured-auctions" class="btn btn-outline-secondary px-4 py-2-5 rounded-3 fw-semibold">
                    Browse Categories
                </a>
            </div>
        </div>
    </section>

</main>

<!-- ==================== LIVE BID MODAL ==================== -->
<div class="modal fade" id="bidModal" tabindex="-1" aria-labelledby="bidModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <div>
                    <span class="badge bg-teal-subtle text-teal rounded-pill px-2 py-1 small" id="modalLotNumber">Lot #000</span>
                    <h5 class="modal-title fw-bold mt-1" id="bidModalLabel">Place Your Bid</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-3">
                <p class="text-muted small mb-3" id="modalItemTitle">Item Title Here</p>

                <div class="p-3 bg-light rounded-3 d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <span class="text-muted small d-block">Current Leading Bid</span>
                        <span class="fs-4 fw-bold text-dark" id="modalCurrentBid">$0</span>
                    </div>
                    <div class="text-end">
                        <span class="text-muted small d-block">Minimum Next Bid</span>
                        <span class="fs-5 fw-semibold text-teal" id="modalMinBid">$0</span>
                    </div>
                </div>

                <form id="bidForm">
                    <label class="form-label small fw-semibold">Quick Increments</label>
                    <div class="d-flex gap-2 mb-3">
                        <button type="button" class="btn btn-outline-secondary btn-sm flex-fill increment-btn" data-inc="500">+$500</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm flex-fill increment-btn" data-inc="1000">+$1,000</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm flex-fill increment-btn" data-inc="5000">+$5,000</button>
                    </div>

                    <div class="mb-3">
                        <label for="bidAmountInput" class="form-label small fw-semibold">Your Bid Amount ($ USD)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">$</span>
                            <input type="number" class="form-control" id="bidAmountInput" placeholder="Enter bid amount" required>
                        </div>
                        <div class="form-text small" id="bidValidationText">Must be greater than current bid.</div>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="termsCheck" required>
                        <label class="form-check-label small text-muted" for="termsCheck">
                            I agree to the AuctionEra Terms of Sale and Escrow Protocol.
                        </label>
                    </div>

                    <button type="submit" class="btn btn-teal w-100 py-2-5 rounded-3 fw-semibold">
                        Confirm &amp; Submit Bid
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ==================== TOAST NOTIFICATION CONTAINER ==================== -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1090;">
    <div id="aeToast" class="toast align-items-center text-bg-dark border-0 rounded-3 shadow" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2">
                <i class="fa-solid fa-circle-check text-teal"></i>
                <span id="toastMessage">Bid placed successfully!</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>


<script src="{{ asset('asset/js/userhome.js') }}"></script>

@endsection