<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h6><i class="fas fa-user-plus me-2 text-secondary"></i>Tambah Penerima Bantuan</h6>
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

                <form action="/admin/penerima/store" method="POST">
                    <div class="mb-4">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= old('nama') ?>" placeholder="Masukkan nama lengkap" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">NIK (16 digit)</label>
                        <input type="text" name="nik" class="form-control" maxlength="16" value="<?= old('nik') ?>" placeholder="Masukkan NIK" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="no_telepon" class="form-control" value="<?= old('no_telepon') ?>" placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap" required><?= old('alamat') ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Kebutuhan</label>
                        <textarea name="kebutuhan" class="form-control" rows="3" placeholder="Jelaskan kebutuhan penerima bantuan"><?= old('kebutuhan') ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan
                        </button>
                        <a href="/admin/penerima" class="btn btn-outline-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>