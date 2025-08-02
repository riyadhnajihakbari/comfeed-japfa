@extends('layouts.app')

@section('title', 'Dashboard Laporan')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-3">
            <i class="fas fa-chart-bar text-primary"></i>
            Dashboard Laporan
        </h2>
        <p class="text-muted">Ringkasan dan akses cepat ke berbagai laporan sistem</p>
    </div>
</div>

<!-- Quick Stats -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>{{ \App\Models\Barang::count() }}</h3>
                        <p class="mb-0">Total Barang</p>
                    </div>
                    <i class="fas fa-boxes fa-3x opacity-75"></i>
                </div>
            </div>
            <div class="card-footer bg-dark bg-opacity-25 border-0">
                <a href="{{ route('laporan.stok') }}" class="text-white text-decoration-none">
                    Laporan Stok <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>{{ \App\Models\Transaksi::count() }}</h3>
                        <p class="mb-0">Total Transaksi</p>
                    </div>
                    <i class="fas fa-exchange-alt fa-3x opacity-75"></i>
                </div>
            </div>
            <div class="card-footer bg-dark bg-opacity-25 border-0">
                <a href="{{ route('laporan.transaksi') }}" class="text-white text-decoration-none">
                    Laporan Transaksi <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 bg-warning text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>{{ \App\Models\Barang::whereRaw('stok_saat_ini <= stok_minimum')->count() }}</h3>
                        <p class="mb-0">Stok Minimum</p>
                    </div>
                    <i class="fas fa-exclamation-triangle fa-3x opacity-75"></i>
                </div>
            </div>
            <div class="card-footer bg-dark bg-opacity-25 border-0">
                <a href="{{ route('laporan.stok') }}?filter=minimum" class="text-white text-decoration-none">
                    Lihat Detail <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 bg-info text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>Rp {{ number_format(\App\Models\Barang::sum(\DB::raw('stok_saat_ini * harga_satuan')), 0, ',', '.') }}</h3>
                        <p class="mb-0">Nilai Inventori</p>
                    </div>
                    <i class="fas fa-money-bill fa-3x opacity-75"></i>
                </div>
            </div>
            <div class="card-footer bg-dark bg-opacity-25 border-0">
                <a href="{{ route('laporan.stok') }}" class="text-white text-decoration-none">
                    Detail Nilai <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Main Report Menu -->
