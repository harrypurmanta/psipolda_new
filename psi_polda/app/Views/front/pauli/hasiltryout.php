<?= $this->include('front/include/header') ?>
<body class="layout-top-nav bg-body-tertiary">
  <div class="app-wrapper">
    <?= $this->include('front/navbar') ?>

    <main class="app-main py-4">
      <div class="app-content">
        <div class="container">
          <div class="card shadow-sm border-0 mx-auto text-center p-4 p-md-5" style="max-width: 640px;">
            <div class="mb-3">
              <i class="bi bi-check-circle-fill text-success" style="font-size: 3.25rem;"></i>
            </div>
            <h2 class="fw-bold mb-2">TERIMA KASIH</h2>
            <p class="text-muted fs-5 mb-4">Anda telah selesai mengerjakan materi ini.</p>
            <div>
              <a href="<?= base_url('home') ?>" class="btn btn-primary px-4">
                <i class="bi bi-house-door me-1"></i> Kembali ke Beranda
              </a>
            </div>
          </div>
        </div>
      </div>
    </main>

    <?= $this->include('front/footer') ?>
  </div>
  <?= $this->include('front/include/js') ?>
</body>
</html>
