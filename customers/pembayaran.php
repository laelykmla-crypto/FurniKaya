
<?php
// AMBIL DATA PESANAN CUSTOMER
$namaCustomer = $_SESSION['customers']['nama'] ?? '';

$dataPesanan = $db->getWhere(
    'pesanan',
    ['nama_pelanggan' => $namaCustomer]
);

// AMBIL SELURUH DATA PEMBAYARAN
$dataSemuaPembayaran = $db->show('pembayaran');
?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="judul">Pembayaran</h3>
            <p class="text-secondary mb-0">
                Informasi pembayaran dan riwayat pembayaran pesanan Anda.
            </p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <!-- INFORMASI REKENING -->
            <div class="card mb-4">

                <div class="card-header">
                    <h5 class="card-title mb-0 judul">
                        <i class="bi bi-bank me-2"></i>
                        Informasi Rekening Owner
                    </h5>
                </div>

                <div class="card-body">

                    <div class="border rounded p-3 mb-3">

                        <h5 class="judul">BRI</h5>

                        <p class="mb-1">
                            Nomor Rekening:
                            <strong>3333000006666</strong>
                        </p>

                        <p class="mb-0">
                            Atas Nama:
                            <strong>Aevlyka</strong>
                        </p>

                    </div>

                    <div class="alert alert-info mt-3 mb-0">
                        <strong>Informasi Pembayaran:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Transfer: kirim bukti pembayaran kepada Owner melalui WhatsApp.</li>
                            <li>Cash: pembayaran dilakukan secara langsung kepada Owner.</li>
                            <li>Status pembayaran akan diperbarui setelah Owner mencatat pembayaran.</li>
                        </ul>
                    </div>

                </div>
            </div>

            <!-- RINGKASAN TAGIHAN -->
            <div class="card mb-4">

                <div class="card-header">
                    <h5 class="card-title mb-0 judul">
                        <i class="bi bi-receipt me-2"></i>
                        Tagihan Pesanan Saya
                    </h5>
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Total Harga</th>
                                <th>Sudah Dibayar</th>
                                <th>Sisa Tagihan</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php
                        $no = 1;
                        $adaPesanan = false;

                        foreach ($dataPesanan as $p) {

                            if ($p['status_pesanan'] != 'Disetujui') {
                                continue;
                            }

                            $adaPesanan = true;
                            $totalDibayar = 0;

                            foreach ($dataSemuaPembayaran as $b) {
                                if ((int)$b['id_pesanan'] === (int)$p['id']) {
                                    $totalDibayar += (float)$b['jumlah_bayar'];
                                }
                            }

                            $totalHarga = (float)$p['total_harga'];
                            $sisaTagihan = max(0, $totalHarga - $totalDibayar);
                        ?>

                            <tr>
                                <td><?= $no++; ?></td>

                                <td>
                                    <?= htmlspecialchars($p['nama_produk']); ?>
                                </td>

                                <td>
                                    Rp <?= number_format($totalHarga, 0, ',', '.'); ?>
                                </td>

                                <td>
                                    Rp <?= number_format($totalDibayar, 0, ',', '.'); ?>
                                </td>

                                <td>
                                    Rp <?= number_format($sisaTagihan, 0, ',', '.'); ?>
                                </td>

                                <td>
                                    <?php if ($sisaTagihan <= 0) { ?>
                                        <span class="badge text-bg-success">
                                            Lunas
                                        </span>
                                    <?php } else { ?>
                                        <span class="badge text-bg-warning">
                                            Belum Lunas
                                        </span>
                                    <?php } ?>
                                </td>
                            </tr>

                        <?php } ?>

                        <?php if (!$adaPesanan) { ?>

                            <tr>
                                <td colspan="6" class="text-center kosong">
                                    Belum ada pesanan yang disetujui.
                                </td>
                            </tr>

                        <?php } ?>

                        </tbody>
                    </table>

                </div>
            </div>

            <!-- RIWAYAT PEMBAYARAN -->
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0 judul">
                        <i class="bi bi-clock-history me-2"></i>
                        Riwayat Pembayaran
                    </h5>
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Jumlah Bayar</th>
                                <th>Tanggal</th>
                                <th>Metode</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php
                        $no = 1;
                        $adaRiwayat = false;

                        foreach (array_reverse($dataSemuaPembayaran) as $b) {

                            foreach ($dataPesanan as $p) {

                                if ((int)$b['id_pesanan'] === (int)$p['id']) {

                                    $adaRiwayat = true;
                        ?>

                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?= htmlspecialchars($p['nama_produk']); ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format(
                                                (float)$b['jumlah_bayar'],
                                                0,
                                                ',',
                                                '.'
                                            ); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($b['tanggal_bayar']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($b['metode_pembayaran']); ?>
                                        </td>
                                    </tr>

                        <?php
                                }
                            }
                        }
                        ?>

                        <?php if (!$adaRiwayat) { ?>

                            <tr>
                                <td colspan="5" class="text-center kosong">
                                    Belum ada riwayat pembayaran.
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
