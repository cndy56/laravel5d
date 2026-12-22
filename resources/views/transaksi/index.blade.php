@extends('layouts.app')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Riwayat Transaksi</h1>
        <a href="{{ route('kasir.index') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Transaksi Baru</a>
    </div>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('transaksi.index') }}" class="form-row">
                <div class="col-md-4 mb-2">
                    <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control" aria-label="Filter tanggal">
                </div>
                <div class="col-md-4 mb-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-default">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr><th>Kode</th><th>Tanggal</th><th>Kasir</th><th class="text-right">Item</th><th class="text-right">Total</th><th class="text-right">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->code }}</td>
                            <td class="text-nowrap">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $transaction->user->name }}</td>
                            <td class="text-right">{{ $transaction->details_sum_quantity }}</td>
                            <td class="text-right text-nowrap">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                            <td class="text-right">
                                <a href="{{ route('transaksi.show', $transaction) }}" class="btn btn-sm btn-default"><i class="fas fa-receipt mr-1"></i> Struk</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $transactions->links() }}
@stop
