<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    public function stok()
    {
        $barangs = Barang::with(['transaksis' => function($query) {
            $query->orderBy('created_at', 'desc');
        }])->orderBy('nama_barang')->get();

        $stokMinimum = $barangs->filter(function($barang) {
            return $barang->isStokMinimum();
        });

        return view('laporan.stok', compact('barangs', 'stokMinimum'));
    }

    public function transaksi(Request $request)
    {
        $query = Transaksi::with(['barang', 'user']);

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->tanggal_selesai);
        }

        // Filter berdasarkan jenis
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        // Filter berdasarkan barang
        if ($request->filled('barang_id')) {
            $query->where('barang_id', $request->barang_id);
        }

        $transaksis = $query->orderBy('tanggal_transaksi', 'desc')->paginate(20);
        
        // Data untuk filter
        $barangs = Barang::orderBy('nama_barang')->get();
        
        // Statistik
        $baseQuery = clone $query;
        $totalMasuk = $baseQuery->where('jenis', 'masuk')->sum('total_harga');
        
        $baseQuery2 = clone $query;
        $totalKeluar = $baseQuery2->where('jenis', 'keluar')->sum('total_harga');

        return view('laporan.transaksi', compact('transaksis', 'barangs', 'totalMasuk', 'totalKeluar'));
    }

    public function exportStok()
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        
        $filename = 'laporan_stok_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($barangs) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, ['Kode Barang', 'Nama Barang', 'Satuan', 'Stok Saat Ini', 'Stok Minimum', 'Status', 'Harga Satuan', 'Nilai Stok']);

            foreach ($barangs as $barang) {
                $status = $barang->isStokMinimum() ? 'Stok Minimum' : 'Normal';
                fputcsv($file, [
                    $barang->kode_barang,
                    $barang->nama_barang,
                    $barang->satuan,
                    $barang->stok_saat_ini,
                    $barang->stok_minimum,
                    $status,
                    $barang->harga_satuan,
                    $barang->nilai_stok
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}