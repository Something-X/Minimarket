<?php
/**
 * Header Template
 * Template header dengan sidebar navigasi
 */
require_once __DIR__ . '/auth.php';
requireLogin();

$currentUser = getCurrentUser();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $pageTitle ?? 'Dashboard' ?> - Kasir Minimarket
    </title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --sidebar-width: 260px;
        }

        body {
            background-color: #f8fafc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 20px 0;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .sidebar-brand h4 {
            color: white;
            margin: 0;
            font-weight: 600;
        }

        .sidebar-brand small {
            color: rgba(255, 255, 255, 0.7);
            font-size: 12px;
        }

        .nav-section {
            padding: 0 15px;
            margin-bottom: 20px;
        }

        .nav-section-title {
            color: rgba(255, 255, 255, 0.5);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 10px;
            margin-bottom: 10px;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px 30px;
            min-height: 100vh;
        }

        /* Top Navbar */
        .top-navbar {
            background: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-navbar h5 {
            margin: 0;
            color: #1f2937;
            font-weight: 600;
        }

        .user-dropdown .btn {
            background: #f1f5f9;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
        }

        .user-dropdown .btn:hover {
            background: #e2e8f0;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid #e2e8f0;
            padding: 20px 25px;
        }

        .card-body {
            padding: 25px;
        }

        /* Buttons */
        .btn-primary {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        /* Tables */
        .table th {
            background: #f8fafc;
            font-weight: 600;
            color: #64748b;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Forms */
        .form-label {
            font-weight: 500;
            color: #374151;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-brand">
            <h4><i class="bi bi-shop me-2"></i>Minimarket</h4>
            <small>Sistem Kasir Minimarket</small>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Menu Utama</div>
            <nav class="nav flex-column">
                <a class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>"
                    href="/minimarket/dashboard.php">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </nav>
        </div>

        <?php if (isAdmin()): ?>
            <div class="nav-section">
                <div class="nav-section-title">Admin</div>
                <nav class="nav flex-column">
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/barang') !== false ? 'active' : '' ?>"
                        href="/minimarket/admin/barang/">
                        <i class="bi bi-box-seam"></i> Kelola Barang
                    </a>
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/users') !== false ? 'active' : '' ?>"
                        href="/minimarket/admin/users/">
                        <i class="bi bi-people"></i> Kelola User
                    </a>
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/laporan') !== false ? 'active' : '' ?>"
                        href="/minimarket/admin/laporan/">
                        <i class="bi bi-file-earmark-text"></i> Laporan
                    </a>
                </nav>
            </div>
        <?php endif; ?>

        <?php if (isKasir()): ?>
            <div class="nav-section">
                <div class="nav-section-title">Kasir</div>
                <nav class="nav flex-column">
                    <a class="nav-link" href="/minimarket/kasir/transaksi.php">
                        <i class="bi bi-cart3"></i> Transaksi
                    </a>
                </nav>
            </div>
        <?php endif; ?>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <h5>
                <?= $pageTitle ?? 'Dashboard' ?>
            </h5>
            <div class="dropdown user-dropdown">
                <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-2"></i>
                    <?= htmlspecialchars($currentUser['nama_lengkap']) ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text text-muted small">
                            <?= ucfirst($currentUser['role']) ?>
                        </span></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item text-danger" href="/minimarket/logout.php"><i
                                class="bi bi-box-arrow-left me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>