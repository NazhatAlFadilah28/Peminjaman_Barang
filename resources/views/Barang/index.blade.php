@extends('dashboard.layout')

@section('content')
<main id="main">
    <div class="pagetitle">
        <h1>Stok Barang</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Stok Barang</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>Daftar Stok Barang</h5>
                        <a href="{{ route('barang.create') }}" class="btn btn-light btn-sm">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Barang
                        </a>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped table-hover datatable">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Barang</th>
                                        <th>Stok</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($barangs as $key => $barang)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $barang->nama_barang }}</td>
                                        <td>
                                            <span class="badge {{ $barang->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                                                {{ $barang->stok }} unit
                                            </span>
                                        </td>
                                        <td>
                                            @if($barang->stok > 0)
                                            <span class="badge bg-info">Tersedia</span>
                                            @else
                                            <span class="badge bg-danger">Habis</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($barangs->count() == 0)
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>Belum ada barang. Silakan tambah barang terlebih dahulu.
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection