<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        return Auth::user()->role === 'admin' ? $this->admin() : $this->kasir();
    }

    private function admin()
    {
        return view('dashboard', [
            'totalProduk' => Product::count(),
            'totalKategori' => Category::count(),
            'totalSupplier' => Supplier::count(),
            'totalTransaksi' => Transaction::count(),
            'totalOmzet' => Transaction::sum('total'),
            'stokMenipis' => Product::stokMenipis()->get(),
            'hampirExpired' => Product::hampirExpired()->get(),
            'grafik' => $this->penjualanTujuhHari(),
        ]);
    }

    private function kasir()
    {
        $transaksiSaya = Transaction::where('user_id', Auth::id());

        return view('dashboard_kasir', [
            'transaksiHariIni' => (clone $transaksiSaya)->whereDate('created_at', today())->count(),
            'penjualanHariIni' => (clone $transaksiSaya)->whereDate('created_at', today())->sum('total'),
            'produkTersedia' => Product::where('stock', '>', 0)->count(),
            'transaksiTerbaru' => (clone $transaksiSaya)->withSum('details', 'quantity')
                ->latest('id')
                ->take(5)
                ->get(),
        ]);
    }

    // Total penjualan per hari. Hari tanpa transaksi tetap muncul dengan nilai 0.
    private function penjualanTujuhHari(): array
    {
        $penjualan = Transaction::where('created_at', '>=', today()->subDays(6))
            ->get()
            ->groupBy(fn ($transaksi) => $transaksi->created_at->toDateString());

        $label = [];
        $total = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = today()->subDays($i);
            $label[] = $tanggal->format('d/m');
            $total[] = (int) $penjualan->get($tanggal->toDateString(), collect())->sum('total');
        }

        return ['label' => $label, 'total' => $total];
    }
}
