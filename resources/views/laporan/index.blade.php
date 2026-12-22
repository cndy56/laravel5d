@extends('layouts.app')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Laporan</h1>
        <a href="{{ route('laporan.pdf', ['jenis' => $jenis, 'dari' => $dari, 'sampai' => $sampai]) }}" target="_blank" class="btn btn-primary"><i class="fas fa-file-pdf mr-1"></i> Export PDF</a>
    </div>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.index') }}" class="form-row align-items-end">
                <div class="col-md-4 mb-2">
                    <label for="jenis">Jenis laporan</label>
                    <select name="jenis" id="jenis" class="form-control">
                        @foreach (\App\Services\LaporanService::JENIS as $kode => $nama)
                            <option value="{{ $kode }}" @selected($jenis === $kode)>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2 filter-tanggal">
                    <label for="dari">Dari</label>
                    <input type="date" name="dari" id="dari" value="{{ $dari }}" class="form-control">
                </div>
                <div class="col-md-3 mb-2 filter-tanggal">
                    <label for="sampai">Sampai</label>
                    <input type="date" name="sampai" id="sampai" value="{{ $sampai }}" class="form-control">
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-primary btn-block">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ $laporan['judul'] }}</h3>
            <div class="card-tools text-muted">{{ $laporan['keterangan'] }}</div>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table mb-0">
                <thead>
                    <tr>
                        @foreach ($laporan['kolom'] as [$nama, $lebar, $rata])
                            <th class="text-{{ $rata }}">{{ $nama }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporan['baris'] as $baris)
                        <tr>
                            @foreach ($baris as $i => $nilai)
                                <td class="text-{{ $laporan['kolom'][$i][2] }}">{{ $nilai }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($laporan['kolom']) }}" class="text-muted">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white"><strong>{{ $laporan['total'] }}</strong></div>
    </div>
@stop

@section('js')
    <script>
        // Laporan stok dan expired tidak memakai filter tanggal
        const pakaiTanggal = @json(\App\Services\LaporanService::PAKAI_TANGGAL);

        function aturFilter() {
            $('.filter-tanggal').toggle(pakaiTanggal.includes($('#jenis').val()));
        }

        // Tanggal dikosongkan saat jenis diganti supaya memakai periode bawaan laporan itu
        $('#jenis').on('change', function () {
            $('#dari, #sampai').val('');
            aturFilter();
        });
        aturFilter();
    </script>
@stop
