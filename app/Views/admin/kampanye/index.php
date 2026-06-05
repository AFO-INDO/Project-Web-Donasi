<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-secondary mb-0"><?= count($kampanye) ?> kampanye terdaftar</p>
    </div>
    <a href="/admin/kampanye/create" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Tambah Kampanye</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Kampanye</th>
                    <th>Kategori</th>
                    <th>Target</th>
                    <th>Terkumpul</th>
                    <th>Progress</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($kampanye)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="fas fa-bullhorn fa-3x mb-3" style="color: var(--border-color);"></i>
                            <p class="text-secondary mb-0">Belum ada kampanye</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($kampanye as $k): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="me-3" style="width: 50px; height: 50px; border-radius: 8px; overflow: hidden; background: var(--bg-secondary);">
                                        <?php if ($k['gambar']): ?>
                                            <img src="/uploads/kampanye/<?= $k['gambar'] ?>" class="w-100 h-100" style="object-fit: cover;">
                                        <?php else: ?>
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                                <i class="fas fa-image text-secondary"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <p class="fw-semibold mb-0"><?= esc(substr($k['judul'], 0, 30)) ?>...</p>
                                        <small class="text-secondary"><?= date('d M Y', strtotime($k['tanggal_mulai'])) ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-info"><?= esc($k['nama_kategori']) ?></span></td>
                            <td>Rp <?= number_format($k['target_dana'], 0, ',', '.') ?></td>
                            <td class="fw-semibold" style="color: var(--accent-cyan);">Rp <?= number_format($k['dana_terkumpul'], 0, ',', '.') ?></td>
                            <td>
                                <?php $progress = $k['target_dana'] > 0 ? round(($k['dana_terkumpul'] / $k['target_dana']) * 100) : 0; ?>
                                <div class="d-flex align-items-center">
                                    <div class="progress me-2" style="width: 80px;">
                                        <div class="progress-bar" style="width: <?= min(100, $progress) ?>%"></div>
                                    </div>
                                    <small><?= $progress ?>%</small>
                                </div>
                            </td>
                            <td>
                                <?php
                                $badges = [
                                    'aktif' => 'badge-success',
                                    'selesai' => 'badge-info',
                                    'ditutup' => 'badge-danger'
                                ];
                                ?>
                                <span class="badge <?= $badges[$k['status']] ?? 'badge-warning' ?>"><?= ucfirst($k['status']) ?></span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="/admin/kampanye/show/<?= $k['id'] ?>" class="btn btn-sm btn-outline-light" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="/admin/kampanye/edit/<?= $k['id'] ?>" class="btn btn-sm btn-outline-light" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="/admin/kampanye/delete/<?= $k['id'] ?>" class="btn btn-sm" style="background: rgba(255, 71, 87, 0.15); color: #ff4757;" onclick="return confirm('Yakin ingin menghapus kampanye ini?')" title="Hapus">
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