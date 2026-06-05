<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Hero Banner -->
<div class="position-relative" style="height: 400px; overflow: hidden;">
    <?php if ($kampanye['gambar']): ?>
        <img src="/uploads/kampanye/<?= $kampanye['gambar'] ?>" class="w-100 h-100" style="object-fit: cover; filter: brightness(0.4);">
    <?php else: ?>
        <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=1200&h=400&fit=crop" class="w-100 h-100" style="object-fit: cover; filter: brightness(0.4);">
    <?php endif; ?>
    <div class="position-absolute bottom-0 start-0 end-0 p-5" style="background: linear-gradient(transparent, rgba(0,0,0,0.9));">
        <div class="container">
            <span class="badge-category mb-3 d-inline-block"><?= esc($kampanye['nama_kategori']) ?></span>
            <h1 class="fw-bold mb-0"><?= esc($kampanye['judul']) ?></h1>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Description Card -->
            <div class="campaign-card mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-info-circle me-2" style="color: var(--accent-cyan);"></i>Tentang Kampanye</h5>
                    <div class="text-secondary" style="line-height: 1.8;">
                        <?= nl2br(esc((string) $kampanye['deskripsi'])) ?>
                    </div>
                </div>
            </div>

            <!-- Donatur List -->
            <div class="campaign-card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0"><i class="fas fa-users me-2" style="color: var(--accent-cyan);"></i>Donatur (<?= count($donasi) ?>)</h5>
                    </div>
                    <?php if (empty($donasi)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-heart fa-3x mb-3" style="color: var(--border-color);"></i>
                            <p class="text-secondary mb-0">Jadilah donatur pertama!</p>
                        </div>
                    <?php else: ?>
                        <div class="donatur-list">
                            <?php foreach (array_slice($donasi, 0, 10) as $d): ?>
                                <div class="d-flex justify-content-between align-items-center py-3" style="border-bottom: 1px solid var(--border-color);">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                        <div>
                                            <p class="fw-semibold mb-0"><?= $d['is_anonim'] ? 'Orang Baik' : esc($d['donatur_nama']) ?></p>
                                            <small class="text-secondary"><?= date('d M Y, H:i', strtotime($d['tanggal_donasi'])) ?></small>
                                        </div>
                                    </div>
                                    <span class="fw-bold" style="color: var(--accent-cyan);">Rp <?= number_format($d['jumlah_donasi'], 0, ',', '.') ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Penyaluran -->
            <div class="campaign-card">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-hand-holding-usd me-2" style="color: var(--accent-cyan);"></i>Penyaluran Dana</h5>
                    <?php if (empty($penyaluran)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-box-open fa-3x mb-3" style="color: var(--border-color);"></i>
                            <p class="text-secondary mb-0">Belum ada penyaluran dana</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($penyaluran as $p): ?>
                            <div class="d-flex justify-content-between align-items-center py-3" style="border-bottom: 1px solid var(--border-color);">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; background: rgba(0, 212, 170, 0.15);">
                                        <i class="fas fa-check" style="color: var(--accent-cyan);"></i>
                                    </div>
                                    <div>
                                        <p class="fw-semibold mb-0"><?= esc($p['penerima_nama']) ?></p>
                                        <small class="text-secondary"><?= date('d M Y', strtotime($p['tanggal_penyaluran'])) ?></small>
                                    </div>
                                </div>
                                <span class="fw-bold" style="color: var(--accent-cyan);">Rp <?= number_format($p['jumlah_disalurkan'], 0, ',', '.') ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="campaign-card sticky-top" style="top: 100px;">
                <div class="card-body p-4">
                    <!-- Progress -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">Terkumpul</span>
                            <span class="fw-bold" style="color: var(--accent-cyan);"><?= $kampanye['progress'] ?>%</span>
                        </div>
                        <div class="progress-modern mb-3">
                            <div class="progress-bar" style="width: <?= min(100, $kampanye['progress']) ?>%"></div>
                        </div>
                    </div>

                    <!-- Amount -->
                    <h3 class="fw-bold mb-1" style="background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue)); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                        Rp <?= number_format($kampanye['dana_terkumpul'], 0, ',', '.') ?>
                    </h3>
                    <p class="text-secondary mb-4">dari target Rp <?= number_format($kampanye['target_dana'], 0, ',', '.') ?></p>

                    <!-- Stats -->
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div class="stat-box p-3 text-center" style="background: var(--bg-secondary); border-radius: 12px;">
                                <i class="fas fa-users mb-2" style="color: var(--accent-blue);"></i>
                                <p class="fw-bold mb-0"><?= $kampanye['donor_count'] ?></p>
                                <small class="text-secondary">Donatur</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box p-3 text-center" style="background: var(--bg-secondary); border-radius: 12px;">
                                <i class="fas fa-calendar mb-2" style="color: var(--accent-purple);"></i>
                                <p class="fw-bold mb-0"><?= date('d M', strtotime($kampanye['tanggal_selesai'])) ?></p>
                                <small class="text-secondary">Berakhir</small>
                            </div>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    <?php if ($kampanye['status'] === 'aktif'): ?>
                        <?php if (session()->get('isLoggedIn')): ?>
                            <?php if (session()->get('role') === 'penerima'): ?>
                                <!-- Penerima tidak bisa donasi -->
                                <div class="alert mb-3" style="background: rgba(255, 193, 7, 0.15); border: 1px solid rgba(255, 193, 7, 0.3); color: #ffc107;">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <small>Akun penerima bantuan tidak dapat melakukan donasi. Silakan daftar sebagai donatur untuk berdonasi.</small>
                                </div>
                                <a href="/auth/register" class="btn btn-outline-warning w-100">
                                    <i class="fas fa-user-plus me-2"></i>Daftar Sebagai Donatur
                                </a>
                            <?php elseif (session()->get('role') === 'admin'): ?>
                                <!-- Admin tidak bisa donasi -->
                                <button class="btn btn-secondary w-100 btn-lg" disabled>
                                    <i class="fas fa-user-shield me-2"></i>Admin Mode
                                </button>
                            <?php else: ?>
                                <a href="/donasi/<?= $kampanye['id'] ?>" class="btn btn-donate text-white btn-lg w-100">
                                    <i class="fas fa-hand-holding-heart me-2"></i>Donasi Sekarang
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="/auth/login" class="btn btn-donate text-white btn-lg w-100">
                                <i class="fas fa-sign-in-alt me-2"></i>Login untuk Donasi
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <button class="btn btn-secondary w-100 btn-lg" disabled>
                            <i class="fas fa-check-circle me-2"></i>Kampanye Selesai
                        </button>
                    <?php endif; ?>

                    <!-- Share -->
                    <div class="mt-4 pt-4" style="border-top: 1px solid var(--border-color);">
                        <p class="text-secondary small mb-2">Bagikan kampanye ini:</p>
                        <div class="d-flex gap-2">
                            <a href="#" class="btn btn-sm" style="background: var(--bg-secondary); color: var(--text-secondary);">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="btn btn-sm" style="background: var(--bg-secondary); color: var(--text-secondary);">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="btn btn-sm" style="background: var(--bg-secondary); color: var(--text-secondary);">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <a href="#" class="btn btn-sm" style="background: var(--bg-secondary); color: var(--text-secondary);">
                                <i class="fas fa-link"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .badge-category {
        background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
        font-size: 0.8rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
    }
</style>
<?= $this->endSection() ?>