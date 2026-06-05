<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('donatur/dashboard') ?>">Dashboard</a></li>
                <li class="breadcrumb-item active">Edit Profil</li>
            </ol>
        </nav>
        <h4 class="fw-bold mb-1">Edit Profil</h4>
        <p class="text-secondary mb-0">Kelola informasi profil dan keamanan akun Anda</p>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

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
        <!-- Foto Profil -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="position-relative d-inline-block mb-3">
                        <?php if (!empty($user['foto'])): ?>
                            <img src="<?= base_url('uploads/profil/' . $user['foto']) ?>" alt="Foto Profil" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover; border: 3px solid var(--accent-cyan);">
                        <?php else: ?>
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px; background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));">
                                <i class="fas fa-user fa-3x text-white"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <h5 class="fw-bold mb-1"><?= esc($user['nama']) ?></h5>
                    <p class="text-secondary mb-3"><?= esc($user['email']) ?></p>
                    <span class="badge mb-4" style="background: rgba(0, 212, 170, 0.2); color: var(--accent-cyan);">
                        <i class="fas fa-hand-holding-heart me-1"></i>Donatur
                    </span>

                    <hr style="border-color: var(--border-color);">

                    <!-- Upload Foto Form -->
                    <form action="<?= base_url('donatur/profil/foto') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Ubah Foto Profil</label>
                            <input type="file" name="foto" class="form-control form-control-sm" accept="image/*" onchange="previewImage(this)">
                            <small class="text-secondary">Maks. 2MB (JPG, PNG, GIF)</small>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100 mb-2">
                            <i class="fas fa-upload me-1"></i>Upload Foto
                        </button>
                    </form>

                    <?php if (!empty($user['foto'])): ?>
                        <a href="<?= base_url('donatur/profil/foto/delete') ?>" class="btn btn-outline-danger btn-sm w-100" onclick="return confirm('Hapus foto profil?')">
                            <i class="fas fa-trash me-1"></i>Hapus Foto
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Form Edit Profil -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-user me-2 text-secondary"></i>Informasi Profil</h6>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('donatur/profil/update') ?>" method="post">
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
                                <label class="form-label">Bergabung Sejak</label>
                                <input type="text" class="form-control" value="<?= date('d F Y', strtotime($user['created_at'])) ?>" disabled>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="3"><?= esc($user['alamat'] ?? '') ?></textarea>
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

            <!-- Ubah Password -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-lock me-2 text-secondary"></i>Ubah Password</h6>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('donatur/profil/password') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Password Lama <span class="text-danger">*</span></label>
                                <input type="password" name="password_lama" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Password Baru <span class="text-danger">*</span></label>
                                <input type="password" name="password_baru" class="form-control" required minlength="6">
                                <small class="text-secondary">Minimal 6 karakter</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                                <input type="password" name="konfirmasi_password" class="form-control" required>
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
    </div>
</div>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Preview logic if needed
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
<?= $this->endSection() ?>