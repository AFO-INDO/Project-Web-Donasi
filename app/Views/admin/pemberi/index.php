<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Pemberi Bantuan</h4>
        <p class="text-secondary mb-0">Kelola data pemberi bantuan / donatur</p>
    </div>
    <a href="/admin/pemberi/create" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Tambah Pemberi
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon cyan me-3">
                    <i class="fas fa-user-check"></i>
                </div>
                <div>
                    <h4><?= count(array_filter($pemberi, fn($p) => $p['status'] === 'terverifikasi')) ?></h4>
                    <p>Terverifikasi</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon orange me-3">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <h4><?= count(array_filter($pemberi, fn($p) => $p['status'] === 'pending')) ?></h4>
                    <p>Menunggu Verifikasi</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon blue me-3">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h4><?= count($pemberi) ?></h4>
                    <p>Total Pemberi</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="mb-0"><i class="fas fa-list me-2 text-secondary"></i>Daftar Pemberi Bantuan</h6>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. Telepon</th>
                    <th>Pekerjaan</th>
                    <th>Total Donasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pemberi)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-secondary">
                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                            Belum ada data pemberi bantuan
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pemberi as $p): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px; background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));">
                                        <i class="fas fa-user text-white" style="font-size: 12px;"></i>
                                    </div>
                                    <?= esc($p['nama']) ?>
                                </div>
                            </td>
                            <td><?= esc($p['email']) ?></td>
                            <td><?= esc($p['no_telepon'] ?? '-') ?></td>
                            <td><?= esc($p['pekerjaan'] ?? '-') ?></td>
                            <td>
                                <span class="fw-bold" style="color: var(--accent-cyan);">
                                    Rp <?= number_format($p['total_donasi'], 0, ',', '.') ?>
                                </span>
                                <small class="text-secondary d-block"><?= $p['jumlah_donasi'] ?> kali</small>
                            </td>
                            <td>
                                <?php
                                $badges = [
                                    'pending'       => 'badge-warning',
                                    'terverifikasi' => 'badge-success',
                                    'ditolak'       => 'badge-danger',
                                ];
                                $labels = [
                                    'pending'       => 'Pending',
                                    'terverifikasi' => 'Terverifikasi',
                                    'ditolak'       => 'Ditolak',
                                ];
                                ?>
                                <span class="badge <?= $badges[$p['status']] ?>"><?= $labels[$p['status']] ?></span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <?php if ($p['status'] === 'pending'): ?>
                                        <a href="/admin/pemberi/verify/<?= $p['id'] ?>" class="btn btn-sm btn-success" title="Verifikasi" onclick="return confirm('Verifikasi pemberi bantuan ini?')">
                                            <i class="fas fa-check"></i>
                                        </a>
                                        <a href="/admin/pemberi/reject/<?= $p['id'] ?>" class="btn btn-sm btn-danger" title="Tolak" onclick="return confirm('Tolak pemberi bantuan ini?')">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="/admin/pemberi/edit/<?= $p['id'] ?>" class="btn btn-sm btn-outline-light" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($p['jumlah_donasi'] == 0): ?>
                                        <a href="/admin/pemberi/delete/<?= $p['id'] ?>" class="btn btn-sm btn-outline-light" title="Hapus" onclick="return confirm('Hapus pemberi bantuan ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php endif; ?>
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