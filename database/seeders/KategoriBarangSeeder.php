<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriBarangSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = ['Makanan', 'Minuman', 'Bahan Pokok'];

        foreach ($kategoris as $nama) {
            \App\Models\kategori_barang::firstOrCreate(['nama' => $nama]);
        }
    }
}
