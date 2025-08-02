@extends('layouts.app')

@section('title', 'Laporan Stok Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">
            <i class="fas fa-warehouse text-primary"></i>
            Laporan Stok Barang
        </h2>
        <p class="text-muted">Laporan komprehensif stok barang dan nilai inventori</p>
    </div>
    <div>
        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary me-2">
            <i class="fas fa-arrow-left"></i> Dashboard Laporan
        </a>
        <a href="{{ route('laporan.export-stok') }}" class="btn btn-success">
            <i class="fas fa-download"></i> Export CSV
        </a>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>{{ $barangs->count() }}</h3>
                        <p class="mb-0">Total Jenis Barang</p>
                    </div>
                    <i class="fas fa-boxes fa-3x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>{{ number_format($barangs->sum('stok_saat_ini')) }}</h3>
                        <p class="mb-0">Total Unit Stok</p>
                    </div>
                    <i class="fas fa-cubes fa-3x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>{{ $stokMinimum->count() }}</h3>
                        <p class="mb-0">Stok Minimum</p>
                    </div>
                    <i class="fas fa-exclamation-triangle fa-3x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>Rp {{ number_format($barangs->sum(function($barang) { return $barang->stok_saat_ini * $barang->harga_satuan; }), 0, ',', '.') }}</h3>
                        <p class="mb-0">Nilai Inventori</p>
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
            <i class="fas fa-filter"></i> Filter Laporan
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('laporan.stok') }}">
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label">Status Stok</label>
                    <select name="filter" class="form-select">
                        <option value="">Semua Barang</option>
                        <option value="minimum" {{ request('filter') == 'minimum' ? 'selected' : '' }}>Stok Minimum</option>
                        <option value="normal" {{ request('filter') == 'normal' ? 'selected' : '' }}>Stok Normal</option>
                        <option value="kosong" {{ request('filter') == 'kosong' ? 'selected' : '' }}>Stok Kosong</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Urutkan Berdasarkan</label>
                    <select name="sort" class="form-select">
                        <option value="nama" {{ request('sort') == 'nama' ? 'selected' : '' }}>Nama Barang</option>
                        <option value="stok_asc" {{ request('sort') == 'stok_asc' ? 'selected' : '' }}>Stok (Terendah)</option>
                        <option value="stok_desc" {{ request('sort') == 'stok_desc' ? 'selected' : '' }}>Stok (Tertinggi)</option>
                        <option value="nilai" {{ request('sort') == 'nilai' ? 'selected' : '' }}>Nilai Stok</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Pencarian</label>
                    <input type="text" name="search" class="form-control" placeholder="Nama/Kode barang" value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Filter
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Stock Alert -->
@if($stokMinimum->count() > 0 && request('filter') != 'normal')
<div class="alert alert-warning">
    <div class="d-flex align-items-center">
        <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
        <div>
            <h5 class="alert-heading mb-1">Peringatan Stok Minimum!</h5>
            <p class="mb-0">Terdapat <strong>{{ $stokMinimum->count() }}</strong> barang dengan stok minimum atau kosong. Segera lakukan restocking.</p>
        </div>
    </div>
</div>
@endif

