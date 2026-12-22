@extends('layouts.app')

@section('content_header')
    <h1>{{ $product->exists ? 'Edit' : 'Tambah' }} Produk</h1>
@stop

@section('content')
    <div class="card">
        <form method="POST" enctype="multipart/form-data"
            action="{{ $product->exists ? route('produk.update', $product) : route('produk.store') }}">
            @csrf
            @if ($product->exists)
                @method('PUT')
            @endif

            <div class="card-body">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="code">Kode produk</label>
                        <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror"
                            value="{{ old('code', $product->code) }}" required>
                        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="name">Nama produk</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $product->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="brand">Brand</label>
                        <input type="text" name="brand" id="brand" class="form-control @error('brand') is-invalid @enderror"
                            value="{{ old('brand', $product->brand) }}" required>
                        @error('brand') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="category_id">Kategori</label>
                        <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                            <option value="">-- Pilih kategori --</option>
                            @foreach ($categories as $item)
                                <option value="{{ $item->id }}" @selected(old('category_id', $product->category_id) == $item->id)>{{ $item->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="supplier_id">Supplier</label>
                        <select name="supplier_id" id="supplier_id" class="form-control @error('supplier_id') is-invalid @enderror" required>
                            <option value="">-- Pilih supplier --</option>
                            @foreach ($suppliers as $item)
                                <option value="{{ $item->id }}" @selected(old('supplier_id', $product->supplier_id) == $item->id)>{{ $item->name }}</option>
                            @endforeach
                        </select>
                        @error('supplier_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="expired_at">Tanggal expired <small class="text-muted">(opsional)</small></label>
                        <input type="date" name="expired_at" id="expired_at" class="form-control @error('expired_at') is-invalid @enderror"
                            value="{{ old('expired_at', $product->expired_at?->format('Y-m-d')) }}">
                        @error('expired_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="purchase_price">Harga beli (Rp)</label>
                        <input type="number" name="purchase_price" id="purchase_price" class="form-control @error('purchase_price') is-invalid @enderror"
                            value="{{ old('purchase_price', $product->purchase_price) }}" required min="0">
                        @error('purchase_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="selling_price">Harga jual (Rp)</label>
                        <input type="number" name="selling_price" id="selling_price" class="form-control @error('selling_price') is-invalid @enderror"
                            value="{{ old('selling_price', $product->selling_price) }}" required min="0">
                        @error('selling_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    @if ($product->exists)
                        <div class="form-group col-md-6">
                            <label for="stok-sekarang">Stok sekarang</label>
                            <input type="text" id="stok-sekarang" class="form-control" value="{{ $product->stock }}" disabled>
                            <small class="text-muted">Stok diubah lewat menu manajemen stok supaya tercatat.</small>
                        </div>
                    @else
                        <div class="form-group col-md-6">
                            <label for="stock">Stok awal</label>
                            <input type="number" name="stock" id="stock" class="form-control @error('stock') is-invalid @enderror"
                                value="{{ old('stock', 0) }}" required min="0">
                            @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endif
                    <div class="form-group col-md-6">
                        <label for="minimum_stock">Stok minimum</label>
                        <input type="number" name="minimum_stock" id="minimum_stock" class="form-control @error('minimum_stock') is-invalid @enderror"
                            value="{{ old('minimum_stock', $product->minimum_stock) }}" required min="0">
                        @error('minimum_stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="photo">Foto <small class="text-muted">(opsional, JPG/PNG/WEBP, maksimal 2 MB)</small></label>
                        @if ($product->photo)
                            <img src="{{ asset('storage/'.$product->photo) }}" alt="Foto {{ $product->name }}" class="foto-produk d-block mb-2">
                        @endif
                        <input type="file" name="photo" id="photo" accept=".jpg,.jpeg,.png,.webp"
                            class="form-control-file @error('photo') is-invalid @enderror">
                        @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
                <a href="{{ route('produk.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
@stop
