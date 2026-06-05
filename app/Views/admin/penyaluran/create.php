<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h6><i class="fas fa-hand-holding-usd me-2 text-secondary"></i>Tambah Penyaluran</h6>
            </div>
            <div class="card-body p-4">
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            <?php foreach (session()->getFlashdata('errors') as $e): ?>
                                <li><?= $e ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger mb-4"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>

                <form action="/admin/penyaluran/store" method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="form-label">Kampanye</label>
                        <select name="kampanye_id" class="form-select" id="kampanye" required>
                            <option value="">Pilih Kampanye</option>
                            <?php foreach ($kampanye as $k):
                                $available = $k['dana_terkumpul'] - $k['dana_tersalurkan'];
                                $statusLabel = $k['status'] === 'selesai' ? ' ✓ SELESAI' : '';
                                $statusClass = $k['status'] === 'selesai' ? 'color: #00d4aa;' : '';
                            ?>
                                <option value="<?= $k['id'] ?>" data-available="<?= $available ?>" style="<?= $statusClass ?>">
                                    <?= esc($k['judul']) ?><?= $statusLabel ?> (Tersedia: Rp <?= number_format($available, 0, ',', '.') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-secondary mt-1 d-block">
                            <i class="fas fa-info-circle me-1"></i>Kampanye yang sudah selesai (target tercapai) ditandai dengan ✓
                        </small>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Penerima Bantuan</label>
                        <select name="penerima_id" class="form-select" required>
                            <option value="">Pilih Penerima</option>
                            <?php foreach ($penerima as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= esc($p['nama']) ?> - <?= $p['nik'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (empty($penerima)): ?>
                            <small class="text-danger mt-1 d-block">
                                <i class="fas fa-exclamation-circle me-1"></i>Belum ada penerima terverifikasi.
                                <a href="/admin/penerima" style="color: var(--accent-cyan);">Tambah penerima</a>
                            </small>
                        <?php endif; ?>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Jumlah Disalurkan (Rp)</label>
                        <input type="number" name="jumlah_disalurkan" class="form-control" value="<?= old('jumlah_disalurkan') ?>" placeholder="0" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Tanggal Penyaluran</label>
                        <input type="date" name="tanggal_penyaluran" class="form-control" value="<?= old('tanggal_penyaluran', date('Y-m-d')) ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan penyaluran (opsional)"><?= old('keterangan') ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Bukti Penyaluran</label>
                        <input type="file" name="bukti_penyaluran" class="form-control" accept="image/*">
                        <small class="text-secondary">Format: JPG, PNG. Maksimal 2MB</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Penyaluran
                        </button>
                        <a href="/admin/penyaluran" class="btn btn-outline-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>