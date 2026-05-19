@extends('dashboard.layout')

@section('content')
<div class="container-fluid" data-aos="fade-up" data-aos-delay="100">
    <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-up" data-aos-delay="200">
        <h1 class="h3"><i>Data Pengembalian</i></h1>
        <a href="{{ route('pengembalian.create') }}" class="btn btn-primary" data-aos="zoom-in" data-aos-delay="300">
            <i class="fas fa-plus"></i> Tambah Pengembalian
        </a>
    </div>

    <div class="card shadow-sm" data-aos="fade-up" data-aos-delay="300">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="pengembalianTable">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>ID Pengembalian</th>
                            <th>Nama Pengembalian</th>
                            <th>Barang</th>
                            <th>Tanggal Pengembalian</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengembalians as $index => $pengembalian)
                        <tr data-aos="fade-up" data-aos-delay="{{ 100 + ($index * 50) }}">
                            <td>{{ $index + 1 }}</td>
                            <td>#{{ $pengembalian->id }}</td>
                            <td>{{ $pengembalian->nama_pengembalian }}</td>
                            <td>{{ $pengembalian->barang->nama_barang ?? '-' }}</td>
                            <td>{{ $pengembalian->tanggal_pengembalian ? \Carbon\Carbon::parse($pengembalian->tanggal_pengembalian)->format('d/m/Y') : '-' }}</td>
                            <td>
                                @if($pengembalian->status == 'dikembalikan')
                                <span class="badge bg-success" data-aos="fade-in" data-aos-delay="400">
                                    <i class="fas fa-check"></i> Dikembalikan
                                </span>
                                @elseif($pengembalian->status == 'hilang')
                                <span class="badge bg-danger" data-aos="fade-in" data-aos-delay="400">
                                    <i class="fas fa-times"></i> Barang Hilang
                                </span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('pengembalian.edit', $pengembalian->id) }}" class="btn btn-sm btn-warning" data-toggle="tooltip" title="Edit Data">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('pengembalian.destroy', $pengembalian->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" data-toggle="tooltip" title="Hapus Data">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4" data-aos="fade-in">
                                <div class="text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3" data-aos="fade-in" data-aos-delay="200"></i>
                                    <p class="mb-0" data-aos="fade-in" data-aos-delay="300">Belum ada data pengembalian</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#pengembalianTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
            }
        });

        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endpush
@endsection