<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AuctionEra</title>

  <!-- Font Awesome 6.5.1 CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- Bootstrap 5 CSS -->
  <link rel="stylesheet" href="{{ asset('asset/bootstrap-5/css/bootstrap.min.css') }}">

  <!-- Custom Header CSS -->
  <link rel="stylesheet" href="{{ asset('asset/css/buyer/header.css') }}">
</head>

<body>

  <!-- Top Utility Bar -->
  <div class="ae-top-bar d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center">
      <div>
        <span class="me-3"><i class="fa-solid fa-headset me-1 text-warning"></i> 24/7 Bidding Support</span>
        <span><i class="fa-solid fa-shield-halved me-1 text-info"></i> Verified Sellers &amp; Secure Escrow</span>
      </div>
      <div class="d-flex align-items-center gap-3">
        <a href="#"><i class="fa-regular fa-circle-question me-1"></i> How It Works</a>
        <span>|</span>
        @guest
        <a href="{{ route('userlogin') }}">
          <i class="fa-solid fa-right-to-bracket me-1"></i> Login
        </a>
        <a href="{{ route('user.register') }}">
          <i class="fa-solid fa-user-lock me-1"></i> Register
        </a>
        @endguest
        @auth
        <span class="text-white fw-bolder ">Welcome, {{ Auth::user()->name }}</span>
        @endauth
      </div>
    </div>
  </div>

 <!-- Main Navbar -->
<nav class="navbar navbar-expand-lg ae-navbar py-2">
  <div class="container">
    <!-- Brand Logo -->
    <a class="navbar-brand d-flex align-items-center m-0" href="#">
      <img src="{{ asset('asset/image/logo.png') }}" alt="AuctionEra Logo" class="ae-logo">
    </a>

    <!-- Right Action Icons + Mobile Toggle (Always visible on mobile & desktop) -->
    <div class="d-flex align-items-center gap-2 gap-lg-3 order-lg-3">
      <a href="#" class="ae-icon-btn" title="Watchlist">
        <i class="fa-regular fa-heart"></i>
        <span class="badge">3</span>
      </a>
      <a href="#" class="ae-icon-btn" title="Notifications">
        <i class="fa-regular fa-bell"></i>
        <span class="badge">1</span>
      </a>

      <!-- Profile Dropdown -->
      @auth
      <div class="dropdown">
        <button
          type="button"
          class="ae-profile-btn"
          id="userProfileDropdown"
          data-bs-toggle="dropdown"
          aria-expanded="false"
          title="Account Menu">
          @if(Auth::user()->profile_image)
            <img src="{{ asset('uploads/profiles/' . Auth::user()->profile_image) }}" alt="{{ Auth::user()->name }}">
          @else
            <i class="fa-solid fa-user"></i>
          @endif
        </button>

        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg ae-profile-dropdown mt-2" aria-labelledby="userProfileDropdown">
          <li class="ae-dropdown-header px-3 py-2">
            <div class="ae-user-name fw-semibold">{{ Auth::user()->name }}</div>
            <div class="ae-user-email small text-muted">{{ Auth::user()->email }}</div>
          </li>

          <li><hr class="dropdown-divider my-1"></li>

          <li>
            <a class="dropdown-item ae-dropdown-item d-flex align-items-center gap-2" href="{{ route('user.profile') }}">
              <span class="ae-icon-box text-primary">
                <i class="fa-solid fa-user ae-menu-icon"></i>
              </span>
              <span class="ae-item-text">Profile</span>
            </a>
          </li>

          <li>
            <a class="dropdown-item ae-dropdown-item d-flex align-items-center gap-2" href="#">
              <span class="ae-icon-box text-success">
                <i class="fa-solid fa-gauge"></i>
              </span>
              <span class="ae-item-text">Dashboard</span>
            </a>
          </li>

          <li><hr class="dropdown-divider my-1"></li>

          <!-- Logout -->
          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="dropdown-item ae-dropdown-item ae-logout-item d-flex align-items-center gap-2">
                <span class="ae-icon-box text-danger">
                  <i class="fa-solid fa-right-from-bracket ae-menu-icon"></i>
                </span>
                <span class="ae-item-text">Logout</span>
              </button>
            </form>
          </li>
        </ul>
      </div>
      @endauth

      <!-- Mobile Menu Toggle -->
      <button
        class="navbar-toggler border-0 shadow-none p-1 ms-1"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#auctionNavbarContent"
        aria-controls="auctionNavbarContent"
        aria-expanded="false"
        aria-label="Toggle navigation">
        <i class="fa-solid fa-bars fs-4 text-dark"></i>
      </button>
    </div>

    <!-- Collapsible Menu Links -->
    <div class="collapse navbar-collapse order-lg-2" id="auctionNavbarContent">
      <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-3 ae-mobile-nav">
        <li class="nav-item">
          <a class="nav-link active" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-inline-flex align-items-center gap-2" href="#">
            <span>Live Lots</span>
            <span class="ae-live-badge">Live</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('categories.browse') }}" id="categoryDropdown">Categories</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Upcoming</a>
        </li>

        <!-- Seller-only Links -->
        @if(Auth::check() && Auth::user()->role === 'seller')
        <li class="nav-item">
          <a class="nav-link" href="#">History</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">FAQ</a>
        </li>
        @endif
      </ul>
    </div>
  </div>
</nav>



  <!-- Safety check script to verify Bootstrap initialization -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Re-initialize dropdowns if dynamic issues occur
      var dropdownTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="dropdown"]'));
      dropdownTriggerList.map(function(dropdownToggleEl) {
        return new bootstrap.Dropdown(dropdownToggleEl);
      });
    });
  </script>
</body>

</html>