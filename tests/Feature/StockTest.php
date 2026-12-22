<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\BeautyStockSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(BeautyStockSeeder::class);
        $this->actingAs(User::where('role', 'admin')->first());
        $this->product = Product::where('code', 'PRD-0010')->first(); // stok awal 3
    }

    private function ubah(string $type, int $quantity, ?string $note = null)
    {
        return $this->post('/stok', [
            'product_id' => $this->product->id,
            'type' => $type,
            'quantity' => $quantity,
            'note' => $note,
        ]);
    }

    public function test_halaman_stok_tampil(): void
    {
        $this->get('/stok')->assertOk()->assertSee('Stok awal');
        $this->get('/stok?jenis=masuk')->assertOk()->assertDontSee('Penjualan TRX');
        $this->get('/stok/create')->assertOk();
        $this->get('/stok/peringatan')->assertOk()->assertSee('Lip Tint Cherry')->assertSee('Clay Mask 50g');
    }

    public function test_stok_masuk_dan_keluar_tercatat(): void
    {
        $this->ubah('masuk', 10)->assertRedirect('/stok');
        $this->assertSame(13, $this->product->fresh()->stock);

        $this->ubah('keluar', 4)->assertRedirect('/stok');
        $this->assertSame(9, $this->product->fresh()->stock);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $this->product->id, 'type' => 'keluar',
            'quantity' => 4, 'stock_before' => 13, 'stock_after' => 9,
        ]);
    }

    public function test_stok_tidak_bisa_negatif(): void
    {
        $this->ubah('keluar', 4)->assertSessionHasErrors('quantity');

        $this->assertSame(3, $this->product->fresh()->stock);
        $this->assertSame(1, $this->product->stockMovements()->count());
    }

    public function test_penyesuaian_wajib_pakai_alasan(): void
    {
        $this->ubah('penyesuaian', 1)->assertSessionHasErrors('note');
        $this->ubah('penyesuaian', 0, 'Barang rusak')->assertRedirect('/stok');

        $this->assertSame(0, $this->product->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $this->product->id, 'type' => 'penyesuaian', 'quantity' => 3, 'stock_after' => 0,
        ]);
    }

    public function test_kasir_tidak_bisa_mengubah_stok(): void
    {
        $this->actingAs(User::where('role', 'kasir')->first());

        $this->get('/stok')->assertForbidden();
        $this->ubah('masuk', 10)->assertForbidden();
        $this->assertSame(3, $this->product->fresh()->stock);
    }
}
