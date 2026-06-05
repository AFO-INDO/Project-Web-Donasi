<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - SIGAP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #121212;
            --bg-card: #1a1a1a;
            --accent-blue: #0078f2;
            --accent-cyan: #00d4aa;
            --accent-purple: #9147ff;
            --accent-orange: #ff9500;
            --text-primary: #ffffff;
            --text-secondary: #a0a0a0;
            --border-color: #333;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: var(--bg-primary);
            min-height: 100vh;
            padding: 2rem 0;
        }

        .register-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            max-width: 550px;
            margin: auto;
        }

        .form-control {
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            padding: 0.8rem 1rem;
            border-radius: 10px;
        }

        .form-control:focus {
            background: var(--bg-primary);
            border-color: var(--accent-blue);
            color: var(--text-primary);
            box-shadow: 0 0 0 3px rgba(0, 120, 242, 0.2);
        }

        .form-control::placeholder {
            color: var(--text-secondary);
        }

        .btn-register {
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));
            border: none;
            padding: 0.9rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 212, 170, 0.3);
        }

        a {
            color: var(--accent-cyan);
        }

        a:hover {
            color: var(--accent-blue);
        }

        .alert {
            background: rgba(255, 71, 87, 0.1);
            border: 1px solid #ff4757;
            color: #ff4757;
            border-radius: 10px;
        }

        .alert-info {
            background: rgba(0, 212, 170, 0.1);
            border: 1px solid var(--accent-cyan);
            color: var(--accent-cyan);
        }

        .brand-header {
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Role Tabs */
        .role-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 1.5rem;
        }

        .role-tab {
            flex: 1;
            padding: 15px 20px;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            background: transparent;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }

        .role-tab:hover {
            border-color: var(--accent-cyan);
            color: var(--text-primary);
        }

        .role-tab.active {
            border-color: var(--accent-cyan);
            background: rgba(0, 212, 170, 0.1);
            color: var(--accent-cyan);
        }

        .role-tab.active.penerima {
            border-color: var(--accent-orange);
            background: rgba(255, 149, 0, 0.1);
            color: var(--accent-orange);
        }

        .role-tab i {
            display: block;
            font-size: 1.8rem;
            margin-bottom: 8px;
        }

        .role-tab span {
            font-weight: 600;
            font-size: 0.95rem;
            display: block;
        }

        .role-tab small {
            font-size: 0.75rem;
            opacity: 0.7;
        }

        .penerima-fields {
            display: none;
        }

        .penerima-fields.show {
            display: block;
        }

        .info-box {
            background: rgba(255, 149, 0, 0.1);
            border: 1px solid rgba(255, 149, 0, 0.3);
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 1rem;
            display: none;
        }

        .info-box.show {
            display: block;
        }

        .info-box i {
            color: var(--accent-orange);
        }

        .info-box p {
            color: var(--text-secondary);
            font-size: 0.85rem;
            margin: 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="text-center mb-4">
            <a href="/" class="text-decoration-none">
                <h2 class="fw-bold brand-header"><i class="fas fa-hands-helping me-2"></i>SIGAP</h2>
            </a>
            <p class="text-secondary">Sistem Informasi Galang Bantuan Padang</p>
        </div>

        <div class="register-card p-4 p-md-5">
            <h3 class="fw-bold text-white mb-1">Buat Akun Baru 🚀</h3>
            <p class="text-secondary mb-4">Pilih jenis akun dan lengkapi data Anda</p>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert mb-4">
                    <ul class="mb-0 ps-3">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert mb-4"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <!-- Role Selection Tabs -->
            <div class="role-tabs">
                <div class="role-tab active" data-role="donatur" onclick="selectRole('donatur')">
                    <i class="fas fa-hand-holding-heart"></i>
                    <span>Donatur</span>
                    <small>Pemberi Bantuan</small>
                </div>
                <div class="role-tab" data-role="penerima" onclick="selectRole('penerima')">
                    <i class="fas fa-user-check"></i>
                    <span>Penerima</span>
                    <small>Penerima Bantuan</small>
                </div>
            </div>

            <!-- Info Box for Penerima -->
            <div class="info-box" id="penerimaInfo">
                <p><i class="fas fa-info-circle me-2"></i>Pendaftaran penerima bantuan memerlukan verifikasi oleh admin. Anda akan dapat login setelah akun diverifikasi.</p>
            </div>

            <form action="/auth/register" method="POST">
                <input type="hidden" name="role" id="selectedRole" value="donatur">

                <div class="mb-3">
                    <label class="form-label text-secondary small">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" value="<?= old('nama') ?>" required>
                </div>

                <!-- NIK Field for Penerima -->
                <div class="penerima-fields" id="nikField">
                    <div class="mb-3">
                        <label class="form-label text-secondary small">NIK (Nomor Induk Kependudukan) <span class="text-danger">*</span></label>
                        <input type="text" name="nik" class="form-control" placeholder="16 digit NIK" value="<?= old('nik') ?>" maxlength="16" pattern="[0-9]{16}">
                        <small class="text-secondary">NIK digunakan untuk verifikasi identitas</small>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary small">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="<?= old('email') ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small">Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary small">No. Telepon <span class="text-danger">*</span></label>
                    <input type="text" name="no_telepon" class="form-control" placeholder="08xxxxxxxxxx" value="<?= old('no_telepon') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary small">Alamat <span class="text-danger">*</span></label>
                    <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap" required><?= old('alamat') ?></textarea>
                </div>

                <!-- Kebutuhan Field for Penerima -->
                <div class="penerima-fields" id="kebutuhanField">
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Kebutuhan/Alasan Membutuhkan Bantuan</label>
                        <textarea name="kebutuhan" class="form-control" rows="3" placeholder="Jelaskan kebutuhan atau alasan Anda membutuhkan bantuan"><?= old('kebutuhan') ?></textarea>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox" class="form-check-input" id="terms" required style="background: var(--bg-primary); border-color: var(--border-color);">
                    <label class="form-check-label text-secondary small" for="terms">
                        Saya setuju dengan <a href="#" class="text-decoration-none">Syarat & Ketentuan</a> dan <a href="#" class="text-decoration-none">Kebijakan Privasi</a>
                    </label>
                </div>

                <button type="submit" class="btn btn-register w-100 text-white mb-4" id="submitBtn">
                    <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                </button>
            </form>

            <p class="text-center text-secondary mb-0">
                Sudah punya akun? <a href="/auth/login" class="fw-semibold text-decoration-none">Masuk</a>
            </p>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function selectRole(role) {
            // Update hidden input
            document.getElementById('selectedRole').value = role;

            // Update tab styles
            document.querySelectorAll('.role-tab').forEach(tab => {
                tab.classList.remove('active', 'penerima');
            });

            const selectedTab = document.querySelector(`.role-tab[data-role="${role}"]`);
            selectedTab.classList.add('active');
            if (role === 'penerima') {
                selectedTab.classList.add('penerima');
            }

            // Toggle penerima fields
            const penerimaFields = document.querySelectorAll('.penerima-fields');
            const penerimaInfo = document.getElementById('penerimaInfo');
            const nikInput = document.querySelector('input[name="nik"]');

            if (role === 'penerima') {
                penerimaFields.forEach(field => field.classList.add('show'));
                penerimaInfo.classList.add('show');
                nikInput.setAttribute('required', 'required');
                document.getElementById('submitBtn').innerHTML = '<i class="fas fa-paper-plane me-2"></i>Ajukan Pendaftaran';
            } else {
                penerimaFields.forEach(field => field.classList.remove('show'));
                penerimaInfo.classList.remove('show');
                nikInput.removeAttribute('required');
                document.getElementById('submitBtn').innerHTML = '<i class="fas fa-user-plus me-2"></i>Daftar Sekarang';
            }
        }
    </script>
</body>

</html>