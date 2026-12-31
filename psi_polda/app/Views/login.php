<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Bagian Psikologi Polda Sumsel</title>
  <link rel="icon" href="<?= base_url('images/bg/favicon.ico') ?>" type="image/x-icon">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Icons & AdminLTE v4 (Bootstrap 5.3) -->
  <link rel="stylesheet" href="<?= base_url('plugins/fontawesome-free/css/all.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte4/icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte4/css/adminlte.min.css') ?>">

  <style>
    :root {
      --psi-primary: #1f4e38;
      --psi-dark: #143526;
      --psi-gold: #c69214;
      --psi-bg: #f4f7f5;
    }
    html, body {
      height: 100%;
    }
    body.login-page {
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      min-height: 100vh;
      min-height: 100dvh;
      background-color: var(--psi-bg);
      margin: 0;
    }
    .psi-login-box {
      width: 100%;
      max-width: 420px;
    }
    .psi-login-card {
      border: 1px solid rgba(31, 78, 56, 0.12);
      border-radius: 1rem;
      overflow: hidden;
      background: #ffffff;
      box-shadow: 0 12px 32px -12px rgba(16, 26, 20, 0.16);
    }
    .psi-login-bar {
      height: 5px;
      background: linear-gradient(90deg, var(--psi-primary), var(--psi-gold), var(--psi-primary));
    }
    .psi-logo-wrap {
      width: clamp(60px, 14vw, 76px);
      height: clamp(60px, 14vw, 76px);
      margin: 0 auto 0.75rem;
      border-radius: 50%;
      padding: 3px;
      border: 2px solid rgba(198, 146, 20, 0.65);
      background: #ffffff;
      box-shadow: 0 6px 18px rgba(31, 78, 56, 0.12);
    }
    .psi-logo-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 50%;
    }
    .btn-psi {
      background: linear-gradient(135deg, #245e43 0%, #17422e 100%);
      border: none;
      color: #ffffff;
      font-weight: 700;
      padding: 0.65rem 1rem;
      border-radius: 0.65rem;
    }
    .btn-psi:hover {
      background: linear-gradient(135deg, #2d7353 0%, #1e533b 100%);
      color: #ffffff;
    }
    .btn-psi-register {
      border-radius: 0.65rem;
      padding: 0.65rem 1rem;
      font-weight: 600;
    }
  </style>
</head>
<body class="login-page d-flex flex-column justify-content-center align-items-center px-3 py-4">
  <main class="psi-login-box my-auto">
    <div class="card psi-login-card">
      <div class="psi-login-bar"></div>
      <div class="card-body p-3 p-sm-4">
        <div class="text-center mb-4">
          <div class="psi-logo-wrap">
            <img src="<?= base_url('images/bg/logopsi.jpg') ?>" alt="Bagian Psikologi Polda Sumsel">
          </div>
          <h4 class="fw-bold mb-1 text-dark">Selamat Datang</h4>
          <p class="text-muted small mb-0">Bagian Psikologi Biro SDM Polda Sumsel</p>
        </div>

        <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger small py-2" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <form action="<?= base_url('login/checklogin') ?>" method="post" autocomplete="off">
          <div class="mb-3">
            <label for="username" class="form-label small fw-semibold text-secondary">Username / NRP</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="bi bi-person-fill text-secondary"></i></span>
              <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan Username / NRP" required autofocus>
            </div>
          </div>

          <div class="mb-4">
            <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="bi bi-lock-fill text-secondary"></i></span>
              <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan Password" required>
              <button class="btn btn-outline-secondary" type="button" id="togglePwd" aria-label="Tampilkan Password">
                <i class="bi bi-eye" id="togglePwdIcon"></i>
              </button>
            </div>
          </div>

          <div class="row g-2">
            <div class="col-12 col-sm-8">
              <button type="submit" class="btn btn-psi w-100">
                <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
              </button>
            </div>
            <div class="col-12 col-sm-4">
              <a href="<?= base_url('login/register') ?>" class="btn btn-outline-secondary btn-psi-register w-100">
                Register
              </a>
            </div>
          </div>
        </form>
      </div>
    </div>

    <div class="text-center text-muted small mt-3">
      &copy; <?= date('Y') ?> Bagian Psikologi Biro SDM Polda Sumsel
    </div>
  </main>

  <script src="<?= base_url('plugins/jquery/jquery.min.js') ?>"></script>
  <script src="<?= base_url('assets/adminlte4/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= base_url('assets/adminlte4/js/adminlte.min.js') ?>"></script>
  <script>
    document.getElementById('togglePwd').addEventListener('click', function () {
      var inp = document.getElementById('password');
      var ico = document.getElementById('togglePwdIcon');
      if (inp.type === 'password') {
        inp.type = 'text';
        ico.className = 'bi bi-eye-slash';
      } else {
        inp.type = 'password';
        ico.className = 'bi bi-eye';
      }
    });
  </script>
</body>
</html>
