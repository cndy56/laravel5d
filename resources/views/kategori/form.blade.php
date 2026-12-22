@extends('layouts.app')

@section('content_header')
    <h1>{{ $category->exists ? 'Edit' : 'Tambah' }} Kategori</h1>
@stop

@section('content')
    <div class="card">
        <form method="POST"
            action="{{ $category->exists ? route('kategori.update', $category) : route('kategori.store') }}">
            @csrf
            @if ($category->exists)
                @method('PUT')
            @endif

            <div class="card-body">
                <div class="form-group">
                    <label for="name">Nama kategori</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $category->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="description">Deskripsi <small class="text-muted">(opsional)</small></label>
                    <input type="text" name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                        value="{{ old('description', $category->description) }}">
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="card-footer bg-white">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
                <a href="{{ route('kategori.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
@stop
