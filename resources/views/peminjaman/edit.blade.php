@extends('dashboard.layout')

@section('content')
<!-- Contact Section -->
<section id="contact" class="contact section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="contact-form-container" data-aos="fade-up" data-aos-delay="400">
            <h3>FORM EDIT PEMINJAMAN BARANG</h3>

            <form action="/peminjaman/update/{{ $peminjam->id }}" method="post" class="php-email-form">
                @csrf
                @method('POST')
                <label>Nama Peminjam</label><br>
                <input type="text" name="nama_peminjam" value="{{ $peminjam->nama_peminjam }}"><br><br>

                <label>Pilih Barang</label><br>
                <select name="barang_id">
                    @foreach($barang as $b)
                    <option value="{{ $b->id }}" {{ $b->id == $peminjam->barang_id ? 'selected' : '' }}>
                        {{ $b->nama_barang }}
                    </option>
                    @endforeach
                </select><br><br>

                <label>Tanggal Pinjam</label><br>
                <input type="date" name="tanggal_pinjam" value="{{ $peminjam->tanggal_pinjam }}"><br><br>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="/peminjaman" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</section><!-- /Contact Section -->
@endsection