
<?php
session_start();

if (!isset($_SESSION['owner'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();

// PROSES UPDATE HARGA PESANAN
if (isset($_POST['update_harga'])) {

    $id = (int) ($_POST['id_harga'] ?? 0);
    $harga = (float) ($_POST['total_harga'] ?? 0);

    $pesanan = $db->getWhere('pesanan', ['id' => $id]);

    if (!empty($pesanan) && $harga > 0) {

        // Hitung total pembayaran yang sudah masuk
        $dataBayar = $db->show('pembayaran');
        $totalDibayar = 0;

        foreach ($dataBayar as $b) {
            if ((int)$b['id_pesanan'] === $id) {
                $totalDibayar += (float)$b['jumlah_bayar'];
            }
        }

        // Harga baru tidak boleh lebih kecil dari pembayaran
        if ($harga >= $totalDibayar) {

            $db->save(
                'pesanan',
                ['total_harga' => $harga],
                ['id' => $id]
            );

            header("Location: index.php?page=pesanan&harga=berhasil");
            exit;
        }
    }

    header("Location: index.php?page=pesanan&harga=gagal");
    exit;
}

// PROSES UPDATE STATUS PESANAN
if (isset($_POST['update_status'])) {
    $id = (int) $_POST['id'];
    $status = $_POST['status_pesanan'] ?? '';

    $statusDiizinkan = ['Menunggu', 'Ditolak', 'Disetujui'];

    if (in_array($status, $statusDiizinkan, true)) {
        $db->save(
            'pesanan',
            ['status_pesanan' => $status],
            ['id' => $id]
        );

        header("Location: index.php?page=pesanan&pesan=berhasil");
        exit;
    }
}

// PROSES UPDATE STATUS PRODUKSI
if (isset($_POST['update_produksi'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $status = $_POST['status_produksi'] ?? '';

    $statusDiizinkan = [
        'Belum Diproduksi',
        'Sedang Diproduksi',
        'Selesai'
    ];

    if ($id > 0 && in_array($status, $statusDiizinkan, true)) {
        $db->save(
            'pesanan',
            ['status_produksi' => $status],
            ['id' => $id]
        );

        header("Location: index.php?page=produksi&pesan=berhasil");
        exit;
    }
}

// PROSES CATAT PEMBAYARAN CICILAN
if (isset($_POST['tambah_pembayaran'])) {

    $idPesanan = (int) ($_POST['id_pesanan'] ?? 0);
    $jumlah = (float) ($_POST['jumlah_bayar'] ?? 0);
    $tanggal = $_POST['tanggal_bayar'] ?? '';
    $metode = $_POST['metode_pembayaran'] ?? '';

    $pesanan = $db->getWhere('pesanan', ['id' => $idPesanan]);

    if (!empty($pesanan) && $jumlah > 0) {

        $dataPesanan = $pesanan[0];
        $dataBayar = $db->show('pembayaran');
        $totalDibayar = 0;

        foreach ($dataBayar as $b) {
            if ((int)$b['id_pesanan'] === $idPesanan) {
                $totalDibayar += (float)$b['jumlah_bayar'];
            }
        }

        $totalHarga = (float)$dataPesanan['total_harga'];
        $sisaTagihan = $totalHarga - $totalDibayar;

        if (
            $dataPesanan['status_pesanan'] === 'Disetujui' &&
            $jumlah <= $sisaTagihan &&
            in_array($metode, ['Transfer', 'Cash'], true) &&
            $tanggal !== ''
        ) {

            $db->insert('pembayaran', [
                'id_pesanan' => $idPesanan,
                'jumlah_bayar' => $jumlah,
                'tanggal_bayar' => $tanggal,
                'metode_pembayaran' => $metode,
                'keterangan' => ''
            ]);

            $totalDibayar += $jumlah;

            $statusBayar = ($totalDibayar >= $totalHarga)
                ? 'Lunas'
                : 'Belum Lunas';

            $db->save(
                'pesanan',
                ['status_pembayaran' => $statusBayar],
                ['id' => $idPesanan]
            );

            header("Location: index.php?page=pembayaran&pesan=berhasil");
            exit;
        }
    }

    header("Location: index.php?page=pembayaran&pesan=gagal");
    exit;
}

$page = $_GET['page'] ?? 'dashboard';
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Owner | FurniKaya</title>

    <!-- Theme Init -->
    <script>
    (() => {
        'use strict';
        const root = document.documentElement;

        if (root.getAttribute('data-lte-color-mode') === 'off') {
            return;
        }

        const STORAGE_KEY = 'lte-theme';
        let stored = null;

        try {
            stored = localStorage.getItem(STORAGE_KEY);
        } catch {}

        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';

        if (stored === 'dark' || stored === 'light') {
            resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
            resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
            resolved = 'dark';
        }

        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;

        if (resolved !== authored) {
            root.setAttribute('data-lte-theme-resolved', '');
        }
    })();
    </script>

    <meta name="color-scheme" content="light">
    <meta name="theme-color" content="#dceeff">
    <meta name="description" content="Dashboard Owner FurniKaya">

    <!-- CSS AdminLTE -->
    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <!-- Fonts -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css">

    <!-- OverlayScrollbars -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- Custom CSS FurniKaya -->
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

        .app-main {
            background-color: #f2f7ff;
        }

        .sidebar-menu .nav-link.active,
        .sidebar-menu .nav-link:hover {
            background-color: #b9d9fa !important;
            color: #174875 !important;
            border-radius: 10px;
        }

        /* Dashboard */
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

        .welcome-title {
            color: #315d89;
            font-weight: bold;
        }

        /* Kotak Konten */
        .content-box {
            background: white;
            border: 1px solid #e0edfb;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(50, 100, 150, 0.05);
        }

        /* Data Produk */
        .judul {
            color: #315d89;
            font-weight: bold;
        }

        .table th {
            background-color: #eaf4ff;
            color: #315d89;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .foto-produk {
            width: 75px !important;
            height: 65px !important;
            max-width: 75px !important;
            object-fit: cover;
            border-radius: 8px;
        }

        .deskripsi-produk {
            min-width: 220px;
            max-width: 350px;
            white-space: normal;
            color: #6484a8;
        }

        .btn-tambah {
            background-color: #80b5e8;
            color: white;
            border: none;
        }

        .btn-tambah:hover {
            background-color: #619bd4;
            color: white;
        }

        .kosong {
            color: #8795a5;
            padding: 35px;
        }

        .btn-warning {
            background-color: #f6d58b;
            border-color: #f6d58b;
            color: #76551b;
        }

        .btn-warning:hover {
            background-color: #edc66d;
            border-color: #edc66d;
            color: #76551b;
        }

        .btn-danger {
            background-color: #f2a5a5;
            border-color: #f2a5a5;
            color: white;
        }

        .btn-danger:hover {
            background-color: #e88989;
            border-color: #e88989;
            color: white;
        }

        /* Data Pesanan, Produksi, Pembayaran */
        .card {
            background-color: #ffffff;
            border: 1px solid #e0edfb;
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(50, 100, 150, 0.05);
            overflow: hidden;
        }

        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e0edfb;
            color: #315d89;
            padding: 18px;
        }

        .card-title {
            color: #315d89;
            font-weight: bold;
        }

        .form-select {
            min-width: 130px;
            border-color: #d5e5f5;
        }

        .btn-update {
            background-color: #80b5e8;
            color: white;
            border: none;
        }

        .btn-update:hover {
            background-color: #619bd4;
            color: white;
        }

        .app-footer {
            background-color: white;
            color: #6484a8;
        }
    </style>
</head>

<body class="bg-body-tertiary">

<div class="app-wrapper">

    <!-- Header -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>

            <!-- Navbar Right -->
            <ul class="navbar-nav ms-auto">

                <!-- Notifications -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-bs-toggle="dropdown" href="#">
                        <i class="bi bi-bell-fill"></i>
                    </a>

                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                        <span class="dropdown-item dropdown-header">
                            Notifikasi FurniKaya
                        </span>

                        <div class="dropdown-divider"></div>

                        <a href="index.php?page=pesanan" class="dropdown-item">
                            <i class="bi bi-cart me-2"></i>
                            Periksa pesanan customer
                        </a>
                    </div>
                </li>

                <!-- User Menu -->
                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle"
                       data-bs-toggle="dropdown">

                        <img src="../assets/img/user2-160x160.jpg"
                             class="user-image rounded-circle shadow"
                             alt="Owner">

                        <span class="d-none d-xl-inline">
                            Owner FurniKaya
                        </span>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                        <li class="user-header text-bg-primary">

                            <img src="../assets/img/user2-160x160.jpg"
                                 class="rounded-circle shadow"
                                 alt="Owner">

                            <p>
                                Owner FurniKaya
                                <small>Pengelola Furniture</small>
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

    <!-- Sidebar -->
    <aside class="app-sidebar shadow" data-bs-theme="light">

        <div class="sidebar-brand">
            <a href="index.php?page=dashboard" class="brand-link">
                <span class="brand-text">FurniKaya</span>
            </a>
        </div>

        <!-- Sidebar Search -->
        <div class="sidebar-search" role="search">
            <label for="sidebar-search-input" class="visually-hidden">
                Filter menu
            </label>

            <input type="search"
                   id="sidebar-search-input"
                   class="form-control form-control-sm"
                   placeholder="Cari menu..."
                   autocomplete="off"
                   data-lte-toggle="sidebar-search"
                   data-lte-target="#navigation">

            <p class="fs-7 text-secondary mt-2 mb-0"
               data-lte-search-empty
               role="status"
               hidden>
                Menu tidak ditemukan.
            </p>
        </div>

        <!-- Sidebar Menu -->
        <div class="sidebar-wrapper">
            <nav class="mt-2" aria-label="Main navigation">

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    data-accordion="false"
                    id="navigation">

                    <li class="nav-item">
                        <a href="index.php?page=dashboard"
                           class="nav-link <?= ($page == 'dashboard') ? 'active' : ''; ?>">
                            <i class="nav-icon bi bi-house-door"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=produk"
                           class="nav-link <?= ($page == 'produk') ? 'active' : ''; ?>">
                            <i class="nav-icon bi bi-box-seam"></i>
                            <p>Data Produk</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=pesanan"
                           class="nav-link <?= ($page == 'pesanan') ? 'active' : ''; ?>">
                            <i class="nav-icon bi bi-cart"></i>
                            <p>Data Pesanan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=produksi"
                           class="nav-link <?= ($page == 'produksi') ? 'active' : ''; ?>">
                            <i class="nav-icon bi bi-gear"></i>
                            <p>Produksi</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=pembayaran"
                           class="nav-link <?= ($page == 'pembayaran') ? 'active' : ''; ?>">
                            <i class="nav-icon bi bi-credit-card"></i>
                            <p>Pembayaran</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">
                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <!-- App Main -->
    <?php require_once 'route.php'; ?>

    <!-- Footer -->
    <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">
            Your Space, Your Vibe
        </div>

        <strong>
            Copyright &copy; 2026
            <a href="index.php?page=dashboard" class="text-decoration-none">
                FurniKaya
            </a>.
        </strong>

        All rights reserved.
    </footer>

</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        crossorigin="anonymous"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        crossorigin="anonymous"></script>

<script src="../assets/js/adminlte.js"></script>

</body>
</html>
