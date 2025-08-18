<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahModalLabel">Tambah Lagu Cipta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="{{ route('lagu_cipta.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-2">
                        <label for="judul_lagu" class="form-label">Judul Lagu</label>
                        <input type="text" name="judul_lagu" class="form-control" id="judul_lagu" required>
                    </div>
                    <div class="mb-2">
                        <label for="pencipta" class="form-label">Pencipta</label>
                        <input type="text" name="pencipta" class="form-control" id="pencipta" required>
                    </div>
                    <div class="mb-2">
                        <label for="tahun_dibuat" class="form-label">Tahun Dibuat</label>
                        <input type="number" name="tahun_dibuat" class="form-control" id="tahun_dibuat" min="1900"
                            max="{{ date('Y') }}" required>
                    </div>
                    <div class="mb-2">
                        <label for="file_audio" class="form-label">File Audio (mp3, wav, dll)</label>
                        <input type="file" name="file_audio" class="form-control" id="file_audio" accept="audio/*">
                    </div>
                    <div class="mb-2">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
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
