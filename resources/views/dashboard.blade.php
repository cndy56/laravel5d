@extends('layouts.app')

@section('content_header')
    <h1>Dashboard Admin</h1>
@stop

@section('content')
    <div class="card omzet-card">
        <div class="card-body">
            <div class="text-muted">Total Omzet</div>
            <div class="omzet-value">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="row">
        @foreach ([
            ['Produk', $totalProduk, 'fa-box-open'],
            ['Kategori', $totalKategori, 'fa-tags'],
            ['Supplier', $totalSupplier, 'fa-truck'],
            ['Transaksi', $totalTransaksi, 'fa-receipt'],
        ] as [$judul, $nilai, $ikon])
            <div class="col-6 col-lg-3">
                <div class="info-box">
                    <span class="info-box-icon icon-pink"><i class="fas {{ $ikon }}"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ $judul }}</span>
                        <span class="info-box-number">{{ $nilai }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Penjualan 7 Hari Terakhir (Rp)</h3>
        </div>
        <div class="card-body">
            <div style="height: 280px">
                <canvas id="grafik-penjualan" role="img" aria-label="Grafik batang penjualan 7 hari terakhir"></canvas>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-exclamation-triangle mr-1"></i> Stok Menipis</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table mb-0">
                        <thead>
                            <tr><th>Produk</th><th class="text-right">Stok</th><th class="text-right">Minimum</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($stokMenipis as $produk)
                                <tr>
                                    <td>{{ $produk->name }}</td>
                                    <td class="text-right"><span class="badge badge-warning">{{ $produk->stock }}</span></td>
                                    <td class="text-right">{{ $produk->minimum_stock }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-muted">Semua stok masih aman.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-calendar-times mr-1"></i> Mendekati Expired</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table mb-0">
                        <thead>
                            <tr><th>Produk</th><th>Tanggal</th><th class="text-right">Sisa</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($hampirExpired as $produk)
                                @php $sisa = (int) today()->diffInDays($produk->expired_at); @endphp
                                <tr>
                                    <td>{{ $produk->name }}</td>
                                    <td>{{ $produk->expired_at->format('d/m/Y') }}</td>
                                    <td class="text-right">
                                        @if ($sisa < 0)
                                            <span class="badge badge-danger">Sudah expired</span>
                                        @else
                                            <span class="badge badge-warning">{{ $sisa }} hari</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-muted">Tidak ada produk yang mendekati expired.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
    <script>
        const rupiah = (nilai) => 'Rp ' + nilai.toLocaleString('id-ID');

        new Chart(document.getElementById('grafik-penjualan'), {
            type: 'bar',
            data: {
                labels: @json($grafik['label']),
                datasets: [{
                    data: @json($grafik['total']),
                    backgroundColor: '#b76e79',
                    borderRadius: 4,
                    maxBarThickness: 40,
                }],
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: (item) => rupiah(item.raw) } },
                },
                scales: {
                    x: { grid: { display: false } },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f3e6ea' },
                        ticks: { maxTicksLimit: 6, callback: (nilai) => nilai.toLocaleString('id-ID') },
                    },
                },
            },
        });
    </script>
@stop
