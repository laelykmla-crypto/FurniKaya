
<?php
$p = $_GET['page'] ?? 'dashboard';

switch ($p) {
    case 'dashboard':
        require_once 'dashboard.php';
        break;

    case 'produk':
        require_once 'produk.php';
        break;

    case 'tambah-produk':
    case 'edit-produk':
        require_once 'form-produk.php';
        break;

    case 'pesanan':
        require_once 'pesanan.php';
        break;

    case 'produksi':
        require_once 'produksi.php';
        break;

    case 'pembayaran':
        require_once 'pembayaran.php';
        break;

    default:
        require_once 'dashboard.php';
        break;
}
