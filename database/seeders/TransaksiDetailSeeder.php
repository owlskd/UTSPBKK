<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransaksiDetailSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('transaksi_details')->insert([
            [
                'transaksi_id' => 1,
                'barang_id' => 1,
                'jumlah' => 2,
                'subtotal' => 7000,
            ],
        ]);
    }
}
