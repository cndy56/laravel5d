<?php

namespace App\Console\Commands;

use App\Services\LaporanService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SimpanLaporanHarian extends Command
{
    protected $signature = 'laporan:simpan-harian';

    protected $description = 'Menyimpan laporan penjualan hari ini sebagai PDF';

    public function handle(LaporanService $service): int
    {
        $path = 'laporan/penjualan-'.today()->toDateString().'.pdf';

        // Tersimpan di storage/app/private, jadi tidak bisa dibuka orang luar
        Storage::disk('local')->put($path, $service->pdf($service->buat('harian', today(), today())));

        $this->info("Laporan disimpan di storage/app/private/$path");

        return self::SUCCESS;
    }
}
