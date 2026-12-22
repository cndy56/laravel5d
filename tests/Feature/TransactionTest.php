<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\BeautyStockSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    private Product $toner;   // Rp 49.000, stok 37

    private Product $lipTint; // Rp 39.000, stok 3

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(BeautyStockSeeder::class);
        $this->actingAs(User::where('role', 'kasir')->first());
        $this->toner = Product::where('code', 'PRD-0001')->first();
        $this->lipTint = Product::where('code', 'PRD-0010')->first();
    }

    private function isiKeranjang(): void
    {
        $this->post("/kasir/keranjang/{$this->toner->id}");
        $this->post("/kasir/keranjang/{$this->toner->id}");
        $this->post("/kasir/keranjang/{$this->lipTint->id}");
    }

    public function test_checkout_berhasil(): void
    {
        $this->isiKeranjang();
        $this->get('/kasir')->assertOk()->assertSee('Rp 137.000');

        // 2 x 49.000 + 39.000 = 137.000, diskon 7.000
        $response = $this->post('/kasir/checkout', ['discount' => 7000, 'paid' => 150000]);

        $transaction = Transaction::latest('id')->first();
        $response->assertRedirect("/transaksi/$transaction->id")->assertSessionMissing('keranjang');

        $this->assertSame('TRX-'.today()->format('Ymd').'-0002', $transaction->code);
        $this->assertEquals(130000, $transaction->total);
        $this->assertEquals(20000, $transaction->change);
        $this->assertCount(2, $transaction->details);
        $this->assertSame(35, $this->toner->fresh()->stock);
        $this->assertSame(2, $this->lipTint->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $this->toner->id, 'quantity' => 2, 'note' => "Penjualan $transaction->code",
        ]);

        $this->get("/transaksi/$transaction->id")->assertOk()->assertSee('130.000')->assertSee('Lip Tint Cherry');
        $this->get('/transaksi')->assertOk()->assertSee($transaction->code);
    }

    public function test_uang_kurang_ditolak(): void
    {
        $this->isiKeranjang();
        $this->post('/kasir/checkout', ['paid' => 100000])->assertSessionHasErrors('paid');

        $this->assertDatabaseCount('transactions', 7);
        $this->assertSame(37, $this->toner->fresh()->stock);
    }

    public function test_diskon_tidak_boleh_melebihi_subtotal(): void
    {
        $this->isiKeranjang();
        $this->post('/kasir/checkout', ['discount' => 200000, 'paid' => 0])->assertSessionHasErrors('discount');
        $this->assertDatabaseCount('transactions', 7);
    }

    public function test_keranjang_tidak_boleh_melebihi_stok(): void
    {
        $this->isiKeranjang();
        $this->patch("/kasir/keranjang/{$this->lipTint->id}", ['quantity' => 4])->assertSessionHasErrors('keranjang');
        $this->patch("/kasir/keranjang/{$this->lipTint->id}", ['quantity' => 3])
            ->assertSessionHas('keranjang', fn ($keranjang) => $keranjang[$this->lipTint->id] === 3);
    }

    public function test_semua_batal_kalau_stok_habis_saat_checkout(): void
    {
        $this->isiKeranjang();
        $this->patch("/kasir/keranjang/{$this->lipTint->id}", ['quantity' => 3]);
        $this->lipTint->update(['stock' => 1]); // misalnya baru saja dibeli lewat kasir lain

        $this->post('/kasir/checkout', ['paid' => 500000])->assertSessionHasErrors('quantity');

        $this->assertDatabaseCount('transactions', 7);
        $this->assertSame(37, $this->toner->fresh()->stock);
        $this->assertSame(1, $this->lipTint->fresh()->stock);
    }

    public function test_keranjang_kosong_dan_produk_expired_ditolak(): void
    {
        $this->post('/kasir/checkout', ['paid' => 1000])->assertSessionHasErrors('keranjang');

        $this->toner->update(['expired_at' => today()->subDay()]);
        $this->post("/kasir/keranjang/{$this->toner->id}")->assertSessionHasErrors('keranjang');
    }

    public function test_hapus_isi_keranjang(): void
    {
        $this->isiKeranjang();
        $this->delete("/kasir/keranjang/{$this->lipTint->id}")
            ->assertSessionHas('keranjang', [$this->toner->id => 2]);
    }

    public function test_kasir_hanya_melihat_transaksinya_sendiri(): void
    {
        $transaction = Transaction::first();
        $kasirLain = User::factory()->create();
        $kasirLain->forceFill(['role' => 'kasir'])->save();

        $this->actingAs($kasirLain);
        $this->get("/transaksi/$transaction->id")->assertForbidden();
        $this->get('/transaksi')->assertOk()->assertDontSee($transaction->code);

        $this->actingAs(User::where('role', 'admin')->first());
        $this->get("/transaksi/$transaction->id")->assertOk();
        $this->get('/transaksi')->assertOk()->assertSee($transaction->code);
    }
}
