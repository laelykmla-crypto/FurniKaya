
<?php
// Jika pelanggan membuka detail produk
$detailProduk = null;

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $hasil = $db->getWhere('produk', ['id' => $id]);
    $detailProduk = $hasil[0] ?? null;
}

// Ambil semua produk
$dataProduk = $db->show('produk');
?>

<main class="app-main">
    <div class="app-content">
        <div class="container-fluid py-4">

            <?php if ($detailProduk) : ?>

                <!-- DETAIL PRODUK -->
                <a href="index.php?page=katalog"
                   class="btn btn-sm mb-3"
                   style="background:#dceeff;color:#315d89;">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali ke Katalog
                </a>

                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="row g-4">

                        <div class="col-md-5">
                            <?php if (!empty($detailProduk['foto']) &&
                                file_exists('../assets/img/produk/' . basename($detailProduk['foto']))) : ?>

                                <img
                                    src="../assets/img/produk/<?= rawurlencode(basename($detailProduk['foto'])); ?>"
                                    class="img-fluid rounded-3 w-100"
                                    style="height:350px;object-fit:cover;cursor:zoom-in;"
                                    alt="<?= htmlspecialchars($detailProduk['nama_produk']); ?>"
                                    onclick="zoomGambar(this.src)">

                            <?php else : ?>
                                <div class="d-flex justify-content-center align-items-center rounded-3"
                                     style="height:350px;background:#eaf4ff;">
                                    <i class="bi bi-image"
                                       style="font-size:60px;color:#80b5e8;"></i>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-7">
                            <h2 class="fw-bold" style="color:#315d89;">
                                <?= htmlspecialchars($detailProduk['nama_produk']); ?>
                            </h2>

                            <h4 class="fw-bold mb-4" style="color:#4c91cf;">
                                Rp <?= number_format((float)$detailProduk['harga'], 0, ',', '.'); ?>
                            </h4>

                            <h5 class="fw-bold" style="color:#315d89;">
                                Deskripsi Produk
                            </h5>

                            <p class="text-secondary" style="line-height:1.8;">
                                <?= !empty($detailProduk['deskripsi'])
                                    ? nl2br(htmlspecialchars($detailProduk['deskripsi']))
                                    : 'Belum ada deskripsi produk.'; ?>
                            </p>

                            <a href="index.php?page=form-pesanan&id=<?= (int)$detailProduk['id']; ?>"
                               class="btn mt-3 px-4"
                               style="background:#b9dcfa;color:#244f7d;border-radius:9px;">
                                <i class="bi bi-cart me-1"></i>
                                Ingin Pesan
                            </a>
                        </div>

                    </div>
                </div>

            <?php else : ?>

                <!-- JUDUL HALAMAN -->
                <div class="mb-4">
                    <h2 class="welcome-title">
                        <i class="bi bi-grid me-2"></i>
                        Katalog Produk
                    </h2>

                    <p class="text-secondary">
                        Temukan furniture yang sesuai dengan kebutuhanmu.
                        Pilih produk favoritmu dari koleksi FurniKaya.
                    </p>
                </div>

                <!-- BANNER -->
                <div class="p-4 rounded-4 mb-4"
                     style="background:linear-gradient(120deg,#dceeff,#a9d1f7);">
                    <h4 class="fw-bold" style="color:#244f7d;">
                        Temukan Furniture Impianmu
                    </h4>

                    <p class="mb-0" style="color:#315d89;">
                        Berbagai pilihan furniture tersedia untuk melengkapi
                        kebutuhan rumah dan ruanganmu.
                    </p>
                </div>

                <!-- DAFTAR PRODUK -->
                <div class="row g-4">

                    <?php if (!empty($dataProduk)) : ?>

                        <?php foreach ($dataProduk as $produk) : ?>
                            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                                <div class="card h-100 border-0 shadow-sm"
                                     style="border-radius:15px;overflow:hidden;">

                                    <!-- FOTO -->
                                    <?php if (!empty($produk['foto']) &&
                                        file_exists('../assets/img/produk/' . basename($produk['foto']))) : ?>

                                        <img
                                            src="../assets/img/produk/<?= rawurlencode(basename($produk['foto'])); ?>"
                                            class="card-img-top"
                                            alt="<?= htmlspecialchars($produk['nama_produk']); ?>"
                                            style="height:200px;object-fit:cover;cursor:zoom-in;"
                                            onclick="zoomGambar(this.src)">

                                    <?php else : ?>
                                        <div class="d-flex align-items-center justify-content-center"
                                             style="height:200px;background:#eaf4ff;">
                                            <i class="bi bi-image"
                                               style="font-size:50px;color:#80b5e8;"></i>
                                        </div>
                                    <?php endif; ?>

                                    <!-- INFORMASI SINGKAT -->
                                    <div class="card-body">
                                        <h5 class="fw-bold mb-3"
                                            style="color:#315d89;">
                                            <?= htmlspecialchars($produk['nama_produk']); ?>
                                        </h5>

                                        <p class="fw-bold mb-3"
                                           style="color:#4c91cf;font-size:17px;">
                                            Rp <?= number_format((float)$produk['harga'], 0, ',', '.'); ?>
                                        </p>

                                        <a href="index.php?page=katalog&id=<?= (int)$produk['id']; ?>"
                                           class="btn w-100"
                                           style="background:#dceeff;color:#315d89;border-radius:9px;">
                                            <i class="bi bi-eye me-1"></i>
                                            Lihat Produk
                                        </a>
                                    </div>

                                </div>
                            </div>
                        <?php endforeach; ?>

                    <?php else : ?>
                        <div class="col-12">
                            <div class="text-center p-5"
                                 style="background:white;border-radius:15px;border:1px solid #e0edfb;">
                                <i class="bi bi-box-seam"
                                   style="font-size:55px;color:#80b5e8;"></i>

                                <h5 class="fw-bold mt-3" style="color:#315d89;">
                                    Belum Ada Produk
                                </h5>

                                <p class="text-secondary mb-0">
                                    Saat ini belum ada produk furniture yang tersedia.
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>

            <?php endif; ?>

        </div>
    </div>

    <!-- MODAL ZOOM GAMBAR -->
    <div id="modalZoom"
         onclick="tutupZoom()"
         style="
            display:none;
            position:fixed;
            z-index:99999;
            inset:0;
            background:rgba(0,0,0,0.85);
            justify-content:center;
            align-items:center;
            padding:20px;
         ">

        <button type="button"
                onclick="tutupZoom()"
                style="
                    position:absolute;
                    top:20px;
                    right:30px;
                    border:none;
                    background:none;
                    color:white;
                    font-size:35px;
                    cursor:pointer;
                ">
            &times;
        </button>

        <img id="gambarZoom"
             src=""
             alt="Preview produk"
             onclick="event.stopPropagation()"
             style="
                max-width:90%;
                max-height:85vh;
                object-fit:contain;
                border-radius:10px;
             ">
    </div>

    <!-- JAVASCRIPT ZOOM -->
    <script>
    function zoomGambar(src) {
        document.getElementById('gambarZoom').src = src;
        document.getElementById('modalZoom').style.display = 'flex';
    }

    function tutupZoom() {
        document.getElementById('modalZoom').style.display = 'none';
        document.getElementById('gambarZoom').src = '';
    }
    </script>

</main>
