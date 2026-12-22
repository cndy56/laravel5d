@extends('layouts.app')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>User</h1>
        <a href="{{ route('user.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Tambah User</a>
    </div>
@stop

@section('content')
    @include('partials.alert')

    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table mb-0">
                <thead>
                    <tr><th>Nama</th><th>Email</th><th>Role</th><th class="text-right">Transaksi</th><th class="text-right">Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td class="text-right">{{ $user->transactions_count }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('user.edit', $user) }}" class="btn btn-sm btn-default" title="Edit"><i class="fas fa-edit"></i><span class="sr-only">Edit</span></a>
                                @if ($user->id !== auth()->id())
                                    <button type="button" class="btn btn-sm btn-default text-danger" title="Hapus"
                                        data-toggle="modal" data-target="#modal-hapus"
                                        data-url="{{ route('user.destroy', $user) }}" data-nama="{{ $user->name }}"><i class="fas fa-trash"></i><span class="sr-only">Hapus</span></button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{ $users->links() }}

    @include('partials.modal-hapus')
@stop
