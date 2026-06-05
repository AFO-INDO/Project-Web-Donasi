<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIGAP</title>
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
            display: flex;
            align-items: center;
        }

        .login-container {
            max-width: 1000px;
            margin: auto;
        }

        .login-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            overflow: hidden;
        }

        .brand-side {
            background: linear-gradient(135deg, rgba(0, 120, 242, 0.3), rgba(145, 71, 255, 0.3));
            position: relative;
        }

        .brand-side::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url('https://images.unsplash.com/photo-1593113598332-cd288d649433?w=600&h=800&fit=crop') center/cover;
            opacity: 0.3;
        }

        .brand-content {
            position: relative;
            z-index: 1;
        }

        .form-control,
        .form-select {
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            padding: 0.8rem 1rem;
            border-radius: 10px;
        }

        .form-control:focus,
        .form-select:focus {
            background: var(--bg-primary);
            border-color: var(--accent-blue);
            color: var(--text-primary);
            box-shadow: 0 0 0 3px rgba(0, 120, 242, 0.2);
        }

        .form-control::placeholder {
            color: var(--text-secondary);
        }

        .form-select option {
            background: var(--bg-primary);
            color: var(--text-primary);
        }

        .input-group-text {
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-right: none;
            color: var(--text-secondary);
        }

        .form-control.with-icon {
            border-left: none;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));
            border: none;
            padding: 0.9rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 212, 170, 0.3);
        }

        .divider {
            display: flex;
            align-items: center;
            color: var(--text-secondary);
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid var(--border-color);
        }

        .divider span {
            padding: 0 1rem;
            font-size: 0.85rem;
        }

        .social-btn {
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            padding: 0.7rem;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .social-btn:hover {
            border-color: var(--accent-blue);
            color: var(--text-primary);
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

        .alert-success {
            background: rgba(0, 212, 170, 0.1);
            border-color: var(--accent-cyan);
            color: var(--accent-cyan);
        }

        /* Role Tabs */
        .role-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 1.5rem;
        }

        .role-tab {
            flex: 1;
            padding: 12px 20px;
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

        .role-tab i {
            display: block;
            font-size: 1.5rem;
            margin-bottom: 5px;
        }

        .role-tab span {
            font-weight: 600;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="login-container">
            <div class="login-card">
                <div class="row g-0">
                    <div class="col-lg-5 brand-side d-none d-lg-flex flex-column justify-content-center p-5">
                        <div class="brand-content text-white">
                            <h1 class="fw-bold mb-3" style="font-size: 2.5rem;">
                                <i class="fas fa-hands-helping me-2"></i>SIGAP
                            </h1>
                            <p class="fs-5 mb-4 opacity-75">Sistem Informasi Galang Bantuan Padang</p>
                            <div class="d-flex align-items-center mb-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; background: rgba(255,255,255,0.2);">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <span>Donasi Aman & Terpercaya</span>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; background: rgba(255,255,255,0.2);">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <span>Laporan Transparan</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; background: rgba(255,255,255,0.2);">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <span>Bersama Bantu Sesama</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="p-5">
                            <div class="text-center mb-4 d-lg-none">
                                <h2 class="fw-bold text-white"><i class="fas fa-hands-helping me-2" style="color: var(--accent-cyan);"></i>SIGAP</h2>
                            </div>
                            <h3 class="fw-bold text-white mb-1">Selamat Datang! 👋</h3>
                            <p class="text-secondary mb-4">Pilih role dan masuk ke akun Anda</p>

                            <?php if (session()->getFlashdata('success')): ?>
                                <div class="alert alert-success mb-4"><?= session()->getFlashdata('success') ?></div>
                            <?php endif; ?>
                            <?php if (session()->getFlashdata('error')): ?>
                                <div class="alert mb-4"><?= session()->getFlashdata('error') ?></div>
                            <?php endif; ?>
                            <?php if (session()->getFlashdata('errors')): ?>
                                <div class="alert mb-4">
                                    <ul class="mb-0 ps-3">
                                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                            <li><?= $error ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <!-- Role Selection Tabs -->
                            <div class="role-tabs">
                                <div class="role-tab active" data-role="donatur" onclick="selectRole('donatur')">
                                    <i class="fas fa-hand-holding-heart"></i>
                                    <span>Donatur</span>
                                </div>
                                <div class="role-tab" data-role="penerima" onclick="selectRole('penerima')">
                                    <i class="fas fa-user-check"></i>
                                    <span>Penerima</span>
                                </div>
                            </div>

                            <form action="/auth/login" method="POST" id="loginForm">
                                <input type="hidden" name="role" id="selectedRole" value="donatur">

                                <div class="mb-3">
                                    <label class="form-label text-secondary small">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" name="email" class="form-control with-icon" placeholder="nama@email.com" value="<?= old('email') ?>" required>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label text-secondary small">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" name="password" class="form-control with-icon" placeholder="Masukkan password" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-login w-100 text-white mb-4">
                                    <i class="fas fa-sign-in-alt me-2"></i>Masuk
                                </button>
                            </form>

                            <div class="divider mb-4"><span>atau</span></div>

                            <div class="row g-2 mb-4">
                                <div class="col-6">
                                    <button class="btn social-btn w-100"><i class="fab fa-google me-2"></i>Google</button>
                                </div>
                                <div class="col-6">
                                    <button class="btn social-btn w-100"><i class="fab fa-facebook me-2"></i>Facebook</button>
                                </div>
                            </div>

                            <p class="text-center text-secondary mb-0" id="registerLink">
                                Belum punya akun? <a href="/auth/register" class="fw-semibold text-decoration-none">Daftar sekarang</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function selectRole(role) {
            // Update hidden input
            document.getElementById('selectedRole').value = role;

            // Update tab styles
            document.querySelectorAll('.role-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelector(`.role-tab[data-role="${role}"]`).classList.add('active');

            // Both roles can register now
            const registerLink = document.getElementById('registerLink');
            registerLink.innerHTML = 'Belum punya akun? <a href="/auth/register" class="fw-semibold text-decoration-none">Daftar sekarang</a>';
        }
    </script>
</body>

</html>