
<?php

// AMBIL DATA PESANAN
$dataPesanan = $db->show('pesanan');
?>

<main class="app-main">

    <div class="app-content">
        <div class="container-fluid py-4">

            <!-- JUDUL HALAMAN -->
            <div class="mb-4">
                <h2 class="judul">Data Pesanan</h2>

                <p class="text-secondary mb-0">
                    Kelola pesanan furniture dari pelanggan.
                </p>
            </div>

            <!-- NOTIFIKASI STATUS -->
            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'berhasil') { ?>

                <div class="alert alert-success alert-dismissible fade show">
                    Status pesanan berhasil diperbarui.

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>

            <?php } ?>

            <!-- NOTIFIKASI HARGA -->
            <?php if (isset($_GET['harga']) && $_GET['harga'] == 'berhasil') { ?>

                <div class="alert alert-success alert-dismissible fade show">
                    Harga pesanan berhasil diperbarui.

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>

            <?php } elseif (isset($_GET['harga']) && $_GET['harga'] == 'gagal') { ?>

                <div class="alert alert-danger alert-dismissible fade show">
                    Harga gagal diperbarui. Pastikan harga lebih dari 0.

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>

            <?php } ?>

            <!-- DAFTAR PESANAN -->
            <div class="content-box">

                <h5 class="judul mb-3">
                    <i class="bi bi-cart-check me-2"></i>
                    Daftar Pesanan Pelanggan
                </h5>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pelanggan</th>
                                <th>Nama Produk</th>
                                <th>Jumlah</th>
                                <th>Total Harga</th>
                                <th>Tanggal</th>
                                <th>Status Pesanan</th>
                                <th>Aksi</th>
                                <th>Ubah Harga</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (!empty($dataPesanan)) { ?>

                            <?php $no = 1; ?>

                            <?php foreach ($dataPesanan as $p) { ?>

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
                                        Rp <?= number_format((float)$p['total_harga'], 0, ',', '.'); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($p['tanggal_pesanan']); ?>
                                    </td>

                                    <!-- STATUS PESANAN -->
                                    <td>
                                        <?php
                                        $warna = 'secondary';

                                        if ($p['status_pesanan'] == 'Menunggu') {
                                            $warna = 'warning';
                                        } elseif ($p['status_pesanan'] == 'Disetujui') {
                                            $warna = 'success';
                                        } elseif ($p['status_pesanan'] == 'Ditolak') {
                                            $warna = 'danger';
                                        }
                                        ?>

                                        <span class="badge text-bg-<?= $warna ?>">
                                            <?= htmlspecialchars($p['status_pesanan']); ?>
                                        </span>
                                    </td>

                                    <!-- AKSI STATUS -->
                                    <td>
                                        <form method="POST"
                                              action="index.php?page=pesanan"
                                              class="d-flex gap-2">

                                            <input type="hidden"
                                                   name="id"
                                                   value="<?= (int)$p['id']; ?>">

                                            <select name="status_pesanan"
                                                    class="form-select form-select-sm">

                                                <option value="Menunggu"
                                                    <?= $p['status_pesanan'] == 'Menunggu' ? 'selected' : ''; ?>>
                                                    Menunggu
                                                </option>

                                                <option value="Disetujui"
                                                    <?= $p['status_pesanan'] == 'Disetujui' ? 'selected' : ''; ?>>
                                                    Disetujui
                                                </option>

                                                <option value="Ditolak"
                                                    <?= $p['status_pesanan'] == 'Ditolak' ? 'selected' : ''; ?>>
                                                    Ditolak
                                                </option>

                                            </select>

                                            <button type="submit"
                                                    name="update_status"
                                                    class="btn btn-update btn-sm">
                                                <i class="bi bi-check-lg"></i>
                                            </button>

                                        </form>
                                    </td>

                                    <!-- UBAH HARGA -->
                                    <td>
                                        <form method="POST"
                                              action="index.php?page=pesanan">

                                            <input type="hidden"
                                                   name="id_harga"
                                                   value="<?= (int)$p['id']; ?>">

                                            <div class="d-flex gap-1">

                                                <input type="number"
                                                       name="total_harga"
                                                       class="form-control form-control-sm input-harga"
                                                       value="<?= (float)$p['total_harga']; ?>"
                                                       min="1"
                                                       required>

                                                <button type="submit"
                                                        name="update_harga"
                                                        class="btn btn-update btn-sm">
                                                    <i class="bi bi-save"></i>
                                                </button>

                                            </div>

                                        </form>
                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="9" class="text-center kosong">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Belum ada data pesanan.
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

<style>
    .btn-update {
        background-color: #80b5e8;
        color: white;
        border: none;
    }

    .btn-update:hover {
        background-color: #619bd4;
        color: white;
    }

    .form-select {
        min-width: 130px;
        border-color: #d5e5f5;
    }

    .input-harga {
        min-width: 120px;
        border-color: #d5e5f5;
    }
</style>
