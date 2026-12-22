<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        if (Transaction::exists()) {
            return; // data contoh hanya dibuat sekali
        }

        $kasir = User::where('email', 'kasir@beautystock.test')->firstOrFail();

        // Satu transaksi per hari selama 7 hari terakhir: [kode produk => jumlah]
        $carts = [
            ['PRD-0001' => 2, 'PRD-0005' => 1],
            ['PRD-0006' => 1],
            ['PRD-0003' => 1, 'PRD-0004' => 2],
            ['PRD-0005' => 3, 'PRD-0008' => 1],
            ['PRD-0009' => 2],
            ['PRD-0002' => 1, 'PRD-0006' => 2],
            ['PRD-0005' => 2, 'PRD-0001' => 1, 'PRD-0008' => 2],
        ];

        DB::transaction(function () use ($carts, $kasir) {
            foreach ($carts as $i => $cart) {
                $date = today()->subDays(6 - $i);
                $products = Product::whereIn('code', array_keys($cart))->get()->keyBy('code');

                $total = 0;
                foreach ($cart as $code => $quantity) {
                    $total += $products[$code]->selling_price * $quantity;
                }
                $paid = (int) ceil($total / 50000) * 50000;

                $transaction = new Transaction([
                    'code' => 'TRX-'.$date->format('Ymd').'-0001',
                    'user_id' => $kasir->id,
                    'subtotal' => $total,
                    'discount' => 0,
                    'total' => $total,
                    'paid' => $paid,
                    'change' => $paid - $total,
                ]);
                $transaction->created_at = $date;
                $transaction->save();

                foreach ($cart as $code => $quantity) {
                    $product = $products[$code];

                    $transaction->details()->create([
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'price' => $product->selling_price,
                        'subtotal' => $product->selling_price * $quantity,
                    ]);

                    $before = $product->stock;
                    $product->update(['stock' => $before - $quantity]);

                    $movement = new StockMovement([
                        'product_id' => $product->id,
                        'user_id' => $kasir->id,
                        'type' => 'keluar',
                        'quantity' => $quantity,
                        'stock_before' => $before,
                        'stock_after' => $product->stock,
                        'note' => 'Penjualan '.$transaction->code,
                    ]);
                    $movement->created_at = $date;
                    $movement->save();
                }
            }
        });
    }
}
