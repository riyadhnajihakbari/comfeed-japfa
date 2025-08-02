<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        // Data dasar yang pasti ada
        $totalBarang = Barang::count();
        $totalUser = User::count();
        $stokMinimum = Barang::whereRaw('stok_saat_ini <= stok_minimum')->count();
        
        // Data transaksi (dengan safe check)
        $totalTransaksi = 0;
        $transaksiMasuk = 0;
        $transaksiKeluar = 0;
        $transaksiTerbaru = collect(); // Empty collection
        
        // Cek apakah model Transaksi ada
        if (class_exists('App\Models\Transaksi')) {
            try {
                $transaksiModel = app('App\Models\Transaksi');
                $totalTransaksi = $transaksiModel::count();
                $transaksiMasuk = $transaksiModel::where('jenis', 'masuk')->count();
                $transaksiKeluar = $transaksiModel::where('jenis', 'keluar')->count();
                
                $transaksiTerbaru = $transaksiModel::with(['barang', 'user'])
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get();
            } catch (\Exception $e) {
                // Jika tabel transaksi belum ada, gunakan default values
                \Log::info('Transaksi table not ready: ' . $e->getMessage());
            }
        }

        return view('dashboard', compact(
            'totalBarang', 
            'totalTransaksi', 
            'totalUser', 
            'stokMinimum', 
            'transaksiTerbaru',
            'transaksiMasuk',
            'transaksiKeluar'
        ));
    }
}