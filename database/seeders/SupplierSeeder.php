<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        // Semua data di bawah hanya contoh
        $suppliers = [
            ['name' => 'CV Cantik Sejahtera', 'phone' => '0800000001', 'address' => 'Banjarbaru', 'email' => 'cantik@supplier.test'],
            ['name' => 'PT Glow Distribusi', 'phone' => '0800000002', 'address' => 'Banjarmasin', 'email' => 'glow@supplier.test'],
            ['name' => 'Toko Grosir Ayu', 'phone' => '0800000003', 'address' => 'Martapura', 'email' => 'ayu@supplier.test'],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::firstOrCreate(['name' => $supplier['name']], $supplier);
        }
    }
}
