<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\BeautyStockSeeder;
use Database\Seeders\UserRoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function sebagai(string $role)
    {
        return $this->actingAs(User::where('role', $role)->first());
    }

    public function test_dashboard_admin_menampilkan_statistik(): void
    {
        $this->seed(BeautyStockSeeder::class);

        $this->sebagai('admin')->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Rp 1.105.000')
            ->assertSee('Lip Tint Cherry')
            ->assertSee('Clay Mask 50g')
            ->assertViewHas('totalProduk', 10)
            ->assertViewHas('totalTransaksi', 7)
            ->assertViewHas('grafik', fn ($grafik) => count($grafik['label']) === 7
                && array_sum($grafik['total']) === 1105000);
    }

    public function test_dashboard_kasir_tidak_menampilkan_omzet_toko(): void
    {
        $this->seed(BeautyStockSeeder::class);

        $this->sebagai('kasir')->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Kasir')
            ->assertDontSee('Total Omzet')
            ->assertViewHas('transaksiHariIni', 1)
            ->assertViewHas('penjualanHariIni', 219000);
    }

    public function test_dashboard_tetap_tampil_saat_data_kosong(): void
    {
        $this->seed(UserRoleSeeder::class);

        $this->sebagai('admin')->get('/dashboard')->assertOk()->assertSee('Semua stok masih aman.');
        $this->sebagai('kasir')->get('/dashboard')->assertOk()->assertSee('Belum ada transaksi.');
    }
}
