<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- Tab Navigation -->
<div class="mb-4">
    <div class="d-flex gap-2">
        <a href="/admin/laporan/donasi" class="btn btn-primary">
            <i class="fas fa-donate me-2"></i>Laporan Donasi
        </a>
        <a href="/admin/laporan/penyaluran" class="btn btn-outline-light">
            <i class="fas fa-hand-holding-usd me-2"></i>Laporan Penyaluran
        </a>
    </div>
</div>

<!-- Filter Card -->
<div class="card mb-4">
    <div class="card-body p-4">
        <form action="/admin/laporan/donasi" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control" value="<?= $filters['start_date'] ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="end_date" class="form-control" value="<?= $filters['end_date'] ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-select">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($kategori as $k): ?>
                        <option value="<?= $k['id'] ?>" <?= $filters['kategori_id'] == $k['id'] ? 'selected' : '' ?>><?= esc($k['nama_kategori']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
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
                <div class="icon blue me-3">
                    <i class="fas fa-donate"></i>
                </div>
                <div>
                    <p>Total Donasi</p>
                    <h4>Rp <?= number_format($total, 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon cyan me-3">
                    <i class="fas fa-receipt"></i>
                </div>
                <div>
                    <p>Jumlah Transaksi</p>
                    <h4><?= count($transaksi) ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon purple me-3">
                    <i class="fas fa-calculator"></i>
                </div>
                <div>
                    <p>Rata-rata Donasi</p>
                    <h4>Rp <?= count($transaksi) > 0 ? number_format($total / count($transaksi), 0, ',', '.') : 0 ?></h4>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="fas fa-list me-2 text-secondary"></i>Detail Transaksi Donasi</h6>
        <div class="btn-group">
            <a href="/admin/laporan/donasi/print?start_date=<?= $filters['start_date'] ?>&end_date=<?= $filters['end_date'] ?>&kategori_id=<?= $filters['kategori_id'] ?>" target="_blank" class="btn btn-sm btn-outline-light">
                <i class="fas fa-print me-1"></i>Cetak
            </a>
            <a href="/admin/laporan/donasi/export?start_date=<?= $filters['start_date'] ?>&end_date=<?= $filters['end_date'] ?>&kategori_id=<?= $filters['kategori_id'] ?>" class="btn btn-sm btn-success">
                <i class="fas fa-file-excel me-1"></i>Export Excel
            </a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kode</th>
                    <th>Donatur</th>
                    <th>Kampanye</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transaksi)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="fas fa-inbox fa-3x mb-3" style="color: var(--border-color);"></i>
                            <p class="text-secondary mb-0">Tidak ada data untuk filter yang dipilih</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($transaksi as $t): ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($t['tanggal_donasi'])) ?></td>
                            <td><code><?= $t['kode_transaksi'] ?></code></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; background: var(--bg-secondary);">
                                        <i class="fas fa-user text-secondary" style="font-size: 12px;"></i>
                                    </div>
                                    <?= esc($t['donatur_nama']) ?>
                                </div>
                            </td>
                            <td><?= esc(substr($t['kampanye_judul'], 0, 25)) ?>...</td>
                            <td><span class="badge badge-info"><?= esc($t['nama_kategori']) ?></span></td>
                            <td class="fw-bold" style="color: var(--accent-cyan);">Rp <?= number_format($t['jumlah_donasi'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>