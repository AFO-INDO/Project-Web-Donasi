<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-secondary mb-0"><?= count($penyaluran) ?> penyaluran tercatat</p>
    </div>
    <a href="/admin/penyaluran/create" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Tambah Penyaluran</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kampanye</th>
                    <th>Penerima</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($penyaluran)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="fas fa-hand-holding-usd fa-3x mb-3" style="color: var(--border-color);"></i>
                            <p class="text-secondary mb-0">Belum ada penyaluran</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($penyaluran as $p): ?>
                        <tr>
                            <td>
                                <span class="text-secondary"><?= date('d M Y', strtotime($p['tanggal_penyaluran'])) ?></span>
                            </td>
                            <td>
                                <p class="fw-semibold mb-0"><?= esc(strlen($p['kampanye_judul']) > 30 ? substr($p['kampanye_judul'], 0, 30) . '...' : $p['kampanye_judul']) ?></p>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; background: rgba(0, 212, 170, 0.15);">
                                        <i class="fas fa-user" style="color: var(--accent-cyan); font-size: 12px;"></i>
                                    </div>
                                    <?= esc($p['penerima_nama']) ?>
                                </div>
                            </td>
                            <td class="fw-bold" style="color: var(--accent-cyan);">Rp <?= number_format($p['jumlah_disalurkan'], 0, ',', '.') ?></td>
                            <td>
                                <?php
                                $status = $p['status'] ?? 'pending';
                                if ($status === 'disetujui'):
                                ?>
                                    <span class="badge bg-success"><i class="fas fa-check me-1"></i>Disetujui</span>
                                <?php elseif ($status === 'ditolak'): ?>
                                    <span class="badge bg-danger"><i class="fas fa-times me-1"></i>Ditolak</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <?php if (($p['status'] ?? 'pending') === 'pending'): ?>
                                        <a href="/admin/penyaluran/approve/<?= $p['id'] ?>" class="btn btn-success" title="Setujui" onclick="return confirm('Setujui penyaluran ini?')">
                                            <i class="fas fa-check"></i>
                                        </a>
                                        <a href="/admin/penyaluran/reject/<?= $p['id'] ?>" class="btn btn-danger" title="Tolak" onclick="return confirm('Tolak penyaluran ini?')">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="/admin/penyaluran/delete/<?= $p['id'] ?>" class="btn btn-outline-danger" title="Hapus" onclick="return confirm('Hapus penyaluran ini?')">
                                        <i class="fas fa-trash"></i>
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
<?= $this->endSection() ?>