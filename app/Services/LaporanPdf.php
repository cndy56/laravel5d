<?php

namespace App\Services;

use FPDF;

// Tampilan PDF laporan: judul, tabel, dan nomor halaman
class LaporanPdf extends FPDF
{
    private const LEBAR_TABEL = 180; // A4 = 210 mm, dikurangi margin kiri dan kanan 15 mm

    private const TINGGI_BARIS = 8;

    public function __construct(private array $laporan)
    {
        parent::__construct('P', 'mm', 'A4');

        $this->SetTitle($laporan['judul']);
        $this->SetMargins(15, 15);
        $this->SetAutoPageBreak(true, 20);
        $this->SetDrawColor(217, 165, 176);
        $this->AliasNbPages(); // {nb} diganti jumlah halaman
    }

    // Mengembalikan isi file PDF
    public function buat(): string
    {
        $this->AddPage();

        $this->SetFont('Helvetica', 'B', 18);
        $this->SetTextColor(163, 82, 95);
        $this->Cell(0, 9, 'BeautyStock', 0, 1);

        $this->SetTextColor(0);
        $this->SetFont('Helvetica', 'B', 13);
        $this->Cell(0, 7, $this->teks($this->laporan['judul']), 0, 1);

        $this->SetFont('Helvetica', '', 10);
        $this->Cell(0, 5, $this->teks($this->laporan['keterangan']), 0, 1);
        $this->Cell(0, 5, 'Dicetak '.now()->format('d/m/Y H:i').' WITA', 0, 1);
        $this->Ln(5);

        $this->kepalaTabel();

        foreach ($this->laporan['baris'] as $baris) {
            // Pindah halaman kalau baris tidak muat, lalu ulangi kepala tabel
            if ($this->GetY() + self::TINGGI_BARIS > $this->PageBreakTrigger) {
                $this->AddPage();
                $this->kepalaTabel();
            }

            $this->baris($baris);
        }

        if (! $this->laporan['baris']) {
            $this->Cell(self::LEBAR_TABEL, self::TINGGI_BARIS, 'Tidak ada data.', 1, 1);
        }

        $this->Ln(4);
        $this->SetFont('Helvetica', 'B', 11);
        $this->MultiCell(0, 6, $this->teks($this->laporan['total']));

        return $this->Output('S'); // S = dikembalikan sebagai teks
    }

    // Dipanggil otomatis oleh FPDF di setiap halaman
    public function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Helvetica', '', 8);
        $this->SetTextColor(100);
        $this->Cell(0, 5, "Halaman {$this->PageNo()} dari {nb}", 0, 0, 'R');
        $this->SetTextColor(0);
    }

    private function kepalaTabel(): void
    {
        $this->SetFont('Helvetica', 'B', 10);
        $this->SetFillColor(253, 228, 236);
        $this->baris(array_column($this->laporan['kolom'], 0), true);
        $this->SetFont('Helvetica', '', 10);
    }

    private function baris(array $nilai, bool $warnai = false): void
    {
        foreach ($this->laporan['kolom'] as $i => [$nama, $persen, $rata]) {
            $lebar = self::LEBAR_TABEL * $persen / 100;
            $teks = $this->potong($this->teks((string) $nilai[$i]), $lebar - 3);

            $this->Cell($lebar, self::TINGGI_BARIS, $teks, 1, 0, $rata === 'right' ? 'R' : 'L', $warnai);
        }

        $this->Ln();
    }

    // Teks yang terlalu panjang dipotong supaya tidak menabrak kolom sebelah
    private function potong(string $teks, float $lebar): string
    {
        if ($this->GetStringWidth($teks) <= $lebar) {
            return $teks;
        }

        while ($teks !== '' && $this->GetStringWidth($teks.'...') > $lebar) {
            $teks = substr($teks, 0, -1);
        }

        return $teks.'...';
    }

    // Font bawaan FPDF memakai encoding windows-1252, bukan UTF-8
    private function teks(string $teks): string
    {
        return mb_convert_encoding($teks, 'Windows-1252', 'UTF-8');
    }
}
