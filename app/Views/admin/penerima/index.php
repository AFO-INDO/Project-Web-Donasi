<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-secondary mb-0"><?= count($penerima) ?> penerima terdaftar</p>
    </div>
    <a href="/admin/penerima/create" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Tambah Penerima</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>No. Telepon</th>
                    <th>Total Bantuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($penerima)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="fas fa-user-friends fa-3x mb-3" style="color: var(--border-color);"></i>
                            <p class="text-secondary mb-0">Belum ada penerima bantuan</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($penerima as $p): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; background: rgba(145, 71, 255, 0.15);">
                                        <i class="fas fa-user" style="color: var(--accent-purple);"></i>
                                    </div>
                                    <div>
                                        <p class="fw-semibold mb-0"><?= esc($p['nama']) ?></p>
                                        <small class="text-secondary"><?= esc(substr($p['alamat'] ?? '', 0, 30)) ?>...</small>
                                    </div>
                                </div>
                            </td>
                            <td><code><?= $p['nik'] ?></code></td>
                            <td><?= $p['no_telepon'] ?? '-' ?></td>
                            <td class="fw-semibold" style="color: var(--accent-cyan);">Rp <?= number_format($p['total_bantuan_diterima'], 0, ',', '.') ?></td>
                            <td>
                                <?php
                                $badges = [
                                    'pending' => ['bg' => 'rgba(255, 159, 67, 0.15)', 'color' => '#ff9f43'],
                                    'terverifikasi' => ['bg' => 'rgba(0, 212, 170, 0.15)', 'color' => 'var(--accent-cyan)'],
                                    'ditolak' => ['bg' => 'rgba(255, 71, 87, 0.15)', 'color' => '#ff4757']
                                ];
                                $badge = $badges[$p['status_verifikasi']];
                                ?>
                                <span class="badge" style="background: <?= $badge['bg'] ?>; color: <?= $badge['color'] ?>;">
                                    <?= ucfirst($p['status_verifikasi']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <?php if ($p['status_verifikasi'] === 'pending'): ?>
                                        <a href="/admin/penerima/verify/<?= $p['id'] ?>" class="btn btn-sm" style="background: rgba(0, 212, 170, 0.15); color: var(--accent-cyan);" title="Verifikasi">
                                            <i class="fas fa-check"></i>
                                        </a>
                                        <a href="/admin/penerima/reject/<?= $p['id'] ?>" class="btn btn-sm" style="background: rgba(255, 71, 87, 0.15); color: #ff4757;" title="Tolak">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="/admin/penerima/edit/<?= $p['id'] ?>" class="btn btn-sm btn-outline-light" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="/admin/penerima/delete/<?= $p['id'] ?>" class="btn btn-sm" style="background: rgba(255, 71, 87, 0.15); color: #ff4757;" onclick="return confirm('Yakin ingin menghapus penerima ini?')" title="Hapus">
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