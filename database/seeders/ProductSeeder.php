<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@beautystock.test')->firstOrFail();
        $categories = Category::pluck('id', 'name');
        $suppliers = Supplier::orderBy('id')->pluck('id');

        // kode, nama, brand, kategori, harga beli, harga jual, stok awal, expired (hari dari sekarang)
        $products = [
            ['PRD-0001', 'Hydrating Toner 100ml', 'Rosella', 'Skincare', 35000, 49000, 40, 400],
            ['PRD-0002', 'Clay Mask 50g', 'Rosella', 'Skincare', 28000, 42000, 30, 20],
            ['PRD-0003', 'Cushion Natural Beige', 'Velura', 'Makeup', 75000, 110000, 25, 500],
            ['PRD-0004', 'Blush On Soft Peach', 'Velura', 'Makeup', 30000, 45000, 30, 600],
            ['PRD-0005', 'Sunscreen Gel SPF 50', 'Dewi Glow', 'Sunscreen', 32000, 50000, 50, 365],
            ['PRD-0006', 'Niacinamide Serum 20ml', 'Dewi Glow', 'Serum', 40000, 65000, 35, 300],
            ['PRD-0007', 'Vitamin C Serum 20ml', 'Rosella', 'Serum', 45000, 72000, 4, 25],
            ['PRD-0008', 'Gentle Facial Wash 100ml', 'Dewi Glow', 'Cleanser', 22000, 35000, 45, 450],
            ['PRD-0009', 'Ceramide Moisturizer 30g', 'Rosella', 'Moisturizer', 38000, 58000, 30, 350],
            ['PRD-0010', 'Lip Tint Cherry', 'Velura', 'Lip Product', 25000, 39000, 3, 550],
        ];

        foreach ($products as $i => [$code, $name, $brand, $category, $buy, $sell, $stock, $days]) {
            if (Product::withTrashed()->where('code', $code)->exists()) {
                continue; // sudah ada, jangan dibuat dua kali
            }

            DB::transaction(function () use ($admin, $categories, $suppliers, $i, $code, $name, $brand, $category, $buy, $sell, $stock, $days) {
                $product = Product::create([
                    'category_id' => $categories[$category],
                    'supplier_id' => $suppliers[$i % $suppliers->count()],
                    'code' => $code,
                    'name' => $name,
                    'brand' => $brand,
                    'purchase_price' => $buy,
                    'selling_price' => $sell,
                    'stock' => $stock,
                    'minimum_stock' => 5,
                    'expired_at' => today()->addDays($days),
                ]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $admin->id,
                    'type' => 'masuk',
                    'quantity' => $stock,
                    'stock_before' => 0,
                    'stock_after' => $stock,
                    'note' => 'Stok awal',
                ]);
            });
        }
    }
}
