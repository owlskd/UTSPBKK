&lt;?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RemoveDuplicateKategori extends Command
{
protected $signature = 'kategori:remove-duplicates';
protected $description = 'Menghapus kategori yang duplikat dari database';

public function handle()
{
$this->info('Mencari kategori yang duplikat...');

// Ambil semua nama kategori yang duplikat
$duplicates = DB::table('kategori_barangs')
->select('nama', DB::raw('COUNT(*) as count'))
->groupBy('nama')
->having('count', '>', 1)
->get();

if ($duplicates->isEmpty()) {
$this->info('Tidak ada kategori yang duplikat!');
return 0;
}

$this->warn("Menemukan {$duplicates->count()} kategori yang duplikat");

foreach($duplicates as $duplicate) {
$this->line("Membersihkan duplikat: {$duplicate->nama}");

// Ambil semua ID untuk kategori ini, urutkan berdasarkan ID
$ids = DB::table('kategori_barangs')
->where('nama', $duplicate->nama)
->orderBy('id')
->pluck('id');

// Hapus semua kecuali yang pertama
$deleted = DB::table('kategori_barangs')
->whereIn('id', $ids->slice(1))
->delete();

$this->info(" ✓ Dihapus {$deleted} duplikat");
}

$total = DB::table('kategori_barangs')->count();
$this->success("\nSelesai! Total kategori sekarang: {$total}");

return 0;
}
}