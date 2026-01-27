<?php

namespace App\Http\Controllers;

use App\Models\kategori_barang;
use Illuminate\Http\Request;

class KategoriBarangController extends Controller
{
    public function index()
    {
        $kategoris = kategori_barang::latest()->get();
        return view('kategoris.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategoris.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:kategori_barangs,nama',
        ], [
            'nama.required' => 'Nama kategori harus diisi',
            'nama.unique' => 'Nama kategori sudah ada',
        ]);

        kategori_barang::create($validated);

        return redirect()->route('kategoris.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(kategori_barang $kategori)
    {
        return view('kategoris.edit', compact('kategori'));
    }

    public function update(Request $request, kategori_barang $kategori)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:kategori_barangs,nama,' . $kategori->id,
        ], [
            'nama.required' => 'Nama kategori harus diisi',
            'nama.unique' => 'Nama kategori sudah ada',
        ]);

        $kategori->update($validated);

        return redirect()->route('kategoris.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(kategori_barang $kategori)
    {
        // Cek apakah kategori memiliki barang
        if ($kategori->barangs()->count() > 0) {
            return redirect()->route('kategoris.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh beberapa barang!');
        }

        $kategori->delete();

        return redirect()->route('kategoris.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
