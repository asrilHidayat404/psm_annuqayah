<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Materi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="mb-2">
                        <label for="edit_judul" class="form-label">Judul</label>
                        <input type="text" class="form-control" id="edit_judul" name="judul" required>
                    </div>

                    <div class="mb-2">
                        <label for="edit_tanggal" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="edit_tanggal" name="tanggal" required>
                    </div>

                    <div class="mb-2">
                        <label for="edit_file_materi" class="form-label">File Materi (Biarkan kosong jika tidak
                            diubah)</label>
                        <input type="file" class="form-control" id="edit_file_materi" name="file_materi">
                    </div>

                    <div class="mb-2">
                        <label for="edit_deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
                    </div>

                    <div class="mb-2">
                        <label for="edit_dibuat_oleh" class="form-label">Dibuat Oleh</label>
                        <input type="text" class="form-control" id="edit_dibuat_oleh" name="dibuat_oleh" required>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).on('click', '.btn-action', function() {
        var id = $(this).data('id');

        $.get('/admin/materi/' + id + '/edit', function(data) {
            $('#edit_id').val(data.id);
            $('#edit_judul').val(data.judul);
            $('#edit_tanggal').val(data.tanggal);
            $('#edit_deskripsi').val(data.deskripsi);
            $('#edit_dibuat_oleh').val(data.dibuat_oleh);

            // Atur action form update sesuai ID
            $('#editForm').attr('action', '/admin/materi/update/' + data.id);
        });
    });
</script>
