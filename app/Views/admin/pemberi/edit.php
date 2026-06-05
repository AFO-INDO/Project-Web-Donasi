<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center mb-4">
            <a href="/admin/pemberi" class="btn btn-outline-light me-3">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h4 class="fw-bold mb-1">Edit Pemberi Bantuan</h4>
                <p class="text-secondary mb-0">Perbarui data pemberi bantuan</p>
            </div>
        </div>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body p-4">
                <!-- Stats -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded" style="background: var(--bg-secondary);">
                            <small class="text-secondary d-block">Total Donasi</small>
                            <h5 class="fw-bold mb-0" style="color: var(--accent-cyan);">
                                Rp <?= number_format($pemberi['total_donasi'], 0, ',', '.') ?>
                            </h5>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded" style="background: var(--bg-secondary);">
                            <small class="text-secondary d-block">Jumlah Donasi</small>
                            <h5 class="fw-bold mb-0"><?= $pemberi['jumlah_donasi'] ?> kali</h5>
                        </div>
                    </div>
                </div>

                <form action="/admin/pemberi/update/<?= $pemberi['id'] ?>" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" value="<?= old('nama', $pemberi['nama']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="<?= old('email', $pemberi['email']) ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="no_telepon" class="form-control" value="<?= old('no_telepon', $pemberi['no_telepon']) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pekerjaan</label>
                            <input type="text" name="pekerjaan" class="form-control" value="<?= old('pekerjaan', $pemberi['pekerjaan']) ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"><?= old('alamat', $pemberi['alamat']) ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="pending" <?= $pemberi['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="terverifikasi" <?= $pemberi['status'] === 'terverifikasi' ? 'selected' : '' ?>>Terverifikasi</option>
                            <option value="ditolak" <?= $pemberi['status'] === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                        <a href="/admin/pemberi" class="btn btn-outline-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>