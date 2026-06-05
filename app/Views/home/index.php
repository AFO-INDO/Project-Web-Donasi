<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Hero Section -->
<section class="hero-section py-5">
    <div class="container">
        <div class="row align-items-center py-5">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <p class="text-uppercase text-secondary mb-2" style="letter-spacing: 3px; font-size: 0.85rem;">Platform Donasi Terpercaya</p>
                <h1 class="hero-title mb-4">Bersama Kita <span>Bantu Sesama</span></h1>
                <p class="text-secondary fs-5 mb-4">SIGAP hadir untuk memudahkan Anda dalam berdonasi dan membantu masyarakat Padang yang membutuhkan. Setiap donasi Anda sangat berarti.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="/kampanye" class="btn btn-glow btn-lg text-white px-4">
                        <i class="fas fa-hand-holding-heart me-2"></i>Mulai Donasi
                    </a>
                    <a href="#kampanye" class="btn btn-outline-light btn-lg px-4">Lihat Kampanye</a>
                </div>

                <!-- Stats -->
                <div class="row mt-5 g-3">
                    <div class="col-4">
                        <div class="stat-box">
                            <h3>500+</h3>
                            <p class="text-secondary mb-0 small">Donatur</p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-box">
                            <h3>50+</h3>
                            <p class="text-secondary mb-0 small">Kampanye</p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-box">
                            <h3>1M+</h3>
                            <p class="text-secondary mb-0 small">Tersalurkan</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?w=600&h=400&fit=crop"
                        class="img-fluid rounded-4 shadow-lg" alt="Hero" style="border: 2px solid var(--border-color);">
                    <div class="position-absolute bottom-0 start-0 m-4 p-3 rounded-3" style="background: rgba(0,0,0,0.8); backdrop-filter: blur(10px);">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-success d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-semibold">Donasi Terverifikasi</p>
                                <small class="text-secondary">100% Aman & Transparan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Campaign Slider -->
<section class="py-5" style="background: var(--bg-secondary);">
    <div class="container">
        <div class="row align-items-center mb-4">
            <div class="col">
                <h2 class="fw-bold mb-0">🔥 Kampanye Unggulan</h2>
            </div>
            <div class="col-auto">
                <a href="/kampanye" class="btn btn-outline-light btn-sm">Lihat Semua <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>

        <?php if (!empty($kampanye)): ?>
            <div class="row">
                <div class="col-lg-8 mb-4">
                    <?php $featured = $kampanye[0]; ?>
                    <div class="campaign-card h-100" style="cursor: pointer;" onclick="window.location='/kampanye/<?= $featured['slug'] ?>'">
                        <div class="position-relative overflow-hidden" style="height: 350px;">
                            <?php if ($featured['gambar']): ?>
                                <img src="/uploads/kampanye/<?= $featured['gambar'] ?>" class="w-100 h-100 card-img" alt="<?= esc($featured['judul']) ?>">
                            <?php else: ?>
                                <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=800&h=400&fit=crop" class="w-100 h-100 card-img" alt="Campaign">
                            <?php endif; ?>
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="badge-category"><?= esc($featured['nama_kategori']) ?></span>
                            </div>
                            <div class="position-absolute bottom-0 start-0 end-0 p-4" style="background: linear-gradient(transparent, rgba(0,0,0,0.9));">
                                <h3 class="fw-bold mb-2"><?= esc($featured['judul']) ?></h3>
                                <div class="progress-modern mb-2">
                                    <div class="progress-bar" style="width: <?= min(100, $featured['progress']) ?>%"></div>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-secondary">Terkumpul <strong class="text-white">Rp <?= number_format($featured['dana_terkumpul'], 0, ',', '.') ?></strong></span>
                                    <span class="fw-bold" style="color: var(--accent-cyan);"><?= $featured['progress'] ?>%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="row g-3">
                        <?php foreach (array_slice($kampanye, 1, 2) as $k): ?>
                            <div class="col-12">
                                <div class="campaign-card" style="cursor: pointer;" onclick="window.location='/kampanye/<?= $k['slug'] ?>'">
                                    <div class="position-relative overflow-hidden" style="height: 160px;">
                                        <?php if ($k['gambar']): ?>
                                            <img src="/uploads/kampanye/<?= $k['gambar'] ?>" class="w-100 h-100 card-img" alt="<?= esc($k['judul']) ?>">
                                        <?php else: ?>
                                            <img src="https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=400&h=200&fit=crop" class="w-100 h-100 card-img" alt="Campaign">
                                        <?php endif; ?>
                                        <div class="position-absolute top-0 start-0 m-2">
                                            <span class="badge-category" style="font-size: 0.65rem;"><?= esc($k['nama_kategori']) ?></span>
                                        </div>
                                    </div>
                                    <div class="card-body py-3">
                                        <h6 class="fw-semibold mb-2"><?= esc(substr($k['judul'], 0, 40)) ?>...</h6>
                                        <div class="progress-modern mb-2">
                                            <div class="progress-bar" style="width: <?= min(100, $k['progress']) ?>%"></div>
                                        </div>
                                        <small class="text-secondary"><?= $k['progress'] ?>% tercapai</small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Kategori Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-2">Kategori Bantuan</h2>
            <p class="text-secondary">Pilih kategori sesuai dengan kepedulian Anda</p>
        </div>
        <div class="row g-3 justify-content-center">
            <?php
            $icons = ['fa-house-damage', 'fa-graduation-cap', 'fa-heartbeat', 'fa-hands-helping', 'fa-building'];
            $images = [
                'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=100&h=100&fit=crop',
                'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=100&h=100&fit=crop',
                'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?w=100&h=100&fit=crop',
                'https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=100&h=100&fit=crop',
                'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=100&h=100&fit=crop'
            ];
            foreach ($kategori as $i => $k):
            ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="/kategori/<?= $k['id'] ?>" class="category-card d-block h-100">
                        <i class="fas <?= $k['icon'] ?? $icons[$i % 5] ?>"></i>
                        <p class="mb-0 small fw-medium"><?= esc($k['nama_kategori']) ?></p>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- All Campaigns -->
<section class="py-5" id="kampanye" style="background: var(--bg-secondary);">
    <div class="container">
        <div class="row align-items-center mb-4">
            <div class="col">
                <h2 class="fw-bold mb-0">Semua Kampanye</h2>
            </div>
            <div class="col-auto">
                <a href="/kampanye" class="btn btn-outline-light btn-sm">Lihat Semua <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>

        <div class="row g-4">
            <?php if (empty($kampanye)): ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-inbox fa-4x text-secondary mb-3"></i>
                    <p class="text-secondary">Belum ada kampanye aktif</p>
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
                foreach (array_slice($kampanye, 0, 6) as $i => $k):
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

<!-- CTA Section -->
<section class="py-5">
    <div class="container">
        <div class="rounded-4 p-5 text-center" style="background: linear-gradient(135deg, rgba(0, 120, 242, 0.2), rgba(145, 71, 255, 0.2)); border: 1px solid var(--border-color);">
            <h2 class="fw-bold mb-3">Ingin Memulai Penggalangan Dana?</h2>
            <p class="text-secondary mb-4">Hubungi kami untuk memulai kampanye penggalangan dana Anda</p>
            <a href="/auth/register" class="btn btn-glow btn-lg text-white px-5">Hubungi Kami</a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>