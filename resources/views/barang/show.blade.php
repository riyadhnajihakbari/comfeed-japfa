@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle"></i>
                    Detail Barang: {{ $barang->nama_barang }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%"><strong>Kode Barang:</strong></td>
                                <td><code class="fs-6">{{ $barang->kode_barang }}</code></td>
                            </tr>
                            <tr>
                                <td><strong>Nama Barang:</strong></td>
                                <td>{{ $barang->nama_barang }}</td>
                            </tr>
                            <tr>
                                <td><strong>Satuan:</strong></td>
                                <td><span class="badge bg-primary">{{ $barang->satuan }}</span></td>
                            </tr>
                            <tr>
                                <td><strong>Deskripsi:</strong></td>
                                <td>{{ $barang->deskripsi ?: '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%"><strong>Stok Saat Ini:</strong></td>
                                <td>
                                    <span class="fw-bold fs-5 {{ $barang->isStokMinimum() ? 'text-danger' : 'text-success' }}">
                                        {{ number_format($barang->stok_saat_ini) }} {{ $barang->satuan }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Stok Minimum:</strong></td>
                                <td>{{ number_format($barang->stok_minimum) }} {{ $barang->satuan }}</td>
                            </tr>
                            <tr>
                                <td><strong>Harga Satuan:</strong></td>
                                <td><strong class="text-success">Rp {{ number_format($barang->harga_satuan, 0, ',', '.') }}</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Nilai Stok:</strong></td>
                                <td><strong class="text-primary">Rp {{ number_format($barang->nilai_stok, 0, ',', '.') }}</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="alert alert-{{ $barang->isStokMinimum() ? 'warning' : 'success' }}">
                    <i class="fas fa-{{ $barang->isStokMinimum() ? 'exclamation-triangle' : 'check-circle' }}"></i>
                    <strong>Status Stok: {{ $barang->isStokMinimum() ? 'Minimum - Perlu Restock!' : 'Normal' }}</strong>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Riwayat Transaksi -->
        <div class="card mt-4">
            <div class="card-header bg-secondary text-white">
                <h6 class="mb-0">
                    <i class="fas fa-history"></i>
                    Riwayat Transaksi ({{ $barang->transaksis->count() }})
                </h6>
            </div>
            <div class="card-body">
                @if($barang->transaksis->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead class="table-dark">
                            <tr>
                                <th>Tanggal</th>
                                <th>Kode</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($barang->transaksis->take(10) as $transaksi)
                            <tr>
                                <td>{{ $transaksi->tanggal_transaksi->format('d/m/Y') }}</td>
                                <td><code>{{ $transaksi->kode_transaksi }}</code></td>
                                <td>
                                    <span class="badge bg-{{ $transaksi->jenis == 'masuk' ? 'success' : 'danger' }}">
                                        {{ ucfirst($transaksi->jenis) }}
                                    </span>
                                </td>
                                <td>{{ number_format($transaksi->jumlah) }}</td>
                                <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                                <td>{{ $transaksi->user->name }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($barang->transaksis->count() > 10)
                    <div class="text-center">
                        <small class="text-muted">Menampilkan 10 transaksi terbaru dari {{ $barang->transaksis->count() }} total transaksi</small>
                    </div>
                @endif
                @else
                <div class="text-center text-muted py-3">
                    <i class="fas fa-inbox fa-2x mb-2 opacity-50"></i><br>
                    Belum ada transaksi untuk barang ini
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0">
                    <i class="fas fa-chart-bar"></i>
                    Statistik Singkat
                </h6>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <div class="row">
                        <div class="col-6 border-end">
                            <h4 class="text-success">{{ $barang->transaksis->where('jenis', 'masuk')->count() }}</h4>
                            <small class="text-muted">Transaksi Masuk</small>
                        </div>
                        <div class="col-6">
                            <h4 class="text-danger">{{ $barang->transaksis->where('jenis', 'keluar')->count() }}</h4>
                            <small class="text-muted">Transaksi Keluar</small>
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <div class="d-grid">
                    <a href="{{ route('transaksi.create', ['barang' => $barang->id]) }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Buat Transaksi
                    </a>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">
                    <i class="fas fa-clock"></i>
                    Informasi Waktu
                </h6>
            </div>
            <div class="card-body">
                <small class="text-muted">
                    <strong>Dibuat:</strong><br>
                    {{ $barang->created_at->format('d/m/Y H:i') }}<br><br>
                    <strong>Terakhir Diupdate:</strong><br>
                    {{ $barang->updated_at->format('d/m/Y H:i') }}
                </small>
            </div>
        </div>
    </div>
</div>
@endsection