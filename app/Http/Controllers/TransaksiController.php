<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['barang', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        return view('transaksi.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:masuk,keluar',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|numeric|min:1',
            'harga_satuan' => 'required|numeric|min:0',
            'tanggal_transaksi' => 'required|date',
            'keterangan' => 'nullable|string'
        ], [
            'jenis.required' => 'Jenis transaksi wajib dipilih',
            'barang_id.required' => 'Barang wajib dipilih',
            'jumlah.required' => 'Jumlah wajib diisi',
            'jumlah.min' => 'Jumlah minimal 1',
            'harga_satuan.required' => 'Harga satuan wajib diisi',
            'tanggal_transaksi.required' => 'Tanggal transaksi wajib diisi'
        ]);

        $barang = Barang::find($request->barang_id);
        
        // Validasi stok untuk transaksi keluar
        if ($request->jenis === 'keluar' && $barang->stok_saat_ini < $request->jumlah) {
            return back()->withErrors(['jumlah' => 'Stok tidak mencukupi. Stok tersedia: ' . $barang->stok_saat_ini])->withInput();
        }

        DB::transaction(function () use ($request, $barang) {
            // Buat transaksi
            Transaksi::create([
                'jenis' => $request->jenis,
                'barang_id' => $request->barang_id,
                'user_id' => auth()->id(),
                'jumlah' => $request->jumlah,
                'harga_satuan' => $request->harga_satuan,
                'total_harga' => $request->jumlah * $request->harga_satuan,
                'tanggal_transaksi' => $request->tanggal_transaksi,
                'keterangan' => $request->keterangan
            ]);

            // Update stok barang
            if ($request->jenis === 'masuk') {
                $barang->stok_saat_ini += $request->jumlah;
            } else {
                $barang->stok_saat_ini -= $request->jumlah;
            }
            $barang->save();
        });

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan');
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['barang', 'user']);
        return view('transaksi.show', compact('transaksi'));
    }

    public function masuk()
    {
        $transaksis = Transaksi::with(['barang', 'user'])
            ->where('jenis', 'masuk')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('transaksi.masuk', compact('transaksis'));
    }

    public function keluar()
    {
        $transaksis = Transaksi::with(['barang', 'user'])
            ->where('jenis', 'keluar')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('transaksi.keluar', compact('transaksis'));
    }
}