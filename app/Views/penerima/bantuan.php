<?= $this->extend('layouts/penerima') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Bantuan Masuk</h4>
        <p class="text-secondary mb-0">Daftar semua bantuan yang telah Anda terima</p>
    </div>
    <div class="text-end">
        <div class="p-3 rounded" style="background: var(--bg-card); border: 1px solid var(--border-color);">
            <small class="text-secondary d-block">Total Bantuan Disetujui</small>
            <h5 class="fw-bold mb-0" style="color: var(--accent-cyan);">Rp <?= number_format($totalBantuan, 0, ',', '.') ?></h5>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: rgba(40, 199, 111, 0.2);">
                        <i class="fas fa-check-circle fa-lg" style="color: #28c76f;"></i>
                    </div>
                    <div>
                        <p class="text-secondary mb-1 small">Bantuan Diterima</p>
                        <h4 class="fw-bold mb-0" style="color: #28c76f;"><?= count($penyaluranList) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: rgba(255, 193, 7, 0.2);">
                        <i class="fas fa-clock fa-lg" style="color: #ffc107;"></i>
                    </div>
                    <div>
                        <p class="text-secondary mb-1 small">Menunggu Persetujuan</p>
                        <h4 class="fw-bold mb-0" style="color: #ffc107;"><?= count($pendingList ?? []) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: rgba(0, 212, 170, 0.2);">
                        <i class="fas fa-wallet fa-lg" style="color: var(--accent-cyan);"></i>
                    </div>
                    <div>
                        <p class="text-secondary mb-1 small">Total Diterima</p>
                        <h4 class="fw-bold mb-0" style="color: var(--accent-cyan);">Rp <?= number_format($totalBantuan, 0, ',', '.') ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($pendingList)): ?>
    <!-- Pending Bantuan -->
    <div class="card mb-4">
        <div class="card-header" style="background: rgba(255, 193, 7, 0.1); border-bottom: 1px solid rgba(255, 193, 7, 0.3);">
            <h6 class="mb-0"><i class="fas fa-clock me-2" style="color: #ffc107;"></i>Menunggu Persetujuan Admin (<?= count($pendingList) ?>)</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kampanye</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($pendingList as $p): ?>
                            <tr>
                                <td class="text-secondary"><?= $no++ ?></td>
                                <td>
                                    <span class="text-secondary"><?= date('d M Y', strtotime($p['created_at'])) ?></span>
                                </td>
                                <td>
                                    <span><?= esc(strlen($p['kampanye_judul']) > 30 ? substr($p['kampanye_judul'], 0, 30) . '...' : $p['kampanye_judul']) ?></span>
                                </td>
                                <td class="fw-bold" style="color: var(--accent-cyan);">Rp <?= number_format($p['jumlah_disalurkan'], 0, ',', '.') ?></td>
                                <td><span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Pending</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Approved Bantuan List -->
<div class="card">
    <div class="card-header" style="background: rgba(40, 199, 111, 0.1); border-bottom: 1px solid rgba(40, 199, 111, 0.3);">
        <h6 class="mb-0"><i class="fas fa-check-circle me-2" style="color: #28c76f;"></i>Bantuan Diterima (<?= count($penyaluranList) ?>)</h6>
    </div>
    <div class="card-body">
        <?php if (empty($penyaluranList)): ?>
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-4x text-secondary mb-3"></i>
                <h5 class="text-secondary">Belum Ada Bantuan</h5>
                <p class="text-secondary mb-0">Bantuan yang sudah diterima akan muncul di sini.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($penyaluranList as $p): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                            <?php if (!empty($p['bukti_penyaluran'])): ?>
                                <img src="<?= base_url('uploads/penyaluran/' . $p['bukti_penyaluran']) ?>" class="card-img-top" alt="Bukti Penyaluran" style="height: 180px; object-fit: cover;">
                            <?php else: ?>
                                <div class="card-img-top d-flex align-items-center justify-content-center" style="height: 180px; background: var(--bg-card);">
                                    <i class="fas fa-image fa-3x text-secondary"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body">
                                <h6 class="card-title mb-2"><?= esc(strlen($p['kampanye_judul']) > 35 ? substr($p['kampanye_judul'], 0, 35) . '...' : $p['kampanye_judul']) ?></h6>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-secondary small">
                                        <i class="fas fa-calendar me-1"></i><?= date('d M Y', strtotime($p['tanggal_penyaluran'])) ?>
                                    </span>
                                    <span class="badge bg-success"><i class="fas fa-check me-1"></i>Diterima</span>
                                </div>
                                <h5 class="fw-bold mb-2" style="color: var(--accent-cyan);">Rp <?= number_format($p['jumlah_disalurkan'], 0, ',', '.') ?></h5>
                                <?php if (!empty($p['keterangan'])): ?>
                                    <p class="text-secondary small mb-0"><?= esc($p['keterangan']) ?></p>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($p['bukti_penyaluran'])): ?>
                                <div class="card-footer" style="background: transparent; border-top: 1px solid var(--border-color);">
                                    <a href="<?= base_url('uploads/penyaluran/' . $p['bukti_penyaluran']) ?>" target="_blank" class="btn btn-sm btn-outline-light w-100">
                                        <i class="fas fa-image me-2"></i>Lihat Bukti Penyaluran
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>