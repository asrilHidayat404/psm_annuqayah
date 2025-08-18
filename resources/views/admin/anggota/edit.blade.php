<!-- Modal Edit Anggota -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="editForm" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Anggota</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="edit_id">

          <div class="mb-2">
            <label for="edit_user_id" class="form-label">Nama User</label>
            <select class="form-select" id="edit_user_id" name="user_id" required>
              <option value="">Pilih User</option>
              @foreach ($users as $user)
                <option value="{{ $user->id }}">{{ $user->nama_lengkap }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-2">
            <label for="edit_nim" class="form-label">NIM</label>
            <input type="text" class="form-control" id="edit_nim" name="nim" required>
          </div>

          <div class="mb-2">
            <label for="edit_jurusan" class="form-label">Jurusan</label>
            <input type="text" class="form-control" id="edit_jurusan" name="jurusan" required>
          </div>

          <div class="mb-2">
            <label for="edit_angkatan" class="form-label">Angkatan</label>
            <input type="text" class="form-control" id="edit_angkatan" name="angkatan" required>
          </div>

          <div class="mb-2">
            <label for="edit_posisi_suara" class="form-label">Posisi Suara</label>
            <select class="form-select" id="edit_posisi_suara" name="posisi_suara" required>
              <option value="">Pilih Posisi</option>
              <option value="Sopran">Sopran</option>
              <option value="Alto">Alto</option>
              <option value="Tenor">Tenor</option>
              <option value="Bass">Bass</option>
            </select>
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
    $(document).on('click', '.btn-action', function() {
        var id = $(this).data('id');

        $.get('/admin/anggota/' + id + '/edit', function(data) {
            $('#edit_id').val(data.id);
            $('#edit_user_id').val(data.user_id);
            $('#edit_nim').val(data.nim);
            $('#edit_jurusan').val(data.jurusan);
            $('#edit_angkatan').val(data.angkatan);
            $('#edit_posisi_suara').val(data.posisi_suara);

            // Set form action sesuai dengan ID anggota
            $('#editForm').attr('action', '/admin/anggota/update/' + data.id);
        });
    });
</script>
