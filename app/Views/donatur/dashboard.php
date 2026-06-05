<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Dashboard Donatur</h2>
            <p class="text-secondary mb-0">Selamat datang, <?= esc($user['nama']) ?></p>
        </div>
        <div>
            <a href="/donatur/profil" class="btn btn-outline-light me-2">
                <i class="fas fa-user-edit me-2"></i>Edit Profil
            </a>
            <a href="/kampanye" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Donasi Baru
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card h-100" style="background: linear-gradient(135deg, rgba(0, 212, 170, 0.15), rgba(0, 212, 170, 0.05)); border: 1px solid rgba(0, 212, 170, 0.3);">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: rgba(0, 212, 170, 0.2);">
                            <i class="fas fa-donate fa-lg" style="color: var(--accent-cyan);"></i>
                        </div>
                        <div>
                            <p class="text-secondary mb-1">Total Donasi</p>
                            <h4 class="fw-bold mb-0" style="color: var(--accent-cyan);">Rp <?= number_format($totalDonasi, 0, ',', '.') ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100" style="background: linear-gradient(135deg, rgba(0, 149, 255, 0.15), rgba(0, 149, 255, 0.05)); border: 1px solid rgba(0, 149, 255, 0.3);">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: rgba(0, 149, 255, 0.2);">
                            <i class="fas fa-receipt fa-lg" style="color: var(--accent-blue);"></i>
                        </div>
                        <div>
                            <p class="text-secondary mb-1">Total Transaksi</p>
                            <h4 class="fw-bold mb-0" style="color: var(--accent-blue);"><?= $totalTransaksi ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100" style="background: linear-gradient(135deg, rgba(40, 199, 111, 0.15), rgba(40, 199, 111, 0.05)); border: 1px solid rgba(40, 199, 111, 0.3);">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: rgba(40, 199, 111, 0.2);">
                            <i class="fas fa-check-circle fa-lg" style="color: #28c76f;"></i>
                        </div>
                        <div>
                            <p class="text-secondary mb-1">Donasi Berhasil</p>
                            <h4 class="fw-bold mb-0" style="color: #28c76f;"><?= $berhasilCount ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Donation History -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-history me-2 text-secondary"></i>Riwayat Donasi</h5>
        </div>
        <div class="card-body p-0">
            <?php if (empty($donations)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-secondary mb-3"></i>
                    <p class="text-secondary mb-3">Anda belum memiliki riwayat donasi</p>
                    <a href="/kampanye" class="btn btn-primary">Mulai Berdonasi</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Kampanye</th>
                                <th>Jumlah</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($donations as $d): ?>
                                <tr>
                                    <td><code><?= esc($d['kode_transaksi']) ?></code></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($d['kampanye_gambar']): ?>
                                                <img src="<?= esc($d['kampanye_gambar']) ?>" alt="" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                            <?php endif; ?>
                                            <span><?= esc(substr($d['kampanye_judul'], 0, 30)) ?>...</span>
                                        </div>
                                    </td>
                                    <td class="fw-bold" style="color: var(--accent-cyan);">Rp <?= number_format($d['jumlah_donasi'], 0, ',', '.') ?></td>
                                    <td class="text-secondary"><?= date('d M Y', strtotime($d['tanggal_donasi'])) ?></td>
                                    <td>
                                        <?php
                                        $badges = [
                                            'pending' => ['bg' => 'warning', 'text' => 'Menunggu'],
                                            'berhasil' => ['bg' => 'success', 'text' => 'Berhasil'],
                                            'gagal' => ['bg' => 'danger', 'text' => 'Gagal']
                                        ];
                                        $badge = $badges[$d['status']] ?? $badges['pending'];
                                        ?>
                                        <span class="badge bg-<?= $badge['bg'] ?>"><?= $badge['text'] ?></span>
                                    </td>
                                    <td>
                                        <?php if ($d['status'] === 'berhasil'): ?>
                                            <a href="/donatur/invoice/<?= $d['kode_transaksi'] ?>" class="btn btn-sm btn-outline-light" title="Lihat Invoice">
                                                <i class="fas fa-file-invoice"></i>
                                            </a>
                                        <?php elseif ($d['status'] === 'pending'): ?>
                                            <span class="text-secondary small">Menunggu verifikasi</span>
                                        <?php else: ?>
                                            <span class="text-secondary">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .table-dark {
        --bs-table-bg: transparent;
        --bs-table-hover-bg: rgba(255, 255, 255, 0.05);
    }

    .table-dark th {
        background: var(--bg-secondary);
        border-color: var(--border-color);
        color: var(--text-secondary);
        font-weight: 500;
    }

    .table-dark td {
        border-color: var(--border-color);
        vertical-align: middle;
    }
</style>
<?= $this->endSection() ?>