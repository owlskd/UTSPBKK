<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangMasukSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('barang_masuks')->insert([
            [
                'barang_id' => 1,
                'supplier_id' => 1,
                'jumlah' => 10,
                'tanggal_masuk' => now(),
            ],
        ]);
    }
}
