<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use Database\Seeders\BeautyStockSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(BeautyStockSeeder::class);
    }

    public function test_seeder_tidak_membuat_data_dobel(): void
    {
        $this->seed(BeautyStockSeeder::class);

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('categories', 7);
        $this->assertDatabaseCount('suppliers', 3);
        $this->assertDatabaseCount('products', 10);
        $this->assertDatabaseCount('transactions', 7);
        $this->assertDatabaseCount('transaction_details', 13);
    }

    public function test_relasi_antar_tabel(): void
    {
        $product = Product::where('code', 'PRD-0005')->first();

        $this->assertSame('Sunscreen', $product->category->name);
        $this->assertNotNull($product->supplier);
        $this->assertTrue($product->category->products->contains($product));
        $this->assertCount(3, $product->transactionDetails);

        $transaction = Transaction::first();
        $this->assertSame('kasir', $transaction->user->role);
        $this->assertCount(2, $transaction->details);
        $this->assertCount(7, $transaction->user->transactions);
    }

    public function test_stok_sama_dengan_riwayat_stok(): void
    {
        foreach (Product::all() as $product) {
            $masuk = $product->stockMovements()->where('type', 'masuk')->sum('quantity');
            $keluar = $product->stockMovements()->where('type', 'keluar')->sum('quantity');

            $this->assertEquals($masuk - $keluar, $product->stock);
        }
    }

    public function test_total_transaksi_sesuai_detail(): void
    {
        foreach (Transaction::with('details')->get() as $transaction) {
            $this->assertEquals($transaction->details->sum('subtotal'), $transaction->subtotal);
            $this->assertEquals($transaction->paid - $transaction->total, $transaction->change);
        }
    }

    public function test_kategori_yang_punya_produk_tidak_bisa_dihapus(): void
    {
        $this->expectException(QueryException::class);
        Category::where('name', 'Serum')->first()->delete();
    }

    public function test_produk_terhapus_tetap_ada_di_riwayat(): void
    {
        $product = Product::where('code', 'PRD-0005')->first();
        $product->delete();

        $this->assertSoftDeleted($product);
        $movement = StockMovement::where('product_id', $product->id)->first();
        $this->assertSame('PRD-0005', $movement->product->code);
    }
}
