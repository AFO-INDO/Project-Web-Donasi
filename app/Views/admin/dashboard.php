<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- Newly Completed Campaign Alert -->
<?php if (!empty($newlyCompleted)): ?>
    <?php foreach ($newlyCompleted as $completed): ?>
        <div class="alert mb-4" style="background: linear-gradient(135deg, rgba(40, 167, 69, 0.2), rgba(0, 212, 255, 0.2)); border: 2px solid #28a745; color: #fff; border-radius: 12px;">
            <div class="d-flex align-items-center">
                <div class="me-3" style="font-size: 2.5rem;">🎉</div>
                <div>
                    <h5 class="mb-1" style="color: #28a745;">Target Tercapai!</h5>
                    <p class="mb-0">Kampanye <strong>"<?= esc($completed['judul']) ?>"</strong> telah mencapai target dana!</p>
                    <small class="text-secondary">
                        Terkumpul: Rp <?= number_format($completed['dana_terkumpul'], 0, ',', '.') ?> /
                        Target: Rp <?= number_format($completed['target_dana'], 0, ',', '.') ?>
                    </small>
                </div>
                <div class="ms-auto">
                    <a href="/admin/kampanye" class="btn btn-success btn-sm">
                        <i class="fas fa-eye me-1"></i>Lihat Kampanye
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon blue me-3">
                    <i class="fas fa-donate"></i>
                </div>
                <div>
                    <p>Total Donasi</p>
                    <h4>Rp <?= number_format($totalDonasi, 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon cyan me-3">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div>
                    <p>Kampanye Aktif</p>
                    <h4><?= $totalKampanyeAktif ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon purple me-3">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <p>Total Donatur</p>
                    <h4><?= $totalDonatur ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon orange me-3">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div>
                    <p>Total Tersalurkan</p>
                    <h4>Rp <?= number_format($totalPenyaluran, 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pending Donations Alert -->
<?php if (!empty($pendingDonations)): ?>
    <div class="alert alert-warning mb-4" style="background: rgba(255, 159, 67, 0.15); border: 1px solid #ff9f43; color: #ff9f43;">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong><?= count($pendingDonations) ?> donasi</strong> menunggu persetujuan Anda
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- Pending Donations -->
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6><i class="fas fa-clock me-2" style="color: #ff9f43;"></i>Donasi Menunggu Persetujuan</h6>
                <span class="badge badge-warning"><?= count($pendingDonations ?? []) ?> pending</span>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Donatur</th>
                            <th>Kampanye</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                            <th>Bukti</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pendingDonations)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-secondary">
                                    <i class="fas fa-check-circle fa-2x mb-2 d-block" style="color: var(--accent-cyan);"></i>
                                    Tidak ada donasi yang menunggu persetujuan
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pendingDonations as $d): ?>
                                <tr>
                                    <td><code><?= $d['kode_transaksi'] ?></code></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));">
                                                <i class="fas fa-user text-white" style="font-size: 12px;"></i>
                                            </div>
                                            <div>
                                                <?= $d['is_anonim'] ? '<span class="text-secondary">Anonim</span>' : esc($d['donatur_nama']) ?>
                                                <small class="d-block text-secondary"><?= esc($d['donatur_email']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= esc(substr($d['kampanye_judul'], 0, 25)) ?>...</td>
                                    <td class="fw-bold" style="color: var(--accent-cyan);">Rp <?= number_format($d['jumlah_donasi'], 0, ',', '.') ?></td>
                                    <td class="text-secondary"><?= date('d M Y H:i', strtotime($d['tanggal_donasi'])) ?></td>
                                    <td>
                                        <?php if ($d['bukti_pembayaran']): ?>
                                            <a href="/uploads/bukti/<?= $d['bukti_pembayaran'] ?>" target="_blank" class="btn btn-sm btn-outline-light">
                                                <i class="fas fa-image"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-secondary">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="/admin/transaksi/approve/<?= $d['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Setujui donasi ini?')">
                                                <i class="fas fa-check"></i>
                                            </a>
                                            <a href="/admin/transaksi/reject/<?= $d['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tolak donasi ini?')">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Transactions -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6><i class="fas fa-history me-2 text-secondary"></i>Transaksi Terbaru (Disetujui)</h6>
                <a href="/admin/laporan/donasi" class="btn btn-sm btn-outline-light">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Donatur</th>
                            <th>Kampanye</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentTransactions)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-secondary">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                    Belum ada transaksi
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentTransactions as $t): ?>
                                <tr>
                                    <td><code><?= $t['kode_transaksi'] ?></code></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; background: var(--bg-secondary);">
                                                <i class="fas fa-user text-secondary" style="font-size: 12px;"></i>
                                            </div>
                                            <?= esc($t['donatur_nama']) ?>
                                        </div>
                                    </td>
                                    <td><?= esc(substr($t['kampanye_judul'], 0, 25)) ?>...</td>
                                    <td class="fw-semibold">Rp <?= number_format($t['jumlah_donasi'], 0, ',', '.') ?></td>
                                    <td>
                                        <?php
                                        $badges = [
                                            'pending' => 'badge-warning',
                                            'berhasil' => 'badge-success',
                                            'gagal' => 'badge-danger'
                                        ];
                                        ?>
                                        <span class="badge <?= $badges[$t['status']] ?>"><?= ucfirst($t['status']) ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Top Campaigns -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h6><i class="fas fa-trophy me-2 text-secondary"></i>Top Kampanye</h6>
            </div>
            <div class="card-body">
                <?php if (empty($topKampanye)): ?>
                    <div class="text-center py-4 text-secondary">
                        <i class="fas fa-bullhorn fa-2x mb-2"></i>
                        <p class="mb-0">Belum ada kampanye</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($topKampanye as $k):
                        $progress = $k['target_dana'] > 0 ? round(($k['dana_terkumpul'] / $k['target_dana']) * 100) : 0;
                    ?>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <p class="fw-semibold mb-1"><?= esc(substr($k['judul'], 0, 30)) ?>...</p>
                                    <small class="text-secondary">Rp <?= number_format($k['dana_terkumpul'], 0, ',', '.') ?></small>
                                </div>
                                <span class="badge badge-info"><?= $progress ?>%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: <?= min(100, $progress) ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Completed Campaigns Section -->
