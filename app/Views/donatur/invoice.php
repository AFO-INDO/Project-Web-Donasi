<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Back Button -->
            <a href="/donatur/dashboard" class="btn btn-outline-light mb-4">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
            </a>

            <!-- Invoice Card -->
            <div class="card" id="invoice-content">
                <div class="card-body p-4 p-md-5">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-start mb-4 pb-4" style="border-bottom: 2px solid var(--border-color);">
                        <div>
                            <h2 class="fw-bold mb-1" style="color: var(--accent-cyan);">SIGAP</h2>
                            <p class="text-secondary mb-0">Sistem Informasi Galang Dana & Penyaluran</p>
                        </div>
                        <div class="text-end">
                            <h4 class="fw-bold mb-1">INVOICE</h4>
                            <p class="mb-0"><code><?= esc($transaksi['kode_transaksi']) ?></code></p>
                        </div>
                    </div>

                    <!-- Status Badge -->
                    <div class="mb-4">
                        <?php if ($transaksi['status'] === 'berhasil'): ?>
                            <span class="badge bg-success px-3 py-2">
                                <i class="fas fa-check-circle me-1"></i>PEMBAYARAN BERHASIL
                            </span>
                        <?php elseif ($transaksi['status'] === 'pending'): ?>
                            <span class="badge bg-warning px-3 py-2">
                                <i class="fas fa-clock me-1"></i>MENUNGGU VERIFIKASI
                            </span>
                        <?php else: ?>
                            <span class="badge bg-danger px-3 py-2">
                                <i class="fas fa-times-circle me-1"></i>PEMBAYARAN GAGAL
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Info Grid -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="p-3 rounded" style="background: var(--bg-secondary);">
                                <h6 class="text-secondary mb-3">Informasi Donatur</h6>
                                <p class="mb-1 fw-semibold"><?= esc($transaksi['donatur_nama']) ?></p>
                                <p class="mb-1 text-secondary"><?= esc($transaksi['donatur_email']) ?></p>
                                <?php if ($transaksi['donatur_telepon']): ?>
                                    <p class="mb-0 text-secondary"><?= esc($transaksi['donatur_telepon']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded" style="background: var(--bg-secondary);">
                                <h6 class="text-secondary mb-3">Detail Transaksi</h6>
                                <p class="mb-1"><span class="text-secondary">Tanggal:</span> <?= date('d F Y, H:i', strtotime($transaksi['tanggal_donasi'])) ?></p>
                                <p class="mb-1"><span class="text-secondary">Metode:</span> <?= esc(ucfirst($transaksi['metode_pembayaran'])) ?></p>
                                <p class="mb-0"><span class="text-secondary">Kategori:</span> <?= esc($transaksi['kategori_nama'] ?? '-') ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Kampanye Info -->
                    <div class="p-3 rounded mb-4" style="background: var(--bg-secondary);">
                        <h6 class="text-secondary mb-2">Donasi untuk Kampanye</h6>
                        <p class="fw-semibold mb-0" style="color: var(--accent-cyan);"><?= esc($transaksi['kampanye_judul']) ?></p>
                    </div>

                    <!-- Amount -->
                    <div class="p-4 rounded text-center mb-4" style="background: linear-gradient(135deg, rgba(0, 212, 170, 0.15), rgba(0, 149, 255, 0.15)); border: 1px solid rgba(0, 212, 170, 0.3);">
                        <p class="text-secondary mb-2">Jumlah Donasi</p>
                        <h2 class="fw-bold mb-0" style="color: var(--accent-cyan);">Rp <?= number_format($transaksi['jumlah_donasi'], 0, ',', '.') ?></h2>
                    </div>

                    <!-- Message -->
                    <?php if ($transaksi['pesan']): ?>
                        <div class="p-3 rounded mb-4" style="background: var(--bg-secondary);">
                            <h6 class="text-secondary mb-2">Pesan</h6>
                            <p class="mb-0 fst-italic">"<?= esc($transaksi['pesan']) ?>"</p>
                        </div>
                    <?php endif; ?>

                    <!-- Footer -->
                    <div class="text-center pt-4" style="border-top: 1px solid var(--border-color);">
                        <p class="text-secondary mb-2">Terima kasih atas donasi Anda!</p>
                        <p class="text-secondary small mb-0">Invoice ini dibuat secara otomatis oleh sistem SIGAP</p>
                    </div>
                </div>
            </div>

            <!-- Print Button -->
            <div class="text-center mt-4">
                <a href="/donatur/invoice/print/<?= $transaksi['kode_transaksi'] ?>" target="_blank" class="btn btn-primary btn-lg">
                    <i class="fas fa-print me-2"></i>Cetak Invoice
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>