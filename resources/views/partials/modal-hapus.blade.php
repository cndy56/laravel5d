{{-- Satu modal untuk semua tombol hapus. Tombolnya cukup diberi data-url dan data-nama. --}}
<div class="modal fade" id="modal-hapus" tabindex="-1" role="dialog" aria-labelledby="judul-hapus" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form method="POST" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title" id="judul-hapus">Hapus data?</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
            </div>
            <div class="modal-body">Yakin ingin menghapus <strong id="nama-hapus"></strong>?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Hapus</button>
            </div>
        </form>
    </div>
</div>

@push('js')
    <script>
        $('#modal-hapus').on('show.bs.modal', function (event) {
            const tombol = $(event.relatedTarget);
            $(this).find('form').attr('action', tombol.data('url'));
            $('#nama-hapus').text(tombol.data('nama'));
        });
    </script>
@endpush
