<link rel="stylesheet" type="text/css" href="{{ asset('asset/css/admin/categories.css') }}">
@extends('layouts.adminapp')
@section('content')
<main class="content-wrapper">
    <!-- Header -->
    <div class="page-header">
        <div>
            <h2 class="page-title">Categories</h2>
            <p class="page-subtitle">Manage auction categories, active listings count, and taxonomy structure.</p>
        </div>
        <div class="header-actions">
            <button type="button" class="btn btn-info btn-glow">
                <i class="fa-solid fa-file-export"></i> Export CSV
            </button>
            <button type="button" class="btn add-new-category-btn  btn-glow" onclick="openAddCategoryModal()">
                <i class="fa-solid fa-plus"></i> Add New Category
            </button>
        </div>
    </div>

    <!-- Metric Cards -->
    <div class="metrics-grid">
        <div class="metric-card">
            <div class="metric-icon bg-teal-soft">
                <i class="fa-solid fa-layer-group text-teal"></i>
            </div>
            <div class="metric-info">
                <span class="metric-label">Total Categories</span>
                <h3 class="metric-value">{{$totalCategories}}</h3>
                <span class="metric-trend text-success"><i class="fa-solid fa-arrow-up"></i> some new added</span>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-icon bg-blue-soft">
                <i class="fa-solid fa-circle-check text-blue"></i>
            </div>
            <div class="metric-info">
                <span class="metric-label">Active Categories</span>
                <h3 class="metric-value">{{$activeCategories}}</h3>
                <span class="metric-trend text-muted">Currently live</span>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-icon bg-amber-soft">
                <i class="fa-solid fa-boxes-stacked text-amber"></i>
            </div>
            <div class="metric-info">
                <span class="metric-label">Total Listed Lots</span>
                <h3 class="metric-value">842</h3>
                <span class="metric-trend text-success"><i class="fa-solid fa-arrow-up"></i> Across all items</span>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-icon bg-red-soft">
                <i class="fa-solid fa-eye-slash text-red"></i>
            </div>
            <div class="metric-info">
                <span class="metric-label">Hidden / Draft</span>
                <h3 class="metric-value">{{$inactiveCategories}}</h3>
                <span class="metric-trend text-danger">Inactive state</span>
            </div>
        </div>
    </div>

    <!-- Table Container -->
    <div class="table-card">
        <!-- Filter Bar -->
        <div class="table-filter-bar">
            <form action="{{ route('admin.categories.index') }}" method="GET">
                <div class="search-input-box d-flex gap-3">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" id="filterCategorySearch" value="{{request('search')}}" placeholder="Search by category name">
                    <button class="btn  search-btn">Search</button>
                </div>
            </form>
            <div class="filter-controls">

                <form action="{{ route('admin.categories.index') }}" method="GET" class="d-inline-block">
                    <select name="status" class="form-select" id="filterCatStatus" onchange="this.form.submit()">
                        <option value="">All Statuses</option>


                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>
                            Active Only
                        </option>

                        <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>
                            Inactive Only
                        </option>
                    </select>
                </form>

                <a href="{{ route('admin.categories.index') }}"><button type="button" class="btn btn-outline btn-reset" onclick="resetCategoryFilters()" title="Reset Filters">
                        <i class="fa-solid fa-rotate-left"></i> Reset
                    </button>
                </a>
            </div>
        </div>



        <!-- Table -->
        <div class="table-responsive">
            <table class="user-data-table">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Total Lots</th>
                        <th>Created Date</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Row 1: Antique & Vintage Sculptures -->
                    <div class="table-responsive">

                <tbody>
                    <!-- 1. ADD THE FOREACH LOOP HERE -->
                    @foreach($categories as $category)
                    <tr>
                        <td>
                            <div class="user-meta">

                                <div>
                                    <!-- 2. Make sure this matches your DB column (title or name) -->
                                    <div class="user-name">{{ $category->name }}</div>

                                </div>
                            </div>
                        </td>

                        <td>
                            <div class="user-meta">

                                <div>
                                    <!-- 2. Make sure this matches your DB column (title or name) -->
                                    <div class="user-name" style="max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $category->description }}
                                    </div>

                                </div>
                            </div>
                        </td>

                        <td>
                            @if($category->status == 1)
                            <span class="status-pill status-active">Active</span>
                            @else
                            <span class="status-pill status-inactive">Inactive</span>
                            @endif
                        </td>

                        <!-- Hardcoded for now, you can update this when you have lots -->
                        <td><strong>0 Lots</strong> <span class="text-muted">(0 Live)</span></td>

                        <!-- 3. Make the date dynamic using Laravel's format() -->
                        <td>{{ $category->created_at->format('M d, Y') }}</td>

                        <td class="text-right">
                            <div class="action-buttons">
                                <button type="button" class="btn-icon"
                                    onclick="openViewCategoryModal(
    '{{ addslashes($category->name ?? '') }}', 
    '{{ $category->status == 1 ? 'Active' : 'Inactive' }}', 
    '{{ $category->created_at->format('M d, Y') }}',
    '{{ addslashes(preg_replace('/\r|\n/', ' ', $category->description ?? '')) }}'
)"
                                    title="View details">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                                <button type="button" class="btn-icon"
                                    onclick="openEditCategoryModal(
    {{ $category->id }}, 
    '{{ $category->name }}', 
    '{{ $category->description }}', 
    '{{ $category->type ?? 'parent' }}', 
    '{{ $category->status }}', 
    '{{ $category->icon_class ?? '' }}'
)"
                                    title="Edit category">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </button>

                            </div>
                        </td>
                    </tr>
                    <!-- 4. END THE FOREACH LOOP HERE -->
                    @endforeach
                </tbody>
            </table>
        </div>


        <!-- Pagination Footer -->
        @if($categories->hasPages())
        <div class="card-footer bg-white border-top py-3 px-4  flex-wrap justify-content-between align-items-center gap-5">


            {{ $categories->links('pagination::bootstrap-5') }}

        </div>
        @endif


        </tbody>
        </table>
    </div>


    </div>
