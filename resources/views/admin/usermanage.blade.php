<link rel="stylesheet" type="text/css" href="{{ asset('asset/css/admin/usermanage.css') }}">
@extends('layouts.adminapp')
@section('content')
<style>

</style>
<main class="content-wrapper">
    <!-- Header -->
    <div class="page-header">
        <div>
            <h2 class="page-title">Manage Users</h2>
            <p class="page-subtitle">Monitor registered accounts, vendor verifications, and user access permissions.</p>
        </div>
        <div class="header-actions">
            <button type="button" class="btn btn-outline btn-glow btn-info">
                <i class="fa-solid fa-file-export"></i> Export CSV
            </button>

        </div>
    </div>

    <!-- Metric Cards -->
    <div class="metrics-grid">
        <div class="metric-card">
            <div class="metric-icon bg-teal-soft">
                <i class="fa-solid fa-users text-teal"></i>
            </div>
            <div class="metric-info">
                <span class="metric-label">Total Users</span>
                <h3 class="metric-value">{{$TotalCustomers}}</h3>
                <span class="metric-trend text-success"><i class="fa-solid fa-arrow-up"></i> +12% this month</span>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-icon bg-blue-soft">
                <i class="fa-solid fa-user-shield text-blue"></i>
            </div>
            <div class="metric-info">
                <span class="metric-label">Active Bidders</span>
                <h3 class="metric-value">{{$ActiveCustomers}}</h3>
                <span class="metric-trend text-muted">Currently active</span>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-icon bg-amber-soft">
                <i class="fa-solid fa-store text-amber"></i>
            </div>
            <div class="metric-info">
                <span class="metric-label">Verified Vendors</span>
                <h3 class="metric-value">{{$TotalSellers}}</h3>
                <span class="metric-trend text-success"><i class="fa-solid fa-arrow-up"></i> 8 pending</span>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-icon bg-red-soft">
                <i class="fa-solid fa-user-slash text-red"></i>
            </div>
            <div class="metric-info">
                <span class="metric-label">Suspended</span>
                <h3 class="metric-value">{{$InActiveCustomers}}</h3>
                <span class="metric-trend text-danger">Restricted access</span>
            </div>
        </div>
    </div>

    <!-- Table Container -->
    <div class="table-card">
        <!-- Filter Bar with Reset Button -->
        <div class="table-filter-bar">
            <form action="{{ route('admin.customer.index') }}" method="GET" class="d-flex justify-content-between align-items-center w-100 flex-wrap gap-3">
                <div class="search-input-box d-flex gap-3">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" id="filterSearch" value="{{ request('search') }}" placeholder="Search by name, email...">
                    <button class="btn" style="background-color: rgb(18, 155, 143); color:#ffffff; font-weight:600;">Search</button>
                </div>

                <div class="filter-controls ">
                    <select class="form-select " name="role" id="filterRole" onchange="this.form.submit()">
                        <option value="">All Roles</option>
                        @foreach($roles as $role)
                        <option value="{{ $role }}" {{ request('role') == $role ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $role)) }}
                        </option>
                        @endforeach
                    </select>

                    <select class="form-select"
                        name="status"
                        id="filterStatus"
                        onchange="this.form.submit()">

                        <option value="">All Status</option>

                        @foreach($statuses as $status)
                        <option value="{{ $status }}"
                            {{ request('status') !== null && request('status') == $status ? 'selected' : '' }}>
                            {{ $status == 1 ? 'Active' : 'Inactive' }}
                        </option>
                        @endforeach

                    </select>

                    <a href="{{route('admin.customer.index')}}" style="text-decoration:none;"><button type="button" class="d-flex btn reset-btn  btn-reset" onclick="resetFilters()" title="Reset Filters">
                            <i class="fa-solid fa-rotate-left"></i> Reset
                        </button>
                    </a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-muted">Sl</th>
                        <th class="text-muted">User</th>
                        <th class="text-muted">Phone</th>
                        <th class="text-muted">Role</th>
                        <th class="text-muted">Status</th>
                        <th class="text-muted">Participation</th>
                        <th class="text-muted">Joined Date</th>
                        <th class="text-right text-muted">Actions</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse($customers as $customer)

                    <tr>
                        <td class="pt-3 fs-6 font-bold">{{ $customers->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="user-meta">
                                <div class="user-avatar">
                                    @if($customer->profile_image)
                                    <img src="{{ asset('uploads/profiles/'. $customer->profile_image) }}"
                                        style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid rgb(17, 152, 141); box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                                   
                                    @endif
                                </div>
                                <div>
                                    <div class="user-name">{{ $customer->name }}</div>
                                    <div class="user-sub"> {{ $customer->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{$customer->phone}}</td>
                        <td>
                            <span class="badge  px-3 py-2 rounded-pill" style="background-color: #00838f" ;>
                                {{ ucfirst($customer->role) }}
                            </span>
                        </td>

                        <td>
                            @if($customer->status == 1)
                            <span class="badge  px-3 py-2 rounded-pill" style="background-color: rgb(16, 185, 129);">
                                Active
                            </span>
                            @else
                            <span class="badge  px-3 py-2 rounded-pill " style="background-color: #fee2e5;color:red;">
                                Inactive
                            </span>
                            @endif
                        </td>


                        <td>
                            <strong>{{ $customer->lots_count ?? 0 }} Lots</strong>
                            <span class=" text-muted">({{ $customer->bids_count ?? 0 }} Bids)</span>
                        </td>

                        <td>{{ $customer->created_at ? $customer->created_at->format('M d, Y') : 'N/A' }}</td>

                        <td class="text-right">
                            <div class="action-buttons">
                                <!-- View Button -->

                                <button type="button"
                                    class="btn-icon"
                                    onclick="openModal(this)"
                                    data-id="{{ $customer->id }}"
                                    data-name="{{ $customer->name }}"
                                    data-email="{{ $customer->email }}"
                                    data-phone="{{ $customer->phone }}"
                                    data-role="{{ $customer->role }}"
                                    data-status="{{ $customer->status }}"
                                    data-image="{{ $customer->profile_image ? asset('uploads/profiles/' . $customer->profile_image) : '' }}">

                                    <i class="fa-regular fa-eye"></i>
                                </button>


                                <!-- Suspend Button (You might want to wrap this in a form for a POST/DELETE request) -->
                                <form action="{{ url('/admin/customer/disable/' . $customer->id) }}" method="POST" class="status-form" style="display:inline-block;">
                                    @csrf

                                    @if($customer->status == 1)
                                    <!-- Suspend Button -->
                                    <button type="button" class="btn-icon text-danger toggle-btn" data-status="suspend" title="Suspend">
                                        <i class="fa-solid fa-ban"></i>
                                    </button>
                                    @else
                                    <!-- Activate Button -->
                                    <button type="button" class="btn-icon text-success toggle-btn" data-status="activate" title="Activate">
                                        <i class="fa-solid fa-check-circle"></i>
                                    </button>
                                    @endif

                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-danger">No users found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>


        <!-- Pagination -->
        <div class="px-3 py-3">
            {{ $customers->links() }}
        </div>

    </div>
</main>



<!-- view model -->

<div id="viewUserModal" class="modal-overlay">

    <div class="modal-box modal-view-stylish">

        <!-- Modal Header -->
        <div class="modal-glass-banner">
            <div class="banner-badge">
                AuctionEra Identity Profile
            </div>

            <button type="button"
                class="btn-close-circle"
                onclick="closeModal('viewUserModal')"
                aria-label="Close modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="modal-body-stylish">

            <!-- Customer Profile -->
            <div class="profile-hero-badge">

                <div class="hero-avatar-ring">

                    <!-- Customer Profile Image -->
                    <img
                        src=""
                        alt="Customer Profile"
                        class="hero-avatar-glow"
                        id="viewAvatarImage"
                        style="display: none;">

                    <!-- Fallback Initial -->
                    <span
                        class="hero-avatar-glow hero-avatar-initial"
                        id="viewAvatarInitial">
                        U
                    </span>

                </div>

                <div class="hero-details">

                    <div class="hero-header-line d-flex">

                        <h3 id="viewName">Customer Name</h3>
                        <br><br>
                        <span id="viewStatusBadge"
                            class="pill-glow status-active">
                            Active
                        </span>

                    </div>



                    <div class="hero-tags">

                        <span id="viewRoleBadge" class="chip-badge">
                            User
                        </span>

                        <span class="chip-badge chip-verified">
                            <i class="fa-solid fa-shield-check"></i>
                            AuctionEra Member
                        </span>

                    </div>

                </div>
            </div>

            <!-- Customer Information -->
            <div class="interactive-info-panel">

                <!-- Email -->
                <div class="info-row-tile"
                    onclick="copyToClipboard('viewEmail', this)"
                    title="Click to copy email">

                    <div class="tile-icon">
                        <i class="fa-regular fa-envelope"></i>
                    </div>

                    <div class="tile-text">
                        <span class="tile-label">Official Email</span>
                        <span class="tile-value" id="viewEmail">-</span>
                    </div>

                    <button type="button" class="tile-action-btn"
                        aria-label="Copy email">
                        <i class="fa-regular fa-copy"></i>
                    </button>

                </div>

                <!-- Phone -->
                <div class="info-row-tile"
                    onclick="copyToClipboard('viewPhone', this)"
                    title="Click to copy phone">

                    <div class="tile-icon">
                        <i class="fa-solid fa-phone"></i>
                    </div>

                    <div class="tile-text">
                        <span class="tile-label">Phone Contact</span>
                        <span class="tile-value" id="viewPhone">-</span>
                    </div>

                    <button type="button" class="tile-action-btn"
                        aria-label="Copy phone">
                        <i class="fa-regular fa-copy"></i>
                    </button>

                </div>

            </div>
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer-stylish">

            <button type="button"
                class="btn btn-outline close-view-btn"
                onclick="closeModal('viewUserModal')">
                Close Window
            </button>

        </div>

    </div>
</div>



<!-- ================= MODAL 2: ADD NEW USER (Role Selector Cards & Password Eye) ================= -->
<div id="addUserModal" class="modal-overlay">
    <div class="modal-box modal-stylish">
        <div class="modal-header-stylish">
            <div class="header-content">
                <div class="header-icon-box bg-teal-soft">
                    <i class="fa-solid fa-user-plus text-teal"></i>
                </div>
                <div>
                    <h3>Create New Account</h3>
                    <p>Onboard a bidder, seller, or platform administrator</p>
                </div>
            </div>
            <button type="button" class="btn-close-circle" onclick="closeModal('addUserModal')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form onsubmit="handleFormSubmit(event, 'addUserModal')">
            <div class="modal-body-stylish">
                <!-- Role Selector Cards -->
                <div class="role-selector-container">
                    <label class="form-section-title">Select User Role</label>
                    <div class="role-cards-grid">
                        <label class="role-radio-card active">
                            <input type="radio" name="add_role" value="bidder" checked onchange="handleRoleCardChange(this)">
                            <div class="role-card-ui">
                                <i class="fa-solid fa-hand-pointer"></i>
                                <span class="role-title">Bidder</span>
                                <span class="role-desc">Can bid on live lots</span>
                            </div>
                        </label>
                        <label class="role-radio-card">
                            <input type="radio" name="add_role" value="vendor" onchange="handleRoleCardChange(this)">
                            <div class="role-card-ui">
                                <i class="fa-solid fa-store"></i>
                                <span class="role-title">Vendor</span>
                                <span class="role-desc">Create & sell lots</span>
                            </div>
                        </label>
                        <label class="role-radio-card">
                            <input type="radio" name="add_role" value="admin" onchange="handleRoleCardChange(this)">
                            <div class="role-card-ui">
                                <i class="fa-solid fa-user-shield"></i>
                                <span class="role-title">Admin</span>
                                <span class="role-desc">Full dashboard access</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="form-stylish-grid">
                    <div class="field-wrap">
                        <label class="field-label">Full Name</label>
                        <div class="input-with-icon">
                            <i class="fa-regular fa-user"></i>
                            <input type="text" class="input-stylish" placeholder="e.g. Rahul Mukherjee" required>
                        </div>
                    </div>

                    <div class="field-wrap">
                        <label class="field-label">Username</label>
                        <div class="input-with-icon">
                            <i class="fa-solid fa-at"></i>
                            <input type="text" class="input-stylish" placeholder="rahul_99" required>
                        </div>
                    </div>

                    <div class="field-wrap">
                        <label class="field-label">Email Address</label>
                        <div class="input-with-icon">
                            <i class="fa-regular fa-envelope"></i>
                            <input type="email" class="input-stylish" placeholder="rahul@example.com" required>
                        </div>
                    </div>

                    <div class="field-wrap">
                        <label class="field-label">Phone Number</label>
                        <div class="input-with-icon">
                            <i class="fa-solid fa-phone"></i>
                            <input type="tel" class="input-stylish" placeholder="+91 98765 00000">
                        </div>
                    </div>

                    <div class="field-wrap full-width">
                        <label class="field-label">Initial Password</label>
                        <div class="input-with-icon">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" id="addPasswordInput" class="input-stylish" placeholder="Minimum 8 characters" required>
                            <button type="button" class="btn-toggle-eye" onclick="togglePasswordVisibility('addPasswordInput', this)">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer-stylish">
                <button type="button" class="btn btn-outline" onclick="closeModal('addUserModal')">Cancel</button>
                <button type="submit" class="btn btn-primary btn-glow"><i class="fa-solid fa-plus"></i> Create Account</button>
            </div>
        </form>
    </div>
</div>






<script type="text/javascript" src="{{ asset('asset/js/admin/usermanage.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection