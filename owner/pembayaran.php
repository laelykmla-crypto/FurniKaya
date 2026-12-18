
<?php
// AMBIL DATA PESANAN DAN PEMBAYARAN
$dataPesanan = $db->show('pesanan');
$dataPembayaran = $db->show('pembayaran');

// HITUNG TOTAL PEMBAYARAN SETIAP PESANAN
$totalPerPesanan = [];

foreach ($dataPembayaran as $b) {
    $id = $b['id_pesanan'];

    if (!isset($totalPerPesanan[$id])) {
        $totalPerPesanan[$id] = 0;
    }

    $totalPerPesanan[$id] += (float)$b['jumlah_bayar'];
}
?>

<main class="app-main">

    <!-- JUDUL HALAMAN -->
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="judul">Pembayaran</h3>
            <p class="text-secondary mb-0">
                Kelola pembayaran dan cicilan pelanggan FurniKaya.
            </p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <!-- NOTIFIKASI -->
            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'berhasil') { ?>
                <div class="alert alert-success">
                    Pembayaran berhasil dicatat.
                </div>
            <?php } ?>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'gagal') { ?>
                <div class="alert alert-danger">
                    Pembayaran gagal. Periksa kembali data dan nominalnya.
                </div>
            <?php } ?>

            <!-- FORM CATAT PEMBAYARAN -->
            <div class="card mb-4">

                <div class="card-header">
                    <h5 class="card-title mb-0 judul">
                        <i class="bi bi-wallet2 me-2"></i>
                        Catat Pembayaran
                    </h5>
                </div>

                <div class="card-body">

                    <form method="POST" action="index.php?page=pembayaran">

                        <div class="mb-3">
                            <label class="form-label">Pilih Pesanan</label>

                            <select name="id_pesanan"
                                    class="form-select"
                                    required>

                                <option value="">-- Pilih Pesanan --</option>

                                <?php foreach ($dataPesanan as $p) {

                                    $id = $p['id'];
                                    $sudahDibayar = $totalPerPesanan[$id] ?? 0;
                                    $sisa = (float)$p['total_harga'] - $sudahDibayar;

                                    if (
                                        $p['status_pesanan'] == 'Disetujui' &&
                                        $sisa > 0
                                    ) {
                                ?>

                                    <option value="<?= $id; ?>">
                                        <?= htmlspecialchars($p['nama_pelanggan']); ?>
                                        -
                                        <?= htmlspecialchars($p['nama_produk']); ?>
                                        (Sisa: Rp <?= number_format($sisa, 0, ',', '.'); ?>)
                                    </option>

                                <?php
                                    }
                                } ?>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Pembayaran</label>

                            <input type="number"
                                   name="jumlah_bayar"
                                   class="form-control"
                                   min="1"
                                   step="1"
                                   placeholder="Masukkan nominal pembayaran"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Pembayaran</label>

                            <input type="date"
                                   name="tanggal_bayar"
                                   class="form-control"
                                   value="<?= date('Y-m-d'); ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran</label>

                            <select name="metode_pembayaran"
                                    class="form-select"
                                    required>

                                <option value="">-- Pilih Metode --</option>
                                <option value="Transfer">Transfer</option>
                                <option value="Cash">Cash</option>

                            </select>
                        </div>

                        <button type="submit"
                                name="tambah_pembayaran"
                                class="btn btn-update">

                            <i class="bi bi-plus-circle me-1"></i>
                            Simpan Pembayaran

                        </button>

                    </form>

                </div>
            </div>

            <!-- RIWAYAT PEMBAYARAN -->
            <div class="card mb-4">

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
                                <th>Nama Pelanggan</th>
                                <th>Nama Produk</th>
                                <th>Jumlah Bayar</th>
                                <th>Tanggal</th>
                                <th>Metode</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (!empty($dataPembayaran)) { ?>

                            <?php
                            $no = 1;

                            foreach (array_reverse($dataPembayaran) as $b) {

                                $pesananTerkait = $db->getWhere(
                                    'pesanan',
                                    ['id' => $b['id_pesanan']]
                                );

                                $namaPelanggan = $pesananTerkait[0]['nama_pelanggan'] ?? '-';
                                $namaProduk = $pesananTerkait[0]['nama_produk'] ?? '-';
                            ?>

                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= htmlspecialchars($namaPelanggan); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($namaProduk); ?>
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
                                        <?php if ($b['metode_pembayaran'] == 'Transfer') { ?>
                                            <span class="badge text-bg-info">
                                                Transfer
                                            </span>
                                        <?php } else { ?>
                                            <span class="badge text-bg-success">
                                                Cash
                                            </span>
                                        <?php } ?>
                                    </td>
                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="6" class="text-center kosong">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Belum ada riwayat pembayaran.
                                </td>
                            </tr>

                        <?php } ?>

                        </tbody>
                    </table>

                </div>
            </div>

            <!-- RINGKASAN STATUS PEMBAYARAN -->
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0 judul">
                        <i class="bi bi-receipt me-2"></i>
                        Ringkasan Tagihan
                    </h5>
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pelanggan</th>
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

                            $totalHarga = (float)$p['total_harga'];
                            $sudahDibayar = $totalPerPesanan[$p['id']] ?? 0;
                            $sisa = max(0, $totalHarga - $sudahDibayar);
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
                                    Rp <?= number_format($totalHarga, 0, ',', '.'); ?>
                                </td>

                                <td>
                                    Rp <?= number_format($sudahDibayar, 0, ',', '.'); ?>
                                </td>

                                <td>
                                    Rp <?= number_format($sisa, 0, ',', '.'); ?>
                                </td>

                                <td>
                                    <?php if ($sisa <= 0) { ?>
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
                                <td colspan="7" class="text-center kosong">
                                    Belum ada pesanan yang disetujui.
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
