<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin - SIGAP' ?></title>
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
            --sidebar-width: 260px;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--bg-secondary);
            border-right: 1px solid var(--border-color);
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .sidebar-brand a {
            font-weight: 800;
            font-size: 1.4rem;
            text-decoration: none;
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .nav-section {
            padding: 0.5rem 1.5rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-secondary);
            margin-top: 1rem;
        }

        .sidebar .nav-link {
            color: var(--text-secondary);
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            transition: all 0.3s;
            border-left: 3px solid transparent;
            font-weight: 500;
        }

        .sidebar .nav-link:hover {
            color: var(--text-primary);
            background: var(--bg-card);
        }

        .sidebar .nav-link.active {
            color: var(--accent-cyan);
            background: rgba(0, 212, 170, 0.1);
            border-left-color: var(--accent-cyan);
        }

        .sidebar .nav-link i {
            width: 20px;
            margin-right: 12px;
            font-size: 1rem;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        /* Top Bar */
        .top-bar {
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .top-bar h5 {
            font-weight: 600;
            margin: 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Content Area */
        .content-area {
            padding: 2rem;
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
            padding: 1rem 1.25rem;
        }

        .card-header h6 {
            margin: 0;
            font-weight: 600;
        }

        /* Stat Cards */
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 1.5rem;
            transition: all 0.3s;
        }

        .stat-card:hover {
            border-color: var(--accent-blue);
            transform: translateY(-2px);
        }

        .stat-card .icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .stat-card .icon.blue {
            background: rgba(0, 120, 242, 0.15);
            color: var(--accent-blue);
        }

        .stat-card .icon.cyan {
            background: rgba(0, 212, 170, 0.15);
            color: var(--accent-cyan);
        }

        .stat-card .icon.purple {
            background: rgba(145, 71, 255, 0.15);
            color: var(--accent-purple);
        }

        .stat-card .icon.orange {
            background: rgba(255, 159, 67, 0.15);
            color: #ff9f43;
        }

        .stat-card h4 {
            font-weight: 700;
            margin: 0;
        }

        .stat-card p {
            color: var(--text-secondary);
            font-size: 0.85rem;
            margin: 0;
        }

        /* Tables */
        .table {
            color: var(--text-primary);
            margin: 0;
        }

        .table thead th {
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--border-color);
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-secondary);
            padding: 1rem;
        }

        .table tbody td {
            border-bottom: 1px solid var(--border-color);
            padding: 1rem;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: var(--bg-card-hover);
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Badges */
        .badge {
            padding: 0.4rem 0.8rem;
            font-weight: 500;
            border-radius: 6px;
        }

        .badge-success {
            background: rgba(0, 212, 170, 0.15);
            color: var(--accent-cyan);
        }

        .badge-warning {
            background: rgba(255, 159, 67, 0.15);
            color: #ff9f43;
        }

        .badge-danger {
            background: rgba(255, 71, 87, 0.15);
            color: #ff4757;
        }

        .badge-info {
            background: rgba(0, 120, 242, 0.15);
            color: var(--accent-blue);
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
            border: none;
            font-weight: 600;
            padding: 0.6rem 1.25rem;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 120, 242, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--accent-cyan), #00b894);
            border: none;
        }

        .btn-outline-light {
            border-color: var(--border-color);
            color: var(--text-secondary);
        }

        .btn-outline-light:hover {
            background: var(--bg-card-hover);
            border-color: var(--text-secondary);
            color: var(--text-primary);
        }

        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }

        /* Forms */
        .form-control,
        .form-select {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            border-radius: 8px;
            padding: 0.75rem 1rem;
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

        .form-label {
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
        }

        /* Progress */
        .progress {
            height: 6px;
            background: var(--bg-secondary);
            border-radius: 10px;
        }

        .progress-bar {
            background: linear-gradient(90deg, var(--accent-cyan), var(--accent-blue));
            border-radius: 10px;
        }

        /* Alerts */
        .alert {
            border-radius: 12px;
            border: none;
        }

        .alert-success {
            background: rgba(0, 212, 170, 0.15);
            color: var(--accent-cyan);
        }

        .alert-danger {
            background: rgba(255, 71, 87, 0.15);
            color: #ff4757;
        }

        .alert-warning {
            background: rgba(255, 159, 67, 0.15);
            color: #ff9f43;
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
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent-blue);
        }

        /* Code */
        code {
            background: var(--bg-secondary);
            color: var(--accent-cyan);
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            font-size: 0.85rem;
        }

        /* Modal */
        .modal-content {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
        }

        .modal-header {
            border-bottom: 1px solid var(--border-color);
        }

        .modal-footer {
            border-top: 1px solid var(--border-color);
        }

        .btn-close {
            filter: invert(1);
        }

        /* Additional Form Fixes */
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
    <div class="sidebar">
        <div class="sidebar-brand">
            <a href="/admin/dashboard"><i class="fas fa-hands-helping me-2"></i>SIGAP</a>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">Menu Utama</div>
            <a class="nav-link <?= uri_string() == 'admin/dashboard' ? 'active' : '' ?>" href="/admin/dashboard">
                <i class="fas fa-th-large"></i>Dashboard
            </a>

            <div class="nav-section">Kelola Data</div>
            <a class="nav-link <?= strpos(uri_string(), 'admin/kategori') !== false ? 'active' : '' ?>" href="/admin/kategori">
                <i class="fas fa-tags"></i>Kategori
            </a>
            <a class="nav-link <?= strpos(uri_string(), 'admin/kampanye') !== false ? 'active' : '' ?>" href="/admin/kampanye">
                <i class="fas fa-bullhorn"></i>Kampanye
            </a>
            <a class="nav-link <?= strpos(uri_string(), 'admin/pemberi') !== false ? 'active' : '' ?>" href="/admin/pemberi">
                <i class="fas fa-hand-holding-heart"></i>Pemberi Bantuan
            </a>
            <a class="nav-link <?= strpos(uri_string(), 'admin/penerima') !== false ? 'active' : '' ?>" href="/admin/penerima">
                <i class="fas fa-user-friends"></i>Penerima Bantuan
            </a>
            <a class="nav-link <?= strpos(uri_string(), 'admin/penyaluran') !== false ? 'active' : '' ?>" href="/admin/penyaluran">
                <i class="fas fa-hand-holding-usd"></i>Penyaluran
            </a>

            <div class="nav-section">Laporan</div>
            <a class="nav-link <?= strpos(uri_string(), 'admin/laporan') !== false ? 'active' : '' ?>" href="/admin/laporan/donasi">
                <i class="fas fa-chart-line"></i>Laporan
            </a>

            <div class="nav-section">Lainnya</div>
            <a class="nav-link" href="/">
                <i class="fas fa-globe"></i>Lihat Website
            </a>
            <a class="nav-link <?= uri_string() == 'admin/profil' ? 'active' : '' ?>" href="/admin/profil">
                <i class="fas fa-user-cog"></i>Edit Profil
            </a>
            <a class="nav-link" href="/auth/logout">
                <i class="fas fa-sign-out-alt"></i>Logout
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="top-bar d-flex justify-content-between align-items-center">
            <h5><?= $title ?? 'Dashboard' ?></h5>
            <div class="user-info">
                <span class="text-secondary"><?= session()->get('nama') ?></span>
                <div class="user-avatar">
                    <i class="fas fa-user text-white" style="font-size: 14px;"></i>
                </div>
            </div>
        </div>

        <div class="content-area">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show mb-4">
                    <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>