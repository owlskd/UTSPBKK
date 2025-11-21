<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            KategoriBarangSeeder::class,
            BarangSeeder::class,
            SupplierSeeder::class,
            BarangMasukSeeder::class,
            TransaksiSeeder::class,
            TransaksiDetailSeeder::class,
        ]);
    }
}
