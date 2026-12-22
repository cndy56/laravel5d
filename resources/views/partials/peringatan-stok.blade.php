{{-- Dipakai di dashboard Admin dan halaman Peringatan Stok --}}
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-exclamation-triangle mr-1"></i> Stok Menipis</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table mb-0">
                    <thead>
                        <tr><th>Produk</th><th class="text-right">Stok</th><th class="text-right">Minimum</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($stokMenipis as $produk)
                            <tr>
                                <td><a href="{{ route('produk.show', $produk) }}" class="link-produk">{{ $produk->name }}</a></td>
                                <td class="text-right"><span class="badge badge-warning">{{ $produk->stock }}</span></td>
                                <td class="text-right">{{ $produk->minimum_stock }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-muted">Semua stok masih aman.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-calendar-times mr-1"></i> Mendekati Expired</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table mb-0">
                    <thead>
                        <tr><th>Produk</th><th>Tanggal</th><th class="text-right">Sisa</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($hampirExpired as $produk)
                            @php $sisa = (int) today()->diffInDays($produk->expired_at); @endphp
                            <tr>
                                <td><a href="{{ route('produk.show', $produk) }}" class="link-produk">{{ $produk->name }}</a></td>
                                <td>{{ $produk->expired_at->format('d/m/Y') }}</td>
                                <td class="text-right">
                                    @if ($sisa < 0)
                                        <span class="badge badge-danger">Sudah expired</span>
                                    @else
                                        <span class="badge badge-warning">{{ $sisa }} hari</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-muted">Tidak ada produk yang mendekati expired.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
