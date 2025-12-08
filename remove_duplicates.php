&lt;?php

// Script untuk menghapus duplikasi kategori
// Jalankan dengan: php artisan tinker < remove_duplicates.php use Illuminate\Support\Facades\DB; // Ambil semua nama
    kategori yang duplikat $duplicates=DB::table('kategori_barangs') ->select('nama', DB::raw('COUNT(*) as count'))
    ->groupBy('nama')
    ->having('count', '>', 1)
    ->get();

    echo "Menemukan " . $duplicates->count() . " kategori yang duplikat\n";

    foreach($duplicates as $duplicate) {
    echo "Membersihkan duplikat: {$duplicate->nama}\n";

    // Ambil semua ID untuk kategori ini
    $ids = DB::table('kategori_barangs')
    ->where('nama', $duplicate->nama)
    ->orderBy('id')
    ->pluck('id');

    // Hapus semua kecuali yang pertama
    $deleted = DB::table('kategori_barangs')
    ->whereIn('id', $ids->slice(1))
    ->delete();

    echo " - Dihapus {$deleted} duplikat\n";
    }

    echo "\nSelesai! Total kategori sekarang: " . DB::table('kategori_barangs')->count() . "\n";