</main>

<!-- View Category Modal -->
<div id="viewCategoryModal" class="modal-overlay" style="display: none;">
    <div class="modal-box modal-view-stylish">
        <div class="modal-glass-banner">
            <div class="banner-badge">AuctionEra Category Details</div>
            <button type="button" class="btn-close-circle" onclick="closeModal('viewCategoryModal')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="modal-body-stylish">
            <!-- Hero Badge -->
            <div class="profile-hero-badge">

                <div class="hero-details">
                    <div class="hero-header-line">
                        <!-- ID: viewCatName -->
                        <h3 id="viewCatName">Antique & Vintage</h3>
                        <!-- ID: viewCatStatusBadge     -->
                        <span id="viewCatStatusBadge" class="pill-glow status-active">Active</span>
                    </div>
                    <!-- <h3 id="viewCatName">Antique & Vintage</h3> -->
                </div>
            </div>

            <!-- Stats Bar -->
            <div class="activity-stats-grid">
                <!-- Created Date -->
                <div class="stat-tile">
                    <div class="stat-icon-wrap text-caramel"><i class="fa-regular fa-calendar-check"></i></div>
                    <div class="stat-content">
                        <!-- ID: viewCatCreated -->
                        <span class="stat-num text-sm" id="viewCatCreated">Sep 10, 2026</span>
                        <span class="stat-label">Created On</span>
                    </div>
                </div>

                <div class="stat-tile">
                    <div class="stat-icon-wrap text-caramel"><i class="fa-solid fa-boxes-stacked"></i></div>
                    <div class="stat-content">
                        <!-- ID: viewCatItems -->
                        <span class="stat-num text-sm" id="viewCatItems">24</span>
                        <span class="stat-label">Total Items</span>
                    </div>
                </div>



            </div>

            <!-- Info Rows -->
            <div class="interactive-info-panel">
                <div class="info-row-tile">
                    <div class="tile-icon"><i class="fa-solid fa-align-left"></i></div>
                    <div class="tile-text">
                        <span class="tile-label">Category Description</span>
                        <!-- ID: viewCatDesc -->
                        <textarea class="tile-value" id="viewCatDesc" style="border: none; outline: none; resize: none;" disabled>Traditional statues, brass art & murtis</textarea>


                    </div>
                </div>
            </div>
        </div>

        <div class="modal-footer-stylish">
            <button type="button" class="btn btn-glow btn-cancel" onclick="closeModal('viewCategoryModal')">Close View</button>
        </div>
    </div>
</div>





