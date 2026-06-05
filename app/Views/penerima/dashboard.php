<?= $this->extend('layouts/penerima') ?>

<?= $this->section('content') ?>
<!-- Welcome Card -->
<div class="card mb-4" style="background: linear-gradient(135deg, rgba(0, 212, 170, 0.15), rgba(0, 123, 255, 0.1)); border: 1px solid rgba(0, 212, 170, 0.3);">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="fw-bold mb-2">Selamat Datang, <?= esc($user['nama']) ?>!</h4>
                <p class="text-secondary mb-0">
                    Ini adalah dashboard penerima bantuan Anda. Di sini Anda dapat melihat semua bantuan yang telah diterima.
                </p>
            </div>
            <div class="col-md-4 text-end d-none d-md-block">
                <i class="fas fa-hand-holding-heart fa-4x" style="color: var(--accent-cyan); opacity: 0.5;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: rgba(0, 212, 170, 0.2);">
                        <i class="fas fa-wallet fa-lg" style="color: var(--accent-cyan);"></i>
                    </div>
                    <div>
                        <p class="text-secondary mb-1 small">Total Bantuan Diterima</p>
                        <h4 class="fw-bold mb-0" style="color: var(--accent-cyan);">Rp <?= number_format($totalBantuan, 0, ',', '.') ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: rgba(40, 199, 111, 0.2);">
                        <i class="fas fa-check-circle fa-lg" style="color: #28c76f;"></i>
                    </div>
                    <div>
                        <p class="text-secondary mb-1 small">Bantuan Disetujui</p>
                        <h4 class="fw-bold mb-0" style="color: #28c76f;"><?= count($penyaluranList) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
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
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: rgba(0, 123, 255, 0.2);">
                        <i class="fas fa-user-check fa-lg" style="color: var(--accent-blue);"></i>
                    </div>
                    <div>
                        <p class="text-secondary mb-1 small">Status Akun</p>
                        <h4 class="fw-bold mb-0" style="color: var(--accent-blue);">Aktif</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($pendingList)): ?>
    <!-- Pending Bantuan Alert -->
    <div class="alert alert-warning d-flex align-items-center mb-4" role="alert" style="background: rgba(255, 193, 7, 0.15); border: 1px solid rgba(255, 193, 7, 0.3); color: #ffc107;">
        <i class="fas fa-bell fa-lg me-3"></i>
        <div>
            <strong>Pemberitahuan:</strong> Anda memiliki <?= count($pendingList) ?> bantuan yang sedang menunggu persetujuan admin.
        </div>
    </div>
<?php endif; ?>

<!-- Profile Info & Recent Bantuan -->
<div class="row g-4">
    <!-- Profile Info -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-user me-2 text-secondary"></i>Informasi Profil</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <?php if (!empty($user['foto'])): ?>
                        <img src="<?= base_url('uploads/profil/' . $user['foto']) ?>" alt="Foto Profil" class="rounded-circle mb-3" style="width: 80px; height: 80px; object-fit: cover;">
                    <?php else: ?>
                        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));">
                            <i class="fas fa-user fa-2x text-white"></i>
                        </div>
                    <?php endif; ?>
                    <h5 class="fw-bold mb-1"><?= esc($user['nama']) ?></h5>
                    <span class="badge" style="background: rgba(0, 212, 170, 0.2); color: var(--accent-cyan);">Penerima Bantuan</span>
                </div>

                <div class="mb-3">
                    <small class="text-secondary">Email</small>
                    <p class="mb-0"><?= esc($user['email']) ?></p>
                </div>
                <div class="mb-3">
                    <small class="text-secondary">No. Telepon</small>
                    <p class="mb-0"><?= esc($user['no_telepon'] ?? '-') ?></p>
                </div>
                <div class="mb-3">
                    <small class="text-secondary">Alamat</small>
                    <p class="mb-0"><?= esc($user['alamat'] ?? '-') ?></p>
                </div>

                <?php if ($penerima): ?>
                    <div class="mb-3">
                        <small class="text-secondary">NIK</small>
                        <p class="mb-0"><?= esc($penerima['nik'] ?? '-') ?></p>
                    </div>
                <?php endif; ?>

                <a href="<?= base_url('penerima/profil') ?>" class="btn btn-primary w-100">
                    <i class="fas fa-edit me-2"></i>Edit Profil
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Bantuan -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-gift me-2" style="color: #28c76f;"></i>Bantuan Disetujui</h6>
                <a href="<?= base_url('penerima/bantuan') ?>" class="btn btn-sm btn-outline-light">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($penyaluranList)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-secondary mb-3"></i>
                        <p class="text-secondary mb-0">Belum ada bantuan yang disetujui</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kampanye</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recentList = array_slice($penyaluranList, 0, 5);
                                foreach ($recentList as $p):
                                ?>
                                    <tr>
                                        <td class="text-secondary"><?= date('d M Y', strtotime($p['tanggal_penyaluran'])) ?></td>
                                        <td><?= esc(strlen($p['kampanye_judul']) > 25 ? substr($p['kampanye_judul'], 0, 25) . '...' : $p['kampanye_judul']) ?></td>
                                        <td class="fw-bold" style="color: var(--accent-cyan);">Rp <?= number_format($p['jumlah_disalurkan'], 0, ',', '.') ?></td>
                                        <td><span class="badge bg-success"><i class="fas fa-check me-1"></i>Disetujui</span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($pendingList)): ?>
            <!-- Pending Bantuan -->
            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="fas fa-clock me-2" style="color: #ffc107;"></i>Menunggu Persetujuan</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kampanye</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pendingList as $p): ?>
                                    <tr>
                                        <td class="text-secondary"><?= date('d M Y', strtotime($p['created_at'])) ?></td>
                                        <td><?= esc(strlen($p['kampanye_judul']) > 25 ? substr($p['kampanye_judul'], 0, 25) . '...' : $p['kampanye_judul']) ?></td>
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
    </div>
</div>
<?= $this->endSection() ?>