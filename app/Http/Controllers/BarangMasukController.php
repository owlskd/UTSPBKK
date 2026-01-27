<?php

namespace App\Http\Controllers;

use App\Models\barang;
use App\Models\barangmasuk;
use App\Models\supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
    public function index()
    {
        $barangMasuks = barangmasuk::with(['barang', 'supplier'])->latest()->get();
        return view('barang_masuk.index', compact('barangMasuks'));
    }

    public function create()
    {
        $barangs = barang::all();
        $suppliers = supplier::all();
        return view('barang_masuk.create', compact('barangs', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_masuk' => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {
            // 1. Catat transaksi barang masuk
            barangmasuk::create($validated);

            // 2. Update stok barang di master
            $barang = barang::findOrFail($validated['barang_id']);
            $barang->stok += $validated['jumlah'];
            $barang->save();
        });

        return redirect()->route('barang_masuk.index')
            ->with('success', 'Data barang masuk berhasil dicatat dan stok telah diperbarui!');
    }

    public function destroy(barangmasuk $barangMasuk)
    {
        DB::transaction(function () use ($barangMasuk) {
            // Kurangi stok barang karena data transaksi dihapus (opsional, tergantung kebijakan)
            $barang = barang::findOrFail($barangMasuk->barang_id);
            $barang->stok -= $barangMasuk->jumlah;
            $barang->save();

            $barangMasuk->delete();
        });

        return redirect()->route('barang_masuk.index')
            ->with('success', 'Data barang masuk berhasil dihapus dan stok telah disesuaikan!');
    }
}
