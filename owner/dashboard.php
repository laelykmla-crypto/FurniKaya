
<?php
// AMBIL DATA DARI DATABASE
$dataProduk = $db->show('produk');
$dataPesanan = $db->show('pesanan');

// HITUNG TOTAL DATA
$totalProduk = is_array($dataProduk) ? count($dataProduk) : 0;
$totalPesanan = is_array($dataPesanan) ? count($dataPesanan) : 0;

$totalProduksi = 0;
$totalBelumLunas = 0;

// HITUNG STATUS PRODUKSI DAN PEMBAYARAN
if (!empty($dataPesanan)) {
    foreach ($dataPesanan as $p) {

        if ($p['status_produksi'] == 'Sedang Diproduksi') {
            $totalProduksi++;
        }

        if ($p['status_pembayaran'] == 'Belum Lunas') {
            $totalBelumLunas++;
        }
    }
}

// AMBIL 5 PESANAN TERBARU
$pesananTerbaru = !empty($dataPesanan)
    ? array_slice(array_reverse($dataPesanan), 0, 5)
    : [];
?>

<main class="app-main">

    <div class="app-content">
        <div class="container-fluid py-4">

            <!-- Welcome -->
            <div class="mb-4">
                <h2 class="welcome-title">Dashboard Owner</h2>
                <p class="text-secondary">
                    Selamat datang di halaman pengelolaan FurniKaya.
                </p>
            </div>

            <!-- Banner -->
            <div class="p-4 rounded-4 mb-4"
                 style="background:linear-gradient(120deg,#dceeff,#a9d1f7);">

                <h4 class="fw-bold" style="color:#244f7d;">
                    Selamat Datang di FurniKaya
                </h4>

                <p class="mb-0" style="color:#315d89;">
                    Kelola produk, pesanan, produksi, dan pembayaran
                    furniture melalui satu dashboard.
                </p>
            </div>

            <!-- Dashboard Cards -->
            <div class="row g-3 mb-4">

                <div class="col-md-3 col-6">
                    <div class="dashboard-card">
                        <i class="bi bi-box-seam dashboard-icon"></i>
                        <h3 class="mt-2"><?= $totalProduk; ?></h3>
                        <p>Total Produk</p>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="dashboard-card">
                        <i class="bi bi-cart dashboard-icon"></i>
                        <h3 class="mt-2"><?= $totalPesanan; ?></h3>
                        <p>Total Pesanan</p>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="dashboard-card">
                        <i class="bi bi-gear dashboard-icon"></i>
                        <h3 class="mt-2"><?= $totalProduksi; ?></h3>
                        <p>Dalam Produksi</p>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="dashboard-card">
                        <i class="bi bi-wallet2 dashboard-icon"></i>
                        <h3 class="mt-2"><?= $totalBelumLunas; ?></h3>
                        <p>Belum Lunas</p>
                    </div>
                </div>

            </div>

            <!-- Content -->
            <div class="row g-3">

                <!-- Informasi Pesanan -->
                <div class="col-lg-8">
                    <div class="content-box">

                        <h5 class="welcome-title mb-3">
                            <i class="bi bi-clipboard-data me-2"></i>
                            Informasi Pesanan Terbaru
                        </h5>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">

                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Customer</th>
                                        <th>Produk</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>

                                <?php if (!empty($pesananTerbaru)) { ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($pesananTerbaru as $p) { ?>

                                        <?php
                                        $warna = 'secondary';

                                        if ($p['status_pesanan'] == 'Menunggu') {
                                            $warna = 'warning';
                                        } elseif ($p['status_pesanan'] == 'Diproses') {
                                            $warna = 'primary';
                                        } elseif ($p['status_pesanan'] == 'Ditolak') {
                                            $warna = 'danger';
                                        } elseif ($p['status_pesanan'] == 'Selesai') {
                                            $warna = 'success';
                                        }
                                        ?>

                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td>
                                                <?= htmlspecialchars($p['nama_pelanggan']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($p['nama_produk']); ?>
                                            </td>

                                            <td>
                                                <span class="badge text-bg-<?= $warna ?>">
                                                    <?= htmlspecialchars($p['status_pesanan']); ?>
                                                </span>
                                            </td>
                                        </tr>

                                    <?php } ?>

                                <?php } else { ?>

                                    <tr>
                                        <td colspan="4"
                                            class="text-center text-secondary py-4">
                                            Belum ada data pesanan.
                                        </td>
                                    </tr>

                                <?php } ?>

                                </tbody>
                            </table>
                        </div>

                        <div class="text-end">
                            <a href="index.php?page=pesanan"
                               class="btn btn-sm btn-outline-primary">
                                Lihat Semua Pesanan
                            </a>
                        </div>

                    </div>
                </div>

                <!-- Informasi Owner -->
                <div class="col-lg-4">
                    <div class="content-box">

                        <h5 class="welcome-title mb-3">
                            <i class="bi bi-person-circle me-2"></i>
                            Informasi Akun
                        </h5>

                        <div class="p-3 rounded-3"
                             style="background:#eaf4ff;">

                            <p class="text-secondary mb-1">
                                Nama Pengguna
                            </p>

                            <h5 class="fw-bold">
                                Owner FurniKaya
                            </h5>

                            <hr>

                            <p class="text-secondary mb-1">
                                Role Pengguna
                            </p>

                            <span class="badge text-bg-primary">
                                Owner
                            </span>

                        </div>
                    </div>
                </div>

            </div>

            <!-- Information -->
            <div class="content-box mt-3">

                <div class="d-flex align-items-center gap-3">

                    <i class="bi bi-info-circle"
                       style="font-size:32px;color:#80b5e8;"></i>

                    <div>
                        <h5 class="welcome-title mb-1">
                            Informasi Pengelolaan
                        </h5>

                        <p class="text-secondary mb-0">
                            Gunakan menu di sebelah kiri untuk mengelola
                            produk, pesanan, produksi, dan pembayaran
                            FurniKaya.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>

</main>
