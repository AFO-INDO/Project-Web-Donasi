<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <a href="/admin/kampanye/show/<?= $kampanye['id'] ?>" class="btn btn-outline-light btn-sm">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Detail Kampanye
    </a>
</div>

<!-- Campaign Summary -->
<div class="card mb-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4"><?= esc($kampanye['judul']) ?></h5>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="icon blue mx-auto mb-2">
                        <i class="fas fa-donate"></i>
                    </div>
                    <p class="text-secondary small mb-1">Dana Terkumpul</p>
                    <h5 class="fw-bold mb-0" style="color: var(--accent-blue);">Rp <?= number_format($kampanye['dana_terkumpul'], 0, ',', '.') ?></h5>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="icon cyan mx-auto mb-2">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <p class="text-secondary small mb-1">Dana Tersalurkan</p>
                    <h5 class="fw-bold mb-0" style="color: var(--accent-cyan);">Rp <?= number_format($kampanye['dana_tersalurkan'], 0, ',', '.') ?></h5>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="icon purple mx-auto mb-2">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <p class="text-secondary small mb-1">Sisa Dana</p>
                    <h5 class="fw-bold mb-0" style="color: var(--accent-purple);">Rp <?= number_format($kampanye['dana_terkumpul'] - $kampanye['dana_tersalurkan'], 0, ',', '.') ?></h5>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Penyaluran History -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="fas fa-history me-2 text-secondary"></i>Riwayat Penyaluran</h6>
        <a href="/admin/penyaluran/create" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-2"></i>Tambah Penyaluran
        </a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Penerima</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($penyaluran)): ?>
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <i class="fas fa-inbox fa-3x mb-3" style="color: var(--border-color);"></i>
                            <p class="text-secondary mb-0">Belum ada penyaluran untuk kampanye ini</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($penyaluran as $p): ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($p['tanggal_penyaluran'])) ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; background: rgba(0, 212, 170, 0.15);">
                                        <i class="fas fa-user" style="color: var(--accent-cyan); font-size: 12px;"></i>
                                    </div>
                                    <?= esc($p['penerima_nama']) ?>
                                </div>
                            </td>
                            <td class="fw-bold" style="color: var(--accent-cyan);">Rp <?= number_format($p['jumlah_disalurkan'], 0, ',', '.') ?></td>
                            <td class="text-secondary"><?= esc($p['keterangan'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>