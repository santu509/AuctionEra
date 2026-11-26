<link rel="stylesheet" href="{{ asset('asset/css/admin/navbar.css') }}">

<nav class="navbar navbar-expand admin-navbar bg-white border-bottom shadow-sm px-3">
    <div class="container-fluid px-0">
        <!-- Mobile Sidebar Toggle -->
        <button class="btn btn-outline-teal d-lg-none me-3" id="mobileSidebarToggle" type="button" aria-label="Toggle navigation">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Search Form -->
        <div class="d-flex align-items-center flex-grow-1">
            <form class="d-none d-md-flex w-50 position-relative">
                <input class="form-control rounded-pill pe-5 shadow-none border-1" type="search" placeholder="Search lots, users, settings..." aria-label="Search">
                <button class="btn text-white bg-teal rounded-circle position-absolute end-0 top-0 mt-1 me-1 d-flex align-items-center justify-content-center" type="submit" style="width: 30px; height: 30px; padding: 0;">
                    <i class="fas fa-search" style="font-size: 0.75rem;"></i>
                </button>
            </form>
        </div>

        <!-- Right Side Nav Items -->
        <ul class="navbar-nav ms-auto d-flex align-items-center flex-row">
            <!-- Heart Icon -->
            <li class="nav-item me-3">
                <a class="nav-link position-relative p-2" href="#">
                    <i class="far fa-heart fs-5 text-secondary"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-teal border border-light rounded-circle" style="width: 8px; height: 8px;">
                        <span class="visually-hidden">New alerts</span>
                    </span>
                </a>
            </li>
            
            <!-- Bell Notification -->
            <li class="nav-item me-3">
                <a class="nav-link position-relative p-2" href="#">
                    <i class="far fa-bell fs-5 text-secondary"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-teal" style="font-size: 0.6rem;">
                        3
                        <span class="visually-hidden">unread messages</span>
                    </span>
                </a>
            </li>
            
            <!-- Admin Profile Dropdown -->
            <li class="nav-item dropdown ms-2">
                <a class="nav-link d-flex align-items-center p-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="bg-teal text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="d-none d-sm-inline text-dark fw-semibold small">Admin</span>
                    <i class="fas fa-chevron-down ms-2 text-muted" style="font-size: 0.75rem;"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                    <li><a class="dropdown-item py-2" href="#"><i class="far fa-user me-2 text-muted"></i>Profile</a></li>
                    <li><a class="dropdown-item py-2" href="#"><i class="fas fa-cog me-2 text-muted"></i>Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2 text-danger" href="{{route('Adminlogout')}}"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>

<script src="{{ asset('asset/js/admin/navbar.js') }}"></script>