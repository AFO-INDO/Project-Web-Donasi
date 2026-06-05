<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'SIGAP' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #121212;
            --bg-secondary: #1a1a1a;
            --bg-card: #202020;
            --bg-card-hover: #2a2a2a;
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
            background-color: var(--bg-primary);
            color: var(--text-primary);
        }

        /* Navbar */
        .navbar {
            background: rgba(18, 18, 18, 0.95) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-link {
            color: var(--text-secondary) !important;
            font-weight: 500;
            transition: all 0.3s;
            padding: 0.5rem 1rem !important;
        }

        .nav-link:hover {
            color: var(--text-primary) !important;
        }

        .btn-glow {
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
            border: none;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .btn-glow:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 120, 242, 0.4);
        }

        /* Cards */
        .campaign-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .campaign-card:hover {
            transform: translateY(-8px);
            border-color: var(--accent-blue);
            box-shadow: 0 20px 40px rgba(0, 120, 242, 0.2);
        }

        .campaign-card .card-img {
            height: 200px;
            object-fit: cover;
            transition: transform 0.4s;
        }

        .campaign-card:hover .card-img {
            transform: scale(1.05);
        }

        .campaign-card .card-body {
            padding: 1.5rem;
        }

        .campaign-card .badge-category {
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
            font-size: 0.75rem;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
        }

        /* Progress Bar */
        .progress-modern {
            height: 6px;
            background: var(--bg-secondary);
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-modern .progress-bar {
            background: linear-gradient(90deg, var(--accent-cyan), var(--accent-blue));
            border-radius: 10px;
        }

        /* Category Cards */
        .category-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: var(--text-primary);
        }

        .category-card:hover {
            background: var(--bg-card-hover);
            border-color: var(--accent-cyan);
            transform: translateY(-4px);
            color: var(--text-primary);
        }

        .category-card i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, rgba(0, 120, 242, 0.1), rgba(145, 71, 255, 0.1));
            border-bottom: 1px solid var(--border-color);
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.1;
        }

        .hero-title span {
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Stats */
        .stat-box {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
        }

        .stat-box h3 {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Footer */
        .footer {
            background: var(--bg-secondary);
            border-top: 1px solid var(--border-color);
            padding: 3rem 0;
        }

        /* Buttons */
        .btn-donate {
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));
            border: none;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
            border-radius: 8px;
            width: 100%;
            transition: all 0.3s;
        }

        .btn-donate:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 30px rgba(0, 212, 170, 0.3);
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent-blue);
        }

        /* Alert */
        .alert-modern {
            background: var(--bg-card);
            border: 1px solid var(--accent-cyan);
            border-radius: 12px;
            color: var(--text-primary);
        }

        /* Dropdown */
        .dropdown-menu {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
        }

        .dropdown-item {
            color: var(--text-secondary);
            transition: all 0.2s;
        }

        .dropdown-item:hover {
            background: var(--bg-card-hover);
            color: var(--text-primary);
        }

        .dropdown-divider {
            border-color: var(--border-color);
        }

        /* Form Controls - Fix Readability */
        .form-control,
        .form-select {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            border-radius: 8px;
        }

        .form-control:focus,
        .form-select:focus {
            background: var(--bg-secondary);
            border-color: var(--accent-blue);
            color: var(--text-primary);
            box-shadow: 0 0 0 3px rgba(0, 120, 242, 0.1);
        }

        .form-control::placeholder {
            color: var(--text-secondary);
        }

        .form-control:disabled,
        .form-select:disabled {
            background: var(--bg-card);
            color: var(--text-secondary);
        }

        .form-select option {
            background: var(--bg-secondary);
            color: var(--text-primary);
        }

        .form-label {
            color: var(--text-secondary);
            font-weight: 500;
        }

        .form-check-input {
            background-color: var(--bg-secondary);
            border-color: var(--border-color);
        }

        .form-check-input:checked {
            background-color: var(--accent-cyan);
            border-color: var(--accent-cyan);
        }

        .form-check-label {
            color: var(--text-secondary);
        }

        /* Input Group */
        .input-group-text {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
        }

        /* Tables */
        .table {
            color: var(--text-primary);
        }

        .table thead th {
            background: var(--bg-secondary);
            color: var(--text-secondary);
            border-color: var(--border-color);
        }

        .table tbody td {
            border-color: var(--border-color);
            color: var(--text-primary);
        }

        .table-hover tbody tr:hover {
            background: var(--bg-card-hover);
            color: var(--text-primary);
        }

        /* Table Dark Override */
        .table-dark {
            --bs-table-bg: transparent;
            --bs-table-hover-bg: rgba(255, 255, 255, 0.05);
            --bs-table-color: var(--text-primary);
        }

        .table-dark th {
            background: var(--bg-secondary);
            border-color: var(--border-color);
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-dark td {
            border-color: var(--border-color);
            vertical-align: middle;
            color: var(--text-primary);
        }

        /* Cards */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-primary);
        }

        .card-body {
            color: var(--text-primary);
        }

        .card-title {
            color: var(--text-primary);
        }

        .card-text {
            color: var(--text-secondary);
        }

        /* Breadcrumb */
        .breadcrumb {
            background: transparent;
        }

        .breadcrumb-item a {
            color: var(--accent-cyan);
        }

        .breadcrumb-item.active {
            color: var(--text-secondary);
        }

        .breadcrumb-item+.breadcrumb-item::before {
            color: var(--text-secondary);
        }

        /* Badges */
        .badge {
            font-weight: 500;
        }

        .badge.bg-success,
        .badge-success {
            background: rgba(0, 212, 170, 0.15) !important;
            color: var(--accent-cyan) !important;
        }

        .badge.bg-warning,
        .badge-warning {
            background: rgba(255, 159, 67, 0.15) !important;
            color: #ff9f43 !important;
        }

        .badge.bg-danger,
        .badge-danger {
            background: rgba(255, 71, 87, 0.15) !important;
            color: #ff4757 !important;
        }

        .badge.bg-info,
        .badge-info {
            background: rgba(0, 120, 242, 0.15) !important;
            color: var(--accent-blue) !important;
        }

        .badge.bg-primary {
            background: rgba(0, 120, 242, 0.15) !important;
            color: var(--accent-blue) !important;
        }

        .badge.bg-secondary {
            background: rgba(160, 160, 160, 0.15) !important;
            color: var(--text-secondary) !important;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
            border: none;
        }

        .btn-success {
            background: linear-gradient(135deg, var(--accent-cyan), #00b894);
            border: none;
        }

        .btn-warning {
            background: linear-gradient(135deg, #ff9f43, #f39c12);
            border: none;
            color: #fff;
        }

        .btn-warning:hover {
            color: #fff;
        }

        .btn-danger {
            background: linear-gradient(135deg, #ff4757, #c0392b);
            border: none;
        }

        .btn-outline-primary {
            border-color: var(--accent-blue);
            color: var(--accent-blue);
        }

        .btn-outline-primary:hover {
            background: var(--accent-blue);
            color: #fff;
        }

        .btn-outline-secondary {
            border-color: var(--border-color);
            color: var(--text-secondary);
        }

        .btn-outline-secondary:hover {
            background: var(--bg-card-hover);
            color: var(--text-primary);
            border-color: var(--text-secondary);
        }

        .btn-outline-danger {
            border-color: #ff4757;
            color: #ff4757;
        }

        .btn-outline-danger:hover {
            background: #ff4757;
            color: #fff;
        }

        /* Alerts */
        .alert-success {
            background: rgba(0, 212, 170, 0.15);
            border: 1px solid rgba(0, 212, 170, 0.3);
            color: var(--accent-cyan);
        }

        .alert-danger {
            background: rgba(255, 71, 87, 0.15);
            border: 1px solid rgba(255, 71, 87, 0.3);
            color: #ff4757;
        }

        .alert-warning {
            background: rgba(255, 159, 67, 0.15);
            border: 1px solid rgba(255, 159, 67, 0.3);
            color: #ff9f43;
        }

        .alert-info {
            background: rgba(0, 120, 242, 0.15);
            border: 1px solid rgba(0, 120, 242, 0.3);
            color: var(--accent-blue);
        }

        /* Modal */
        .modal-content {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
        }

        .modal-header {
            border-bottom: 1px solid var(--border-color);
            color: var(--text-primary);
        }

        .modal-title {
            color: var(--text-primary);
        }

        .modal-body {
            color: var(--text-primary);
        }

        .modal-footer {
            border-top: 1px solid var(--border-color);
        }

        .btn-close {
            filter: invert(1);
        }

        /* Pagination */
        .pagination .page-link {
            background: var(--bg-card);
            border-color: var(--border-color);
            color: var(--text-secondary);
        }

        .pagination .page-link:hover {
            background: var(--bg-card-hover);
            color: var(--text-primary);
        }

        .pagination .page-item.active .page-link {
            background: var(--accent-blue);
            border-color: var(--accent-blue);
            color: #fff;
        }

        /* List Group */
        .list-group-item {
            background: var(--bg-card);
            border-color: var(--border-color);
            color: var(--text-primary);
        }

        .list-group-item:hover {
            background: var(--bg-card-hover);
        }

        /* Text utilities */
        .text-muted {
            color: var(--text-secondary) !important;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            color: var(--text-primary);
        }

        p {
            color: var(--text-secondary);
        }

        small {
            color: var(--text-secondary);
        }

        /* Textarea */
        textarea.form-control {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
        }

        textarea.form-control:focus {
            background: var(--bg-secondary);
            border-color: var(--accent-blue);
            color: var(--text-primary);
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/"><i class="fas fa-hands-helping me-2"></i>SIGAP</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="/kampanye">Kampanye</a></li>
                </ul>
                <ul class="navbar-nav">
                    <?php if (session()->get('isLoggedIn')): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                                <div class="rounded-circle bg-gradient d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));">
                                    <i class="fas fa-user text-white" style="font-size: 14px;"></i>
                                </div>
                                <?= session()->get('nama') ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <?php if (session()->get('role') === 'admin'): ?>
                                    <li><a class="dropdown-item" href="/admin/dashboard"><i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin</a></li>
                                <?php elseif (session()->get('role') === 'donatur'): ?>
                                    <li><a class="dropdown-item" href="/donatur/dashboard"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                                    <li><a class="dropdown-item" href="/riwayat"><i class="fas fa-history me-2"></i>Riwayat Donasi</a></li>
                                <?php elseif (session()->get('role') === 'penerima'): ?>
                                    <li><a class="dropdown-item" href="/penerima/dashboard"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                                <?php else: ?>
                                    <li><a class="dropdown-item" href="/riwayat"><i class="fas fa-history me-2"></i>Riwayat Donasi</a></li>
                                <?php endif; ?>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="/auth/logout"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="/auth/login">Masuk</a></li>
                        <li class="nav-item ms-2"><a class="btn btn-glow text-white" href="/auth/register">Daftar</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="container mt-3">
            <div class="alert alert-modern alert-dismissible fade show">
                <i class="fas fa-check-circle text-success me-2"></i><?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="container mt-3">
            <div class="alert alert-modern alert-dismissible fade show" style="border-color: #ff4757;">
                <i class="fas fa-exclamation-circle text-danger me-2"></i><?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3" style="background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue)); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent;"><i class="fas fa-hands-helping me-2"></i>SIGAP</h5>
                    <p class="text-secondary">Sistem Informasi Galang Bantuan Padang. Platform donasi terpercaya untuk membantu masyarakat yang membutuhkan.</p>
                </div>
                <div class="col-md-2 mb-4">
                    <h6 class="mb-3">Menu</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="/" class="text-secondary text-decoration-none">Beranda</a></li>
                        <li class="mb-2"><a href="/kampanye" class="text-secondary text-decoration-none">Kampanye</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h6 class="mb-3">Kontak</h6>
                    <p class="text-secondary mb-1"><i class="fas fa-envelope me-2"></i>info@sigap.id</p>
                    <p class="text-secondary mb-1"><i class="fas fa-phone me-2"></i>+62 812 3456 7890</p>
                    <p class="text-secondary"><i class="fas fa-map-marker-alt me-2"></i>Padang, Sumatera Barat</p>
                </div>
                <div class="col-md-3 mb-4">
                    <h6 class="mb-3">Ikuti Kami</h6>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-secondary fs-5"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-secondary fs-5"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-secondary fs-5"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-secondary fs-5"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <hr style="border-color: var(--border-color);">
            <p class="text-center text-secondary mb-0">&copy; <?= date('Y') ?> SIGAP. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>