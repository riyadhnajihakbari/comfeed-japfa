@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-0">
                    <i class="fas fa-eye text-primary"></i>
                    Detail Transaksi
                </h2>
                <p class="text-muted">Informasi lengkap transaksi</p>
            </div>
            <div>
                <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary me-2">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Transaksi Baru
                </a>
            </div>
        </div>

        <!-- Header Card -->
        <div class="card mb-4">
            <div class="card-header bg-{{ $transaksi->jenis == 'masuk' ? 'success' : 'danger' }} text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-arrow-{{ $transaksi->jenis == 'masuk' ? 'down' : 'up' }}"></i>
                        Transaksi {{ ucfirst($transaksi->jenis) }}
                    </h5>
                    <span class="badge bg-light text-dark">
                        {{ $transaksi->kode_transaksi ?? 'TRX-' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-calendar me-2"></i>Tanggal Transaksi
                        </h6>
                        <p class="h5 mb-3">{{ $transaksi->tanggal_transaksi->format('d F Y') }}</p>
                        
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-user me-2"></i>Dibuat Oleh
                        </h6>
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary rounded-circle p-2 me-3">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <div class="fw-bold">{{ $transaksi->user->name }}</div>
                                <small class="text-muted">{{ ucfirst($transaksi->user->role) }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-clock me-2"></i>Waktu Input
                        </h6>
                        <p class="mb-3">{{ $transaksi->created_at->format('d F Y, H:i') }} WIB</p>
                        
                        @if($transaksi->updated_at != $transaksi->created_at)
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-edit me-2"></i>Terakhir Diupdate
                        </h6>
                        <p class="mb-3">{{ $transaksi->updated_at->format('d F Y, H:i') }} WIB</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Barang -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-boxes"></i>
                    Detail Barang
                </h5>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center">
                            <div class="bg-light rounded p-3 me-3">
                                <i class="fas fa-box fa-2x text-primary"></i>
                            </div>
                            <div>
                                <h5 class="mb-1">{{ $transaksi->barang->nama_barang }}</h5>
                                <p class="text-muted mb-1">
                                    <code>{{ $transaksi->barang->kode_barang }}</code>
                                </p>
                                @if($transaksi->barang->deskripsi)
                                <p class="text-muted mb-0">{{ $transaksi->barang->deskripsi }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <p class="text-muted mb-1">Stok Saat Ini</p>
                        <h4 class="text-{{ $transaksi->barang->isStokMinimum() ? 'danger' : 'success' }}">
                            {{ number_format($transaksi->barang->stok_saat_ini) }} {{ $transaksi->barang->satuan }}
                        </h4>
                        @if($transaksi->barang->isStokMinimum())
                        <span class="badge bg-warning">
                            <i class="fas fa-exclamation-triangle"></i> Stok Minimum
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Transaksi -->
        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-receipt"></i>
                    Detail Transaksi
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="border rounded p-3 mb-3">
                            <h6 class="text-muted mb-2">
                                <i class="fas fa-calculator me-2"></i>Jumlah
                            </h6>
                            <h4 class="text-primary mb-0">
                                {{ number_format($transaksi->jumlah) }} {{ $transaksi->barang->satuan }}
                            </h4>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3 mb-3">
                            <h6 class="text-muted mb-2">
                                <i class="fas fa-money-bill me-2"></i>Harga Satuan
                            </h6>
                            <h4 class="text-info mb-0">
                                Rp {{ number_format($transaksi->harga_satuan, 0, ',', '.') }}
                            </h4>
                        </div>
                    </div>
                </div>
                
                <div class="border rounded p-3 bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-coins me-2"></i>Total Harga
                        </h5>
                        <h3 class="text-success mb-0">
                            Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Keterangan -->
        @if($transaksi->keterangan)
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="fas fa-sticky-note"></i>
                    Keterangan
                </h5>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $transaksi->keterangan }}</p>
            </div>
        </div>
        @endif

        <!-- Impact Analysis -->
        <div class="card">
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line"></i>
                    Dampak Transaksi
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">Jenis Transaksi</h6>
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge bg-{{ $transaksi->jenis == 'masuk' ? 'success' : 'danger' }} me-2">
                                <i class="fas fa-arrow-{{ $transaksi->jenis == 'masuk' ? 'down' : 'up' }}"></i>
                                {{ ucfirst($transaksi->jenis) }}
                            </span>
                            <span class="text-muted">
                                {{ $transaksi->jenis == 'masuk' ? 'Menambah stok barang' : 'Mengurangi stok barang' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">Dampak Finansial</h6>
                        <p class="mb-0">
                            <span class="text-{{ $transaksi->jenis == 'masuk' ? 'danger' : 'success' }}">
                                {{ $transaksi->jenis == 'masuk' ? 'Pengeluaran' : 'Pemasukan' }} 
                                sebesar Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection