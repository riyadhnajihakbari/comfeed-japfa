@extends('layouts.app')

@section('title', 'Semua Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">
            <i class="fas fa-exchange-alt text-primary"></i>
            Semua Transaksi
        </h2>
        <p class="text-muted">Riwayat transaksi barang masuk dan keluar</p>
    </div>
    <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Buat Transaksi
    </a>
</div>

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0">
            <i class="fas fa-filter"></i> Filter Transaksi
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('transaksi.index') }}">
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label">Jenis Transaksi</label>
                    <select name="jenis" class="form-select">
                        <option value="">Semua Jenis</option>
                        <option value="masuk" {{ request('jenis') == 'masuk' ? 'selected' : '' }}>Barang Masuk</option>
                        <option value="keluar" {{ request('jenis') == 'keluar' ? 'selected' : '' }}>Barang Keluar</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control" value="{{ request('tanggal_selesai') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-search"></i> Filter
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card border-0 bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4>{{ $transaksis->where('jenis', 'masuk')->count() }}</h4>
                        <p class="mb-0">Transaksi Masuk</p>
                    </div>
                    <i class="fas fa-arrow-down fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4>{{ $transaksis->where('jenis', 'keluar')->count() }}</h4>
                        <p class="mb-0">Transaksi Keluar</p>
                    </div>
                    <i class="fas fa-arrow-up fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transaksi Table -->
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fas fa-list"></i>
            Daftar Transaksi ({{ $transaksis->total() }} total)
        </h5>
    </div>
    <div class="card-body">
        @if($transaksis->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Kode Transaksi</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Total</th>
                        <th>User</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksis as $transaksi)
                    <tr>
                        <td>
                            <code>{{ $transaksi->kode_transaksi ?? 'TRX-' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}</code>
                        </td>
                        <td>{{ $transaksi->tanggal_transaksi->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $transaksi->jenis == 'masuk' ? 'success' : 'danger' }}">
                                <i class="fas fa-arrow-{{ $transaksi->jenis == 'masuk' ? 'down' : 'up' }}"></i>
                                {{ ucfirst($transaksi->jenis) }}
                            </span>
                        </td>
                        <td>
                            <strong>{{ $transaksi->barang->nama_barang }}</strong>
                            <br><small class="text-muted">{{ $transaksi->barang->kode_barang }}</small>
                        </td>
                        <td>
                            <strong>{{ number_format($transaksi->jumlah) }}</strong>
                            <small class="text-muted">{{ $transaksi->barang->satuan }}</small>
                        </td>
                        <td>Rp {{ number_format($transaksi->harga_satuan, 0, ',', '.') }}</td>
                        <td>
                            <strong>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</strong>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user-circle me-2 text-muted"></i>
                                {{ $transaksi->user->name }}
                            </div>
                        </td>
                        <td>
                            <a href="{{ route('transaksi.show', $transaksi) }}" 
                               class="btn btn-sm btn-info" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $transaksis->links() }}
        </div>
        @else
        <div class="text-center text-muted py-5">
            <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
            <h5>Tidak ada transaksi</h5>
            <p>Belum ada transaksi yang tercatat</p>
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Buat Transaksi Pertama
            </a>
        </div>
        @endif
    </div>
</div>
@endsection