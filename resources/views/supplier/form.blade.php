@extends('layouts.app')

@section('content_header')
    <h1>{{ $supplier->exists ? 'Edit' : 'Tambah' }} Supplier</h1>
@stop

@section('content')
    <div class="card">
        <form method="POST"
            action="{{ $supplier->exists ? route('supplier.update', $supplier) : route('supplier.store') }}">
            @csrf
            @if ($supplier->exists)
                @method('PUT')
            @endif

            <div class="card-body">
                <div class="form-group">
                    <label for="name">Nama supplier</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $supplier->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="phone">Nomor telepon</label>
                    <input type="tel" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone', $supplier->phone) }}" required>
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="email">Email <small class="text-muted">(opsional)</small></label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $supplier->email) }}">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="address">Alamat <small class="text-muted">(opsional)</small></label>
                    <textarea name="address" id="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address', $supplier->address) }}</textarea>
                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="card-footer bg-white">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
                <a href="{{ route('supplier.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
@stop
