<!-- Modal Edit Lagu Cipta -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Lagu Cipta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="mb-2">
                        <label for="edit_judul" class="form-label">Judul Lagu</label>
                        <input type="text" class="form-control" id="edit_judul" name="judul_lagu" required>
                    </div>

                    <div class="mb-2">
                        <label for="edit_tanggal" class="form-label">Tanggal</label>
                        <input type="text" class="form-control" id="edit_tanggal" name="tahun_dibuat" required>
                    </div>

                    <div class="mb-2">
                        <label for="edit_file_lagu" class="form-label">File Lagu (Biarkan kosong jika tidak
                            diubah)</label>
                        <input type="file" class="form-control" id="edit_file_lagu" name="file_audio">
                    </div>

                    <div class="mb-2">
                        <label for="edit_deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
                    </div>

                    <div class="mb-2">
                        <label for="edit_dibuat_oleh" class="form-label">Diciptakan Oleh</label>
                        <input type="text" class="form-control" id="edit_dibuat_oleh" name="pencipta" required>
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

        $.get('/admin/lagu_cipta/' + id + '/edit', function(data) {
            $('#edit_id').val(data.id);
            $('#edit_judul').val(data.judul_lagu);
            $('#edit_tanggal').val(data.tahun_dibuat);
            $('#edit_deskripsi').val(data.deskripsi);
            $('#edit_dibuat_oleh').val(data.pencipta);
            $('#editForm').attr('action', '/admin/lagu_cipta/update/' + data.id);
        });
    });
</script>
