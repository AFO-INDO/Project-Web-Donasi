<?= $this->extend('layouts/penerima') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div class="mb-4">
    <h4 class="fw-bold mb-1">Edit Profil</h4>
    <p class="text-secondary mb-0">Kelola informasi profil dan keamanan akun Anda</p>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- Profile Info Form -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-user me-2 text-secondary"></i>Informasi Profil</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('penerima/profil/update') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" value="<?= esc($user['nama']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?= esc($user['email']) ?>" disabled>
                            <small class="text-secondary">Email tidak dapat diubah</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="no_telepon" class="form-control" value="<?= esc($user['no_telepon'] ?? '') ?>" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIK</label>
                            <input type="text" class="form-control" value="<?= esc($penerima['nik'] ?? '-') ?>" disabled>
                            <small class="text-secondary">Hubungi admin untuk mengubah NIK</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap"><?= esc($user['alamat'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Change Password Form -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-lock me-2 text-secondary"></i>Ubah Password</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('penerima/profil/password') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Password Lama <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" name="password_lama" class="form-control" id="passwordLama" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('passwordLama')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password Baru <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" name="password_baru" class="form-control" id="passwordBaru" required minlength="6">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('passwordBaru')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small class="text-secondary">Minimal 6 karakter</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" name="konfirmasi_password" class="form-control" id="konfirmasiPassword" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('konfirmasiPassword')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-key me-2"></i>Ubah Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Profile Card -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="position-relative d-inline-block mb-3">
                    <?php if (!empty($user['foto'])): ?>
                        <img src="<?= base_url('uploads/profil/' . $user['foto']) ?>" alt="Foto Profil" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover; border: 3px solid var(--accent-cyan);">
                    <?php else: ?>
                        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 100px; height: 100px; background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));">
                            <i class="fas fa-user fa-3x text-white"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <h5 class="fw-bold mb-1"><?= esc($user['nama']) ?></h5>
                <p class="text-secondary mb-3"><?= esc($user['email']) ?></p>

                <span class="badge mb-3" style="background: rgba(0, 212, 170, 0.2); color: var(--accent-cyan);">
                    <i class="fas fa-check-circle me-1"></i>Penerima Bantuan
                </span>

                <hr style="border-color: var(--border-color);">

                <!-- Upload Foto Form -->
                <form action="<?= base_url('penerima/profil/foto') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Ubah Foto Profil</label>
                        <input type="file" name="foto" class="form-control form-control-sm" accept="image/*">
                        <small class="text-secondary">Maks. 2MB (JPG, PNG, GIF)</small>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100 mb-2">
                        <i class="fas fa-upload me-1"></i>Upload Foto
                    </button>
                </form>

                <?php if (!empty($user['foto'])): ?>
                    <a href="<?= base_url('penerima/profil/foto/delete') ?>" class="btn btn-outline-danger btn-sm w-100 mb-3" onclick="return confirm('Hapus foto profil?')">
                        <i class="fas fa-trash me-1"></i>Hapus Foto
                    </a>
                <?php endif; ?>

                <hr style="border-color: var(--border-color);">

                <div class="text-start">
                    <div class="mb-3">
                        <small class="text-secondary d-block">Bergabung Sejak</small>
                        <span><?= date('d F Y', strtotime($user['created_at'])) ?></span>
                    </div>
                    <?php if ($penerima): ?>
                        <div class="mb-3">
                            <small class="text-secondary d-block">Total Bantuan Diterima</small>
                            <span class="fw-bold" style="color: var(--accent-cyan);">Rp <?= number_format($penerima['total_bantuan_diterima'] ?? 0, 0, ',', '.') ?></span>
                        </div>
                        <div class="mb-0">
                            <small class="text-secondary d-block">Status Verifikasi</small>
                            <?php
                            $status = $penerima['status'] ?? 'terverifikasi';
                            if ($status === 'terverifikasi'): ?>
                                <span class="badge bg-success"><i class="fas fa-check me-1"></i>Terverifikasi</span>
                            <?php elseif ($status === 'pending'): ?>
                                <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Menunggu</span>
                            <?php else: ?>
                                <span class="badge bg-danger"><i class="fas fa-times me-1"></i>Ditolak</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Tips Card -->
        <div class="card mt-4">
            <div class="card-body">
                <h6 class="mb-3"><i class="fas fa-lightbulb me-2" style="color: #ffc107;"></i>Tips Keamanan</h6>
                <ul class="text-secondary small mb-0 ps-3">
                    <li class="mb-2">Gunakan password yang kuat dengan kombinasi huruf, angka, dan simbol</li>
                    <li class="mb-2">Jangan bagikan password Anda kepada siapapun</li>
                    <li class="mb-2">Ubah password secara berkala</li>
                    <li>Pastikan email Anda aktif untuk menerima notifikasi</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = input.nextElementSibling.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
<?= $this->endSection() ?>