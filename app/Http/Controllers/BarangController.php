<?php

namespace App\Http\Controllers;

use App\Models\barang;
use App\Models\kategori_barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangs = barang::with('kategori')->latest()->get();
        return view('barangs.index', compact('barangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = kategori_barang::all();
        return view('barangs.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori_barangs,id',
            'nama' => 'required|string|max:255',
            'barcode' => 'required|string|unique:barangs,barcode',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0'
        ], [
            'kategori_id.required' => 'Kategori harus dipilih',
            'kategori_id.exists' => 'Kategori tidak valid',
            'nama.required' => 'Nama barang harus diisi',
            'barcode.required' => 'Barcode harus diisi',
            'barcode.unique' => 'Barcode sudah terdaftar',
            'harga_jual.required' => 'Harga jual harus diisi',
            'harga_jual.numeric' => 'Harga jual harus berupa angka',
            'harga_jual.min' => 'Harga jual tidak boleh negatif',
            'stok.required' => 'Stok harus diisi',
            'stok.integer' => 'Stok harus berupa angka bulat',
            'stok.min' => 'Stok tidak boleh negatif'
        ]);

        barang::create($validated);

        return redirect()->route('barangs.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(barang $barang)
    {
        return view('barangs.show', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(barang $barang)
    {
        $kategoris = kategori_barang::all();
        return view('barangs.edit', compact('barang', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, barang $barang)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori_barangs,id',
            'nama' => 'required|string|max:255',
            'barcode' => 'required|string|unique:barangs,barcode,' . $barang->id,
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0'
        ], [
            'kategori_id.required' => 'Kategori harus dipilih',
            'kategori_id.exists' => 'Kategori tidak valid',
            'nama.required' => 'Nama barang harus diisi',
            'barcode.required' => 'Barcode harus diisi',
            'barcode.unique' => 'Barcode sudah terdaftar',
            'harga_jual.required' => 'Harga jual harus diisi',
            'harga_jual.numeric' => 'Harga jual harus berupa angka',
            'harga_jual.min' => 'Harga jual tidak boleh negatif',
            'stok.required' => 'Stok harus diisi',
            'stok.integer' => 'Stok harus berupa angka bulat',
            'stok.min' => 'Stok tidak boleh negatif'
        ]);

        $barang->update($validated);

        return redirect()->route('barangs.index')
            ->with('success', 'Barang berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(barang $barang)
    {
        $barang->delete();

        return redirect()->route('barangs.index')
            ->with('success', 'Barang berhasil dihapus!');
    }
}
