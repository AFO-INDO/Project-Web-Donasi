<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6><i class="fas fa-plus me-2 text-secondary"></i>Tambah Kampanye Baru</h6>
            </div>
            <div class="card-body p-4">
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            <?php foreach (session()->getFlashdata('errors') as $e): ?>
                                <li><?= $e ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="/admin/kampanye/store" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-8 mb-4">
                            <label class="form-label">Judul Kampanye</label>
                            <input type="text" name="judul" class="form-control" value="<?= old('judul') ?>" placeholder="Masukkan judul kampanye" required>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="form-label">Kategori</label>
                            <select name="kategori_id" class="form-select" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach ($kategori as $k): ?>
                                    <option value="<?= $k['id'] ?>" <?= old('kategori_id') == $k['id'] ? 'selected' : '' ?>><?= esc($k['nama_kategori']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="5" placeholder="Jelaskan detail kampanye ini" required><?= old('deskripsi') ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label class="form-label">Target Dana (Rp)</label>
                            <input type="number" name="target_dana" class="form-control" value="<?= old('target_dana') ?>" placeholder="0" required>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control" value="<?= old('tanggal_mulai', date('Y-m-d')) ?>" required>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" class="form-control" value="<?= old('tanggal_selesai') ?>" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Gambar Kampanye</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-secondary">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Kampanye
                        </button>
                        <a href="/admin/kampanye" class="btn btn-outline-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>