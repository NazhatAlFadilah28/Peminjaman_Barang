@extends('dashboard.layout')

@section('content')
<!-- Contact Section with Benefits -->
<section id="contact" class="contact section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row">
            <!-- Form Column -->
            <div class="col-lg-8">
                <div class="contact-form-container" data-aos="fade-up" data-aos-delay="400">
                    <h3>Form Peminjaman Barang</h3>

                    <form action="/peminjaman/store" method="post" class="php-email-form">
                        @csrf
                        <input type="hidden" name="nama_peminjam" value="{{ Auth::user()->name }}">
                        <div class="alert alert-info">
                            <strong>Nama Peminjam:</strong> {{ Auth::user()->name }}
                        </div>

                        <label>Pilih Barang</label><br>
                        <select name="barang_id">
                            @foreach($barang as $b)
                            <option value="{{ $b->id }}">{{ $b->nama_barang }} (Stok: {{ $b->stok }})</option>
                            @endforeach
                        </select><br><br>

                        <label>Jumlah</label><br>
                        <input type="number" name="jumlah" value="1" min="1"><br><br>

                        <label>Tanggal Pinjam</label><br>
                        <input type="date" name="tanggal_pinjam"><br><br>

                        <label>Tenggat Waktu (Tanggal Kembali Maksimum)</label><br>
                        <input type="date" name="tenggat_waktu"><br><br>

                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>

            <!-- Benefits Column -->
            <div class="col-lg-4 d-none d-lg-block">
                <div class="enrollment-benefits" data-aos="fade-left" data-aos-delay="400">
                    <h3>Keunggulan BarangKu</h3>
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Peminjaman Cepat</h4>
                            <p>Proses peminjaman barang yang mudah dan cepat</p>
                        </div>
                    </div>

                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Barang Terjamin</h4>
                            <p>Semua barang dalam kondisi baik dan terawat</p>
                        </div>
                    </div>

                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Sistem Terintegrasi</h4>
                            <p>Pencatatan peminjaman secara digital dan terorganisir</p>
                        </div>
                    </div>

                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Aman & Terpercaya</h4>
                            <p>Data peminjaman tersimpan dengan aman</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>
@endsection