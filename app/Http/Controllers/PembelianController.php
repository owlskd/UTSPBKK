<?php

namespace App\Http\Controllers;

use App\Models\barang;
use App\Models\transaksi;
use App\Models\transaksidetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function index()
    {
        $pembelians = transaksi::with('details.barang')->latest()->get();
        return view('pembelian.index', compact('pembelians'));
    }

    public function create()
    {
        $barangs = barang::all();
        return view('pembelian.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.barang_id' => 'required|exists:barangs,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            // 1. Create Transaction Header
            $pembelian = transaksi::create([
                'tanggal' => $request->tanggal,
                'total_harga' => 0 // Akan diupdate setelah kalkulasi
            ]);

            $total_harga = 0;

            foreach ($request->items as $item) {
                $barang = barang::findOrFail($item['barang_id']);

                // VALIDASI STOK: Pastikan stok cukup
                if ($barang->stok < $item['jumlah']) {
                    throw new \Exception("Stok tidak mencukupi untuk barang: " . $barang->nama . " (Sisa stok: " . $barang->stok . ")");
                }

                $subtotal = $barang->harga_jual * $item['jumlah'];

                // 2. Create Transaction Detail
                transaksidetail::create([
                    'transaksi_id' => $pembelian->id,
                    'barang_id' => $item['barang_id'],
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $subtotal
                ]);

                // 3. Update Item Stock (BERKURANG karena dijual ke konsumen)
                $barang->stok -= $item['jumlah'];
                $barang->save();

                $total_harga += $subtotal;
            }

            // 4. Update Header with Total Price
            $pembelian->update(['total_harga' => $total_harga]);

            DB::commit();

            return redirect()->route('pembelian.index')
                ->with('success', 'Transaksi Penjualan berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function show(transaksi $pembelian)
    {
        $pembelian->load('details.barang');
        return view('pembelian.show', compact('pembelian'));
    }

    public function destroy(transaksi $pembelian)
    {
        try {
            DB::beginTransaction();

            foreach ($pembelian->details as $detail) {
                // Jika transaksi penjualan dihapus, maka stok barang dikembalikan (tambah)
                $barang = barang::find($detail->barang_id);
                if ($barang) {
                    $barang->stok += $detail->jumlah;
                    $barang->save();
                }
            }

            $pembelian->delete(); // Detail will be deleted by cascade if defined in migration

            DB::commit();
            return redirect()->route('pembelian.index')
                ->with('success', 'Transaksi Pembelian berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat menghapus: ' . $e->getMessage());
        }
    }
}
