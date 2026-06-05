<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- Tab Navigation -->
<div class="mb-4">
    <div class="d-flex gap-2">
        <a href="/admin/laporan/donasi" class="btn btn-outline-light">
            <i class="fas fa-donate me-2"></i>Laporan Donasi
        </a>
        <a href="/admin/laporan/penyaluran" class="btn btn-primary">
            <i class="fas fa-hand-holding-usd me-2"></i>Laporan Penyaluran
        </a>
    </div>
</div>

<!-- Filter Card -->
<div class="card mb-4">
    <div class="card-body p-4">
        <form action="/admin/laporan/penyaluran" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control" value="<?= $filters['start_date'] ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="end_date" class="form-control" value="<?= $filters['end_date'] ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter me-2"></i>Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Summary -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon cyan me-3">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div>
                    <p>Total Penyaluran</p>
                    <h4>Rp <?= number_format($total, 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon purple me-3">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div>
                    <p>Jumlah Penyaluran</p>
                    <h4><?= count($penyaluran) ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon orange me-3">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <p>Penerima Terbantu</p>
                    <h4><?= count(array_unique(array_column($penyaluran, 'penerima_id'))) ?></h4>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="fas fa-list me-2 text-secondary"></i>Detail Penyaluran</h6>
        <div class="btn-group">
            <a href="/admin/laporan/penyaluran/print?start_date=<?= $filters['start_date'] ?>&end_date=<?= $filters['end_date'] ?>" target="_blank" class="btn btn-sm btn-outline-light">
                <i class="fas fa-print me-1"></i>Cetak
            </a>
            <a href="/admin/laporan/penyaluran/export?start_date=<?= $filters['start_date'] ?>&end_date=<?= $filters['end_date'] ?>" class="btn btn-sm btn-success">
                <i class="fas fa-file-excel me-1"></i>Export Excel
            </a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kampanye</th>
                    <th>Penerima</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($penyaluran)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="fas fa-inbox fa-3x mb-3" style="color: var(--border-color);"></i>
                            <p class="text-secondary mb-0">Tidak ada data untuk filter yang dipilih</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($penyaluran as $p): ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($p['tanggal_penyaluran'])) ?></td>
                            <td><?= esc(substr($p['kampanye_judul'], 0, 30)) ?>...</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; background: rgba(0, 212, 170, 0.15);">
                                        <i class="fas fa-user" style="color: var(--accent-cyan); font-size: 12px;"></i>
                                    </div>
                                    <?= esc($p['penerima_nama']) ?>
                                </div>
                            </td>
                            <td class="fw-bold" style="color: var(--accent-cyan);">Rp <?= number_format($p['jumlah_disalurkan'], 0, ',', '.') ?></td>
                            <td class="text-secondary"><?= esc(substr($p['keterangan'] ?? '-', 0, 30)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>