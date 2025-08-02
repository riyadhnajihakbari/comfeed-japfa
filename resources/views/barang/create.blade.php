@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-plus"></i>
                    Tambah Barang Baru
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('barang.store') }}" method="POST">
                    @csrf
                    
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
                                       value="{{ old('kode_barang') }}" 
                                       placeholder="Contoh: PKN001"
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
                                    <option value="Kg" {{ old('satuan') == 'Kg' ? 'selected' : '' }}>Kilogram (Kg)</option>
                                    <option value="Gram" {{ old('satuan') == 'Gram' ? 'selected' : '' }}>Gram</option>
                                    <option value="Ton" {{ old('satuan') == 'Ton' ? 'selected' : '' }}>Ton</option>
                                    <option value="Karung" {{ old('satuan') == 'Karung' ? 'selected' : '' }}>Karung</option>
                                    <option value="Liter" {{ old('satuan') == 'Liter' ? 'selected' : '' }}>Liter</option>
                                    <option value="Botol" {{ old('satuan') == 'Botol' ? 'selected' : '' }}>Botol</option>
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
                               value="{{ old('nama_barang') }}" 
                               placeholder="Contoh: Pakan Ayam Broiler Starter"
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
                                  rows="3"
                                  placeholder="Deskripsi detail barang (opsional)">{{ old('deskripsi') }}</textarea>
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
                                       value="{{ old('stok_minimum') }}" 
                                       min="0" 
                                       required>
                                <small class="text-muted">Batas minimum stok untuk peringatan</small>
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
                                       value="{{ old('stok_saat_ini', 0) }}" 
                                       min="0">
                                <small class="text-muted">Stok awal (bisa diisi 0)</small>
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
                                           value="{{ old('harga_satuan') }}" 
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
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Barang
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
                    <i class="fas fa-info-circle"></i>
                    Panduan Input
                </h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-check text-success"></i>
                        Kode barang harus unik
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success"></i>
                        Nama barang wajib diisi
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success"></i>
                        Stok minimum untuk alert
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success"></i>
                        Harga dalam Rupiah
                    </li>
                </ul>
                
                <div class="alert alert-info">
                    <i class="fas fa-lightbulb"></i>
                    <strong>Tips:</strong> Gunakan kode yang mudah diingat seperti PKN001 untuk Pakan Ayam.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection