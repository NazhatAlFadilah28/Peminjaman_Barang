<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarangKu</title>

    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="assets/img/logo.webp" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/logo.webp') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Vendor CSS -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS -->
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">

</head>

<body class="index-page">

    <!-- ======= Header ======= -->
    <header id="header" class="header d-flex align-items-center sticky-top">
        <div class="container-fluid container-xl d-flex align-items-center position-relative">

            <a class="logo d-flex align-items-center me-auto">
                <i class="bi bi-box-seam fs-1 text-primary"></i>
                <h1 class="sitename ms-2">BarangKu</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="{{ url('/dashboard') }}"><i class="bi bi-house-door me-2"></i>Home</a></li>
                    @if(Auth::user()->role === 'admin')
                    <li><a href="{{ url('/peminjaman') }}"><i class="bi bi-clipboard-check me-2"></i>Data Peminjaman</a></li>
                    <li><a href="{{ url('/barang') }}"><i class="bi bi-box-seam me-2"></i>Stok Barang</a></li>
                    <li><a href="{{ url('/pengembalian') }}"><i class="bi bi-arrow-return-left me-2"></i>Data Pengembalian</a></li>
                    @else
                    <li><a href="{{ url('/peminjaman/create') }}"><i class="bi bi-cart-plus me-2"></i>Pinjaman</a></li>
                    <li><a href="{{ url('/pengembalian/create') }}"><i class="bi bi-arrow-return-left me-2"></i>Pengembalian</a></li>
                    @endif
                </ul>
            </nav>

            <div class="d-flex align-items-center me-3">
                <span class="text-muted small">
                    <i class="bi bi-person-circle me-1"></i>
                    {{ Auth::user()->name }}
                    @if(Auth::user()->role === 'admin')
                    <span class="badge bg-danger ms-1">Admin</span>
                    @else
                    <span class="badge bg-primary ms-1">Pelanggan</span>
                    @endif
                </span>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn-getstarted">
                    <i class="bi bi-box-arrow-right me-2"></i>Log Out
                </button>
            </form>
        </div>
    </header>
    <!-- End Header -->

    <!-- ======= Main Content ======= -->
    <main class="main">
        @yield('content')
    </main>
    <!-- End Main -->
    <footer>
        @yield('footer')
    </footer>
    <!-- Scroll Top -->
    <a href="#" id="scroll-top"
        class="scroll-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>