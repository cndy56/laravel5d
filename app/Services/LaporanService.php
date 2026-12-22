<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Menyiapkan data laporan. Hasilnya dipakai bersama oleh halaman web, PDF, dan scheduler.
 *
 * Setiap laporan berisi:
 * - judul, keterangan
 * - kolom : daftar [nama kolom, lebar dalam persen, perataan]
 * - baris : isi tabel
 * - total : teks ringkasan di bawah tabel
 */
class LaporanService
{
    public const JENIS = [
        'harian' => 'Penjualan Harian',
        'bulanan' => 'Penjualan Bulanan',
        'terlaris' => 'Produk Terlaris',
        'stok' => 'Stok Produk',
        'expired' => 'Produk Mendekati Expired',
    ];

    // Laporan yang memakai filter tanggal
    public const PAKAI_TANGGAL = ['harian', 'bulanan', 'terlaris'];

    public function buat(string $jenis, CarbonInterface $dari, CarbonInterface $sampai): array
    {
        $isi = match ($jenis) {
            'harian' => $this->penjualan($dari, $sampai, 'Y-m-d', 'd/m/Y', 'Tanggal'),
            'bulanan' => $this->penjualan($dari, $sampai, 'Y-m', 'm/Y', 'Bulan'),
            'terlaris' => $this->terlaris($dari, $sampai),
            'stok' => $this->stok(),
            'expired' => $this->expired(),
        };

        $keterangan = in_array($jenis, self::PAKAI_TANGGAL)
            ? 'Periode '.$dari->format('d/m/Y').' - '.$sampai->format('d/m/Y')
            : 'Per tanggal '.today()->format('d/m/Y');

        return ['judul' => 'Laporan '.self::JENIS[$jenis], 'keterangan' => $keterangan] + $isi;
    }

    // Mengubah laporan menjadi isi file PDF
    public function pdf(array $laporan): string
    {
        return (new LaporanPdf($laporan))->buat();
    }

    private function penjualan(CarbonInterface $dari, CarbonInterface $sampai, string $kelompok, string $format, string $label): array
    {
        $transactions = Transaction::withSum('details', 'quantity')
            ->whereBetween('created_at', [$dari->copy()->startOfDay(), $sampai->copy()->endOfDay()])
            ->orderBy('created_at')
            ->get();

        return [
            'kolom' => [[$label, 25, 'left'], ['Transaksi', 20, 'right'], ['Item Terjual', 25, 'right'], ['Omzet', 30, 'right']],
            'baris' => $transactions
                ->groupBy(fn ($transaction) => $transaction->created_at->format($kelompok))
                ->map(fn (Collection $grup) => [
                    $grup->first()->created_at->format($format),
                    $grup->count(),
                    (int) $grup->sum('details_sum_quantity'),
                    $this->rupiah($grup->sum('total')),
                ])
                ->values()
                ->all(),
            'total' => 'Total omzet: '.$this->rupiah($transactions->sum('total')).' dari '.$transactions->count().' transaksi',
        ];
    }

    private function terlaris(CarbonInterface $dari, CarbonInterface $sampai): array
    {
        $produk = TransactionDetail::with('product')
            ->whereHas('transaction', fn ($query) => $query
                ->whereBetween('created_at', [$dari->copy()->startOfDay(), $sampai->copy()->endOfDay()]))
            ->get()
            ->groupBy('product_id')
            ->map(fn (Collection $grup) => [
                'produk' => $grup->first()->product,
                'jumlah' => $grup->sum('quantity'),
                'penjualan' => $grup->sum('subtotal'),
            ])
            ->sortByDesc('jumlah')
            ->values();

        return [
            'kolom' => [['No', 10, 'left'], ['Produk', 45, 'left'], ['Terjual', 15, 'right'], ['Penjualan', 30, 'right']],
            'baris' => $produk->map(fn ($item, $i) => [
                $i + 1,
                $item['produk']->name,
                $item['jumlah'],
                $this->rupiah($item['penjualan']),
            ])->all(),
            'total' => 'Total terjual: '.$produk->sum('jumlah').' item (penjualan belum dikurangi diskon)',
        ];
    }

    private function stok(): array
    {
        $products = Product::with('category')->orderBy('name')->get();

        return [
            'kolom' => [['Produk', 34, 'left'], ['Kategori', 18, 'left'], ['Stok', 10, 'right'], ['Status', 14, 'left'], ['Nilai Stok', 24, 'right']],
            'baris' => $products->map(fn ($product) => [
                $product->name,
                $product->category->name,
                $product->stock,
                $product->stock <= $product->minimum_stock ? 'Menipis' : 'Aman',
                $this->rupiah($product->stock * $product->purchase_price),
            ])->all(),
            'total' => 'Total nilai stok (harga beli): '
                .$this->rupiah($products->sum(fn ($product) => $product->stock * $product->purchase_price)),
        ];
    }

    private function expired(): array
    {
        $products = Product::hampirExpired()->get();

        return [
            'kolom' => [['Produk', 45, 'left'], ['Stok', 15, 'right'], ['Tanggal Expired', 22, 'left'], ['Sisa', 18, 'left']],
            'baris' => $products->map(function ($product) {
                $sisa = (int) today()->diffInDays($product->expired_at);

                return [
                    $product->name,
                    $product->stock,
                    $product->expired_at->format('d/m/Y'),
                    $sisa < 0 ? 'Sudah expired' : "$sisa hari",
                ];
            })->all(),
            'total' => 'Jumlah produk: '.$products->count(),
        ];
    }

    private function rupiah(int|float|string $nilai): string
    {
        return 'Rp '.number_format((float) $nilai, 0, ',', '.');
    }
}
