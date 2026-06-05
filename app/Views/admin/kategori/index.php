<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-secondary mb-0"><?= count($kategori) ?> kategori terdaftar</p>
    </div>
    <a href="/admin/kategori/create" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Tambah Kategori</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Icon</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($kategori)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="fas fa-tags fa-3x mb-3" style="color: var(--border-color);"></i>
                            <p class="text-secondary mb-0">Belum ada kategori</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($kategori as $i => $k): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <div class="d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(0, 120, 242, 0.15); border-radius: 8px;">
                                    <i class="fas <?= $k['icon'] ?? 'fa-heart' ?>" style="color: var(--accent-blue);"></i>
                                </div>
                            </td>
                            <td class="fw-semibold"><?= esc($k['nama_kategori']) ?></td>
                            <td class="text-secondary"><?= esc(substr($k['deskripsi'] ?? '-', 0, 40)) ?>...</td>
                            <td>
                                <span class="badge <?= $k['is_active'] ? 'badge-success' : 'badge-warning' ?>">
                                    <?= $k['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="/admin/kategori/edit/<?= $k['id'] ?>" class="btn btn-sm btn-outline-light" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="/admin/kategori/delete/<?= $k['id'] ?>" class="btn btn-sm" style="background: rgba(255, 71, 87, 0.15); color: #ff4757;" onclick="return confirm('Yakin ingin menghapus kategori ini?')" title="Hapus">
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