
<?php
// AMBIL NAMA CUSTOMER YANG LOGIN
$namaCustomer = $_SESSION['customers']['nama'];

// AMBIL SEMUA DATA PESANAN
$semuaPesanan = $db->show('pesanan');

// FILTER PESANAN MILIK CUSTOMER YANG LOGIN
$dataPesanan = [];

if (!empty($semuaPesanan)) {
    foreach ($semuaPesanan as $p) {
        if ($p['nama_pelanggan'] == $namaCustomer) {
            $dataPesanan[] = $p;
        }
    }
}

// URUTKAN PESANAN TERBARU
$dataPesanan = array_reverse($dataPesanan);
?>

<main class="app-main">

    <div class="app-content">
        <div class="container-fluid py-4">

            <!-- JUDUL HALAMAN -->
            <div class="mb-4">
                <h2 class="welcome-title">Status Pesanan</h2>
                <p class="text-secondary">
                    Pantau perkembangan pesanan furniture Anda di FurniKaya.
                </p>
            </div>

            <!-- RIWAYAT PESANAN -->
            <div class="content-box">

                <h5 class="welcome-title mb-3">
                    <i class="bi bi-clipboard-check me-2"></i>
                    Riwayat Pesanan Saya
                </h5>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Total Harga</th>
                                <th>Tanggal</th>
                                <th>Status Pesanan</th>
                                <th>Status Produksi</th>
                                <th>Pembayaran</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (!empty($dataPesanan)) { ?>

                            <?php $no = 1; ?>

                            <?php foreach ($dataPesanan as $p) { ?>

                                <?php
                                // WARNA STATUS PESANAN
                                $warnaPesanan = 'secondary';

                                if ($p['status_pesanan'] == 'Menunggu') {
                                    $warnaPesanan = 'warning';
                                } elseif ($p['status_pesanan'] == 'Disetujui') {
                                    $warnaPesanan = 'success';
                                } elseif ($p['status_pesanan'] == 'Ditolak') {
                                    $warnaPesanan = 'danger';
                                }

                                // WARNA STATUS PRODUKSI
                                $warnaProduksi = 'secondary';

                                if ($p['status_produksi'] == 'Belum Diproduksi') {
                                    $warnaProduksi = 'warning';
                                } elseif ($p['status_produksi'] == 'Sedang Diproduksi') {
                                    $warnaProduksi = 'primary';
                                } elseif ($p['status_produksi'] == 'Selesai') {
                                    $warnaProduksi = 'success';
                                }

                                // WARNA STATUS PEMBAYARAN
                                $warnaPembayaran = 'danger';

                                if ($p['status_pembayaran'] == 'Lunas') {
                                    $warnaPembayaran = 'success';
                                }
                                ?>

                                <tr>

                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= htmlspecialchars($p['nama_produk']); ?>
                                    </td>

                                    <td>
                                        <?= (int)$p['jumlah']; ?>
                                    </td>

                                    <td>
                                        Rp <?= number_format((float)$p['total_harga'], 0, ',', '.'); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($p['tanggal_pesanan']); ?>
                                    </td>

                                    <!-- STATUS PESANAN -->
                                    <td>
                                        <span class="badge text-bg-<?= $warnaPesanan ?>">
                                            <?= htmlspecialchars($p['status_pesanan']); ?>
                                        </span>
                                    </td>

                                    <!-- STATUS PRODUKSI -->
                                    <td>
                                        <span class="badge text-bg-<?= $warnaProduksi ?>">
                                            <?= htmlspecialchars($p['status_produksi']); ?>
                                        </span>
                                    </td>

                                    <!-- STATUS PEMBAYARAN -->
                                    <td>
                                        <span class="badge text-bg-<?= $warnaPembayaran ?>">
                                            <?= htmlspecialchars($p['status_pembayaran']); ?>
                                        </span>
                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="8"
                                    class="text-center text-secondary py-4">

                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>

                                    Belum ada pesanan.

                                </td>
                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>

</main>
