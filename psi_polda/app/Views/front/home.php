<?= $this->include('front/include/header') ?>
<body class="layout-top-nav bg-body-tertiary">
  <div class="app-wrapper">
    <?= $this->include('front/navbar') ?>

    <main class="app-main py-4">
      <div class="app-content">
        <div class="container">
          <div class="callout callout-info mb-4">
            <h4 class="fw-bold mb-1"><i class="bi bi-shield-check text-primary me-2"></i>Selamat Datang di Bagian Psikologi Polda Sumsel</h4>
            <p class="text-muted mb-0">Silakan pilih menu <strong>Materi</strong> untuk memulai pengerjaan tes psikologi (CAT) atau menu <strong>RH</strong> untuk pengisian Riwayat Hidup &amp; Inventori Psikologi.</p>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 p-4">
                  <div class="rounded-3 d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width:56px;height:56px;background:linear-gradient(135deg,#1f4e38,#286247);">
                    <i class="bi bi-journal-check fs-3"></i>
                  </div>
                  <div class="flex-grow-1">
                    <h5 class="fw-bold mb-1">Materi Ujian Psikologi</h5>
                    <p class="text-muted small mb-2">Kerjakan paket materi tes psikologi sesuai token ujian aktif.</p>
                    <a href="<?= base_url('materi/pilihanMateri/1') ?>" class="btn btn-sm btn-success px-3">
                      Buka Materi <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 p-4">
                  <div class="rounded-3 d-flex align-items-center justify-content-center text-dark flex-shrink-0" style="width:56px;height:56px;background:linear-gradient(135deg,#ffd875,#c69214);">
                    <i class="bi bi-person-vcard fs-3"></i>
                  </div>
                  <div class="flex-grow-1">
                    <h5 class="fw-bold mb-1">Riwayat Hidup (RH)</h5>
                    <p class="text-muted small mb-2">Lengkapi biodata, riwayat kedinasan, tanda tangan, dan inventori.</p>
                    <a href="<?= base_url('rh') ?>" class="btn btn-sm btn-outline-dark px-3">
                      Isi Riwayat Hidup <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                  </div>
                </div>
              </div>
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
