<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="text-center mb-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));">
                        <i class="fas fa-hand-holding-heart fa-2x text-white"></i>
                    </div>
                    <h2 class="fw-bold">Daftar Sebagai Donatur</h2>
                    <p class="text-secondary">Daftarkan diri Anda untuk menjadi pemberi bantuan di SIGAP</p>
                </div>

                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-modern mb-4" style="border-color: #ff4757;">
                        <ul class="mb-0 ps-3">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li class="text-danger"><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-modern mb-4" style="border-color: #ff4757;">
                        <i class="fas fa-exclamation-circle text-danger me-2"></i><?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <div class="campaign-card">
                    <div class="card-body p-4">
                        <form action="/daftar-donatur" method="POST">
                            <div class="mb-3">
                                <label class="form-label text-secondary">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control" style="background: var(--bg-secondary); border-color: var(--border-color); color: var(--text-primary);" value="<?= old('nama') ?>" placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-secondary">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" style="background: var(--bg-secondary); border-color: var(--border-color); color: var(--text-primary);" value="<?= old('email') ?>" placeholder="nama@email.com" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-secondary">No. Telepon <span class="text-danger">*</span></label>
                                <input type="text" name="no_telepon" class="form-control" style="background: var(--bg-secondary); border-color: var(--border-color); color: var(--text-primary);" value="<?= old('no_telepon') ?>" placeholder="08xxxxxxxxxx" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-secondary">Pekerjaan</label>
                                <input type="text" name="pekerjaan" class="form-control" style="background: var(--bg-secondary); border-color: var(--border-color); color: var(--text-primary);" value="<?= old('pekerjaan') ?>" placeholder="Pekerjaan Anda">
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-secondary">Alamat</label>
                                <textarea name="alamat" class="form-control" style="background: var(--bg-secondary); border-color: var(--border-color); color: var(--text-primary);" rows="3" placeholder="Alamat lengkap"><?= old('alamat') ?></textarea>
                            </div>

                            <div class="alert alert-modern mb-4">
                                <i class="fas fa-info-circle me-2" style="color: var(--accent-cyan);"></i>
                                <small>Setelah mendaftar, data Anda akan diverifikasi oleh admin. Setelah terverifikasi, Anda akan mendapatkan akun untuk login dan mulai berdonasi.</small>
                            </div>

                            <button type="submit" class="btn btn-donate text-white w-100">
                                <i class="fas fa-paper-plane me-2"></i>Daftar Sekarang
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="text-secondary mb-0">
                                Sudah punya akun? <a href="/auth/login" class="text-decoration-none" style="color: var(--accent-cyan);">Masuk di sini</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>