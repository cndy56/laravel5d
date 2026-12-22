@extends('layouts.app')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Produk</h1>
        @can('admin')
            <a href="{{ route('produk.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Tambah Produk</a>
        @endcan
    </div>
@stop

@section('content')
    @include('partials.alert')

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('produk.index') }}" class="form-row">
                <div class="col-md-5 mb-2">
                    <input type="search" name="cari" value="{{ $cari }}" class="form-control"
                        placeholder="Cari nama, kode, atau brand" aria-label="Cari produk">
                </div>
                <div class="col-md-4 mb-2">
                    <select name="kategori" class="form-control" aria-label="Filter kategori">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected($kategori == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <button type="submit" class="btn btn-primary">Cari</button>
                    <a href="{{ route('produk.index') }}" class="btn btn-default">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Foto</th><th>Produk</th><th>Kategori</th>
                        <th class="text-right">Harga Jual</th><th class="text-right">Stok</th><th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                @if ($product->photo)
                                    <img src="{{ asset('storage/'.$product->photo) }}" alt="Foto {{ $product->name }}" class="foto-produk">
                                @else
                                    <span class="foto-produk foto-kosong"><i class="fas fa-image"></i></span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                <div class="text-muted small">{{ $product->code }} &middot; {{ $product->brand }}</div>
                            </td>
                            <td>{{ $product->category->name }}</td>
                            <td class="text-right text-nowrap">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                            <td class="text-right">
                                @if ($product->stock <= $product->minimum_stock)
                                    <span class="badge badge-warning" title="Stok menipis">{{ $product->stock }}</span>
                                @else
                                    {{ $product->stock }}
                                @endif
                            </td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('produk.show', $product) }}" class="btn btn-sm btn-default" title="Detail"><i class="fas fa-eye"></i><span class="sr-only">Detail</span></a>
                                @can('admin')
                                    <a href="{{ route('produk.edit', $product) }}" class="btn btn-sm btn-default" title="Edit"><i class="fas fa-edit"></i><span class="sr-only">Edit</span></a>
                                    <button type="button" class="btn btn-sm btn-default text-danger" title="Hapus"
                                        data-toggle="modal" data-target="#modal-hapus"
                                        data-url="{{ route('produk.destroy', $product) }}" data-nama="{{ $product->name }}"><i class="fas fa-trash"></i><span class="sr-only">Hapus</span></button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">Produk tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $products->links() }}

    @can('admin')
        @include('partials.modal-hapus')
    @endcan
@stop
