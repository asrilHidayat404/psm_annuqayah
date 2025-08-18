<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="editForm" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Kegiatan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="edit_id">
          <div class="mb-2">
            <label for="edit_nama_kegiatan" class="form-label">Nama Kegiatan</label>
            <input type="text" class="form-control" id="edit_nama_kegiatan" name="nama_kegiatan" required>
          </div>
          <div class="mb-2">
            <label for="edit_tanggal_mulai" class="form-label">Tanggal Mulai</label>
            <input type="date" class="form-control" id="edit_tanggal_mulai" name="tanggal_mulai" required>
          </div>
          <div class="mb-2">
            <label for="edit_tanggal_selesai" class="form-label">Tanggal Selesai</label>
            <input type="date" class="form-control" id="edit_tanggal_selesai" name="tanggal_selesai">
          </div>
          <div class="mb-2">
            <label for="edit_lokasi" class="form-label">Lokasi</label>
            <input type="text" class="form-control" id="edit_lokasi" name="lokasi" required>
          </div>
          <div class="mb-2">
            <label for="edit_jenis_kegiatan" class="form-label">Jenis Kegiatan</label>
            <select class="form-select" id="edit_jenis_kegiatan" name="jenis_kegiatan" required>
              <option value="Latihan">Latihan</option>
              <option value="Penampilan">Penampilan</option>
              <option value="Rapat">Rapat</option>
              <option value="Lainnya">Lainnya</option>
            </select>
          </div>
          <div class="mb-2">
            <label for="edit_deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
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

<!-- jQuery Script -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).on('click', '.btn-action', function () {
    var id = $(this).data('id');
    $.get('/admin/kegiatan/' + id + '/edit', function (data) {
      $('#edit_id').val(data.id);
      $('#edit_nama_kegiatan').val(data.nama_kegiatan);
      $('#edit_tanggal_mulai').val(data.tanggal_mulai);
      $('#edit_tanggal_selesai').val(data.tanggal_selesai);
      $('#edit_lokasi').val(data.lokasi);
      $('#edit_jenis_kegiatan').val(data.jenis_kegiatan);
      $('#edit_deskripsi').val(data.deskripsi);
      $('#editForm').attr('action', '/admin/kegiatan/update/' + data.id);
    });
  });
</script>