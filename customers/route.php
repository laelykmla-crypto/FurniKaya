
<?php
$p = $_GET['page'] ?? 'dashboard';

switch ($p) {
    case 'dashboard':
        require_once 'dashboard.php';
        break;

    case 'katalog':
        require_once 'katalog.php';
        break;

    case 'status-pesanan':
        require_once 'status-pesanan.php';
        break;

    case 'pembayaran':
        require_once 'pembayaran.php';
        break;

    case 'form-pesanan':
        require_once 'form-pesanan.php';
        break;

    default:
        require_once 'dashboard.php';
        break;
}
