@extends('layouts.app')

@section('content_header')
    <h1>Kasir</h1>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $pesan)
                <div>{{ $pesan }}</div>
            @endforeach
        </div>
    @endif

    <div class="row">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('kasir.index') }}" class="input-group">
                        <input type="search" name="cari" value="{{ $cari }}" class="form-control"
                            placeholder="Cari nama, kode, atau brand" aria-label="Cari produk">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-primary">Cari</button>
                        </div>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr><th>Produk</th><th class="text-right">Harga</th><th class="text-right">Stok</th><th></th></tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>
                                        <strong>{{ $product->name }}</strong>
                                        <div class="text-muted small">{{ $product->code }} &middot; {{ $product->brand }}</div>
                                    </td>
                                    <td class="text-right text-nowrap">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                                    <td class="text-right">{{ $product->stock }}</td>
                                    <td class="text-right">
                                        <form method="POST" action="{{ route('kasir.tambah', $product) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary" title="Tambah ke keranjang"><i class="fas fa-cart-plus"></i><span class="sr-only">Tambah {{ $product->name }}</span></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-muted">Produk tidak ditemukan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {{ $products->links() }}
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-shopping-cart mr-1"></i> Keranjang</h3>
                </div>
                <div class="card-body">
                    @forelse ($isiKeranjang as $product)
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-grow-1">
                                <strong>{{ $product->name }}</strong>
                                <div class="text-muted small">Rp {{ number_format($product->selling_price * $keranjang[$product->id], 0, ',', '.') }}</div>
                            </div>
                            <form method="POST" action="{{ route('kasir.ubah', $product) }}" class="mx-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" min="1" max="{{ $product->stock }}" value="{{ $keranjang[$product->id] }}"
                                    class="form-control form-control-sm input-jumlah" aria-label="Jumlah {{ $product->name }}" onchange="this.form.submit()">
                            </form>
                            <form method="POST" action="{{ route('kasir.hapus', $product->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-default text-danger" title="Hapus"><i class="fas fa-trash"></i><span class="sr-only">Hapus {{ $product->name }}</span></button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Keranjang kosong. Klik ikon keranjang di samping produk.</p>
                    @endforelse
                </div>

                @if ($isiKeranjang->isNotEmpty())
                    <form method="POST" action="{{ route('kasir.checkout') }}" class="card-footer bg-white" id="form-bayar" data-subtotal="{{ $subtotal }}">
                        @csrf
                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="discount">Diskon (Rp)</label>
                            <input type="number" name="discount" id="discount" min="0" max="{{ $subtotal }}" value="{{ old('discount', 0) }}" class="form-control">
                        </div>
                        <div class="d-flex justify-content-between mb-3 total-bayar">
                            <span>Total</span><span id="total"></span>
                        </div>
                        <div class="form-group">
                            <label for="paid">Uang dibayar (Rp)</label>
                            <input type="number" name="paid" id="paid" min="0" value="{{ old('paid') }}" class="form-control" required>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Kembalian</span><strong id="kembalian"></strong>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Bayar</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        // Hanya untuk tampilan. Perhitungan yang disimpan tetap dilakukan di server.
        const form = document.getElementById('form-bayar');

        if (form) {
            const rupiah = (nilai) => 'Rp ' + nilai.toLocaleString('id-ID');

            const hitung = () => {
                const total = Number(form.dataset.subtotal) - Number(form.discount.value);
                const sisa = Number(form.paid.value) - total;

                document.getElementById('total').textContent = rupiah(total);
                document.getElementById('kembalian').textContent =
                    form.paid.value === '' ? '-' : (sisa < 0 ? 'Kurang ' + rupiah(-sisa) : rupiah(sisa));
            };

            form.addEventListener('input', hitung);
            form.addEventListener('submit', () => form.querySelector('button').disabled = true); // cegah klik dua kali
            hitung();
        }
    </script>
@stop
