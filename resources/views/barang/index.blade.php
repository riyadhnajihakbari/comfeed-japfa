@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">
            <i class="fas fa-boxes text-primary"></i>
            Data Barang
        </h2>
        <p class="text-muted">Kelola data barang pakan ternak</p>
    </div>
    <a href="{{ route('barang.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Barang
    </a>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fas fa-list"></i>
            Daftar Barang
        </h5>
    </div>
    <div class="card-body">
        @if($barangs->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Stok Saat Ini</th>
                        <th>Stok Minimum</th>
                        <th>Status</th>
                        <th>Harga Satuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($barangs as $barang)
                    <tr class="{{ $barang->stok_saat_ini <= $barang->stok_minimum ? 'table-warning' : '' }}">
                        <td>
                            <code>{{ $barang->kode_barang }}</code>
                        </td>
                        <td>
                            <strong>{{ $barang->nama_barang }}</strong>
                            @if($barang->deskripsi)
                                <br><small class="text-muted">{{ Str::limit($barang->deskripsi, 50) }}</small>
                            @endif
                        </td>
                        <td>{{ $barang->satuan }}</td>
                        <td>
                            <span class="fw-bold {{ $barang->stok_saat_ini <= $barang->stok_minimum ? 'text-danger' : 'text-success' }}">
                                {{ number_format($barang->stok_saat_ini) }}
                            </span>
                        </td>
                        <td>{{ number_format($barang->stok_minimum) }}</td>
                        <td>
                            @if($barang->stok_saat_ini <= $barang->stok_minimum)
                                <span class="badge bg-danger">
                                    <i class="fas fa-exclamation-triangle"></i> Stok Minimum
                                </span>
                            @else
                                <span class="badge bg-success">
                                    <i class="fas fa-check"></i> Normal
                                </span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($barang->harga_satuan, 0, ',', '.') }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('barang.show', $barang) }}" 
                                   class="btn btn-sm btn-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('barang.edit', $barang) }}" 
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger" 
                                        onclick="confirmDelete('{{ $barang->id }}', '{{ $barang->nama_barang }}')"
                                        title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $barangs->links() }}
        </div>
        @else
        <div class="text-center text-muted py-5">
            <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
            <h5>Belum ada data barang</h5>
            <p>Klik tombol "Tambah Barang" untuk menambahkan barang pertama</p>
            <a href="{{ route('barang.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Barang Pertama
            </a>
        </div>
        @endif
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-trash"></i> Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus barang <strong id="barang-name"></strong>?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    Data yang dihapus tidak dapat dikembalikan!
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="delete-form" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function confirmDelete(id, name) {
    document.getElementById('barang-name').textContent = name;
    document.getElementById('delete-form').action = `/barang/${id}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endsection