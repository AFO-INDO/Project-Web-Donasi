<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h6><i class="fas fa-edit me-2 text-secondary"></i>Edit Kategori</h6>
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

                <form action="/admin/kategori/update/<?= $kategori['id'] ?>" method="POST">
                    <div class="mb-4">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" value="<?= old('nama_kategori', $kategori['nama_kategori']) ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"><?= old('deskripsi', $kategori['deskripsi']) ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Icon (Font Awesome)</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                                <i class="fas <?= $kategori['icon'] ?? 'fa-heart' ?>" style="color: var(--accent-blue);"></i>
                            </span>
                            <input type="text" name="icon" class="form-control" value="<?= old('icon', $kategori['icon']) ?>">
                        </div>
                        <small class="text-secondary">Contoh: fa-heart, fa-home, fa-graduation-cap</small>
                    </div>
                    <div class="mb-4">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="active" <?= $kategori['is_active'] ? 'checked' : '' ?>>
                            <label class="form-check-label" for="active">Aktifkan kategori ini</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update
                        </button>
                        <a href="/admin/kategori" class="btn btn-outline-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>