<!-- Stock Table -->
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fas fa-list"></i>
            Detail Stok Barang
        </h5>
    </div>
    <div class="card-body">
        @if($barangs->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Stok Saat Ini</th>
                        <th>Stok Minimum</th>
                        <th>Status</th>
                        <th>Harga Satuan</th>
                        <th>Nilai Stok</th>
                        <th>Aktivitas Terakhir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($barangs as $barang)
                    <tr class="{{ $barang->isStokMinimum() ? 'table-warning' : '' }}">
                        <td>
                            <code>{{ $barang->kode_barang }}</code>
                        </td>
                        <td>
                            <div>
                                <strong>{{ $barang->nama_barang }}</strong>
                                @if($barang->deskripsi)
                                <br><small class="text-muted">{{ Str::limit($barang->deskripsi, 40) }}</small>
                                @endif
                            </div>
                        </td>
                        <td>{{ $barang->satuan }}</td>
                        <td>
                            <span class="fw-bold {{ $barang->isStokMinimum() ? 'text-danger' : 'text-success' }}">
                                {{ number_format($barang->stok_saat_ini) }}
                            </span>
                        </td>
                        <td>{{ number_format($barang->stok_minimum) }}</td>
                        <td>
                            @if($barang->stok_saat_ini == 0)
                                <span class="badge bg-dark">
                                    <i class="fas fa-times"></i> Kosong
                                </span>
                            @elseif($barang->isStokMinimum())
                                <span class="badge bg-danger">
                                    <i class="fas fa-exclamation-triangle"></i> Minimum
                                </span>
                            @else
                                <span class="badge bg-success">
                                    <i class="fas fa-check"></i> Normal
                                </span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($barang->harga_satuan, 0, ',', '.') }}</td>
                        <td>
                            <strong>Rp {{ number_format($barang->stok_saat_ini * $barang->harga_satuan, 0, ',', '.') }}</strong>
                        </td>
                        <td>
                            @if($barang->transaksis->count() > 0)
                                @php $lastTransaction = $barang->transaksis->first() @endphp
                                <div>
                                    <span class="badge bg-{{ $lastTransaction->jenis == 'masuk' ? 'success' : 'danger' }}">
                                        {{ ucfirst($lastTransaction->jenis) }}
                                    </span>
                                    <br><small class="text-muted">{{ $lastTransaction->created_at->diffForHumans() }}</small>
                                </div>
                            @else
                                <span class="text-muted">Belum ada transaksi</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="3">Total</th>
                        <th>{{ number_format($barangs->sum('stok_saat_ini')) }}</th>
                        <th>{{ number_format($barangs->sum('stok_minimum')) }}</th>
                        <th>-</th>
                        <th>-</th>
                        <th>
                            <strong>Rp {{ number_format($barangs->sum(function($barang) { return $barang->stok_saat_ini * $barang->harga_satuan; }), 0, ',', '.') }}</strong>
                        </th>
                        <th>-</th>
                    </tr>
                </tfoot>
            </table>
        </div>
        @else
        <div class="text-center text-muted py-5">
            <i class="fas fa-search fa-3x mb-3 opacity-50"></i>
            <h5>Tidak ada data ditemukan</h5>
            <p>Coba ubah filter atau criteria pencarian</p>
            <a href="{{ route('laporan.stok') }}" class="btn btn-primary">
                <i class="fas fa-refresh"></i> Reset Filter
            </a>
        </div>
        @endif
    </div>
</div>

<!-- Analysis Section -->
@if($barangs->count() > 0)
<div class="row mt-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie"></i>
                    Analisis Stok
                </h5>
            </div>
            <div class="card-body">
                @php
                    $totalBarang = $barangs->count();
                    $stokKosong = $barangs->where('stok_saat_ini', 0)->count();
                    $stokMinimumCount = $stokMinimum->count();
                    $stokNormal = $totalBarang - $stokKosong - $stokMinimumCount;
                @endphp
                
                <div class="row text-center">
                    <div class="col-4">
                        <h4 class="text-success">{{ $stokNormal }}</h4>
                        <small>Normal</small>
                        <div class="progress mt-2" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: {{ $totalBarang > 0 ? ($stokNormal / $totalBarang) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <h4 class="text-warning">{{ $stokMinimumCount }}</h4>
                        <small>Minimum</small>
                        <div class="progress mt-2" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: {{ $totalBarang > 0 ? ($stokMinimumCount / $totalBarang) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <h4 class="text-danger">{{ $stokKosong }}</h4>
                        <small>Kosong</small>
                        <div class="progress mt-2" style="height: 8px;">
                            <div class="progress-bar bg-danger" style="width: {{ $totalBarang > 0 ? ($stokKosong / $totalBarang) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="fas fa-crown"></i>
                    Top 5 Barang Tertinggi Nilai
                </h5>
            </div>
            <div class="card-body">
                @php
                    $topValueItems = $barangs->sortByDesc(function($barang) {
                        return $barang->stok_saat_ini * $barang->harga_satuan;
                    })->take(5);
                @endphp
                
                @foreach($topValueItems as $barang)
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <div>
                        <div class="fw-bold">{{ $barang->nama_barang }}</div>
                        <small class="text-muted">{{ $barang->kode_barang }}</small>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-success">Rp {{ number_format($barang->stok_saat_ini * $barang->harga_satuan, 0, ',', '.') }}</div>
                        <small class="text-muted">{{ number_format($barang->stok_saat_ini) }} {{ $barang->satuan }}</small>
                    </div>
                </div>
                @endforeach
            </div>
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
                    <div class="col-md-3">
                        <a href="{{ route('laporan.export-stok') }}" class="btn btn-success w-100 mb-2">
                            <i class="fas fa-download"></i> Export CSV
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('transaksi.create') }}" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-plus"></i> Transaksi Baru
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('barang.create') }}" class="btn btn-outline-primary w-100 mb-2">
                            <i class="fas fa-boxes"></i> Tambah Barang
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('laporan.transaksi') }}" class="btn btn-outline-secondary w-100 mb-2">
                            <i class="fas fa-history"></i> Laporan Transaksi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection