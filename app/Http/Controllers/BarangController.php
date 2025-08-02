<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::orderBy('nama_barang')->paginate(10);
        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs|max:50',
            'nama_barang' => 'required|max:255',
            'satuan' => 'required|max:50',
            'stok_minimum' => 'required|numeric|min:0',
            'stok_saat_ini' => 'nullable|numeric|min:0',
            'harga_satuan' => 'required|numeric|min:0'
        ], [
            'kode_barang.required' => 'Kode barang wajib diisi',
            'kode_barang.unique' => 'Kode barang sudah digunakan',
            'nama_barang.required' => 'Nama barang wajib diisi',
            'satuan.required' => 'Satuan wajib diisi',
            'stok_minimum.required' => 'Stok minimum wajib diisi',
            'harga_satuan.required' => 'Harga satuan wajib diisi'
        ]);

        Barang::create($request->all());
        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function show(Barang $barang)
    {
        $barang->load('transaksis.user');
        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang,' . $barang->id . '|max:50',
            'nama_barang' => 'required|max:255',
            'satuan' => 'required|max:50',
            'stok_minimum' => 'required|numeric|min:0',
            'stok_saat_ini' => 'nullable|numeric|min:0',
            'harga_satuan' => 'required|numeric|min:0'
        ]);

        $barang->update($request->all());
        return redirect()->route('barang.index')->with('success', 'Barang berhasil diupdate');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->transaksis()->count() > 0) {
            return back()->withErrors(['error' => 'Barang tidak dapat dihapus karena sudah memiliki transaksi']);
        }

        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus');
    }
}