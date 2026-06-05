<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <!-- Header -->
        <div class="row align-items-center mb-4">
            <div class="col-md-6">
                <h2 class="fw-bold mb-1">Riwayat Donasi</h2>
                <p class="text-secondary mb-0">Daftar semua donasi yang telah Anda lakukan</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <div class="stat-box d-inline-block px-4 py-3">
                    <small class="text-secondary d-block">Total Donasi Anda</small>
                    <h4 class="mb-0 fw-bold" style="background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue)); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                        Rp <?= number_format($totalDonasi, 0, ',', '.') ?>
                    </h4>
                </div>
            </div>
        </div>

        <!-- Transaction List -->
        <div class="campaign-card">
            <?php if (empty($transaksi)): ?>
                <div class="card-body p-5 text-center">
                    <i class="fas fa-inbox fa-4x mb-3" style="color: var(--border-color);"></i>
                    <h5 class="text-secondary">Belum ada riwayat donasi</h5>
                    <p class="text-secondary mb-4">Mulai berdonasi untuk membantu sesama</p>
                    <a href="/kampanye" class="btn btn-glow text-white">Lihat Kampanye</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr style="background: var(--bg-secondary);">
                                <th class="py-3 px-4 text-secondary" style="border: none; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Kode Transaksi</th>
                                <th class="py-3 px-4 text-secondary" style="border: none; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Kampanye</th>
                                <th class="py-3 px-4 text-secondary" style="border: none; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Jumlah</th>
                                <th class="py-3 px-4 text-secondary" style="border: none; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Tanggal</th>
                                <th class="py-3 px-4 text-secondary" style="border: none; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Status</th>
                                <th class="py-3 px-4 text-secondary" style="border: none; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transaksi as $t): ?>
                                <tr>
                                    <td class="py-3 px-4" style="border-bottom: 1px solid var(--border-color);">
                                        <code style="background: var(--bg-secondary); color: var(--accent-cyan); padding: 0.3rem 0.6rem; border-radius: 4px;"><?= $t['kode_transaksi'] ?></code>
                                    </td>
                                    <td class="py-3 px-4" style="border-bottom: 1px solid var(--border-color);">
                                        <?= esc(substr($t['kampanye_judul'], 0, 30)) ?>...
                                    </td>
                                    <td class="py-3 px-4 fw-semibold" style="border-bottom: 1px solid var(--border-color); color: var(--accent-cyan);">
                                        Rp <?= number_format($t['jumlah_donasi'], 0, ',', '.') ?>
                                    </td>
                                    <td class="py-3 px-4 text-secondary" style="border-bottom: 1px solid var(--border-color);">
                                        <?= date('d M Y', strtotime($t['tanggal_donasi'])) ?>
                                    </td>
                                    <td class="py-3 px-4" style="border-bottom: 1px solid var(--border-color);">
                                        <?php
                                        $badges = [
                                            'pending' => ['bg' => 'rgba(255, 159, 67, 0.15)', 'color' => '#ff9f43', 'label' => 'Menunggu'],
                                            'berhasil' => ['bg' => 'rgba(0, 212, 170, 0.15)', 'color' => 'var(--accent-cyan)', 'label' => 'Berhasil'],
                                            'gagal' => ['bg' => 'rgba(255, 71, 87, 0.15)', 'color' => '#ff4757', 'label' => 'Gagal']
                                        ];
                                        $badge = $badges[$t['status']];
                                        ?>
                                        <span class="badge" style="background: <?= $badge['bg'] ?>; color: <?= $badge['color'] ?>; padding: 0.4rem 0.8rem;">
                                            <?= $badge['label'] ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-4" style="border-bottom: 1px solid var(--border-color);">
                                        <a href="/riwayat/<?= $t['kode_transaksi'] ?>" class="btn btn-sm" style="background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-secondary);">
                                            <i class="fas fa-eye me-1"></i>Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>