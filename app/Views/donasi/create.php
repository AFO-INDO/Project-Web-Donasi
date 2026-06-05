<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <!-- Campaign Info -->
                <div class="campaign-card mb-4">
                    <div class="d-flex align-items-center p-4">
                        <div class="me-3" style="width: 80px; height: 80px; border-radius: 12px; overflow: hidden;">
                            <?php if ($kampanye['gambar']): ?>
                                <img src="/uploads/kampanye/<?= $kampanye['gambar'] ?>" class="w-100 h-100" style="object-fit: cover;">
                            <?php else: ?>
                                <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=100&h=100&fit=crop" class="w-100 h-100" style="object-fit: cover;">
                            <?php endif; ?>
                        </div>
                        <div>
                            <small class="text-secondary">Donasi untuk</small>
                            <h5 class="fw-semibold mb-0"><?= esc($kampanye['judul']) ?></h5>
                        </div>
                    </div>
                </div>

                <!-- Donation Form -->
                <div class="campaign-card">
                    <div class="p-4" style="border-bottom: 1px solid var(--border-color);">
                        <h5 class="fw-bold mb-0"><i class="fas fa-hand-holding-heart me-2" style="color: var(--accent-cyan);"></i>Form Donasi</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if (session()->getFlashdata('errors')): ?>
                            <div class="alert-modern mb-4 p-3" style="border-color: #ff4757;">
                                <ul class="mb-0 ps-3">
                                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                        <li class="text-danger"><?= $error ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="/donasi/store" method="POST">
                            <input type="hidden" name="kampanye_id" value="<?= $kampanye['id'] ?>">

                            <!-- Quick Amount -->
                            <div class="mb-4">
                                <label class="form-label text-secondary">Pilih Nominal</label>
                                <div class="row g-2">
                                    <?php $amounts = [25000, 50000, 100000, 250000, 500000, 1000000]; ?>
                                    <?php foreach ($amounts as $amount): ?>
                                        <div class="col-4">
                                            <button type="button" class="btn w-100 amount-btn" data-amount="<?= $amount ?>" style="background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary); padding: 0.75rem;">
                                                <?= number_format($amount / 1000) ?>rb
                                            </button>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-secondary">Jumlah Donasi (Rp)</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-secondary);">Rp</span>
                                    <input type="number" name="jumlah_donasi" id="jumlah_donasi" class="form-control form-control-lg"
                                        placeholder="Minimal 10.000" min="10000" value="<?= old('jumlah_donasi') ?>" required
                                        style="background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary);">
                                </div>
                                <small class="text-secondary">Minimal donasi Rp 10.000</small>
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-secondary">Metode Pembayaran</label>
                                <select name="metode_pembayaran" class="form-select form-select-lg" required style="background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary);">
                                    <option value="">Pilih metode pembayaran</option>
                                    <optgroup label="Transfer Bank">
                                        <option value="Transfer Bank BCA">Bank BCA</option>
                                        <option value="Transfer Bank Mandiri">Bank Mandiri</option>
                                        <option value="Transfer Bank BNI">Bank BNI</option>
                                        <option value="Transfer Bank BRI">Bank BRI</option>
                                    </optgroup>
                                    <optgroup label="E-Wallet">
                                        <option value="E-Wallet OVO">OVO</option>
                                        <option value="E-Wallet GoPay">GoPay</option>
                                        <option value="E-Wallet Dana">Dana</option>
                                    </optgroup>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-secondary">Pesan/Doa <span class="text-secondary">(opsional)</span></label>
                                <textarea name="pesan" class="form-control" rows="3" placeholder="Tulis pesan atau doa untuk penerima bantuan" style="background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary);"><?= old('pesan') ?></textarea>
                            </div>

                            <div class="mb-4">
                                <div class="form-check">
                                    <input type="checkbox" name="is_anonim" value="1" class="form-check-input" id="anonim" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                                    <label class="form-check-label text-secondary" for="anonim">Sembunyikan nama saya (donasi anonim)</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-donate text-white btn-lg w-100">
                                <i class="fas fa-heart me-2"></i>Lanjutkan Donasi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .amount-btn:hover,
    .amount-btn.active {
        background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue)) !important;
        border-color: transparent !important;
    }
</style>

<script>
    document.querySelectorAll('.amount-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            document.getElementById('jumlah_donasi').value = this.dataset.amount;
        });
    });
</script>
<?= $this->endSection() ?>