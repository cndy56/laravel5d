@extends('layouts.app')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Supplier</h1>
        <a href="{{ route('supplier.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Tambah Supplier</a>
    </div>
@stop

@section('content')
    @include('partials.alert')

    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table mb-0">
                <thead>
                    <tr><th>Nama</th><th>Telepon</th><th>Email</th><th>Alamat</th><th class="text-right">Produk</th><th class="text-right">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $supplier)
                        <tr>
                            <td>{{ $supplier->name }}</td>
                            <td class="text-nowrap">{{ $supplier->phone }}</td>
                            <td>{{ $supplier->email ?? '-' }}</td>
                            <td>{{ $supplier->address ?? '-' }}</td>
                            <td class="text-right">{{ $supplier->products_count }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('supplier.edit', $supplier) }}" class="btn btn-sm btn-default" title="Edit"><i class="fas fa-edit"></i><span class="sr-only">Edit</span></a>
                                <button type="button" class="btn btn-sm btn-default text-danger" title="Hapus"
                                    data-toggle="modal" data-target="#modal-hapus"
                                    data-url="{{ route('supplier.destroy', $supplier) }}" data-nama="{{ $supplier->name }}"><i class="fas fa-trash"></i><span class="sr-only">Hapus</span></button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $suppliers->links() }}

    @include('partials.modal-hapus')
@stop
