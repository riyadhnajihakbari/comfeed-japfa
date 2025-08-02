@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">
            <i class="fas fa-history text-primary"></i>
            Laporan Transaksi
        </h2>
        <p class="text-muted">Analisis detail transaksi barang masuk dan keluar</p>
    </div>
    <div>
        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary me-2">
            <i class="fas fa-arrow-left"></i> Dashboard Laporan
        </a>
        <a href="{{ route('laporan.transaksi', array_merge(request()->all(), ['export' => 'csv'])) }}" class="btn btn-success">
            <i class="fas fa-download"></i> Export CSV
        </a>
    </div>
</div>

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0">
            <i class="fas fa-filter"></i> Filter Laporan Transaksi
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('laporan.transaksi') }}">
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control" value="{{ request('tanggal_selesai') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Jenis Transaksi</label>
                    <select name="jenis" class="form-select">
                        <option value="">Semua</option>
                        <option value="masuk" {{ request('jenis') == 'masuk' ? 'selected' : '' }}>Barang Masuk</option>
                        <option value="keluar" {{ request('jenis') == 'keluar' ? 'selected' : '' }}>Barang Keluar</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Barang</label>
                    <select name="barang_id" class="form-select">
                        <option value="">Semua Barang</option>
                        @foreach($barangs as $barang)
                        <option value="{{ $barang->id }}" {{ request('barang_id') == $barang->id ? 'selected' : '' }}>
                            {{ $barang->nama_barang }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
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

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>{{ $transaksis->total() }}</h3>
                        <p class="mb-0">Total Transaksi</p>
                    </div>
                    <i class="fas fa-exchange-alt fa-3x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>{{ $transaksis->where('jenis', 'masuk')->count() }}</h3>
                        <p class="mb-0">Transaksi Masuk</p>
                    </div>
                    <i class="fas fa-arrow-down fa-3x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>{{ $transaksis->where('jenis', 'keluar')->count() }}</h3>
                        <p class="mb-0">Transaksi Keluar</p>
                    </div>
                    <i class="fas fa-arrow-up fa-3x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>Rp {{ number_format($totalMasuk + $totalKeluar, 0, ',', '.') }}</h3>
                        <p class="mb-0">Total Nilai</p>
                    </div>
                    <i class="fas fa-money-bill fa-3x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Financial Analysis -->
<div class="row mb-4">
    <div class="col-lg-6">
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="fas fa-arrow-down"></i>
                    Transaksi Masuk (Pembelian)
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h4 class="text-success">{{ $transaksis->where('jenis', 'masuk')->count() }}</h4>
                        <small>Jumlah Transaksi</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</h4>
                        <small>Total Pengeluaran</small>
                    </div>
                </div>
                <div class="mt-3">
                    <p class="text-muted mb-1">Items Masuk: <strong>{{ number_format($transaksis->where('jenis', 'masuk')->sum('jumlah')) }}</strong></p>
                    <p class="text-muted mb-0">Rata-rata per Transaksi: <strong>Rp {{ $transaksis->where('jenis', 'masuk')->count() > 0 ? number_format($totalMasuk / $transaksis->where('jenis', 'masuk')->count(), 0, ',', '.') : '0' }}</strong></p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">
                    <i class="fas fa-arrow-up"></i>
                    Transaksi Keluar (Penjualan)
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h4 class="text-danger">{{ $transaksis->where('jenis', 'keluar')->count() }}</h4>
                        <small>Jumlah Transaksi</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-danger">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</h4>
                        <small>Total Pemasukan</small>
                    </div>
                </div>
                <div class="mt-3">
                    <p class="text-muted mb-1">Items Keluar: <strong>{{ number_format($transaksis->where('jenis', 'keluar')->sum('jumlah')) }}</strong></p>
                    <p class="text-muted mb-0">Rata-rata per Transaksi: <strong>Rp {{ $transaksis->where('jenis', 'keluar')->count() > 0 ? number_format($totalKeluar / $transaksis->where('jenis', 'keluar')->count(), 0, ',', '.') : '0' }}</strong></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Net Profit/Loss Analysis -->
@if($totalMasuk > 0 || $totalKeluar > 0)
<div class="alert alert-{{ $totalKeluar >= $totalMasuk ? 'success' : 'warning' }} mb-4">
    <div class="d-flex align-items-center">
        <i class="fas fa-{{ $totalKeluar >= $totalMasuk ? 'chart-line' : 'exclamation-triangle' }} fa-2x me-3"></i>
        <div>
            <h5 class="alert-heading mb-1">Analisis Finansial</h5>
            @php $netResult = $totalKeluar - $totalMasuk; @endphp
            <p class="mb-0">
                <strong>{{ $netResult >= 0 ? 'Keuntungan' : 'Kerugian' }}:</strong> 
                Rp {{ number_format(abs($netResult), 0, ',', '.') }}
                <span class="ms-2">
                    (Pemasukan: Rp {{ number_format($totalKeluar, 0, ',', '.') }} - Pengeluaran: Rp {{ number_format($totalMasuk, 0, ',', '.') }})
                </span>
            </p>
        </div>
    </div>
</div>
@endif

<!-- Transactions Table -->
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fas fa-list"></i>
            Detail Transaksi
            @if(request()->hasAny(['tanggal_mulai', 'tanggal_selesai', 'jenis', 'barang_id']))
                <span class="badge bg-light text-dark ms-2">Filtered</span>
            @endif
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
                        <th>Jenis</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Total</th>
                        <th>User</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksis as $transaksi)
                    <tr>
                        <td>{{ $transaksi->tanggal_transaksi->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('transaksi.show', $transaksi) }}" class="text-decoration-none">
                                <code>{{ $transaksi->kode_transaksi ?? 'TRX-' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}</code>
                            </a>
                        </td>
                        <td>
                            <span class="badge bg-{{ $transaksi->jenis == 'masuk' ? 'success' : 'danger' }}">
                                <i class="fas fa-arrow-{{ $transaksi->jenis == 'masuk' ? 'down' : 'up' }}"></i>
                                {{ ucfirst($transaksi->jenis) }}
                            </span>
                        </td>
                        <td>
                            <div>
                                <strong>{{ $transaksi->barang->nama_barang }}</strong>
                                <br><small class="text-muted">{{ $transaksi->barang->kode_barang }}</small>
                            </div>
                        </td>
                        <td>
                            <strong>{{ number_format($transaksi->jumlah) }}</strong>
                            <small class="text-muted">{{ $transaksi->barang->satuan }}</small>
                        </td>
                        <td>Rp {{ number_format($transaksi->harga_satuan, 0, ',', '.') }}</td>
                        <td>
                            <strong class="text-{{ $transaksi->jenis == 'masuk' ? 'danger' : 'success' }}">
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
                                <span class="badge bg-info" title="{{ $transaksi->keterangan }}" data-bs-toggle="tooltip">
                                    <i class="fas fa-sticky-note"></i>
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="6">Total pada halaman ini</th>
                        <th>
                            <strong>Rp {{ number_format($transaksis->sum('total_harga'), 0, ',', '.') }}</strong>
                        </th>
                        <th colspan="2">-</th>
                    </tr>
                    <tr>
                        <th colspan="6">Grand Total ({{ $transaksis->total() }} transaksi)</th>
                        <th>
                            <strong class="text-primary">Rp {{ number_format($totalMasuk + $totalKeluar, 0, ',', '.') }}</strong>
                        </th>
                        <th colspan="2">-</th>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $transaksis->withQueryString()->links() }}
        </div>
        @else
        <div class="text-center text-muted py-5">
            <i class="fas fa-search fa-3x mb-3 opacity-50"></i>
            <h5>Tidak ada transaksi ditemukan</h5>
            <p>Coba ubah filter atau rentang tanggal</p>
            <a href="{{ route('laporan.transaksi') }}" class="btn btn-primary">
                <i class="fas fa-refresh"></i> Reset Filter
            </a>
        </div>
        @endif
    </div>
</div>

<!-- Statistics by Item -->
@if($transaksis->count() > 0)
<div class="row mt-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar"></i>
                    Top 5 Barang Paling Aktif
                </h5>
            </div>
            <div class="card-body">
                @php
                    $itemStats = $transaksis->groupBy('barang_id')->map(function($items) {
                        return [
                            'barang' => $items->first()->barang,
                            'total_transaksi' => $items->count(),
                            'total_masuk' => $items->where('jenis', 'masuk')->sum('jumlah'),
                            'total_keluar' => $items->where('jenis', 'keluar')->sum('jumlah'),
                            'total_nilai' => $items->sum('total_harga')
                        ];
                    })->sortByDesc('total_transaksi')->take(5);
                @endphp
                
                @foreach($itemStats as $stat)
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <div>
                        <div class="fw-bold">{{ $stat['barang']->nama_barang }}</div>
                        <small class="text-muted">{{ $stat['total_transaksi'] }} transaksi</small>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold">Rp {{ number_format($stat['total_nilai'], 0, ',', '.') }}</div>
                        <small class="text-success">+{{ $stat['total_masuk'] }}</small> / 
                        <small class="text-danger">-{{ $stat['total_keluar'] }}</small>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-users"></i>
                    Aktivitas User
                </h5>
            </div>
            <div class="card-body">
                @php
                    $userStats = $transaksis->groupBy('user_id')->map(function($items) {
                        return [
                            'user' => $items->first()->user,
                            'total_transaksi' => $items->count(),
                            'total_nilai' => $items->sum('total_harga'),
                            'masuk' => $items->where('jenis', 'masuk')->count(),
                            'keluar' => $items->where('jenis', 'keluar')->count()
                        ];
                    })->sortByDesc('total_transaksi');
                @endphp
                
                @foreach($userStats as $stat)
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-circle fa-2x text-muted me-3"></i>
                        <div>
                            <div class="fw-bold">{{ $stat['user']->name }}</div>
                            <small class="text-muted">{{ ucfirst($stat['user']->role) }}</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold">{{ $stat['total_transaksi'] }} transaksi</div>
                        <small class="text-muted">
                            <span class="text-success">{{ $stat['masuk'] }} masuk</span> • 
                            <span class="text-danger">{{ $stat['keluar'] }} keluar</span>
                        </small>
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
                        <a href="{{ route('laporan.transaksi', array_merge(request()->all(), ['export' => 'csv'])) }}" class="btn btn-success w-100 mb-2">
                            <i class="fas fa-download"></i> Export CSV
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('transaksi.create') }}" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-plus"></i> Transaksi Baru
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-primary w-100 mb-2">
                            <i class="fas fa-list"></i> Semua Transaksi
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('laporan.stok') }}" class="btn btn-outline-secondary w-100 mb-2">
                            <i class="fas fa-warehouse"></i> Laporan Stok
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Initialize tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
  return new bootstrap.Tooltip(tooltipTriggerEl)
})
</script>
@endsection