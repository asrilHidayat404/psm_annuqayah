<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Dokumentasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="mb-2">
                        <label for="edit_kegiatan_id" class="form-label">Kegiatan</label>
                        <select name="kegiatan_id" class="form-select" id="edit_kegiatan_id" required>
                            <option value="">Pilih Kegiatan</option>
                            @foreach ($kegiatans as $kegiatan)
                                <option value="{{ $kegiatan->id }}">{{ $kegiatan->nama_kegiatan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <label for="edit_file_dokumen" class="form-label">File Dokumentasi (Kosongkan jika tidak
                            diubah)</label>
                        <input type="file" class="form-control" id="edit_file_dokumen" name="file_dokumen">
                    </div>

                    <div class="mb-2">
                        <label for="edit_keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="edit_keterangan" name="keterangan" rows="3"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- jQuery & AJAX -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).on('click', '.btn-action', function() {
        var id = $(this).data('id');

        $.get('/admin/dokumentasi/' + id + '/edit', function(data) {
            $('#edit_id').val(data.id);
            $('#edit_kegiatan_id').val(data.kegiatan_id);
            $('#edit_keterangan').val(data.keterangan);

            // Set form action sesuai dengan ID dokumentasi
            $('#editForm').attr('action', '/admin/dokumentasi/update/' + data.id);
        });
    });
</script>
