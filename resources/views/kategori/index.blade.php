@extends('layouts.app')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Kategori</h1>
        <a href="{{ route('kategori.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Tambah Kategori</a>
    </div>
@stop

@section('content')
    @include('partials.alert')

    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table mb-0">
                <thead>
                    <tr><th>Nama</th><th>Deskripsi</th><th class="text-right">Produk</th><th class="text-right">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->description ?? '-' }}</td>
                            <td class="text-right">{{ $category->products_count }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('kategori.edit', $category) }}" class="btn btn-sm btn-default" title="Edit"><i class="fas fa-edit"></i><span class="sr-only">Edit</span></a>
                                <button type="button" class="btn btn-sm btn-default text-danger" title="Hapus"
                                    data-toggle="modal" data-target="#modal-hapus"
                                    data-url="{{ route('kategori.destroy', $category) }}" data-nama="{{ $category->name }}"><i class="fas fa-trash"></i><span class="sr-only">Hapus</span></button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $categories->links() }}

    @include('partials.modal-hapus')
@stop
