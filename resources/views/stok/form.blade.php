@extends('layouts.app')

@section('content_header')
    <h1>Ubah Stok</h1>
@stop

@section('content')
    <div class="card">
        <form method="POST" action="{{ route('stok.store') }}">
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <label for="product_id">Produk</label>
                    <select name="product_id" id="product_id" class="form-control @error('product_id') is-invalid @enderror" required>
                        <option value="">-- Pilih produk --</option>
                        @foreach ($products as $item)
                            <option value="{{ $item->id }}" @selected(old('product_id', $produk) == $item->id)>{{ $item->name }} (stok: {{ $item->stock }})</option>
                        @endforeach
                    </select>
                    @error('product_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="type">Jenis</label>
                    <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                        @foreach ([
                            'masuk' => 'Stok masuk (barang datang)',
                            'keluar' => 'Stok keluar (rusak, hilang, atau expired)',
                            'penyesuaian' => 'Penyesuaian (hasil hitung fisik)',
                        ] as $nilai => $teks)
                            <option value="{{ $nilai }}" @selected(old('type', $jenis) === $nilai)>{{ $teks }}</option>
                        @endforeach
                    </select>
                    @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="quantity" id="label-jumlah">Jumlah</label>
                    <input type="number" name="quantity" id="quantity" min="0" value="{{ old('quantity') }}"
                        class="form-control @error('quantity') is-invalid @enderror" required>
                    @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="note">Catatan <small class="text-muted" id="info-catatan">(opsional)</small></label>
                    <input type="text" name="note" id="note" maxlength="255" value="{{ old('note') }}"
                        class="form-control @error('note') is-invalid @enderror">
                    @error('note') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="card-footer bg-white">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
                <a href="{{ route('stok.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
@stop

@section('js')
    <script>
        // Untuk penyesuaian, yang diisi adalah stok sebenarnya dan catatannya wajib
        function sesuaikanForm() {
            const penyesuaian = $('#type').val() === 'penyesuaian';
            $('#label-jumlah').text(penyesuaian ? 'Stok sebenarnya' : 'Jumlah');
            $('#quantity').attr('min', penyesuaian ? 0 : 1);
            $('#info-catatan').text(penyesuaian ? '(wajib, tulis alasannya)' : '(opsional)');
            $('#note').prop('required', penyesuaian);
        }

        $('#type').on('change', sesuaikanForm);
        sesuaikanForm();
    </script>
@stop