<?php if (!empty($completedCampaigns)): ?>
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6><i class="fas fa-check-circle me-2" style="color: #28a745;"></i>Kampanye Selesai (Target Tercapai)</h6>
                    <span class="badge badge-success"><?= count($completedCampaigns) ?> kampanye</span>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Kampanye</th>
                                <th>Target</th>
                                <th>Terkumpul</th>
                                <th>Progress</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($completedCampaigns as $c):
                                $progress = $c['target_dana'] > 0 ? round(($c['dana_terkumpul'] / $c['target_dana']) * 100) : 0;
                            ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px; background: linear-gradient(135deg, #28a745, #20c997);">
                                                <i class="fas fa-check text-white"></i>
                                            </div>
                                            <div>
                                                <span class="fw-semibold"><?= esc(substr($c['judul'], 0, 35)) ?></span>
                                                <small class="d-block text-secondary">Selesai: <?= date('d M Y', strtotime($c['updated_at'])) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp <?= number_format($c['target_dana'], 0, ',', '.') ?></td>
                                    <td class="fw-bold" style="color: #28a745;">Rp <?= number_format($c['dana_terkumpul'], 0, ',', '.') ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress me-2" style="width: 80px; height: 8px;">
                                                <div class="progress-bar bg-success" style="width: <?= min(100, $progress) ?>%"></div>
                                            </div>
                                            <span class="badge badge-success"><?= $progress ?>%</span>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-success"><i class="fas fa-check me-1"></i>Selesai</span></td>
                                    <td>
                                        <a href="/admin/penyaluran/by-kampanye/<?= $c['id'] ?>" class="btn btn-sm btn-outline-success" title="Kelola Penyaluran">
                                            <i class="fas fa-hand-holding-usd"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Quick Actions -->
<div class="row g-4 mt-2">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6><i class="fas fa-bolt me-2 text-secondary"></i>Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="/admin/kampanye/create" class="btn btn-primary w-100">
                            <i class="fas fa-plus me-2"></i>Kampanye Baru
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="/admin/penerima/create" class="btn btn-success w-100">
                            <i class="fas fa-user-plus me-2"></i>Tambah Penerima
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="/admin/penyaluran/create" class="btn btn-outline-light w-100">
                            <i class="fas fa-hand-holding-usd me-2"></i>Catat Penyaluran
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="/admin/laporan/donasi" class="btn btn-outline-light w-100">
                            <i class="fas fa-file-alt me-2"></i>Lihat Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>