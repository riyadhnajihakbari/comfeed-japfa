@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-3">
            <i class="fas fa-tachometer-alt text-primary"></i>
            Dashboard PT Comfeed Japfa
        </h2>
        <p class="text-muted">Selamat datang, {{ auth()->user()->name }}! Berikut adalah ringkasan sistem.</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title">{{ number_format($totalBarang) }}</h3>
                        <p class="card-text mb-0">Total Barang</p>
                    </div>
                    <div class="opacity-75">
                        <i class="fas fa-boxes fa-3x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-dark bg-opacity-25 border-0">
                <a href="{{ route('barang.index') }}" class="text-white text-decoration-none">
                    Lihat Detail <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title">{{ number_format($totalTransaksi) }}</h3>
                        <p class="card-text mb-0">Total Transaksi</p>
                    </div>
                    <div class="opacity-75">
                        <i class="fas fa-exchange-alt fa-3x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-dark bg-opacity-25 border-0">
                @if(class_exists('App\Models\Transaksi'))
                    <a href="{{ route('transaksi.index') }}" class="text-white text-decoration-none">
                        Lihat Detail <i class="fas fa-arrow-right"></i>
                    </a>
                @else
                    <span class="text-white opacity-75">Coming Soon</span>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 bg-warning text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title">{{ number_format($stokMinimum) }}</h3>
                        <p class="card-text mb-0">Stok Minimum</p>
                    </div>
                    <div class="opacity-75">
                        <i class="fas fa-exclamation-triangle fa-3x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-dark bg-opacity-25 border-0">
                <a href="{{ route('barang.index') }}" class="text-white text-decoration-none">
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
                        <h3 class="card-title">{{ number_format($totalUser) }}</h3>
                        <p class="card-text mb-0">Total User</p>
                    </div>
                    <div class="opacity-75">
                        <i class="fas fa-users fa-3x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-dark bg-opacity-25 border-0">
                @if(auth()->user()->isAdmin())
                    <a href="#" class="text-white text-decoration-none">
                        Lihat Detail <i class="fas fa-arrow-right"></i>
                    </a>
                @else
                    <span class="text-white opacity-75">Admin Only</span>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-lg-6 mb-3">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie"></i>
                    Transaksi Bulan Ini
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h3 class="text-success">{{ number_format($transaksiMasuk) }}</h3>
                            <p class="text-muted mb-0">Barang Masuk</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <h3 class="text-danger">{{ number_format($transaksiKeluar) }}</h3>
                        <p class="text-muted mb-0">Barang Keluar</p>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 20px;">
                        @php
                            $total = $transaksiMasuk + $transaksiKeluar;
                            $masukPercent = $total > 0 ? ($transaksiMasuk / $total) * 100 : 50;
                            $keluarPercent = $total > 0 ? ($transaksiKeluar / $total) * 100 : 50;
                        @endphp
                        <div class="progress-bar bg-success" style="width: {{ $masukPercent }}%">
                            @if($masukPercent > 0) {{ number_format($masukPercent, 1) }}% @endif
                        </div>
                        <div class="progress-bar bg-danger" style="width: {{ $keluarPercent }}%">
                            @if($keluarPercent > 0) {{ number_format($keluarPercent, 1) }}% @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-3">
        <div class="card h-100">
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle"></i>
                    Alert Stok Minimum
                </h5>
            </div>
            <div class="card-body">
                @if($stokMinimum > 0)
                    <div class="alert alert-warning">
                        <strong>Perhatian!</strong> Terdapat {{ $stokMinimum }} barang dengan stok minimum.
                    </div>
                    <a href="{{ route('barang.index') }}" class="btn btn-warning">
                        <i class="fas fa-eye"></i> Lihat Detail
                    </a>
                @else
                    <div class="text-center text-success">
                        <i class="fas fa-check-circle fa-3x mb-3"></i>
                        <h5>Semua Stok Normal</h5>
                        <p class="text-muted">Tidak ada barang dengan stok minimum</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-clock"></i>
                    Aktivitas Terbaru
                </h5>
                <a href="{{ route('barang.index') }}" class="btn btn-light btn-sm">
                    Lihat Semua Barang
                </a>
            </div>
            <div class="card-body">
                @if(isset($transaksiTerbaru) && $transaksiTerbaru->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode Transaksi</th>
                                <th>Jenis</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>User</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksiTerbaru as $transaksi)
                            <tr>
                                <td>
                                    <code>{{ $transaksi->kode_transaksi ?? 'TRX-' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}</code>
                                </td>
                                <td>
                                    <span class="badge bg-{{ ($transaksi->jenis ?? 'masuk') == 'masuk' ? 'success' : 'danger' }}">
                                        <i class="fas fa-arrow-{{ ($transaksi->jenis ?? 'masuk') == 'masuk' ? 'down' : 'up' }}"></i>
                                        {{ ucfirst($transaksi->jenis ?? 'masuk') }}
                                    </span>
                                </td>
                                <td>{{ $transaksi->barang->nama_barang ?? 'N/A' }}</td>
                                <td>
                                    <strong>{{ number_format($transaksi->jumlah ?? 0) }}</strong>
                                    <small class="text-muted">{{ $transaksi->barang->satuan ?? 'unit' }}</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-user-circle me-2 text-muted"></i>
                                        {{ $transaksi->user->name ?? 'Unknown' }}
                                    </div>
                                </td>
                                <td>{{ ($transaksi->tanggal_transaksi ?? $transaksi->created_at)->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center text-muted py-5">
                    <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                    <h5>Belum ada transaksi</h5>
                    <p>Transaksi yang dilakukan akan muncul di sini</p>
                    @if(class_exists('App\Models\Transaksi'))
                        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Buat Transaksi Pertama
                        </a>
                    @else
                        <a href="{{ route('barang.index') }}" class="btn btn-primary">
                            <i class="fas fa-boxes"></i> Kelola Barang
                        </a>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection