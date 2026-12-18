<?php
// Ambil ID produk dari URL
$id = $_GET['id'] ?? 0;

// Ambil data produk dari database
$dataProduk = $db->getWhere('produk', ['id' => $id]);

if (empty($dataProduk)) {
    echo "<div class='alert alert-danger'>Produk tidak ditemukan.</div>";
    return;
}

$produk = $dataProduk[0];

// Proses ketika form dikirim
if (isset($_POST['kirim_pesanan'])) {

    $namaPelanggan = $_SESSION['customers']['nama'] ?? 'Customer';
    $namaProduk = $produk['nama_produk'];
    $jumlah = (int) $_POST['jumlah'];
    $catatan = trim($_POST['catatan']);
    $totalHarga = $produk['harga'] * $jumlah;

    if ($jumlah < 1) {
        echo "<script>alert('Jumlah pesanan minimal 1.');</script>";
    } else {

        $dataPesanan = [
            'nama_pelanggan' => $namaPelanggan,
            'nama_produk' => $namaProduk,
            'jumlah' => $jumlah,
            'catatan' => $catatan,
            'total_harga' => $totalHarga,
            'status_pesanan' => 'Menunggu',
            'status_produksi' => 'Belum Diproduksi',
            'status_pembayaran' => 'Belum Lunas'
        ];

        $simpan = $db->insert('pesanan', $dataPesanan);

        if ($simpan) {

            
            $nomorWhatsApp = '6283131476441';

            $pesanWhatsApp =
                "Halo FurniKaya, saya ingin mengajukan pesanan furniture.\n\n" .
                "Nama: " . $namaPelanggan . "\n" .
                "Produk: " . $namaProduk . "\n" .
                "Harga: Rp" . number_format($produk['harga'], 0, ',', '.') . "\n" .
                "Jumlah: " . $jumlah . "\n" .
                "Total: Rp" . number_format($totalHarga, 0, ',', '.') . "\n" .
                "Catatan: " . ($catatan ?: '-') . "\n\n" .
                "Mohon konfirmasi pesanan saya yaa. Terima kasih.";

            $linkWhatsApp = "https://wa.me/" . $nomorWhatsApp .
                "?text=" . urlencode($pesanWhatsApp);

            echo "<script>
                alert('Pesanan berhasil disimpan! Silakan kirim pesan melalui WhatsApp.');
                window.location.href = " . json_encode($linkWhatsApp) . ";
            </script>";

            exit;

        } else {
            echo "<div class='alert alert-danger'>Pesanan gagal disimpan.</div>";
        }
    }
}
?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Form Pesanan</h3>
            <small class="text-muted">
                Lengkapi informasi pesanan furniture Anda.
            </small>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card shadow-sm">

                <div class="card-header">
                    <h5 class="mb-0">Detail Pesanan</h5>
                </div>

                <div class="card-body">

                    <form method="POST"
                          action="index.php?page=form-pesanan&id=<?= $produk['id']; ?>"
                          onsubmit="return confirm('Yakin ingin memesan produk ini?');">

                        <div class="row">

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    Foto Produk
                                </label>

                                <?php
                                $foto = $produk['foto'] ?? '';
                                $lokasiFoto = '../assets/img/produk/' . $foto;
                                ?>

                                <?php if (!empty($foto) && file_exists($lokasiFoto)): ?>
                                    <img src="<?= htmlspecialchars($lokasiFoto); ?>"
                                         class="img-fluid rounded border"
                                         style="width:100%; max-height:250px; object-fit:cover;">
                                <?php else: ?>
                                    <div class="border rounded p-5 text-center text-muted">
                                        Foto belum tersedia
                                    </div>
                                <?php endif; ?>

                            </div>

                            <div class="col-md-8">

                                <div class="mb-3">
                                    <label class="form-label">
                                        Nama Produk
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           value="<?= htmlspecialchars($produk['nama_produk']); ?>"
                                           readonly>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        Harga Produk
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           value="Rp <?= number_format($produk['harga'], 0, ',', '.'); ?>"
                                           readonly>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        Jumlah Pesanan
                                    </label>

                                    <input type="number"
                                           name="jumlah"
                                           class="form-control"
                                           min="1"
                                           value="1"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        Catatan Pesanan
                                    </label>

                                    <textarea name="catatan"
                                              class="form-control"
                                              rows="3"
                                              placeholder="Contoh: ingin warna cokelat tua atau ukuran tertentu (opsional)"></textarea>
                                </div>

                            </div>

                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">

                            <a href="index.php?page=katalog&id=<?= $produk['id']; ?>"
                               class="btn btn-secondary">
                                Kembali
                            </a>

                            <button type="submit"
                                    name="kirim_pesanan"
                                    class="btn btn-primary">
                                <i class="bi bi-whatsapp"></i>
                                Kirim Pesanan
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</main>
