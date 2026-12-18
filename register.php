
<?php
session_start();
require_once 'config.php';

$db = new Database();

$pesan = '';
$nama = '';

if (isset($_POST['register'])) {

    $nama = trim($_POST['nama'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    if ($nama === '' || $password === '' || $konfirmasi === '') {
        $pesan = 'Semua kolom wajib diisi.';
    } elseif (strlen($password) < 6) {
        $pesan = 'Password minimal 6 karakter.';
    } elseif ($password !== $konfirmasi) {
        $pesan = 'Konfirmasi password tidak sesuai.';
    } else {

        // CEK NAMA PENGGUNA
        $userLama = $db->getWhere('users', ['nama' => $nama]);

        if (!empty($userLama)) {
            $pesan = 'Nama pengguna sudah digunakan.';
        } else {

            // ENKRIPSI PASSWORD MD5
            $passwordHash = md5($password);

            // SIMPAN DATA CUSTOMER
            $db->insert('users', [
                'nama' => $nama,
                'pass' => $passwordHash,
                'role' => 'customers'
            ]);

            header('Location: index.php?register=berhasil');
            exit;
        }
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Register | FurniKaya</title>

    <!-- BOOTSTRAP ICONS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- ADMINLTE CSS -->
    <link rel="stylesheet" href="assets/css/adminlte.css">

    <style>
        body.register-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #eaf4ff, #c5e1fa);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-box {
            width: 100%;
            max-width: 450px;
            padding: 15px;
        }

        .register-logo a {
            color: #315f87;
            font-size: 42px;
            font-weight: bold;
            text-decoration: none;
        }

        .register-logo span {
            color: #80b6e8;
        }

        .register-card-body {
            padding: 35px;
            border-radius: 20px;
        }

        .register-box-msg {
            color: #315f87;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 25px;
        }

        .form-control {
            background-color: #edf4ff;
            border-color: #d7e6f7;
            padding: 12px;
        }

        .btn-register {
            background-color: #80b6e8;
            border: none;
            color: white;
            font-weight: 600;
            padding: 11px;
            border-radius: 10px;
        }

        .btn-register:hover {
            background-color: #659fd5;
            color: white;
        }

        .link-login {
            color: #659fd5;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>

<body class="register-page">

    <main class="register-box">

        <!-- LOGO -->
        <h1 class="register-logo text-center mb-2">
            <a href="index.php">
                <span>Furni</span>Kaya
            </a>
        </h1>

        <p class="text-center mb-4" style="color:#52799d;">
            Your Space, Your Vibe ✦ Ruangmu, Gayamu
        </p>

        <div class="card shadow border-0"
             style="border-radius:20px;">

            <div class="card-body register-card-body">

                <p class="register-box-msg text-center">
                    Buat Akun FurniKaya
                </p>

                <!-- PESAN ERROR -->
                <?php if ($pesan !== '') { ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($pesan); ?>
                    </div>
                <?php } ?>

                <!-- FORM REGISTER -->
                <form action="" method="POST">

                    <!-- NAMA -->
                    <label class="visually-hidden" for="nama">
                        Nama Pengguna
                    </label>

                    <div class="input-group mb-3">

                        <input
                            type="text"
                            name="nama"
                            id="nama"
                            class="form-control"
                            placeholder="Nama Pengguna"
                            value="<?= htmlspecialchars($nama); ?>"
                            required
                        >

                        <div class="input-group-text">
                            <i class="bi bi-person"></i>
                        </div>

                    </div>

                    <!-- PASSWORD -->
                    <label class="visually-hidden" for="password">
                        Password
                    </label>

                    <div class="input-group mb-3">

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Password (minimal 6 karakter)"
                            required
                        >

                        <div class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </div>

                    </div>

                    <!-- KONFIRMASI PASSWORD -->
                    <label class="visually-hidden"
                           for="konfirmasi_password">
                        Konfirmasi Password
                    </label>

                    <div class="input-group mb-4">

                        <input
                            type="password"
                            name="konfirmasi_password"
                            id="konfirmasi_password"
                            class="form-control"
                            placeholder="Konfirmasi Password"
                            required
                        >

                        <div class="input-group-text">
                            <i class="bi bi-shield-lock"></i>
                        </div>

                    </div>

                    <!-- TOMBOL REGISTER -->
                    <div class="d-grid mb-3">

                        <button
                            type="submit"
                            name="register"
                            class="btn btn-register">

                            Daftar Sekarang

                        </button>

                    </div>

                </form>

                <!-- LINK LOGIN -->
                <p class="text-center mb-0">

                    Sudah punya akun?

                    <a href="index.php" class="link-login">
                        Login di sini
                    </a>

                </p>

            </div>
        </div>

    </main>

    <!-- ADMINLTE JS -->
    <script src="assets/js/adminlte.js"></script>

</body>
</html>
