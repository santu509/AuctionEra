<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'AuctionEra Admin')</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('asset/bootstrap-5/css/bootstrap.min.css') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('asset/css/admin/adminapp.css') }}">

    @yield('css')
</head>

<body>

    <div class="d-flex w-100">

        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Page Content Wrapper (Navbar + Main Content) -->
        <div class="main-wrapper flex-grow-1">

            <!-- Navbar -->
            @include('layouts.navbar')

            <!-- Main Content -->
            <main class="flex-grow-1 min-vw-0">
                @yield('content')
            </main>

        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="{{ asset('asset/bootstrap-5/js/bootstrap.bundle.min.js') }}"></script>

    @yield('js')

    <!-- SweetAlert2 CDN (Global for Admin Panel) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#0d8275'
            });
            @endif

            @if(session('error'))
            Swal.fire({
                icon: 'warning',
                title: 'Cannot Disable Category!',
                text: "{{ session('error') }}",
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Okay, Got it'
            });
            @endif
        });
    </script>
</body>

</html>