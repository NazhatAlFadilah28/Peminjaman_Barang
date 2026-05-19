@extends('dashboard.layout')

@section('content')
  <!-- Main CSS File -->
<link href="{{asset('assets/css/main.css')}}" rel="stylesheet">
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">{{ isset($pengembalian) ? 'Edit' : 'Tambah' }} Pengembalian</h1>
        <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ isset($pengembalian) ? route('pengembalian.update', $pengembalian->id) : route('pengembalian.store') }}" method="POST">
                @csrf
                @if(isset($pengembalian))
                @method('PUT')
                @endif

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nama_pengembalian" class="form-label"><b>Nama</b> </label>
                            <input type="text" id="nama_pengembalian" name="nama_pengembalian"
                                class="form-control @error('nama_pengembalian') is-invalid @enderror"
                                value="{{ old('nama_pengembalian', $pengembalian->nama_pengembalian ?? '') }}"
                                required placeholder="Masukkan nama pengembali">
                            @error('nama_pengembalian')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="barang_id" class="form-label"><b>Barang </b></label>
                            <select id="barang_id" name="barang_id" class="form-select @error('barang_id') is-invalid @enderror" required>
                                <option value="">Pilih Barang...</option>
                                @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}" {{ old('barang_id', $pengembalian->barang_id ?? '') == $barang->id ? 'selected' : '' }}>
                                    {{ $barang->nama_barang }}
                                </option>
                                @endforeach
                            </select>
                            @error('barang_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tanggal_pengembalian" class="form-label"><b>Tanggal Pengembalian</b></label>
                            <input type="date" id="tanggal_pengembalian" name="tanggal_pengembalian"
                                class="form-control @error('tanggal_pengembalian') is-invalid @enderror"
                                value="{{ old('tanggal_pengembalian', isset($pengembalian) && $pengembalian->tanggal_pengembalian ? $pengembalian->tanggal_pengembalian->format('Y-m-d') : date('Y-m-d')) }}">
                            @error('tanggal_pengembalian')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label"><b>Status </b></label>
                            <div class="d-flex gap-4 mt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status" id="status_kembali"
                                        value="dikembalikan" {{ old('status', $pengembalian->status ?? 'dikembalikan') == 'dikembalikan' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_kembali">
                                        <i class="fas fa-check-circle text-success"></i> Dikembalikan
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status" id="status_hilang"
                                        value="hilang" {{ old('status', $pengembalian->status ?? '') == 'hilang' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_hilang">
                                        <i class="fas fa-times-circle text-danger"></i> Barang Hilang
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <div class="form-group">
                            <label for="keterangan" class="form-label"><b>Keterangan</b></label>
                            <textarea id="keterangan" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror"
                                rows="3" placeholder="Tambahkan keterangan jika diperlukan...">{{ old('keterangan', $pengembalian->keterangan ?? '') }}</textarea>
                            @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> {{ isset($pengembalian) ? 'Update' : 'Simpan' }}
                    </button>
                    <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
  <!-- Main JS File -->
  <script src="{{ asset('assets/js/main.js')}}"></script>
@endsection