<div class="row mb-4">
    <div class="col-lg-6 mb-3">
        <div class="card h-100 border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-warehouse"></i>
                    Laporan Stok Barang
                </h5>
            </div>
            <div class="card-body">
                <p class="card-text">Laporan komprehensif mengenai stok barang, termasuk barang dengan stok minimum dan nilai inventori.</p>
                
                <div class="row text-center mb-3">
                    <div class="col-6">
                        <div class="border-end">
                            <h4 class="text-primary">{{ \App\Models\Barang::count() }}</h4>
                            <small class="text-muted">Total Barang</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h4 class="text-warning">{{ \App\Models\Barang::whereRaw('stok_saat_ini <= stok_minimum')->count() }}</h4>
                        <small class="text-muted">Stok Minimum</small>
                    </div>
                </div>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('laporan.stok') }}" class="btn btn-primary">
                        <i class="fas fa-eye"></i> Lihat Laporan Stok
                    </a>
                    <a href="{{ route('laporan.export-stok') }}" class="btn btn-outline-primary">
                        <i class="fas fa-download"></i> Export ke CSV
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-3">
        <div class="card h-100 border-success">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="fas fa-history"></i>
                    Laporan Transaksi
                </h5>
            </div>
            <div class="card-body">
                <p class="card-text">Laporan detail transaksi barang masuk dan keluar dengan filter tanggal dan analisis finansial.</p>
                
                <div class="row text-center mb-3">
                    <div class="col-6">
                        <div class="border-end">
                            <h4 class="text-success">{{ \App\Models\Transaksi::where('jenis', 'masuk')->count() }}</h4>
                            <small class="text-muted">Transaksi Masuk</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h4 class="text-danger">{{ \App\Models\Transaksi::where('jenis', 'keluar')->count() }}</h4>
                        <small class="text-muted">Transaksi Keluar</small>
                    </div>
                </div>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('laporan.transaksi') }}" class="btn btn-success">
                        <i class="fas fa-eye"></i> Lihat Laporan Transaksi
                    </a>
                    <a href="{{ route('laporan.transaksi') }}?export=csv" class="btn btn-outline-success">
                        <i class="fas fa-download"></i> Export ke CSV
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity Summary -->
<div class="row">
    <div class="col-lg-6 mb-3">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-clock"></i>
                    Aktivitas Terbaru
                </h5>
            </div>
            <div class="card-body">
                @php
                    $recentTransactions = \App\Models\Transaksi::with(['barang', 'user'])
                        ->orderBy('created_at', 'desc')
                        ->limit(5)
                        ->get();
                @endphp
                
                @if($recentTransactions->count() > 0)
                    @foreach($recentTransactions as $transaksi)
                    <div class="d-flex align-items-center mb-2 pb-2 border-bottom">
                        <span class="badge bg-{{ $transaksi->jenis == 'masuk' ? 'success' : 'danger' }} me-3">
                            <i class="fas fa-arrow-{{ $transaksi->jenis == 'masuk' ? 'down' : 'up' }}"></i>
                        </span>
                        <div class="flex-grow-1">
                            <div class="fw-bold">{{ $transaksi->barang->nama_barang ?? 'N/A' }}</div>
                            <small class="text-muted">
                                {{ $transaksi->user->name ?? 'Unknown' }} • 
                                {{ $transaksi->created_at->diffForHumans() }}
                            </small>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold">{{ number_format($transaksi->jumlah ?? 0) }}</div>
                            <small class="text-muted">{{ $transaksi->barang->satuan ?? 'unit' }}</small>
                        </div>
                    </div>
                    @endforeach
                    
                    <div class="text-center mt-3">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-primary">
                            Lihat Semua Transaksi
                        </a>
                    </div>
                @else
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-inbox fa-2x mb-2 opacity-50"></i>
                        <p class="mb-0">Belum ada aktivitas</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-3">
        <div class="card">
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle"></i>
                    Alert Stok Minimum
                </h5>
            </div>
            <div class="card-body">
                @php
                    $lowStockItems = \App\Models\Barang::whereRaw('stok_saat_ini <= stok_minimum')
                        ->orderBy('stok_saat_ini', 'asc')
                        ->limit(5)
                        ->get();
                @endphp
                
                @if($lowStockItems->count() > 0)
                    @foreach($lowStockItems as $barang)
                    <div class="d-flex align-items-center mb-2 pb-2 border-bottom">
                        <span class="badge bg-warning text-dark me-3">
                            <i class="fas fa-exclamation-triangle"></i>
                        </span>
                        <div class="flex-grow-1">
                            <div class="fw-bold">{{ $barang->nama_barang }}</div>
                            <small class="text-muted">{{ $barang->kode_barang }}</small>
                        </div>
                        <div class="text-end">
                            <div class="text-danger fw-bold">{{ number_format($barang->stok_saat_ini) }}</div>
                            <small class="text-muted">{{ $barang->satuan }}</small>
                        </div>
                    </div>
                    @endforeach
                    
                    <div class="text-center mt-3">
                        <a href="{{ route('laporan.stok') }}?filter=minimum" class="btn btn-sm btn-warning">
                            Lihat Semua Stok Minimum
                        </a>
                    </div>
                @else
                    <div class="text-center text-success py-3">
                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                        <p class="mb-0">Semua stok normal</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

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
                    <div class="col-md-3">
                        <a href="{{ route('laporan.stok') }}" class="btn btn-outline-primary w-100 mb-2">
                            <i class="fas fa-warehouse"></i> Laporan Stok
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('laporan.transaksi') }}" class="btn btn-outline-success w-100 mb-2">
                            <i class="fas fa-history"></i> Laporan Transaksi
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('laporan.export-stok') }}" class="btn btn-outline-info w-100 mb-2">
                            <i class="fas fa-download"></i> Export Stok
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('transaksi.create') }}" class="btn btn-outline-secondary w-100 mb-2">
                            <i class="fas fa-plus"></i> Transaksi Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection