<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="campaign-card text-center p-5">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px; background: rgba(0, 212, 170, 0.15);">
                        <i class="fas fa-check fa-3x" style="color: var(--accent-cyan);"></i>
                    </div>

                    <h2 class="fw-bold mb-3">Pendaftaran Berhasil!</h2>
                    <p class="text-secondary mb-4">
                        Terima kasih telah mendaftar sebagai pemberi bantuan di SIGAP.
                        Data Anda sedang dalam proses verifikasi oleh admin.
                    </p>

                    <div class="alert alert-modern mb-4">
                        <i class="fas fa-info-circle me-2" style="color: var(--accent-cyan);"></i>
                        <small>Setelah diverifikasi, Anda akan mendapatkan akun login dengan password default: <strong>donatur123</strong>. Silakan ganti password setelah login pertama kali.</small>
                    </div>

                    <div class="d-flex gap-2 justify-content-center">
                        <a href="/" class="btn btn-donate text-white">
                            <i class="fas fa-home me-2"></i>Kembali ke Beranda
                        </a>
                        <a href="/kampanye" class="btn btn-outline-light">
                            <i class="fas fa-bullhorn me-2"></i>Lihat Kampanye
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>