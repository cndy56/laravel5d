@foreach (['success' => 'success', 'error' => 'danger'] as $jenis => $warna)
    @if (session($jenis))
        <div class="alert alert-{{ $warna }} alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">&times;</button>
            {{ session($jenis) }}
        </div>
    @endif
@endforeach
