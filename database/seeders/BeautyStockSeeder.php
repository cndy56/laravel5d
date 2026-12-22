<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BeautyStockSeeder extends Seeder
{
    public function run(): void
    {
        // Urutannya penting: produk butuh kategori, supplier, dan user
        $this->call([
            UserRoleSeeder::class,
            CategorySeeder::class,
            SupplierSeeder::class,
            ProductSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}
