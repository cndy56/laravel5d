@extends('layouts.app')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Riwayat Stok</h1>
        <a href="{{ route('stok.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Ubah Stok</a>
    </div>
@stop

@section('content')
    @include('partials.alert')

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('stok.index') }}" class="form-row">
                <div class="col-md-5 mb-2">
                    <select name="produk" class="form-control" aria-label="Filter produk">
                        <option value="">Semua produk</option>
                        @foreach ($products as $item)
                            <option value="{{ $item->id }}" @selected($produk == $item->id)>{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-2">
                    <select name="jenis" class="form-control" aria-label="Filter jenis">
                        <option value="">Semua jenis</option>
                        @foreach (\App\Models\StockMovement::TYPES as $type)
                            <option value="{{ $type }}" @selected($jenis === $type)>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('stok.index') }}" class="btn btn-default">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th><th>Produk</th><th>Jenis</th><th class="text-right">Jumlah</th>
                        <th class="text-right">Stok</th><th>Oleh</th><th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movements as $item)
                        <tr>
                            <td class="text-nowrap">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $item->product->name }}</td>
                            <td><span class="badge badge-{{ ['masuk' => 'success', 'keluar' => 'secondary', 'penyesuaian' => 'info'][$item->type] }}">{{ ucfirst($item->type) }}</span></td>
                            <td class="text-right">{{ $item->stock_after >= $item->stock_before ? '+' : '-' }}{{ $item->quantity }}</td>
                            <td class="text-right text-nowrap">{{ $item->stock_before }} &rarr; {{ $item->stock_after }}</td>
                            <td>{{ $item->user->name }}</td>
                            <td>{{ $item->note ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-muted">Belum ada riwayat stok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $movements->links() }}
@stop
