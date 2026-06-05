<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <!-- Main Content -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <!-- Campaign Image -->
            <?php if ($kampanye['gambar']): ?>
                <div style="height: 250px; overflow: hidden;">
                    <img src="/uploads/kampanye/<?= $kampanye['gambar'] ?>" class="w-100 h-100" style="object-fit: cover;">
                </div>
            <?php endif; ?>
            <div class="card-body p-4">
                <span class="badge badge-info mb-3"><?= esc($kampanye['nama_kategori']) ?></span>
                <h4 class="fw-bold mb-3"><?= esc($kampanye['judul']) ?></h4>
                <div class="text-secondary" style="line-height: 1.8;">
                    <?= nl2br(esc((string) $kampanye['deskripsi'])) ?>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="d-flex gap-2">
            <a href="/admin/kampanye/edit/<?= $kampanye['id'] ?>" class="btn btn-primary">
                <i class="fas fa-edit me-2"></i>Edit Kampanye
            </a>
            <a href="/admin/penyaluran/kampanye/<?= $kampanye['id'] ?>" class="btn btn-success">
                <i class="fas fa-hand-holding-usd me-2"></i>Kelola Penyaluran
            </a>
            <a href="/admin/kampanye" class="btn btn-outline-light">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Sidebar Stats -->
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-chart-pie me-2 text-secondary"></i>Statistik Kampanye</h6>
            </div>
            <div class="card-body">
                <!-- Progress -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Progress</span>
                        <span class="fw-bold" style="color: var(--accent-cyan);"><?= $progress ?>%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" style="width: <?= min(100, $progress) ?>%"></div>
                    </div>
                </div>

                <!-- Stats Table -->
                <div class="mb-3 pb-3" style="border-bottom: 1px solid var(--border-color);">
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary">Target Dana</span>
                        <span class="fw-semibold">Rp <?= number_format($kampanye['target_dana'], 0, ',', '.') ?></span>
                    </div>
                </div>
                <div class="mb-3 pb-3" style="border-bottom: 1px solid var(--border-color);">
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary">Dana Terkumpul</span>
                        <span class="fw-bold" style="color: var(--accent-cyan);">Rp <?= number_format($kampanye['dana_terkumpul'], 0, ',', '.') ?></span>
                    </div>
                </div>
                <div class="mb-3 pb-3" style="border-bottom: 1px solid var(--border-color);">
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary">Dana Tersalurkan</span>
                        <span class="fw-bold" style="color: var(--accent-purple);">Rp <?= number_format($kampanye['dana_tersalurkan'], 0, ',', '.') ?></span>
                    </div>
                </div>
                <div class="mb-3 pb-3" style="border-bottom: 1px solid var(--border-color);">
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary">Total Donatur</span>
                        <span class="fw-semibold"><?= $donorCount ?> orang</span>
                    </div>
                </div>
                <div class="mb-3 pb-3" style="border-bottom: 1px solid var(--border-color);">
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary">Periode</span>
                        <span><?= date('d M', strtotime($kampanye['tanggal_mulai'])) ?> - <?= date('d M Y', strtotime($kampanye['tanggal_selesai'])) ?></span>
                    </div>
                </div>
                <div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-secondary">Status</span>
                        <?php
                        $badges = [
                            'aktif' => 'badge-success',
                            'selesai' => 'badge-info',
                            'ditutup' => 'badge-danger'
                        ];
                        ?>
                        <span class="badge <?= $badges[$kampanye['status']] ?? 'badge-warning' ?>"><?= ucfirst($kampanye['status']) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row g-3">
            <div class="col-6">
                <div class="stat-card text-center">
                    <div class="icon blue mx-auto mb-2" style="width: 45px; height: 45px;">
                        <i class="fas fa-donate"></i>
                    </div>
                    <h5 class="fw-bold mb-0"><?= $donorCount ?></h5>
                    <small class="text-secondary">Donatur</small>
                </div>
            </div>
            <div class="col-6">
                <div class="stat-card text-center">
                    <div class="icon purple mx-auto mb-2" style="width: 45px; height: 45px;">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h5 class="fw-bold mb-0"><?= $progress ?>%</h5>
                    <small class="text-secondary">Tercapai</small>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>