@extends('layouts.app')

@section('title', 'Buat Transaksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-0">
                    <i class="fas fa-plus text-primary"></i>
                    Buat Transaksi Baru
                </h2>
                <p class="text-muted">Input transaksi barang masuk atau keluar</p>
            </div>
            <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-edit"></i>
                    Form Transaksi
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('transaksi.store') }}" method="POST">
                    @csrf
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="jenis" class="form-label">
                                <i class="fas fa-exchange-alt me-1"></i>
                                Jenis Transaksi <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('jenis') is-invalid @enderror" 
                                    id="jenis" name="jenis" required>
                                <option value="">Pilih Jenis Transaksi</option>
                                <option value="masuk" {{ old('jenis') == 'masuk' ? 'selected' : '' }}>
                                    📥 Barang Masuk
                                </option>
                                <option value="keluar" {{ old('jenis') == 'keluar' ? 'selected' : '' }}>
                                    📤 Barang Keluar
                                </option>
                            </select>
                            @error('jenis')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="tanggal_transaksi" class="form-label">
                                <i class="fas fa-calendar me-1"></i>
                                Tanggal Transaksi <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   class="form-control @error('tanggal_transaksi') is-invalid @enderror" 
                                   id="tanggal_transaksi" 
                                   name="tanggal_transaksi" 
                                   value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" 
                                   required>
                            @error('tanggal_transaksi')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="barang_id" class="form-label">
                            <i class="fas fa-boxes me-1"></i>
                            Barang <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('barang_id') is-invalid @enderror" 
                                id="barang_id" name="barang_id" required>
                            <option value="">Pilih Barang</option>
                            @foreach($barangs as $barang)
                            <option value="{{ $barang->id }}" 
                                    data-stok="{{ $barang->stok_saat_ini }}"
                                    data-satuan="{{ $barang->satuan }}"
                                    data-harga="{{ $barang->harga_satuan }}"
                                    {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                {{ $barang->nama_barang }} 
                                (Stok: {{ number_format($barang->stok_saat_ini) }} {{ $barang->satuan }})
                            </option>
                            @endforeach
                        </select>
                        @error('barang_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text" id="stok-info"></div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="jumlah" class="form-label">
                                <i class="fas fa-calculator me-1"></i>
                                Jumlah <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   class="form-control @error('jumlah') is-invalid @enderror" 
                                   id="jumlah" 
                                   name="jumlah" 
                                   value="{{ old('jumlah') }}" 
                                   min="1" 
                                   step="1" 
                                   placeholder="Masukkan jumlah"
                                   required>
                            @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text" id="satuan-info"></div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="harga_satuan" class="form-label">
                                <i class="fas fa-money-bill me-1"></i>
                                Harga Satuan <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" 
                                       class="form-control @error('harga_satuan') is-invalid @enderror" 
                                       id="harga_satuan" 
                                       name="harga_satuan" 
                                       value="{{ old('harga_satuan') }}" 
                                       min="0" 
                                       step="0.01" 
                                       placeholder="0"
                                       required>
                                @error('harga_satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="keterangan" class="form-label">
                            <i class="fas fa-sticky-note me-1"></i>
                            Keterangan
                        </label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                  id="keterangan" 
                                  name="keterangan" 
                                  rows="3" 
                                  placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Total Preview -->
                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-receipt text-primary"></i>
                                Ringkasan Transaksi
                            </h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Jumlah:</strong> <span id="preview-jumlah">-</span>
                                </div>
                                <div class="col-md-4">
                                    <strong>Harga Satuan:</strong> <span id="preview-harga">-</span>
                                </div>
                                <div class="col-md-4">
                                    <strong>Total Harga:</strong> 
                                    <span id="preview-total" class="text-primary fw-bold">-</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary me-md-2">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const barangSelect = document.getElementById('barang_id');
    const jenisSelect = document.getElementById('jenis');
    const jumlahInput = document.getElementById('jumlah');
    const hargaInput = document.getElementById('harga_satuan');
    const stokInfo = document.getElementById('stok-info');
    const satuanInfo = document.getElementById('satuan-info');
    
    function updateStokInfo() {
        const selectedOption = barangSelect.options[barangSelect.selectedIndex];
        if (selectedOption.value) {
            const stok = selectedOption.dataset.stok;
            const satuan = selectedOption.dataset.satuan;
            const harga = selectedOption.dataset.harga;
            
            stokInfo.innerHTML = `<i class="fas fa-info-circle text-info"></i> Stok tersedia: <strong>${parseInt(stok).toLocaleString()} ${satuan}</strong>`;
            satuanInfo.innerHTML = `Satuan: ${satuan}`;
            
            // Set default harga
            if (!hargaInput.value) {
                hargaInput.value = harga;
            }
            
            updatePreview();
        } else {
            stokInfo.innerHTML = '';
            satuanInfo.innerHTML = '';
        }
    }
    
    function updatePreview() {
        const jumlah = parseInt(jumlahInput.value) || 0;
        const harga = parseFloat(hargaInput.value) || 0;
        const total = jumlah * harga;
        
        const selectedOption = barangSelect.options[barangSelect.selectedIndex];
        const satuan = selectedOption.value ? selectedOption.dataset.satuan : '';
        
        document.getElementById('preview-jumlah').textContent = jumlah ? `${jumlah.toLocaleString()} ${satuan}` : '-';
        document.getElementById('preview-harga').textContent = harga ? `Rp ${harga.toLocaleString()}` : '-';
        document.getElementById('preview-total').textContent = total ? `Rp ${total.toLocaleString()}` : '-';
    }
    
    function validateStok() {
        if (jenisSelect.value === 'keluar') {
            const selectedOption = barangSelect.options[barangSelect.selectedIndex];
            if (selectedOption.value) {
                const stokTersedia = parseInt(selectedOption.dataset.stok);
                const jumlahKeluar = parseInt(jumlahInput.value) || 0;
                
                if (jumlahKeluar > stokTersedia) {
                    jumlahInput.setCustomValidity(`Jumlah melebihi stok tersedia (${stokTersedia.toLocaleString()})`);
                } else {
                    jumlahInput.setCustomValidity('');
                }
            }
        } else {
            jumlahInput.setCustomValidity('');
        }
    }
    
    barangSelect.addEventListener('change', updateStokInfo);
    jenisSelect.addEventListener('change', validateStok);
    jumlahInput.addEventListener('input', function() {
        validateStok();
        updatePreview();
    });
    hargaInput.addEventListener('input', updatePreview);
    
    // Initial update
    updateStokInfo();
});
</script>
@endsection