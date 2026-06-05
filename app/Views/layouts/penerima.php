<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard Penerima - SIGAP' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-primary: #121212;
            --bg-secondary: #1e1e1e;
            --bg-card: #252525;
            --text-primary: #ffffff;
            --text-secondary: #a0a0a0;
            --accent-cyan: #00d4aa;
            --accent-blue: #007bff;
            --border-color: #333;
        }

        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .sidebar {
            background: var(--bg-secondary);
            min-height: 100vh;
            border-right: 1px solid var(--border-color);
            position: fixed;
            width: 260px;
            left: 0;
            top: 0;
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .sidebar-brand h4 {
            color: var(--accent-cyan);
            margin: 0;
            font-weight: 700;
        }

        .sidebar-menu {
            padding: 1rem 0;
        }

        .sidebar-menu .nav-link {
            color: var(--text-secondary);
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .sidebar-menu .nav-link:hover,
        .sidebar-menu .nav-link.active {
            color: var(--text-primary);
            background: rgba(0, 212, 170, 0.1);
            border-left-color: var(--accent-cyan);
        }

        .sidebar-menu .nav-link i {
            width: 24px;
            margin-right: 12px;
        }

        .main-content {
            margin-left: 260px;
            min-height: 100vh;
        }

        .top-navbar {
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 1.5rem;
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 1.25rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #00b894, #0056b3);
            transform: translateY(-1px);
        }

        .form-control,
        .form-select {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
        }

        .form-control:focus,
        .form-select:focus {
            background: var(--bg-secondary);
            border-color: var(--accent-cyan);
            color: var(--text-primary);
            box-shadow: 0 0 0 0.2rem rgba(0, 212, 170, 0.25);
        }

        .table-dark {
            --bs-table-bg: transparent;
            --bs-table-hover-bg: rgba(255, 255, 255, 0.05);
        }

        .table-dark th {
            background: var(--bg-secondary);
            border-color: var(--border-color);
            color: var(--text-secondary);
        }

        .table-dark td {
            border-color: var(--border-color);
            vertical-align: middle;
        }

        .user-dropdown .dropdown-menu {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
        }

        .user-dropdown .dropdown-item {
            color: var(--text-secondary);
        }

        .user-dropdown .dropdown-item:hover {
            background: rgba(0, 212, 170, 0.1);
            color: var(--text-primary);
        }

        .alert-success {
            background: rgba(40, 199, 111, 0.15);
            border: 1px solid rgba(40, 199, 111, 0.3);
            color: #28c76f;
        }

        .alert-danger {
            background: rgba(234, 84, 85, 0.15);
            border: 1px solid rgba(234, 84, 85, 0.3);
            color: #ea5455;
        }

        .alert-warning {
            background: rgba(255, 159, 67, 0.15);
            border: 1px solid rgba(255, 159, 67, 0.3);
            color: #ff9f43;
        }

        .alert-info {
            background: rgba(0, 123, 255, 0.15);
            border: 1px solid rgba(0, 123, 255, 0.3);
            color: #007bff;
        }

        /* Form Controls - Fix Readability */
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
            color: #007bff !important;
        }

        .badge.bg-primary {
            background: rgba(0, 120, 242, 0.15) !important;
            color: #007bff !important;
        }

        .badge.bg-secondary {
            background: rgba(160, 160, 160, 0.15) !important;
            color: var(--text-secondary) !important;
        }

        /* Buttons */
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
            border-color: var(--accent-cyan);
            color: var(--accent-cyan);
        }

        .btn-outline-primary:hover {
            background: var(--accent-cyan);
            color: #fff;
        }

        .btn-outline-secondary {
            border-color: var(--border-color);
            color: var(--text-secondary);
        }

        .btn-outline-secondary:hover {
            background: var(--bg-card);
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
            background: var(--bg-card);
            color: var(--text-primary);
        }

        .pagination .page-item.active .page-link {
            background: var(--accent-cyan);
            border-color: var(--accent-cyan);
            color: #fff;
        }

        /* List Group */
        .list-group-item {
            background: var(--bg-card);
            border-color: var(--border-color);
            color: var(--text-primary);
        }

        .list-group-item:hover {
            background: var(--bg-secondary);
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
            border-color: var(--accent-cyan);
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

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h4><i class="fas fa-hand-holding-heart me-2"></i>SIGAP</h4>
            <small class="text-secondary">Panel Penerima</small>
        </div>

        <nav class="sidebar-menu">
            <a href="<?= base_url('penerima/dashboard') ?>" class="nav-link <?= uri_string() == 'penerima/dashboard' ? 'active' : '' ?>">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?= base_url('penerima/bantuan') ?>" class="nav-link <?= uri_string() == 'penerima/bantuan' ? 'active' : '' ?>">
                <i class="fas fa-gift"></i>
                <span>Bantuan Masuk</span>
            </a>
            <a href="<?= base_url('penerima/profil') ?>" class="nav-link <?= uri_string() == 'penerima/profil' ? 'active' : '' ?>">
                <i class="fas fa-user-edit"></i>
                <span>Edit Profil</span>
            </a>

            <hr class="my-3 mx-3" style="border-color: var(--border-color);">

            <a href="<?= base_url('/') ?>" class="nav-link">
                <i class="fas fa-globe"></i>
                <span>Ke Website</span>
            </a>
            <a href="<?= base_url('auth/logout') ?>" class="nav-link text-danger">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <button class="btn btn-link text-white d-lg-none me-3" onclick="toggleSidebar()">
                    <i class="fas fa-bars fa-lg"></i>
                </button>
                <h5 class="mb-0"><?= $title ?? 'Dashboard' ?></h5>
            </div>

            <div class="user-dropdown dropdown">
                <button class="btn btn-link text-white dropdown-toggle text-decoration-none" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-user-circle me-2"></i>
                    <?= esc(session()->get('user_nama')) ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="<?= base_url('penerima/profil') ?>"><i class="fas fa-user me-2"></i>Profil</a></li>
                    <li>
                        <hr class="dropdown-divider" style="border-color: var(--border-color);">
                    </li>
                    <li><a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>

        <!-- Page Content -->
        <div class="p-4">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
    </script>
</body>

</html>