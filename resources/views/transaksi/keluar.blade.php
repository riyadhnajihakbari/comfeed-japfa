@extends('layouts.app')

@section('title', 'Transaksi Barang Keluar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">
            <i class="fas fa-arrow-up text-danger"></i>
            Transaksi Barang Keluar
        </h2>
        <p class="text-muted">Riwayat barang yang keluar dari inventori</p>
    </div>
    <a href="{{ route('transaksi.create') }}" class="btn btn-danger">
        <i class="fas fa-plus"></i> Buat Transaksi Keluar
    </a>
</div>

<!-- Stats Card -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-0 bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>{{ $transaksis->total() }}</h3>
                        <p class="mb-0">Total Transaksi Keluar</p>
                    </div>
                    <i class="fas fa-arrow-up fa-3x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>{{ number_format($transaksis->sum('jumlah')) }}</h3>
                        <p class="mb-0">Total Item Keluar</p>
                    </div>
                    <i class="fas fa-boxes fa-3x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 bg-dark text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>Rp {{ number_format($transaksis->sum('total_harga'), 0, ',', '.') }}</h3>
                        <p class="mb-0">Total Nilai</p>
                    </div>
                    <i class="fas fa-money-bill fa-3x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0">
            <i class="fas fa-filter"></i> Filter Transaksi Keluar
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('transaksi.keluar') }}">
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control" value="{{ request('tanggal_selesai') }}">
                </div>
                <div class="col-md-4">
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

<!-- Transaksi Table -->
<div class="card">
    <div class="card-header bg-danger text-white">
        <h5 class="mb-0">
            <i class="fas fa-list"></i>
            Daftar Transaksi Barang Keluar
        </h5>
    </div>
    <div class="card-body">
        @if($transaksis->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Tanggal</th>
                        <th>Kode Transaksi</th>
                        <th>Barang</th>
                        <th>Jumlah Keluar</th>
                        <th>Harga Satuan</th>
                        <th>Total Nilai</th>
                        <th>User</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksis as $transaksi)
                    <tr>
                        <td>{{ $transaksi->tanggal_transaksi->format('d/m/Y') }}</td>
                        <td>
                            <code>{{ $transaksi->kode_transaksi ?? 'TRX-' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}</code>
                        </td>
                        <td>
                            <div>
                                <strong>{{ $transaksi->barang->nama_barang }}</strong>
                                <br><small class="text-muted">{{ $transaksi->barang->kode_barang }}</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-danger fs-6">
                                <i class="fas fa-arrow-up"></i>
                                {{ number_format($transaksi->jumlah) }} {{ $transaksi->barang->satuan }}
                            </span>
                        </td>
                        <td>Rp {{ number_format($transaksi->harga_satuan, 0, ',', '.') }}</td>
                        <td>
                            <strong class="text-danger">
                                Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                            </strong>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user-circle me-2 text-muted"></i>
                                <div>
                                    <div>{{ $transaksi->user->name }}</div>
                                    <small class="text-muted">{{ ucfirst($transaksi->user->role) }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($transaksi->keterangan)
                                <span class="badge bg-info" title="{{ $transaksi->keterangan }}">
                                    <i class="fas fa-sticky-note"></i>
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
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
                <tfoot class="table-light">
                    <tr>
                        <th colspan="3">Total</th>
                        <th>
                            <span class="badge bg-danger">
                                {{ number_format($transaksis->sum('jumlah')) }} items
                            </span>
                        </th>
                        <th>-</th>
                        <th>
                            <strong class="text-danger">
                                Rp {{ number_format($transaksis->sum('total_harga'), 0, ',', '.') }}
                            </strong>
                        </th>
                        <th colspan="3">-</th>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $transaksis->links() }}
        </div>
        @else
        <div class="text-center text-muted py-5">
            <i class="fas fa-arrow-up fa-3x mb-3 opacity-50 text-danger"></i>
            <h5>Belum ada transaksi barang keluar</h5>
            <p>Transaksi barang keluar akan muncul di sini</p>
            <a href="{{ route('transaksi.create') }}" class="btn btn-danger">
                <i class="fas fa-plus"></i> Buat Transaksi Keluar Pertama
            </a>
        </div>
        @endif
    </div>
</div>

<!-- Stock Alert -->
@php
    $lowStockItems = \App\Models\Barang::whereRaw('stok_saat_ini <= stok_minimum')->get();
@endphp

@if($lowStockItems->count() > 0)
<div class="alert alert-warning mt-4">
    <div class="d-flex align-items-center">
        <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
        <div>
            <h5 class="alert-heading mb-2">Peringatan Stok Minimum!</h5>
            <p class="mb-2">Terdapat {{ $lowStockItems->count() }} barang dengan stok minimum. Harap berhati-hati saat melakukan transaksi keluar.</p>
            <a href="{{ route('barang.index') }}" class="btn btn-sm btn-warning">
                <i class="fas fa-eye"></i> Lihat Detail Stok
            </a>
        </div>
    </div>
</div>
@endif

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card bg-light">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-bolt text-warning"></i>
                    Aksi Cepat
                </h5>
                <div class="row">
                    <div class="col-md-4">
                        <a href="{{ route('transaksi.create') }}" class="btn btn-danger w-100 mb-2">
                            <i class="fas fa-plus"></i> Transaksi Baru
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-primary w-100 mb-2">
                            <i class="fas fa-list"></i> Semua Transaksi
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary w-100 mb-2">
                            <i class="fas fa-boxes"></i> Cek Stok Barang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection