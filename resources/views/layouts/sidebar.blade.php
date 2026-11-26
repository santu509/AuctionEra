<link rel="stylesheet" type="text/css" href="{{ asset('asset/css/admin/sideber.css') }}">

<!-- Sidebar HTML -->
<aside class="admin-sidebar shadow-sm d-flex flex-column" id="adminSidebar">

    <!-- Sidebar Header with Logo & Mobile Close Button -->
    <div class="sidebar-header position-relative border-bottom">

        <!-- Dedicated Logo Container -->
        <div class="sidebar-logo">
            <a href="#">
                <img src="{{ asset('asset/image/logo.png') }}" alt="AuctionEra Logo">
            </a>
        </div>

        <!-- Close button for mobile -->
        <button class="btn btn-sm btn-outline-secondary d-md-none position-absolute" id="closeSidebarBtn" style="top: 50%; transform: translateY(-50%); right: 15px;">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Sidebar Navigation -->
    <div class="sidebar-menu flex-grow-1 overflow-auto py-3">
        <ul class="nav flex-column mb-auto">
            <li class="nav-item px-3 mb-2">
                <a href="{{('/admin/dashboard')}}" class="nav-link active rounded d-flex align-items-center">
                    <i class="fas fa-home me-3 fw-bold w-20px text-center"></i>
                    <span class="fw-semibold">Dashboard</span>
                </a>
            </li>
            <li class="nav-item px-3 mb-2">
                <a href="{{route('admin.products.live')}}" class="nav-link rounded d-flex align-items-center">
                    <i class="fas fa-gavel me-3 fw-bold w-20px text-center"></i>
                    <span class="fw-semibold">Live Lots</span>
                    <span class="badge bg-danger rounded-pill ms-auto" style="font-size: 0.6rem;">LIVE</span>
                </a>
            </li>
            <li class="nav-item px-3 mb-2">
                <a href="{{('/admin/categories')}}" class="nav-link rounded d-flex align-items-center">
                    <i class="fas fa-th-large me-3 fw-bold w-20px text-center"></i>
                    <span class="fw-semibold">Categories</span>
                </a>
            </li>
            <li class="nav-item px-3 mb-2">
                <a href="{{route('admin.products')}}" class="nav-link rounded d-flex align-items-center">
                    <i class="fa-solid fa-clipboard-check me-3 fw-bold w-20px text-center"></i>
                    <span class="fw-semibold">Auctions Approvals</span>
                </a>
            </li>
            <li class="nav-item px-3 mb-2">
                <a href="{{ route('admin.products.upcoming') }}" class="nav-link rounded d-flex align-items-center">
                    <i class="fas fa-calendar-alt me-3 fw-bold w-20px text-center"></i>
                    <span class="fw-semibold">Upcoming Auctions</span>
                </a>
            </li>

            <li class="nav-item px-3 mt-4 mb-2">
                <span class="text-muted text-uppercase fs-7 fw-bold px-3">Vendors & Users</span>
            </li>

            <li class="nav-item px-3 mb-2">
                <a href="{{('/admin/usermanage')}}" class="nav-link rounded d-flex align-items-center">
                    <i class="fas fa-users me-3 fw-bold w-20px text-center"></i>
                    <span class="fw-semibold">Manage Users</span>
                </a>
            </li>
            <li class="nav-item px-3 mb-2">
                <a href="#" class="nav-link rounded d-flex align-items-center">
                    <i class="fas fa-store me-3 fw-bold w-20px text-center"></i>
                    <span class="fw-semibold">Vendor Approvals</span>
                </a>
            </li>
            <li class="nav-item px-3 mb-2">
                <a href="#" class="nav-link rounded d-flex align-items-center">
                    <i class="fas fa-cog me-3 fw-bold w-20px text-center"></i>
                    <span class="fw-semibold">System Settings</span>
                </a>
            </li>
        </ul>
    </div>
</aside>

<!-- Optional mobile overlay backdrop (placed outside the aside) -->
<div class="sidebar-backdrop d-md-none" id="sidebarBackdrop"></div>

<script type="text/javascript" src="{{ asset('asset/js/admin/sidebar.js') }}"></script>