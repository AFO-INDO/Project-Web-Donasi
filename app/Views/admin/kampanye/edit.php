<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6><i class="fas fa-edit me-2 text-secondary"></i>Edit Kampanye</h6>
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

                <form action="/admin/kampanye/update/<?= $kampanye['id'] ?>" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-8 mb-4">
                            <label class="form-label">Judul Kampanye</label>
                            <input type="text" name="judul" class="form-control" value="<?= old('judul', $kampanye['judul']) ?>" required>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="form-label">Kategori</label>
                            <select name="kategori_id" class="form-select" required>
                                <?php foreach ($kategori as $k): ?>
                                    <option value="<?= $k['id'] ?>" <?= $kampanye['kategori_id'] == $k['id'] ? 'selected' : '' ?>><?= esc($k['nama_kategori']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="5" required><?= old('deskripsi', $kampanye['deskripsi']) ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-4">
                            <label class="form-label">Target Dana (Rp)</label>
                            <input type="number" name="target_dana" class="form-control" value="<?= old('target_dana', $kampanye['target_dana']) ?>" required>
                        </div>
                        <div class="col-md-3 mb-4">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control" value="<?= old('tanggal_mulai', $kampanye['tanggal_mulai']) ?>" required>
                        </div>
                        <div class="col-md-3 mb-4">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" class="form-control" value="<?= old('tanggal_selesai', $kampanye['tanggal_selesai']) ?>" required>
                        </div>
                        <div class="col-md-3 mb-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="aktif" <?= $kampanye['status'] == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                <option value="selesai" <?= $kampanye['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                <option value="ditutup" <?= $kampanye['status'] == 'ditutup' ? 'selected' : '' ?>>Ditutup</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Gambar Kampanye</label>
                        <?php if ($kampanye['gambar']): ?>
                            <div class="mb-3 p-3 rounded" style="background: var(--bg-secondary);">
                                <img src="/uploads/kampanye/<?= $kampanye['gambar'] ?>" class="rounded" style="max-height: 150px;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-secondary">Kosongkan jika tidak ingin mengubah gambar</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Kampanye
                        </button>
                        <a href="/admin/kampanye" class="btn btn-outline-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>