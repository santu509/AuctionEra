@include('layouts.header')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<section>
    @yield('content')
</section>

@include('layouts.footer')
@include('layouts.alerts')