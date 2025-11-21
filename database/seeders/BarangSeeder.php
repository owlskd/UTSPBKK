<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('barangs')->insert([
            [
                'kategori_id' => 1,
                'nama' => 'Indomie Goreng',
                'barcode' => '899100210212',
                'harga_jual' => 3500,
                'stok' => 20
            ],
            [
                'kategori_id' => 2,
                'nama' => 'Aqua Botol 600ml',
                'barcode' => '899710210111',
                'harga_jual' => 4000,
                'stok' => 30
            ],
        ]);
    }
}
