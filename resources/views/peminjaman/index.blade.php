@extends('dashboard.layout')

@section('content')
<!-- Table Section -->
<section id="table" class="table section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="table-container">
            <h3>DATA PEMINJAMAN BARANG</h3>

            <a href="/peminjaman/create" class="btn btn-primary mb-3">Tambah Peminjaman</a>

            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Peminjam</th>
                        <th>Barang</th>
                        <th>Tanggal Pinjam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($Peminjaman as $index => $p)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $p->nama_peminjam }}</td>
                        <td>{{ $p->barang->nama_barang }}</td>
                        <td>{{ $p->tanggal_pinjam }}</td>
                        <td>
                            <a href="/peminjaman/edit/{{ $p->id }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="/peminjaman/delete/{{ $p->id }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section><!-- /Table Section -->
@endsection