<!-- ================= MODAL: ADD CATEGORY ================= -->
<div id="addCategoryModal" class="modal-overlay" style="display: none;">
    <div class="modal-box modal-stylish">
        <div class="modal-header-stylish">
            <div class="header-content">
                <div class="header-icon-box bg-teal-soft">
                    <i class="fa-solid fa-plus text-teal"></i>
                </div>
                <div>
                    <h3>Add New Category</h3>
                    <p>Create a new category for your auctions</p>
                </div>
            </div>
            <button type="button" class="btn-close-circle" onclick="closeModal('addCategoryModal')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="modal-body-stylish">
                <!-- Segmented Status Bar -->
                <div class="status-quick-bar">
                    <span class="form-section-title">Visibility State</span>
                    <div class="segmented-control">
                        <label class="segment-btn">
                            <input type="radio" name="status" value="1" checked>
                            <span class="segment-label segment-active"><i class="fa-solid fa-circle-check"></i> Active</span>
                        </label>
                        <label class="segment-btn">
                            <input type="radio" name="status" value="0">
                            <span class="segment-label segment-suspended"><i class="fa-solid fa-eye-slash"></i> Inactive</span>
                        </label>
                    </div>
                </div>

                <div class="form-stylish-grid">

                    <div class="field-wrap full-width">
                        <label class="field-label">Description</label>
                        <div class="input-with-icon">
                            <i class="fa-solid fa-tag"></i>
                            <input type="text" name="name" class="input-stylish" required placeholder="e.g. Fine Art">
                        </div>
                    </div>



                    <div class="field-wrap full-width">
                        <label class="field-label">Description</label>
                        <div class="input-with-icon">
                            <i class="fa-solid fa-pen-nib"></i>
                            <input type="text" name="description" class="input-stylish" placeholder="Enter category description">
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer-stylish">
                <button type="button" class="btn btn-glow btn-cancel" onclick="closeModal('addCategoryModal')">Cancel</button>
                <button type="submit" class="btn add-new-category-btn btn-glow"><i class="fa-solid fa-plus"></i> Create Category</button>
            </div>
        </form>
    </div>
</div>


<!-- ================= MODAL 3: EDIT CATEGORY ================= -->
<div id="editCategoryModal" class="modal-overlay editModel">

    <div class="modal-box modal-stylish">
        <div class="modal-header-stylish">
            <div class="header-content">
                <div class="header-icon-box bg-blue-soft">
                    <i class="fa-regular fa-pen-to-square text-blue"></i>
                </div>
                <div>
                    <h3>Edit Category</h3>
                    <p>Update category details, taxonomy, and visibility status</p>
                </div>
            </div>
            <button type="button" class="btn-close-circle" onclick="closeModal('editCategoryModal')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('categories.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body-stylish">
                <input type="hidden" name="id" id="editCatId" value="{{ old('id') }}">
                <!-- Segmented Status Bar -->
                <div class="status-quick-bar">
                    <span class="form-section-title">Visibility State</span>
                    <div style="margin-bottom: 15px;">
                        <div class="segmented-control">
                            <label class="segment-btn">
                                <input type="radio" name="status" id="catStatusActiveRadio" value="1" {{ old('status', '1') == '1' ? 'checked' : '' }}>
                                <span class="segment-label segment-active"><i class="fa-solid fa-circle-check"></i> Active</span>
                            </label>
                            <label class="segment-btn">
                                <input type="radio" name="status" id="catStatusInactiveRadio" value="0" {{ old('status') == '0' ? 'checked' : '' }}>
                                <span class="segment-label segment-suspended"><i class="fa-solid fa-eye-slash"></i> Inactive</span>
                            </label>
                        </div>

                        @error('status')
                        <span style="color: red; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-stylish-grid">
                    <div class="field-wrap full-width">
                        <label class="field-label">Title</label>
                        <div style="margin-bottom: 15px;">


                            <div class="input-with-icon">
                                <i class="fa-solid fa-tag"></i>
                                <input type="text" name="name" id="editCatTitle" class="input-stylish" value="{{ old('name') }}" required>
                            </div>


                            @error('name')
                            <span style="color: red; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                            @enderror

                        </div>
                    </div>

                    <div class="field-wrap full-width">
                        <label class="field-label">Description</label>
                        <div style="margin-bottom: 15px;">
                            <div class="input-with-icon">
                                <i class="fa-solid fa-pen-nib"></i>
                                <textarea name="description" id="editCatDesc" class="input-stylish">{{ old('description') }}</textarea>
                            </div>

                            @error('description')
                            <span style="color: red; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer-stylish">
                <button type="button" class="btn btn-glow btn-cancel" onclick="closeModal('editCategoryModal')">Cancel</button>
                <button type="submit" class="btn add-new-category-btn btn-glow"><i class="fa-solid fa-floppy-disk"></i> Save Updates</button>
            </div>
        </form>
    </div>
</div>










<script>
    document.addEventListener("DOMContentLoaded", function() {

        @if($errors - > any())


        const editModal = document.getElementById('editCategoryModal');

        if (editModal) {

            editModal.style.display = 'flex';
        }

        @endif
    });
</script>
<script type="text/javascript" src="{{ asset('asset/js/admin/categories.js') }}"></script>
@endsection