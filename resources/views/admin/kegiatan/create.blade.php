<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahModalLabel">Tambah Kegiatan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('kegiatan.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-2">
                        <label for="nama_kegiatan" class="col-form-label">Nama Kegiatan</label>
                        <input type="text" name="nama_kegiatan" class="form-control" id="nama_kegiatan" required>
                    </div>
                    <div class="mb-2">
                        <label for="tanggal_mulai" class="col-form-label">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" class="form-control" id="tanggal_mulai" required>
                    </div>
                    <div class="mb-2">
                        <label for="tanggal_selesai" class="col-form-label">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control" id="tanggal_selesai">
                    </div>
                    <div class="mb-2">
                        <label for="lokasi" class="col-form-label">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" id="lokasi" required>
                    </div>
                    <div class="mb-2">
                        <label for="jenis_kegiatan" class="col-form-label">Jenis Kegiatan</label>
                        <select name="jenis_kegiatan" class="form-select" id="jenis_kegiatan" required>
                            <option value="">Pilih Jenis</option>
                            <option value="Latihan">Latihan</option>
                            <option value="Penampilan">Penampilan</option>
                            <option value="Rapat">Rapat</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="deskripsi" class="col-form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" id="deskripsi" rows="3"></textarea>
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
