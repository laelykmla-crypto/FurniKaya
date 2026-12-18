
<?php
error_reporting(0);
session_start();

if (!isset($_SESSION['customers'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();

$namaCustomer = $_SESSION['customers']['nama'] ?? 'Customer';
$page = $_GET['page'] ?? 'dashboard';

$halamanDiizinkan = [
    'dashboard',
    'katalog',
    'status-pesanan',
    'pembayaran',
    'form-pesanan'
];

if (!in_array($page, $halamanDiizinkan)) {
    $page = 'dashboard';
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>FurniKaya | Customer</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <style>
        body {
            background-color: #f2f7ff;
        }

        .app-header {
            background-color: #ffffff !important;
        }

        .app-sidebar {
            background-color: #dceeff !important;
            border-right: 1px solid #c5ddf7;
        }

        .app-sidebar,
        .app-sidebar a,
        .app-sidebar .nav-icon {
            color: #315d89 !important;
        }

        .sidebar-brand {
            background-color: #dceeff !important;
        }

        .brand-text {
            color: #315d89 !important;
            font-weight: bold !important;
        }

        .sidebar-menu .nav-link.active,
        .sidebar-menu .nav-link:hover {
            background-color: #b9d9fa !important;
            color: #174875 !important;
            border-radius: 10px;
        }

        .app-main {
            background-color: #f2f7ff;
        }

        .dashboard-card {
            background: white;
            border: 1px solid #e0edfb;
            border-radius: 15px;
            padding: 20px;
            height: 100%;
            box-shadow: 0 3px 12px rgba(50, 100, 150, 0.07);
        }

        .dashboard-card h3 {
            color: #315d89;
            font-weight: bold;
        }

        .dashboard-card p {
            color: #6484a8;
            margin-bottom: 0;
        }

        .dashboard-icon {
            font-size: 28px;
            color: #80b5e8;
        }

        .content-box {
            background: white;
            border: 1px solid #e0edfb;
            border-radius: 15px;
            padding: 20px;
            height: 100%;
            box-shadow: 0 3px 12px rgba(50, 100, 150, 0.05);
        }

        .content-box h5 {
            color: #315d89;
            font-weight: bold;
        }

        .welcome-title {
            color: #315d89;
            font-weight: bold;
        }

        .app-footer {
            background: white;
            color: #6484a8;
        }

        .profile-box {
            background: #eaf4ff;
            border-radius: 12px;
            padding: 18px;
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- HEADER -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="#" title="Notifikasi">
                        <i class="bi bi-bell"></i>
                    </a>
                </li>

                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        <img
                            src="../assets/img/user2-160x160.jpg"
                            class="user-image rounded-circle shadow"
                            alt="Customer"
                        >
                        <span class="d-none d-xl-inline">
                            <?= htmlspecialchars($namaCustomer); ?>
                        </span>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                        <li class="user-header text-bg-primary">
                            <img
                                src="../assets/img/user2-160x160.jpg"
                                class="rounded-circle shadow"
                                alt="Customer"
                            >
                            <p>
                                <?= htmlspecialchars($namaCustomer); ?> - Customer
                                <small>Member FurniKaya</small>
                            </p>
                        </li>

                        <li class="user-footer">
                           <a href="../logout.php">Logout</a>
                        </li>
                    </ul>
                </li>

            </ul>
        </div>
    </nav>
    <!-- END HEADER -->


    <!-- SIDEBAR -->
    <aside class="app-sidebar shadow" data-bs-theme="light">

        <div class="sidebar-brand">
            <a href="index.php" class="brand-link">
                <span class="brand-text">FurniKaya</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2" aria-label="Main navigation">

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    data-accordion="false"
                    id="navigation">

                    <!-- DASHBOARD -->
                    <li class="nav-item">
                        <a href="index.php?page=dashboard"
                           class="nav-link <?= $page === 'dashboard' ? 'active' : ''; ?>">
                            <i class="nav-icon bi bi-house-door"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <!-- KATALOG PRODUK -->
                    <li class="nav-item">
                        <a href="index.php?page=katalog"
                           class="nav-link <?= $page === 'katalog' ? 'active' : ''; ?>">
                            <i class="nav-icon bi bi-grid"></i>
                            <p>Katalog Produk</p>
                        </a>
                    </li>

                    <!-- STATUS PESANAN -->
                    <li class="nav-item">
                        <a href="index.php?page=status-pesanan"
                           class="nav-link <?= $page === 'status-pesanan' ? 'active' : ''; ?>">
                            <i class="nav-icon bi bi-clipboard-check"></i>
                            <p>Status Pesanan</p>
                        </a>
                    </li>

                    <!-- PEMBAYARAN -->
                    <li class="nav-item">
                        <a href="index.php?page=pembayaran"
                           class="nav-link <?= $page === 'pembayaran' ? 'active' : ''; ?>">
                            <i class="nav-icon bi bi-credit-card"></i>
                            <p>Pembayaran</p>
                        </a>
                    </li>

                    <!-- LOGOUT -->
                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">
                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>

                <div class="p-3 mt-3 border-top border-secondary border-opacity-25">
                    <small style="color:#315d89;">FurniKaya Ver 1.0</small>
                </div>

            </nav>
        </div>
    </aside>
    <!-- END SIDEBAR -->


    <!-- MAIN CONTENT -->
    <?php require_once 'route.php'; ?>
    <!-- END MAIN CONTENT -->


    <!-- FOOTER -->
    <footer class="app-footer">

        <div class="float-end d-none d-sm-inline">
            Your Space, Your Vibe
        </div>

        <strong>
            Copyright &copy; 2026
            <a href="index.php" class="text-decoration-none">FurniKaya</a>.
        </strong>

        All rights reserved.

    </footer>
    <!-- END FOOTER -->

</div>

<!-- JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>
<script src="../assets/js/adminlte.js"></script>

<script>
    const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';

    const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
    };
    
    document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        const isMobile = window.innerWidth <= 992;

        if (
            sidebarWrapper &&
            globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
            !isMobile
        ) {
            OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                scrollbars: {
                    theme: Default.scrollbarTheme,
                    autoHide: Default.scrollbarAutoHide,
                    clickScroll: Default.scrollbarClickScroll,
                },
            });
        }
    });
</script>
</body>
</html>