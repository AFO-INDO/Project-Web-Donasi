<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Header -->
<section class="py-5" style="background: linear-gradient(135deg, rgba(0, 120, 242, 0.1), rgba(145, 71, 255, 0.1)); border-bottom: 1px solid var(--border-color);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="fw-bold mb-2">Semua Kampanye</h1>
                <p class="text-secondary mb-0">Temukan dan dukung kampanye yang sesuai dengan kepedulian Anda</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <span class="text-secondary"><i class="fas fa-bullhorn me-2"></i><?= count($kampanye) ?> kampanye aktif</span>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <?php if (empty($kampanye)): ?>
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-4x mb-3" style="color: var(--border-color);"></i>
                        <h5 class="text-secondary">Belum ada kampanye aktif</h5>
                        <p class="text-secondary">Kampanye baru akan segera hadir</p>
                    </div>
                </div>
            <?php else: ?>
                <?php
                $placeholders = [
                    'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=400&h=250&fit=crop',
                    'https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=400&h=250&fit=crop',
                    'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=400&h=250&fit=crop',
                    'https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=400&h=250&fit=crop',
                    'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?w=400&h=250&fit=crop',
                    'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=400&h=250&fit=crop'
                ];
                foreach ($kampanye as $i => $k):
                ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="campaign-card h-100">
                            <div class="position-relative overflow-hidden" style="height: 200px;">
                                <?php if ($k['gambar']): ?>
                                    <img src="/uploads/kampanye/<?= $k['gambar'] ?>" class="w-100 h-100 card-img" alt="<?= esc($k['judul']) ?>">
                                <?php else: ?>
                                    <img src="<?= $placeholders[$i % 6] ?>" class="w-100 h-100 card-img" alt="Campaign">
                                <?php endif; ?>
                                <div class="position-absolute top-0 start-0 m-3">
                                    <span class="badge-category"><?= esc($k['nama_kategori']) ?></span>
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="fw-semibold mb-3"><?= esc($k['judul']) ?></h5>
                                <div class="progress-modern mb-3">
                                    <div class="progress-bar" style="width: <?= min(100, $k['progress']) ?>%"></div>
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <div>
                                        <small class="text-secondary d-block">Terkumpul</small>
                                        <span class="fw-bold" style="color: var(--accent-cyan);">Rp <?= number_format($k['dana_terkumpul'], 0, ',', '.') ?></span>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-secondary d-block">Target</small>
                                        <span class="fw-semibold">Rp <?= number_format($k['target_dana'], 0, ',', '.') ?></span>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-secondary small"><i class="fas fa-users me-1"></i><?= $k['donor_count'] ?> donatur</span>
                                    <span class="text-secondary small"><i class="fas fa-calendar me-1"></i><?= date('d M', strtotime($k['tanggal_selesai'])) ?></span>
                                </div>
                                <a href="/kampanye/<?= $k['slug'] ?>" class="btn btn-donate text-white">Donasi Sekarang</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>