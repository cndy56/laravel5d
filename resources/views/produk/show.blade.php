@extends('layouts.app')

@section('content_header')
    <h1>Detail Produk</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center mb-3">
                @if ($product->photo)
                    <img src="{{ asset('storage/'.$product->photo) }}" alt="Foto {{ $product->name }}" class="foto-produk">
                @else
                    <span class="foto-produk foto-kosong"><i class="fas fa-image"></i></span>
                @endif
                <div class="ml-3">
                    <h4 class="mb-0">{{ $product->name }}</h4>
                    <span class="text-muted">{{ $product->code }} &middot; {{ $product->brand }}</span>
                </div>
            </div>

            <dl class="row mb-0">
                <dt class="col-sm-3">Kategori</dt>
                <dd class="col-sm-9">{{ $product->category->name }}</dd>
                <dt class="col-sm-3">Harga jual</dt>
                <dd class="col-sm-9">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</dd>
                <dt class="col-sm-3">Stok</dt>
                <dd class="col-sm-9">{{ $product->stock }} (minimum {{ $product->minimum_stock }})</dd>
                <dt class="col-sm-3">Tanggal expired</dt>
                <dd class="col-sm-9">{{ $product->expired_at?->format('d/m/Y') ?? '-' }}</dd>
                @can('admin')
                    <dt class="col-sm-3">Harga beli</dt>
                    <dd class="col-sm-9">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</dd>
                    <dt class="col-sm-3">Supplier</dt>
                    <dd class="col-sm-9">{{ $product->supplier->name }}</dd>
                @endcan
            </dl>
        </div>
        <div class="card-footer bg-white">
            @can('admin')
                <a href="{{ route('produk.edit', $product) }}" class="btn btn-primary"><i class="fas fa-edit mr-1"></i> Edit</a>
                <a href="{{ route('stok.create', ['produk' => $product->id]) }}" class="btn btn-default"><i class="fas fa-boxes mr-1"></i> Ubah Stok</a>
            @endcan
            <a href="{{ route('produk.index') }}" class="btn btn-default">Kembali</a>
        </div>
    </div>

    @can('admin')
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">5 Riwayat Stok Terakhir</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table mb-0">
                    <thead>
                        <tr><th>Tanggal</th><th>Jenis</th><th class="text-right">Jumlah</th><th class="text-right">Stok Akhir</th><th>Oleh</th><th>Catatan</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayat as $item)
                            <tr>
                                <td>{{ $item->created_at->format('d/m/Y') }}</td>
                                <td>{{ ucfirst($item->type) }}</td>
                                <td class="text-right">{{ $item->quantity }}</td>
                                <td class="text-right">{{ $item->stock_after }}</td>
                                <td>{{ $item->user->name }}</td>
                                <td>{{ $item->note ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-muted">Belum ada riwayat stok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endcan
@stop
