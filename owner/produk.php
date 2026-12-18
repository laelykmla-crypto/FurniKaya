
<?php
// HAPUS PRODUK
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];

    $hasil = $db->getWhere('produk', ['id' => $id]);
    $data = $hasil[0] ?? null;

    if ($data) {
        $db->del('produk', ['id' => $id]);

        if (!empty($data['foto'])) {
            $lokasiFoto = __DIR__ . '/../assets/img/produk/' . basename($data['foto']);

            if (is_file($lokasiFoto)) {
                unlink($lokasiFoto);
            }
        }
    }

    header("location: index.php?page=produk&pesan=hapus");
    exit;
}

// AMBIL DATA PRODUK
$produk = $db->show('produk');

$pesan = '';

if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 'tambah') {
        $pesan = 'Produk berhasil ditambahkan!';
    } elseif ($_GET['pesan'] == 'edit') {
        $pesan = 'Produk berhasil diperbarui!';
    } elseif ($_GET['pesan'] == 'hapus') {
        $pesan = 'Produk berhasil dihapus!';
    }
}
?>

<main class="app-main">

    <div class="app-content">
        <div class="container-fluid py-4">

            <!-- JUDUL -->
            <div class="mb-4">
                <h2 class="judul">Data Produk</h2>
                <p class="text-secondary mb-0">
                    Kelola data furniture FurniKaya.
                </p>
            </div>

            <!-- NOTIFIKASI -->
            <?php if ($pesan != '') { ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= htmlspecialchars($pesan); ?>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            <?php } ?>

            <!-- DAFTAR PRODUK -->
            <div class="content-box">

                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                    <h5 class="judul mb-0">
                        <i class="bi bi-box-seam me-2"></i>
                        Daftar Produk Furniture
                    </h5>

                    <a href="index.php?page=tambah-produk" class="btn btn-tambah">
                        <i class="bi bi-plus-circle"></i>
                        Tambah Produk
                    </a>

                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Foto</th>
                                <th>Nama Produk</th>
                                <th>Deskripsi</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (!empty($produk)) { ?>

                            <?php $no = 1; ?>

                            <?php foreach ($produk as $p) { ?>

                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?php if (!empty($p['foto'])) { ?>
                                            <img
                                                src="../assets/img/produk/<?= rawurlencode(basename($p['foto'])); ?>"
                                                class="foto-produk"
                                                alt="Foto produk">
                                        <?php } else { ?>
                                            <span class="text-secondary">
                                                Belum ada foto
                                            </span>
                                        <?php } ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($p['nama_produk']); ?>
                                    </td>

                                    <td class="deskripsi-produk">
                                        <?php
                                        echo !empty($p['deskripsi'])
                                            ? nl2br(htmlspecialchars($p['deskripsi']))
                                            : '<span class="text-secondary">Belum ada deskripsi</span>';
                                        ?>
                                    </td>

                                    <td>
                                        Rp <?= number_format((float)$p['harga'], 0, ',', '.'); ?>
                                    </td>

                                    <td>
                                        <a href="index.php?page=edit-produk&id=<?= (int)$p['id']; ?>"
                                           class="btn btn-warning btn-sm"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form method="POST"
                                              action="index.php?page=produk"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                            <input type="hidden"
                                                   name="id"
                                                   value="<?= (int)$p['id']; ?>">

                                            <button type="submit"
                                                    name="hapus"
                                                    class="btn btn-danger btn-sm"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="6" class="text-center kosong">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Belum ada data produk.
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
