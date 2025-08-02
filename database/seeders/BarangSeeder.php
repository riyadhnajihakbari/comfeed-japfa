<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $barangs = [
            [
                'kode_barang' => 'PKN001',
                'nama_barang' => 'Pakan Ayam Broiler Starter',
                'deskripsi' => 'Pakan untuk ayam broiler usia 0-3 minggu dengan kandungan protein tinggi',
                'satuan' => 'Kg',
                'stok_minimum' => 100,
                'stok_saat_ini' => 500,
                'harga_satuan' => 8500.00
            ],
            [
                'kode_barang' => 'PKN002',
                'nama_barang' => 'Pakan Ayam Broiler Finisher',
                'deskripsi' => 'Pakan untuk ayam broiler usia 4-7 minggu untuk pertumbuhan optimal',
                'satuan' => 'Kg',
                'stok_minimum' => 100,
                'stok_saat_ini' => 300,
                'harga_satuan' => 9000.00
            ],
            [
                'kode_barang' => 'PKN003',
                'nama_barang' => 'Pakan Ayam Petelur Layer',
                'deskripsi' => 'Pakan untuk ayam petelur dewasa dengan kalsium tinggi',
                'satuan' => 'Kg',
                'stok_minimum' => 150,
                'stok_saat_ini' => 200,
                'harga_satuan' => 8800.00
            ],
            [
                'kode_barang' => 'PKN004',
                'nama_barang' => 'Pakan Bebek Pedaging',
                'deskripsi' => 'Pakan khusus bebek pedaging untuk pertumbuhan cepat',
                'satuan' => 'Kg',
                'stok_minimum' => 50,
                'stok_saat_ini' => 150,
                'harga_satuan' => 9200.00
            ],
            [
                'kode_barang' => 'PKN005',
                'nama_barang' => 'Konsentrat Sapi Perah',
                'deskripsi' => 'Konsentrat untuk sapi perah meningkatkan produksi susu',
                'satuan' => 'Kg',
                'stok_minimum' => 200,
                'stok_saat_ini' => 80,
                'harga_satuan' => 4500.00
            ],
            [
                'kode_barang' => 'PKN006',
                'nama_barang' => 'Pakan Kambing Penggemukan',
                'deskripsi' => 'Pakan untuk kambing fase penggemukan',
                'satuan' => 'Kg',
                'stok_minimum' => 75,
                'stok_saat_ini' => 120,
                'harga_satuan' => 5200.00
            ],
            [
                'kode_barang' => 'PKN007',
                'nama_barang' => 'Pakan Ikan Lele',
                'deskripsi' => 'Pakan apung untuk budidaya ikan lele',
                'satuan' => 'Kg',
                'stok_minimum' => 50,
                'stok_saat_ini' => 90,
                'harga_satuan' => 12000.00
            ],
            [
                'kode_barang' => 'PKN008',
                'nama_barang' => 'Vitamin Ternak Mix',
                'deskripsi' => 'Suplemen vitamin untuk semua jenis ternak',
                'satuan' => 'Kg',
                'stok_minimum' => 20,
                'stok_saat_ini' => 15,
                'harga_satuan' => 85000.00
            ]
        ];

        foreach ($barangs as $barang) {
            Barang::create($barang);
        }
    }
}