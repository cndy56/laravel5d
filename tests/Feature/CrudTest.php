<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\BeautyStockSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(BeautyStockSeeder::class);
        $this->sebagai('admin');
    }

    private function sebagai(string $role)
    {
        return $this->actingAs(User::where('role', $role)->first());
    }

    private function dataProduk(array $ubah = []): array
    {
        return array_merge([
            'code' => 'PRD-9999',
            'name' => 'Body Lotion',
            'brand' => 'Rosella',
            'category_id' => Category::first()->id,
            'supplier_id' => Supplier::first()->id,
            'purchase_price' => 20000,
            'selling_price' => 30000,
            'stock' => 12,
            'minimum_stock' => 5,
            'expired_at' => '2028-01-01',
        ], $ubah);
    }

    public function test_semua_halaman_admin_tampil(): void
    {
        $product = Product::first();

        foreach ([
            '/kategori', '/kategori/create', '/kategori/'.Category::first()->id.'/edit',
            '/supplier', '/supplier/create', '/supplier/'.Supplier::first()->id.'/edit',
            '/produk', '/produk/create', "/produk/$product->id", "/produk/$product->id/edit",
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_crud_kategori(): void
    {
        $this->post('/kategori', ['name' => 'Parfum'])->assertRedirect('/kategori');
        $category = Category::where('name', 'Parfum')->firstOrFail();

        $this->put("/kategori/$category->id", ['name' => 'Fragrance'])->assertRedirect('/kategori');
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Fragrance']);

        $this->delete("/kategori/$category->id")->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_validasi_kategori(): void
    {
        $this->post('/kategori', ['name' => ''])->assertSessionHasErrors(['name' => 'Nama wajib diisi.']);
        $this->post('/kategori', ['name' => 'Serum'])->assertSessionHasErrors(['name' => 'Nama sudah dipakai.']);
    }

    public function test_kategori_dan_supplier_yang_dipakai_tidak_terhapus(): void
    {
        $product = Product::first();

        $this->delete("/kategori/$product->category_id")->assertSessionHas('error');
        $this->delete("/supplier/$product->supplier_id")->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $product->category_id]);
        $this->assertDatabaseHas('suppliers', ['id' => $product->supplier_id]);
    }

    public function test_crud_supplier(): void
    {
        $this->post('/supplier', ['name' => 'CV Baru', 'phone' => '0812-0000'])->assertRedirect('/supplier');
        $supplier = Supplier::where('name', 'CV Baru')->firstOrFail();

        $this->put("/supplier/$supplier->id", ['name' => 'CV Lama', 'phone' => '0813'])->assertRedirect('/supplier');
        $this->assertDatabaseHas('suppliers', ['id' => $supplier->id, 'name' => 'CV Lama']);

        $this->delete("/supplier/$supplier->id")->assertSessionHas('success');
        $this->assertDatabaseMissing('suppliers', ['id' => $supplier->id]);
    }

    public function test_tambah_produk_mencatat_stok_awal_dan_foto(): void
    {
        Storage::fake('public');
        $foto = UploadedFile::fake()->create('lotion.jpg', 100, 'image/jpeg');

        $this->post('/produk', $this->dataProduk(['photo' => $foto]))->assertRedirect('/produk');

        $product = Product::where('code', 'PRD-9999')->firstOrFail();
        Storage::disk('public')->assertExists($product->photo);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id, 'type' => 'masuk', 'quantity' => 12, 'stock_after' => 12,
        ]);
    }

    public function test_edit_produk_mengganti_foto_tanpa_mengubah_stok(): void
    {
        Storage::fake('public');
        $product = Product::first();
        $stok = $product->stock;

        $this->put("/produk/$product->id", $this->dataProduk([
            'stock' => 999,
            'photo' => UploadedFile::fake()->create('a.jpg', 100, 'image/jpeg'),
        ]))->assertRedirect('/produk');
        $fotoLama = $product->fresh()->photo;

        $this->put("/produk/$product->id", $this->dataProduk([
            'photo' => UploadedFile::fake()->create('b.png', 100, 'image/png'),
        ]))->assertRedirect('/produk');

        Storage::disk('public')->assertMissing($fotoLama);
        Storage::disk('public')->assertExists($product->fresh()->photo);
        $this->assertSame($stok, $product->fresh()->stock);
        $this->assertSame('Body Lotion', $product->fresh()->name);
    }

    public function test_validasi_produk(): void
    {
        $this->post('/produk', $this->dataProduk([
            'code' => 'PRD-0001',
            'selling_price' => -1,
            'photo' => UploadedFile::fake()->create('virus.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors(['code', 'selling_price', 'photo']);
    }

    public function test_hapus_produk(): void
    {
        $product = Product::first();

        $this->delete("/produk/$product->id")->assertRedirect('/produk');
        $this->assertSoftDeleted($product);
    }

    public function test_pencarian_filter_dan_pagination(): void
    {
        $serum = Category::where('name', 'Serum')->first();

        $this->get('/produk?cari=lip')->assertSee('Lip Tint Cherry')->assertDontSee('Clay Mask 50g');
        $this->get("/produk?kategori=$serum->id")->assertSee('Vitamin C Serum')->assertDontSee('Lip Tint Cherry');
        $this->get('/produk')->assertViewHas('products', fn ($p) => $p->count() === 8 && $p->total() === 10);
    }

    public function test_kasir_hanya_bisa_melihat_produk(): void
    {
        $this->sebagai('kasir');
        $product = Product::first();

        $this->get('/produk')->assertOk()->assertDontSee('Tambah Produk');
        $this->get("/produk/$product->id")->assertOk()->assertDontSee('Harga beli');
        $this->get('/produk/create')->assertForbidden();
        $this->delete("/produk/$product->id")->assertForbidden();
        $this->get('/kategori')->assertForbidden();
        $this->get('/supplier')->assertForbidden();
    }
}
