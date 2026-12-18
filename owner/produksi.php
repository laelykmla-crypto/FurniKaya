
<?php
// AMBIL DATA PESANAN
$dataProduksi = $db->show('pesanan');
?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="judul">Produksi Furniture</h3>
            <p class="text-secondary mb-0">
                Pantau dan perbarui proses produksi pesanan pelanggan.
            </p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid py-3">

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'berhasil') { ?>
                <div class="alert alert-success alert-dismissible fade show">
                    Status produksi berhasil diperbarui.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php } ?>

            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-gear me-2"></i>
                        Daftar Produksi
                    </h5>
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pelanggan</th>
                                <th>Nama Produk</th>
                                <th>Jumlah</th>
                                <th>Status Pesanan</th>
                                <th>Status Produksi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (!empty($dataProduksi)) { ?>

                            <?php $no = 1; ?>

                            <?php foreach ($dataProduksi as $p) { ?>

                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= htmlspecialchars($p['nama_pelanggan']); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($p['nama_produk']); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($p['jumlah']); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($p['status_pesanan']); ?>
                                    </td>

                                    <td>
                                        <?php
                                        $warna = 'secondary';

                                        if ($p['status_produksi'] == 'Sedang Diproduksi') {
                                            $warna = 'primary';
                                        } elseif ($p['status_produksi'] == 'Selesai') {
                                            $warna = 'success';
                                        }
                                        ?>

                                        <span class="badge text-bg-<?= $warna ?>">
                                            <?= htmlspecialchars($p['status_produksi']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <form method="POST" action="index.php?page=produksi" class="d-flex gap-2">

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int)$p['id']; ?>"
                                            >

                                            <select
                                                name="status_produksi"
                                                class="form-select form-select-sm"
                                            >

                                                <option value="Belum Diproduksi"
                                                    <?= $p['status_produksi'] == 'Belum Diproduksi' ? 'selected' : ''; ?>>
                                                    Belum Diproduksi
                                                </option>

                                                <option value="Sedang Diproduksi"
                                                    <?= $p['status_produksi'] == 'Sedang Diproduksi' ? 'selected' : ''; ?>>
                                                    Sedang Diproduksi
                                                </option>

                                                <option value="Selesai"
                                                    <?= $p['status_produksi'] == 'Selesai' ? 'selected' : ''; ?>>
                                                    Selesai
                                                </option>

                                            </select>

                                            <button
                                                type="submit"
                                                name="update_produksi"
                                                class="btn btn-update btn-sm"
                                            >
                                                <i class="bi bi-check-lg"></i>
                                            </button>

                                        </form>
                                    </td>
                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="7" class="text-center kosong">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Belum ada data produksi.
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
