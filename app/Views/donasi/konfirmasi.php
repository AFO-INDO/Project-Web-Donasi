<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="campaign-card">
                    <div class="card-body p-4 text-center">
                        <!-- Status Icon -->
                        <div class="mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 80px; height: 80px; background: rgba(255, 159, 67, 0.15);">
                                <i class="fas fa-clock fa-2x" style="color: #ff9f43;"></i>
                            </div>
                        </div>

                        <h4 class="fw-bold mb-2">Menunggu Pembayaran</h4>
                        <p class="text-secondary mb-4">Silakan selesaikan pembayaran Anda</p>

                        <!-- Transaction Code -->
                        <div class="p-3 rounded-3 mb-4" style="background: var(--bg-secondary);">
                            <small class="text-secondary d-block mb-1">Kode Transaksi</small>
                            <h3 class="fw-bold mb-0" style="color: var(--accent-cyan); letter-spacing: 2px;"><?= $transaksi['kode_transaksi'] ?></h3>
                        </div>

                        <!-- Transaction Details -->
                        <div class="text-start mb-4">
                            <div class="d-flex justify-content-between py-3" style="border-bottom: 1px solid var(--border-color);">
                                <span class="text-secondary">Kampanye</span>
                                <span class="fw-semibold"><?= esc(substr($kampanye['judul'], 0, 25)) ?>...</span>
                            </div>
                            <div class="d-flex justify-content-between py-3" style="border-bottom: 1px solid var(--border-color);">
                                <span class="text-secondary">Jumlah Donasi</span>
                                <span class="fw-bold" style="color: var(--accent-cyan);">Rp <?= number_format($transaksi['jumlah_donasi'], 0, ',', '.') ?></span>
                            </div>
                            <div class="d-flex justify-content-between py-3">
                                <span class="text-secondary">Metode Pembayaran</span>
                                <span class="fw-semibold"><?= esc($transaksi['metode_pembayaran']) ?></span>
                            </div>
                        </div>

                        <!-- Payment Instructions -->
                        <div class="alert-modern p-3 mb-4 text-start" style="border-color: #ff9f43;">
                            <div class="d-flex">
                                <i class="fas fa-info-circle me-2 mt-1" style="color: #ff9f43;"></i>
                                <div>
                                    <p class="mb-0 small">Transfer sesuai jumlah di atas, lalu upload bukti pembayaran untuk verifikasi.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Upload Form -->
                        <?php if ($transaksi['status'] === 'pending'): ?>
                            <form action="/donasi/upload-bukti/<?= $transaksi['kode_transaksi'] ?>" method="POST" enctype="multipart/form-data">
                                <div class="mb-4">
                                    <label class="form-label text-secondary text-start d-block">Upload Bukti Pembayaran</label>
                                    <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*" required style="background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary);">
                                </div>
                                <button type="submit" class="btn btn-lg w-100 mb-3" style="background: linear-gradient(135deg, var(--accent-cyan), #00b894); border: none; color: white;">
                                    <i class="fas fa-upload me-2"></i>Upload Bukti Pembayaran
                                </button>
                            </form>
                        <?php endif; ?>

                        <a href="/riwayat" class="btn btn-outline-light w-100">
                            <i class="fas fa-history me-2"></i>Lihat Riwayat Donasi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>