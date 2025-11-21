<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('suppliers')->insert([
            [
                'nama' => 'PT Maju Jaya',
                'alamat' => 'Jakarta',
                'telepon' => '08123456789'
            ],
            [
                'nama' => 'CV Sumber Rejeki',
                'alamat' => 'Bandung',
                'telepon' => '08987654321'
            ],
        ]);
    }
}
