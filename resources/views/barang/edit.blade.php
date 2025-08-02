@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0">
                    <i class="fas fa-edit"></i>
                    Edit Barang: {{ $barang->nama_barang }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('barang.update', $barang) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-barcode"></i>
                                    Kode Barang <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('kode_barang') is-invalid @enderror" 
                                       name="kode_barang" 
                                       value="{{ old('kode_barang', $barang->kode_barang) }}" 
                                       required>
                                @error('kode_barang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-weight"></i>
                                    Satuan <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('satuan') is-invalid @enderror" name="satuan" required>
                                    <option value="">-- Pilih Satuan --</option>
                                    <option value="Kg" {{ old('satuan', $barang->satuan) == 'Kg' ? 'selected' : '' }}>Kilogram (Kg)</option>
                                    <option value="Gram" {{ old('satuan', $barang->satuan) == 'Gram' ? 'selected' : '' }}>Gram</option>
                                    <option value="Ton" {{ old('satuan', $barang->satuan) == 'Ton' ? 'selected' : '' }}>Ton</option>
                                    <option value="Karung" {{ old('satuan', $barang->satuan) == 'Karung' ? 'selected' : '' }}>Karung</option>
                                    <option value="Liter" {{ old('satuan', $barang->satuan) == 'Liter' ? 'selected' : '' }}>Liter</option>
                                    <option value="Botol" {{ old('satuan', $barang->satuan) == 'Botol' ? 'selected' : '' }}>Botol</option>
                                </select>
                                @error('satuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-tag"></i>
                            Nama Barang <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('nama_barang') is-invalid @enderror" 
                               name="nama_barang" 
                               value="{{ old('nama_barang', $barang->nama_barang) }}" 
                               required>
                        @error('nama_barang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-align-left"></i>
                            Deskripsi
                        </label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  name="deskripsi" 
                                  rows="3">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-exclamation-triangle text-warning"></i>
                                    Stok Minimum <span class="text-danger">*</span>
                                </label>
                                <input type="number" 
                                       class="form-control @error('stok_minimum') is-invalid @enderror" 
                                       name="stok_minimum" 
                                       value="{{ old('stok_minimum', $barang->stok_minimum) }}" 
                                       min="0" 
                                       required>
                                @error('stok_minimum')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-boxes text-info"></i>
                                    Stok Saat Ini
                                </label>
                                <input type="number" 
                                       class="form-control @error('stok_saat_ini') is-invalid @enderror" 
                                       name="stok_saat_ini" 
                                       value="{{ old('stok_saat_ini', $barang->stok_saat_ini) }}" 
                                       min="0">
                                <small class="text-muted">Ubah dengan hati-hati</small>
                                @error('stok_saat_ini')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-money-bill text-success"></i>
                                    Harga Satuan <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" 
                                           class="form-control @error('harga_satuan') is-invalid @enderror" 
                                           name="harga_satuan" 
                                           value="{{ old('harga_satuan', $barang->harga_satuan) }}" 
                                           min="0" 
                                           step="0.01" 
                                           required>
                                </div>
                                @error('harga_satuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 pt-3 border-top">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Update Barang
                        </button>
                        <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">
                    <i class="fas fa-chart-line"></i>
                    Statistik Barang
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h4 class="text-primary">{{ $barang->transaksis()->count() }}</h4>
                        <small class="text-muted">Total Transaksi</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success">Rp {{ number_format($barang->nilai_stok, 0, ',', '.') }}</h4>
                        <small class="text-muted">Nilai Stok</small>
                    </div>
                </div>
                
                <hr>
                
                <div class="alert alert-{{ $barang->isStokMinimum() ? 'warning' : 'success' }}">
                    <i class="fas fa-{{ $barang->isStokMinimum() ? 'exclamation-triangle' : 'check' }}"></i>
                    Status: <strong>{{ $barang->isStokMinimum() ? 'Stok Minimum' : 'Normal' }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection