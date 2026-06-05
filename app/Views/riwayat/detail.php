<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="campaign-card">
                    <div class="card-body p-4">
                        <!-- Status Header -->
                        <?php
                        $statusConfig = [
                            'pending' => ['icon' => 'clock', 'bg' => 'rgba(255, 159, 67, 0.15)', 'color' => '#ff9f43', 'label' => 'Menunggu Verifikasi'],
                            'berhasil' => ['icon' => 'check-circle', 'bg' => 'rgba(0, 212, 170, 0.15)', 'color' => 'var(--accent-cyan)', 'label' => 'Donasi Berhasil'],
                            'gagal' => ['icon' => 'times-circle', 'bg' => 'rgba(255, 71, 87, 0.15)', 'color' => '#ff4757', 'label' => 'Donasi Gagal']
                        ];
                        $status = $statusConfig[$transaksi['status']];
                        ?>
                        <div class="text-center mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 80px; height: 80px; background: <?= $status['bg'] ?>;">
                                <i class="fas fa-<?= $status['icon'] ?> fa-2x" style="color: <?= $status['color'] ?>;"></i>
                            </div>
                            <h4 class="fw-bold mb-2"><?= $status['label'] ?></h4>
                            <div class="p-2 rounded-2 d-inline-block" style="background: var(--bg-secondary);">
                                <code style="color: var(--accent-cyan); font-size: 1.1rem; letter-spacing: 1px;"><?= $transaksi['kode_transaksi'] ?></code>
                            </div>
                        </div>

                        <!-- Transaction Details -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between py-3" style="border-bottom: 1px solid var(--border-color);">
                                <span class="text-secondary">Kampanye</span>
                                <a href="/kampanye/<?= $transaksi['kampanye_slug'] ?>" class="fw-semibold text-decoration-none" style="color: var(--accent-cyan);">
                                    <?= esc(substr($transaksi['kampanye_judul'], 0, 20)) ?>...
                                </a>
                            </div>
                            <div class="d-flex justify-content-between py-3" style="border-bottom: 1px solid var(--border-color);">
                                <span class="text-secondary">Jumlah Donasi</span>
                                <span class="fw-bold" style="color: var(--accent-cyan);">Rp <?= number_format($transaksi['jumlah_donasi'], 0, ',', '.') ?></span>
                            </div>
                            <div class="d-flex justify-content-between py-3" style="border-bottom: 1px solid var(--border-color);">
                                <span class="text-secondary">Metode Pembayaran</span>
                                <span class="fw-semibold"><?= esc($transaksi['metode_pembayaran']) ?></span>
                            </div>
                            <div class="d-flex justify-content-between py-3" style="border-bottom: 1px solid var(--border-color);">
                                <span class="text-secondary">Tanggal</span>
                                <span><?= date('d M Y, H:i', strtotime($transaksi['tanggal_donasi'])) ?></span>
                            </div>
                            <?php if ($transaksi['pesan']): ?>
                                <div class="py-3" style="border-bottom: 1px solid var(--border-color);">
                                    <span class="text-secondary d-block mb-2">Pesan/Doa</span>
                                    <p class="mb-0 fst-italic">"<?= esc($transaksi['pesan']) ?>"</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Bukti Pembayaran -->
                        <?php if ($transaksi['bukti_pembayaran']): ?>
                            <div class="mb-4">
                                <p class="text-secondary mb-2">Bukti Pembayaran</p>
                                <div class="rounded-3 overflow-hidden" style="border: 1px solid var(--border-color);">
                                    <img src="/uploads/bukti/<?= $transaksi['bukti_pembayaran'] ?>" class="img-fluid w-100">
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Actions -->
                        <a href="/riwayat" class="btn btn-outline-light w-100">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Riwayat
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>