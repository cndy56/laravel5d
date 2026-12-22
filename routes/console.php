<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Laporan penjualan disimpan otomatis setiap malam setelah toko tutup
Schedule::command('laporan:simpan-harian')->dailyAt('21:00');
