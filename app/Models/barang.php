<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'deskripsi',
        'satuan',
        'stok_saat_ini',
        'stok_minimum',
        'harga_satuan'
    ];

    protected $casts = [
        'stok_saat_ini' => 'decimal:2',
        'stok_minimum' => 'decimal:2',
        'harga_satuan' => 'decimal:2'
    ];

    // Relationship dengan Transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    // Helper method untuk cek stok minimum
    public function isStokMinimum()
    {
        return $this->stok_saat_ini <= $this->stok_minimum;
    }

    // Scope untuk barang dengan stok minimum
    public function scopeStokMinimum($query)
    {
        return $query->whereRaw('stok_saat_ini <= stok_minimum');
    }

    // Scope untuk barang aktif (stok > 0)
    public function scopeAktif($query)
    {
        return $query->where('stok_saat_ini', '>', 0);
    }

    // Method untuk update stok
    public function updateStok($jumlah, $jenis)
    {
        if ($jenis === 'masuk') {
            $this->stok_saat_ini += $jumlah;
        } elseif ($jenis === 'keluar') {
            $this->stok_saat_ini -= $jumlah;
        }
        
        // Pastikan stok tidak negatif
        if ($this->stok_saat_ini < 0) {
            $this->stok_saat_ini = 0;
        }
        
        $this->save();
    }

    // Accessor untuk format harga
    public function getFormattedHargaAttribute()
    {
        return 'Rp ' . number_format($this->harga_satuan, 0, ',', '.');
    }

    // Accessor untuk status stok
    public function getStatusStokAttribute()
    {
        if ($this->stok_saat_ini <= 0) {
            return 'habis';
        } elseif ($this->isStokMinimum()) {
            return 'minimum';
        } else {
            return 'normal';
        }
    }
}