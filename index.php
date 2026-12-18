
<?php
session_start();
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $pass = $_POST['pass'] ?? '';

    $db = new Database();
    $user = $db->get('users', ['nama' => $nama]);

    if ($user) {
        $passwordDB = (string) $user['pass'];

        if (
            md5($pass) === $passwordDB ||
            $pass === $passwordDB
        ) {
            $role = strtolower(trim($user['role']));

            if ($role === 'customers') {
                $_SESSION['customers'] = $user;
                header('Location: customers/index.php');
                exit;

            } elseif ($role === 'owner') {
                $_SESSION['owner'] = $user;
                header('Location: owner/index.php');
                exit;
            } else {
                $error = 'Role akun tidak dikenali.';
            }

        } else {
            $error = 'Kata kunci salah.';
        }

    } else {
        $error = 'Nama pengguna tidak ditemukan.';
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>FurniKaya | Login Page</title>

    <script>
      (() => {
        'use strict';
        const root = document.documentElement;

        if (root.getAttribute('data-lte-color-mode') === 'off') {
          return;
        }

        const STORAGE_KEY = 'lte-theme';
        let stored = null;

        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {}

        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';

        if (stored === 'dark' || stored === 'light') {
          resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
          resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
          resolved = 'dark';
        }

        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;

        if (resolved !== authored) {
          root.setAttribute('data-lte-theme-resolved', '');
        }
      })();
    </script>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" />

    <meta name="title" content="FurniKaya | Login Page" />
    <meta name="author" content="FurniKaya" />
    <meta name="description" content="Login page FurniKaya." />

    <meta name="supported-color-schemes" content="light dark" />

    <link rel="preload" href="assets/css/adminlte.css" as="style" />

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      crossorigin="anonymous"
    />

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />

    <link rel="stylesheet" href="assets/css/adminlte.css" />

<style>
  body.login-page {
    background: linear-gradient(
      135deg,
      #EFF7FF 0%,
      #D7E9FC 50%,
      #B6D5F7 100%
    ) !important;
    min-height: 100vh;
    overflow-x: hidden;
    position: relative;
    padding: 30px 15px;
  }

  body.login-page::before,
  body.login-page::after {
    content: "";
    position: fixed;
    width: 280px;
    height: 280px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.35);
    pointer-events: none;
    z-index: 0;
  }

  body.login-page::before {
    top: -130px;
    left: -100px;
  }

  body.login-page::after {
    right: -100px;
    bottom: -140px;
  }

  .login-box {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 440px;
  }

  .login-box .card {
    border: 1px solid #FFFFFF;
    border-radius: 22px;
    overflow: hidden;
    background: #FFFFFF;
    box-shadow: 0 15px 40px rgba(91, 142, 201, 0.22);
  }

  .login-card-body {
    padding: 32px 30px;
  }

  .login-logo {
    margin-bottom: 24px;
    font-size: 42px;
    font-weight: 800;
    letter-spacing: -1.5px;
  }

  .login-logo a {
    color: #315F96 !important;
    text-decoration: none;
  }

  .login-logo a b {
    color: #83B4ED;
  }

  .login-logo::after {
    content: "Your Space, Your Vibe ✦ Ruangmu, Gayamu";
    display: block;
    margin-top: 10px;
    color: #416A9D;
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 0.3px;
  }

  .login-box-msg {
    color: #315F96;
    font-size: 17px;
    font-weight: 600;
    padding: 0 0 22px;
  }

  .login-box .form-control {
    min-height: 49px;
    border: 1px solid #D4E5F8;
    border-radius: 11px 0 0 11px;
    color: #315F96;
    background: #FAFCFF;
    box-shadow: none;
    transition: 0.25s ease;
  }

  .login-box .form-control:focus {
    border-color: #83B4ED;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(131, 180, 237, 0.2);
  }

  .login-box .form-control::placeholder {
    color: #8198B4;
  }

  .login-box .input-group-text {
    border: 1px solid #D4E5F8;
    border-radius: 0 11px 11px 0;
    background: #EAF4FF;
    color: #416A9D;
  }

  .login-box .form-check-label {
    color: #526B89;
  }

  .login-box .form-check-input:checked {
    background-color: #83B4ED;
    border-color: #83B4ED;
  }

  .login-box .btn-primary {
    min-height: 46px;
    border: none;
    border-radius: 11px;
    background: #83B4ED;
    color: #FFFFFF;
    font-weight: 600;
    transition: all 0.25s ease;
    box-shadow: 0 5px 12px rgba(91, 142, 201, 0.2);
  }

  .login-box .btn-primary:hover {
    background: #5E96D4;
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(91, 142, 201, 0.3);
  }

  .login-card-body a:not(.login-logo a) {
    color: #548AC5;
    font-weight: 500;
    text-decoration: none;
  }

  .login-card-body a:not(.login-logo a):hover {
    color: #315F96;
    text-decoration: underline;
  }

  .login-card-body p {
    margin-top: 10px;
  }

  .furnikaya-decor {
    position: fixed;
    z-index: 0;
    font-size: clamp(65px, 10vw, 120px);
    opacity: 0.65;
    filter: drop-shadow(0 10px 15px rgba(91, 142, 201, 0.15));
    pointer-events: none;
  }

  .decor-left {
    left: 5%;
    bottom: 12%;
    transform: rotate(-8deg);
  }

  .decor-right {
    right: 5%;
    bottom: 12%;
    transform: rotate(6deg);
  }

  .furnikaya-sparkle {
    position: fixed;
    z-index: 0;
    color: #FFFFFF;
    font-size: 38px;
    pointer-events: none;
  }

  .sparkle-one {
    top: 18%;
    left: 15%;
  }

  .sparkle-two {
    top: 25%;
    right: 17%;
  }

  @media (max-width: 700px) {
    .furnikaya-decor {
      opacity: 0.2;
      font-size: 65px;
    }

    .decor-left {
      left: 1%;
      bottom: 3%;
    }

    .decor-right {
      right: 1%;
      bottom: 3%;
    }

    .furnikaya-sparkle {
      opacity: 0.5;
    }
  }

  @media (max-width: 480px) {
    .login-box {
      max-width: 100%;
    }

    .login-logo {
      font-size: 35px;
    }

    .login-card-body {
      padding: 25px 20px;
    }
  }
