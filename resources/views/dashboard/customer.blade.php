@extends('dashboard.layout')

@section('content')
<main id="main">
    <!-- Page Title -->
    <div class="pagetitle">
        <h1>Dashboard Pelanggan</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->

    <section class="section dashboard">
        <!-- Welcome Message -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-primary">
                    <h4 class="alert-heading">Selamat Datang, {{ Auth::user()->name }}!</h4>
                    <p class="mb-0">Berikut adalah riwayat peminjaman barang Anda.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Statistics Cards -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card info-card sales-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Peminjaman</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-clipboard-data"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $totalPinjaman }}</h6>
                                <span class="text-muted small">Semua waktu</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card info-card revenue-card">
                    <div class="card-body">
                        <h5 class="card-title">Pinjaman Aktif</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-cart-x"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $pinjamanAktif }}</h6>
                                <span class="text-muted small">Belum dikembalikan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card info-card customers-card">
                    <div class="card-body">
                        <h5 class="card-title">Sudah Dikembalikan</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-check2-circle"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $sudahDikembalikan }}</h6>
                                <span class="text-muted small">Riwayat selesai</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Available Items Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>Barang Tersedia</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Barang</th>
                                        <th>Stok Tersedia</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $barangs = \App\Models\Barang::where('stok', '>', 0)->get();
                                    @endphp
                                    @foreach($barangs as $key => $barang)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $barang->nama_barang }}</td>
                                        <td><span class="badge bg-success">{{ $barang->stok }} unit</span></td>
                                        <td>
                                            <a href="{{ url('/peminjaman/create') }}" class="btn btn-sm btn-primary">
                                                <i class="bi bi-cart-plus"></i> Pinjam
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if($barangs->count() == 0)
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>Tidak ada barang tersedia saat ini.
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Peminjaman History Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-history me-2"></i>Riwayat Peminjaman</h5>
                    </div>
                    <div class="card-body">
                        @if($peminjaman->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Barang</th>
                                        <th>Jumlah</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Tenggat Waktu</th>
                                        <th>Tanggal Kembali</th>
                                        <th>Status</th>
                                        <th>Denda</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($peminjaman as $key => $pinjam)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $pinjam->barang->nama_barang ?? 'Barang dihapus' }}</td>
                                        <td><span class="badge bg-info">{{ $pinjam->jumlah }}</span></td>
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
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($pinjam->tanggal_kembali)
                                            <span class="badge bg-success">Dikembalikan</span>
                                            @else
                                            <span class="badge bg-warning">Dipinjam</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                            $denda = 0;
                                            if($pinjam->tenggat_waktu && !$pinjam->tanggal_kembali && \Carbon\Carbon::now()->gt($pinjam->tenggat_waktu)) {
                                            $daysLate = \Carbon\Carbon::now()->diffInDays($pinjam->tenggat_waktu);
                                            $denda = $daysLate * 10000; // Rp 10,000 per hari
                                            }
                                            @endphp
                                            @if($denda > 0)
                                            <span class="badge bg-danger">Rp {{ number_format($denda, 0, ',', '.') }}</span>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>Anda belum memiliki riwayat peminjaman.
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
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

    .badge.bg-success {
        background-color: #198754 !important;
    }

    .badge.bg-info {
        background-color: #0dcaf0 !important;
    }

    .badge.bg-warning {
        background-color: #ffc107 !important;
        color: #000;
    }

    .alert-primary {
        background-color: #e7f5ff;
        border-color: #b6d4fe;
        color: #084298;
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