@extends('layouts.app')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Peringatan Stok</h1>
        <a href="{{ route('stok.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Ubah Stok</a>
    </div>
@stop

@section('content')
    <p>Produk dengan stok di batas minimum, dan produk yang expired dalam {{ \App\Models\Product::BATAS_EXPIRED }} hari ke depan.</p>

    @include('partials.peringatan-stok')
@stop
