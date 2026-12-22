@extends('layouts.app')

@section('content_header')
    <h1>Dashboard Kasir</h1>
@stop

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span>Halo, {{ auth()->user()->name }}! Ini ringkasan penjualanmu.</span>
        <a href="{{ route('kasir.index') }}" class="btn btn-primary"><i class="fas fa-cash-register mr-1"></i> Transaksi Baru</a>
    </div>

    <div class="row">
        @foreach ([
            ['Transaksi Hari Ini', $transaksiHariIni, 'fa-receipt'],
            ['Penjualan Hari Ini', 'Rp '.number_format($penjualanHariIni, 0, ',', '.'), 'fa-wallet'],
            ['Produk Tersedia', $produkTersedia, 'fa-box-open'],
        ] as [$judul, $nilai, $ikon])
            <div class="col-md-4">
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
            <h3 class="card-title">5 Transaksi Terakhirmu</h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table mb-0">
                <thead>
                    <tr><th>Kode</th><th>Tanggal</th><th class="text-right">Item</th><th class="text-right">Total</th></tr>
                </thead>
                <tbody>
                    @forelse ($transaksiTerbaru as $transaksi)
                        <tr>
                            <td><a href="{{ route('transaksi.show', $transaksi) }}" class="link-produk">{{ $transaksi->code }}</a></td>
                            <td>{{ $transaksi->created_at->format('d/m/Y') }}</td>
                            <td class="text-right">{{ $transaksi->details_sum_quantity }}</td>
                            <td class="text-right">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
