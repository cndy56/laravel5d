<?php

namespace App\Http\Controllers;

use App\Services\LaporanService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    public function __construct(private LaporanService $service) {}

    public function index(Request $request)
    {
        [$jenis, $dari, $sampai] = $this->filter($request);

        return view('laporan.index', [
            'laporan' => $this->service->buat($jenis, $dari, $sampai),
            'jenis' => $jenis,
            'dari' => $dari->toDateString(),
            'sampai' => $sampai->toDateString(),
        ]);
    }

    public function pdf(Request $request)
    {
        [$jenis, $dari, $sampai] = $this->filter($request);
        $isi = $this->service->pdf($this->service->buat($jenis, $dari, $sampai));

        return response($isi)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="laporan-'.$jenis.'.pdf"');
    }

    private function filter(Request $request): array
    {
        $data = $request->validate([
            'jenis' => ['nullable', Rule::in(array_keys(LaporanService::JENIS))],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $jenis = $data['jenis'] ?? 'harian';

        // Tanpa filter: laporan bulanan dari awal tahun, lainnya 30 hari terakhir
        $awal = $jenis === 'bulanan' ? today()->startOfYear() : today()->subDays(29);
        $sampai = isset($data['sampai']) ? Carbon::parse($data['sampai']) : today();
        $dari = isset($data['dari']) ? Carbon::parse($data['dari']) : $awal->min($sampai);

        return [$jenis, $dari, $sampai];
    }
}
