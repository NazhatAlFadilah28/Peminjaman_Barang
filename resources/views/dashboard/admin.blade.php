@extends('dashboard.layout')

@section('content')
<main id="main">
    <!-- Page Title -->
    <div class="pagetitle">
        <h1>Dashboard Admin</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->

    <section class="section dashboard">
        <div class="row">
            <!-- Statistics Cards -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card info-card sales-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Barang</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $totalBarang }}</h6>
                                <span class="text-muted small">Jenis barang</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card info-card revenue-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Stok</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-collection"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $totalStok }}</h6>
                                <span class="text-muted small">Unit tersedia</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card info-card customers-card">
                    <div class="card-body">
                        <h5 class="card-title">Pinjaman Aktif</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-cart-check"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $totalPinjamanAktif }}</h6>
                                <span class="text-muted small">Sedang dipinjam</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card info-card customers-card" style="background-color: #fee2e2;">
                    <div class="card-body">
                        <h5 class="card-title">Barang Habis</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #fecaca;">
                                <i class="bi bi-exclamation-triangle text-danger"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $barangHabisCount }}</h6>
                                <span class="text-muted small">Stok kosong</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Peminjaman Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-clipboard-check me-2"></i>Data Peminjaman Barang</h5>
                    </div>
                    <div class="card-body">
                        @if($peminjaman->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover datatable">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Peminjam</th>
                                        <th>Barang</th>
                                        <th>Jumlah</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Tenggat Waktu</th>
                                        <th>Tanggal Kembali</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($peminjaman as $key => $pinjam)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $pinjam->nama_peminjam }}</td>
                                        <td>{{ $pinjam->barang->nama_barang ?? 'Barang dihapus' }}</td>
                                        <td><span class="badge bg-info">{{ $pinjam->jumlah ?? 1 }}</span></td>
                                        <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d-m-Y') }}</td>
                                        <td>
                                            @if($pinjam->tenggat_waktu)
                                            {{ \Carbon\Carbon::parse($pinjam->tenggat_waktu)->format('d-m-Y') }}
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($pinjam->tanggal_kembali)
                                            {{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d-m-Y') }}
                                            @else
                                            <span class="badge bg-warning">Belum dikembalikan</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($pinjam->tanggal_kembali)
                                            <span class="badge bg-success">Dikembalikan</span>
                                            @else
                                            <span class="badge bg-danger">Dipinjam</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>Belum ada data peminjaman.
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Barang Habis Section -->
        @if($barangHabis->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="card border-danger">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Barang yang Sudah Habis</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Barang</th>
                                        <th>Stok</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($barangHabis as $key => $barang)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $barang->nama_barang }}</td>
                                        <td><span class="badge bg-danger">{{ $barang->stok }}</span></td>
                                        <td><span class="badge bg-danger">Habis</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </section>
</main>

<style>
    .info-card .card-icon {
        width: 48px;
        height: 48px;
        background-color: #e7f5ff;
        color: #0d6efd;
    }

    .info-card.revenue-card .card-icon {
        background-color: #d1e7dd;
        color: #198754;
    }

    .info-card.customers-card .card-icon {
        background-color: #fff3cd;
        color: #ffc107;
    }

    .info-card h6 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 0;
    }

    .info-card .card-title {
        font-size: 14px;
        color: #6c757d;
        margin-bottom: 8px;
    }

    .badge.bg-danger {
        background-color: #dc3545 !important;
    }

    .badge.bg-success {
        background-color: #198754 !important;
    }

    .badge.bg-warning {
        background-color: #ffc107 !important;
        color: #000;
    }
</style>
@endsection

@section('footer')
<footer id="footer" class="footer accent-background">
    <div class="container footer-top">
        <div class="row gy-4">
            <div class="col-lg-5 col-md-12 footer-about">
                <a href="{{ url('/dashboard') }}" class="logo d-flex align-items-center">
                    <i class="bi bi-box-seam fs-4 me-2"></i>
                    <span class="sitename">BarangKu</span>
                </a>
                <p>Sistem peminjaman barang digital yang memudahkan pengelolaan dan pemantauan peminjaman barang secara efisien dan transparan.</p>
                <div class="social-links d-flex mt-4">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="container copyright text-center mt-4">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">BarangKu</strong> <span>All Rights Reserved</span></p>
        <div class="credits">
            Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
        </div>
    </div>
</footer>
@endsection