</style>
</head>

<body class="login-page bg-body-secondary">

    <div class="furnikaya-decor decor-left" aria-hidden="true"></div>

    <div class="furnikaya-decor decor-right" aria-hidden="true">
      🛋
    </div>

    <div class="furnikaya-sparkle sparkle-one" aria-hidden="true">
      ✦
    </div>

    <div class="furnikaya-sparkle sparkle-two" aria-hidden="true">
      ✧
    </div>

    <main class="login-box">

      <h1 class="login-logo">
        <a href="index.php"><b>Furni</b>Kaya</a>
      </h1>

      <div class="card">
        <div class="card-body login-card-body">

          <p class="login-box-msg">
            Senang melihatmu kembali!
          </p>

          <?php if ($error !== ''): ?>
            <div class="alert alert-danger">
              <?= htmlspecialchars($error) ?>
            </div>
          <?php endif; ?>

          <form action="" method="POST">

            <label class="visually-hidden" for="loginNama">
              Masukkan Nama Anda
            </label>

            <div class="input-group mb-3">
              <input
                id="loginNama"
                name="nama"
                type="text"
                class="form-control"
                placeholder="Masukkan Nama Anda"
                required
              />

              <div class="input-group-text">
                <span class="bi bi-envelope"></span>
              </div>
            </div>

            <label class="visually-hidden" for="loginPass">
              Kata Kunci
            </label>

            <div class="input-group mb-3">
              <input
                id="loginPass"
                name="pass"
                type="password"
                class="form-control"
                placeholder="Kata Kunci"
                required
              />

              <div class="input-group-text">
                <span class="bi bi-lock-fill"></span>
              </div>
            </div>

            <div class="row">
              <div class="col-8">
                <div class="form-check">
                  <input
                    class="form-check-input"
                    type="checkbox"
                    id="flexCheckDefault"
                  />

                  <label class="form-check-label" for="flexCheckDefault">
                    Ingat Akun Saya
                  </label>
                </div>
              </div>

              <div class="col-4">
                <div class="d-grid gap-2">
                  <button type="submit" class="btn btn-primary">
                    Yuk, Masuk!
                  </button>
                </div>
              </div>
            </div>

          </form>

          <p class="mb-1">
            <a href="forgot-password.html">
              Lupa Kata Kuncimu?
            </a>
          </p>

          <p class="mb-0">
            <a href="register.php" class="text-center">
              Mau belanja furniture kece? Yuk, bikin akun!
            </a>
          </p>

        </div>
      </div>
    </main>

    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>

    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>

    <script src="assets/js/adminlte.js"></script>

    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';

      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };

      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>

</body>
</html>
