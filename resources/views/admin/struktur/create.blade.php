<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="{{ route('struktur.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="tambahModalLabel">Tambah Struktur</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-2">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" name="nama" required>
          </div>
          <div class="mb-2">
            <label for="devisi_id" class="form-label">Devisi</label>
            <select name="devisi_id" class="form-select" required>
              <option value="">Pilih Devisi</option>
              @foreach ($devisi as $dev)
              <option value="{{ $dev->id }}">{{ $dev->nama_devisi }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-2">
            <label for="status" class="form-label">Status</label>
            <select name="status" class="form-select" required>
              <option value="">Pilih Status</option>
              <option value="Ketua">Ketua</option>
              <option value="Anggota">Anggota</option>
            </select>
          </div>
          <div class="mb-2">
            <label for="gambar" class="form-label">Gambar</label>
            <input type="file" class="form-control" name="gambar" accept="image/*" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
