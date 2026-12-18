
<?php
$folderFoto = __DIR__ . '/../assets/img/produk/';

// CEK MODE EDIT
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$dataEdit = null;

if ($id > 0) {
    $hasil = $db->getWhere('produk', ['id' => $id]);
    $dataEdit = $hasil[0] ?? null;

    if (!$dataEdit) {
        echo "<script>window.location.href='index.php?page=produk';</script>";
        exit;
    }
}

$pesan = '';
$jenisPesan = 'danger';

// PROSES SIMPAN
if (isset($_POST['simpan'])) {

    $nama = trim($_POST['nama_produk']);
    $harga = $_POST['harga'];
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($nama == '' || $harga === '' || !is_numeric($harga) || $harga < 0) {
        $pesan = 'Nama produk dan harga harus diisi dengan benar.';

    } else {

        $fotoBaru = null;
        $uploadGagal = false;

        // CEK FOTO YANG DIUPLOAD
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
                $uploadGagal = true;

            } elseif ($_FILES['foto']['size'] > 3 * 1024 * 1024) {
                $uploadGagal = true;

            } else {

                $info = getimagesize($_FILES['foto']['tmp_name']);

                $tipeDiizinkan = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                if ($info === false || !isset($tipeDiizinkan[$info['mime']])) {
                    $uploadGagal = true;

                } else {

                    if (!is_dir($folderFoto)) {
                        mkdir($folderFoto, 0755, true);
                    }

                    $namaFile = bin2hex(random_bytes(16)) . '.' . $tipeDiizinkan[$info['mime']];

                    if (move_uploaded_file(
                        $_FILES['foto']['tmp_name'],
                        $folderFoto . $namaFile
                    )) {
                        $fotoBaru = $namaFile;

                    } else {
                        $uploadGagal = true;
                    }
                }
            }
        }

        if ($uploadGagal) {
            $pesan = 'Upload foto gagal. Gunakan JPG, PNG, atau WEBP maksimal 3 MB.';

        } else {

            if ($id > 0) {

                // EDIT PRODUK
                $fotoSimpan = $fotoBaru ?? ($dataEdit['foto'] ?? null);

                $db->save('produk', [
                    'nama_produk' => $nama,
                    'harga' => $harga,
                    'deskripsi' => $deskripsi,
                    'foto' => $fotoSimpan
                ], [
                    'id' => $id
                ]);

                // HAPUS FOTO LAMA JIKA ADA FOTO BARU
                if ($fotoBaru !== null && !empty($dataEdit['foto'])) {
                    $fotoLama = $folderFoto . basename($dataEdit['foto']);

                    if (is_file($fotoLama)) {
                        unlink($fotoLama);
                    }
                }

                echo "<script>window.location.href='index.php?page=produk&pesan=edit';</script>";
                exit;

            } else {

                // TAMBAH PRODUK
                $db->insert('produk', [
                    'nama_produk' => $nama,
                    'harga' => $harga,
                    'deskripsi' => $deskripsi,
                    'foto' => $fotoBaru
                ]);

                echo "<script>window.location.href='index.php?page=produk&pesan=tambah';</script>";
                exit;
            }
        }
    }
}
?>

<main class="app-main">

    <div class="app-content">
        <div class="container-fluid p-4">

            <div class="mb-4">
                <h2 class="page-title" style="color:#315d89; font-weight:bold;">
                    <?= $id > 0 ? 'Edit Produk' : 'Tambah Produk'; ?>
                </h2>

                <p class="text-secondary">
                    <?= $id > 0 ? 'Perbarui informasi furniture.' : 'Masukkan informasi furniture baru.'; ?>
                </p>
            </div>

            <div class="row">
                <div class="col-lg-7">

                    <div class="card p-4"
                         style="border:1px solid #e0edfb; border-radius:15px; box-shadow:0 3px 12px rgba(50,100,150,0.06);">

                        <?php if ($pesan != ''): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($pesan); ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST"
                              action="index.php?page=<?= $id > 0 ? 'edit-produk&id=' . $id : 'tambah-produk'; ?>"
                              enctype="multipart/form-data">

                            <!-- NAMA PRODUK -->
                            <div class="mb-3">
                                <label class="form-label">Nama Produk</label>

                                <input
                                    type="text"
                                    name="nama_produk"
                                    class="form-control"
                                    placeholder="Contoh: Meja Belajar"
                                    value="<?= htmlspecialchars($dataEdit['nama_produk'] ?? $_POST['nama_produk'] ?? ''); ?>"
                                    required
                                >
                            </div>

                            <!-- HARGA PRODUK -->
                            <div class="mb-3">
                                <label class="form-label">Harga Produk (Rp)</label>

                                <input
                                    type="number"
                                    name="harga"
                                    class="form-control"
                                    placeholder="Contoh: 500000"
                                    min="0"
                                    step="0.01"
                                    value="<?= htmlspecialchars($dataEdit['harga'] ?? $_POST['harga'] ?? ''); ?>"
                                    required
                                >
                            </div>

                            <!-- DESKRIPSI PRODUK -->
                            <div class="mb-3">
                                <label class="form-label">Deskripsi Produk</label>

                                <textarea
                                    name="deskripsi"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Masukkan deskripsi produk, bahan, ukuran, warna, dan informasi lainnya..."
                                ><?= htmlspecialchars($dataEdit['deskripsi'] ?? $_POST['deskripsi'] ?? ''); ?></textarea>
                            </div>

                            <!-- FOTO PRODUK -->
                            <div class="mb-3">
                                <label class="form-label">Foto Produk</label>

                                <input
                                    type="file"
                                    name="foto"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    <?= $id > 0 ? '' : 'required'; ?>
                                >

                                <small class="text-secondary">
                                    Format JPG, PNG, WEBP. Maksimal 3 MB.
                                </small>
                            </div>

                            <!-- FOTO SAAT INI -->
                            <?php if ($dataEdit && !empty($dataEdit['foto'])): ?>
                                <div class="mb-3">
                                    <label class="form-label">Foto Saat Ini</label>
                                    <br>

                                    <img
                                        src="../assets/img/produk/<?= rawurlencode(basename($dataEdit['foto'])); ?>"
                                        style="width:130px; height:110px; object-fit:cover; border-radius:10px; border:1px solid #e0edfb;"
                                        alt="Foto produk"
                                    >
                                </div>
                            <?php endif; ?>

                            <!-- TOMBOL -->
                            <div class="d-flex gap-2">

                                <button type="submit" name="simpan"
                                        class="btn"
                                        style="background:#80b5e8; color:white;">
                                    <i class="bi bi-save"></i>
                                    Simpan
                                </button>

                                <a href="index.php?page=produk"
                                   class="btn btn-secondary">
                                    Kembali
                                </a>

                            </div>

                        </form>

                    </div>

                </div>
            </div>

        </div>
    </div>

</main>
