@extends('layouts.adminapp')
@section('content')
<!-- Dashboard Main Content -->
<div class="container-fluid px-3 py-4 dashboard-main-content">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark mb-0">Dashboard Overview</h4>
        <span class="text-muted"><i class="far fa-calendar-alt me-2"></i>Today's Date</span>
    </div>

    <!-- KPI Cards Row -->
    <div class="row g-4 mb-4">
        <!-- Total Users -->
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-wrapper bg-light-teal text-teal rounded-circle d-flex align-items-center justify-content-center me-3">
                        <i class="fas fa-users fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Users</h6>
                        <h3 class="fw-bold mb-0">1,245</h3>
                    </div>
                </div>
            </div>
        </div>
        <!-- Live Auctions -->
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-wrapper bg-light-danger text-danger rounded-circle d-flex align-items-center justify-content-center me-3">
                        <i class="fas fa-gavel fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Live Lots</h6>
                        <h3 class="fw-bold mb-0">34 <span class="badge bg-danger ms-2" style="font-size: 0.65rem;">LIVE</span></h3>
                    </div>
                </div>
            </div>
        </div>
        <!-- Pending Vendors -->
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-wrapper bg-light-warning text-warning rounded-circle d-flex align-items-center justify-content-center me-3">
                        <i class="fas fa-store-alt-slash fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Pending Vendors</h6>
                        <h3 class="fw-bold mb-0">12</h3>
                    </div>
                </div>
            </div>
        </div>
        <!-- Recent Bids -->
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-wrapper bg-light-success text-success rounded-circle d-flex align-items-center justify-content-center me-3">
                        <i class="fas fa-hand-holding-usd fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Bids Placed Today</h6>
                        <h3 class="fw-bold mb-0">856</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tables Row -->
    <div class="row g-4">
        <!-- Recent Live Bids -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Recent Real-Time Bids</h6>
                    <a href="#" class="text-teal text-decoration-none small fw-semibold">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="text-muted small">
                                <tr>
                                    <th>Lot Name</th>
                                    <th>Bidder</th>
                                    <th>Amount</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded p-2 me-3"><i class="fas fa-image text-muted"></i></div>
                                            <span class="fw-semibold">Antique Brass Murti</span>
                                        </div>
                                    </td>
                                    <td>@priyabrata_b</td>
                                    <td class="fw-bold text-teal">₹4,500</td>
                                    <td class="text-muted small">2 mins ago</td>
                                    <td><span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">Winning</span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded p-2 me-3"><i class="fas fa-image text-muted"></i></div>
                                            <span class="fw-semibold">Handcrafted Vase</span>
                                        </div>
                                    </td>
                                    <td>@rahul_99</td>
                                    <td class="fw-bold text-teal">₹1,200</td>
                                    <td class="text-muted small">15 mins ago</td>
                                    <td><span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25">Outbid</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Required / Pending Approvals -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h6 class="fw-bold mb-0">Action Required</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                        <div>
                            <h6 class="mb-1 fw-semibold">Vendor Approval</h6>
                            <p class="mb-0 text-muted small">Siddha Art Creation requested seller access.</p>
                        </div>
                        <button class="btn btn-sm btn-teal text-white px-3">Review</button>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="mb-1 fw-semibold">Lot Verification</h6>
                            <p class="mb-0 text-muted small">5 new lots require admin approval.</p>
                        </div>
                        <button class="btn btn-sm btn-teal text-white px-3">Review</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection