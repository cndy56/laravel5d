<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\LaporanService;
use Database\Seeders\BeautyStockSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(BeautyStockSeeder::class);
        $this->actingAs(User::where('role', 'admin')->first());
    }

    public function test_semua_laporan_tampil_dan_bisa_jadi_pdf(): void
    {
        foreach (array_keys(LaporanService::JENIS) as $jenis) {
            $this->get("/laporan?jenis=$jenis")->assertOk();

            $pdf = $this->get("/laporan/pdf?jenis=$jenis");
            $pdf->assertOk()->assertHeader('Content-Type', 'application/pdf');
            $this->assertStringStartsWith('%PDF', $pdf->getContent());
        }
    }

    public function test_laporan_harian_sesuai_transaksi(): void
    {
        $this->get('/laporan?jenis=harian')
            ->assertSee('Total omzet: Rp 1.105.000 dari 7 transaksi')
            ->assertViewHas('laporan', fn ($laporan) => count($laporan['baris']) === 7);
    }

    public function test_filter_tanggal(): void
    {
        $hariIni = today()->toDateString();

        $this->get("/laporan?jenis=harian&dari=$hariIni&sampai=$hariIni")
            ->assertSee('Total omzet: Rp 219.000 dari 1 transaksi');

        $this->get('/laporan?dari=2026-02-01&sampai=2026-01-01')->assertSessionHasErrors('sampai');
    }

    public function test_produk_terlaris_diurutkan(): void
    {
        // Sunscreen terjual 1 + 3 + 2 = 6
        $this->get('/laporan?jenis=terlaris')->assertViewHas('laporan', fn ($laporan) => $laporan['baris'][0][1] === 'Sunscreen Gel SPF 50'
            && (int) $laporan['baris'][0][2] === 6);
    }

    public function test_laporan_harian_tersimpan_otomatis(): void
    {
        Storage::fake('local');

        $this->artisan('laporan:simpan-harian')->assertSuccessful();

        Storage::disk('local')->assertExists('laporan/penjualan-'.today()->toDateString().'.pdf');
    }

    public function test_kasir_tidak_bisa_membuka_laporan(): void
    {
        $this->actingAs(User::where('role', 'kasir')->first());

        $this->get('/laporan')->assertForbidden();
        $this->get('/laporan/pdf')->assertForbidden();
    }
}
