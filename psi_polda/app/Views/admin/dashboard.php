<?= $this->include('admin/template/head') ?>
<body class="layout-top-nav bg-body-tertiary">
<div class="app-wrapper">

  <?= $this->include('admin/navbar') ?>

  <main class="app-main">
    <div class="app-content-header">
      <div class="container-fluid">
        <div class="row align-items-center mb-2">
          <div class="col-sm-6">
            <h1>Dashboard Administrator</h1>
            <p class="text-muted small mb-0">Ringkasan sistem CAT &amp; Inventori Psikologi Polda Sumatera Selatan</p>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <div class="app-content">
      <div class="container-fluid">
        <!-- KPI Summary Cards -->
        <div class="row g-3 mb-4">
          <div class="col-xl-3 col-sm-6">
            <div class="small-box text-bg-primary mb-0">
              <div class="inner">
                <h3><?= number_format($stats['total_siswa'] ?? 0) ?></h3>
                <p class="mb-0">Peserta Terdaftar</p>
              </div>
              <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4.5 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM14.25 8.625a3.375 3.375 0 116.75 0 3.375 3.375 0 01-6.75 0zM1.5 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM17.25 19.128l-.001.144a2.25 2.25 0 01-.233.96 10.088 10.088 0 005.06-1.01.75.75 0 00.42-.643 4.875 4.875 0 00-6.957-4.611 8.586 8.586 0 011.71 5.157v.003z"></path>
              </svg>
              <a href="<?= base_url('admin/users') ?>" class="small-box-footer link-light link-underline-opacity-0">
                Kelola Peserta <i class="bi bi-arrow-right-circle ms-1"></i>
              </a>
            </div>
          </div>

          <div class="col-xl-3 col-sm-6">
            <div class="small-box text-bg-success mb-0">
              <div class="inner">
                <h3><?= number_format($stats['total_soal'] ?? 0) ?></h3>
                <p class="mb-0">Bank Soal Aktif</p>
              </div>
              <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M11.25 4.533A9.707 9.707 0 006 3a9.735 9.735 0 00-3.25.555.75.75 0 00-.5.707v14.25a.75.75 0 001 .707A8.237 8.237 0 016 18.75c1.995 0 3.823.707 5.25 1.886V4.533zM12.75 20.636A8.214 8.214 0 0118 18.75c.966 0 1.89.166 2.75.47a.75.75 0 001-.708V4.262a.75.75 0 00-.5-.707A9.735 9.735 0 0018 3a9.707 9.707 0 00-5.25 1.533v16.103z"></path>
              </svg>
              <a href="<?= base_url('admin/hasil') ?>" class="small-box-footer link-light link-underline-opacity-0">
                Lihat Rekap Hasil <i class="bi bi-arrow-right-circle ms-1"></i>
              </a>
            </div>
          </div>

          <div class="col-xl-3 col-sm-6">
            <div class="small-box text-bg-warning mb-0">
              <div class="inner">
                <h3><?= number_format($stats['token_aktif'] ?? 0) ?></h3>
                <p class="mb-0">Token Aktif Hari Ini</p>
              </div>
              <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path fill-rule="evenodd" d="M15.75 1.5a6.75 6.75 0 00-6.651 7.906c.067.39-.032.717-.221.906l-6.5 6.499a3 3 0 00-.878 2.121v2.818c0 .414.336.75.75.75H6a.75.75 0 00.75-.75v-1.5h1.5A.75.75 0 009 19.5V18h1.5a.75.75 0 00.53-.22l2.658-2.658c.19-.189.517-.288.906-.22A6.75 6.75 0 1015.75 1.5zm0 3a.75.75 0 000 1.5A2.25 2.25 0 0118 8.25a.75.75 0 001.5 0 3.75 3.75 0 00-3.75-3.75z" clip-rule="evenodd"></path>
              </svg>
              <a href="<?= base_url('admin/token') ?>" class="small-box-footer link-dark link-underline-opacity-0">
                Kelola Token <i class="bi bi-arrow-right-circle ms-1"></i>
              </a>
            </div>
          </div>

          <div class="col-xl-3 col-sm-6">
            <div class="small-box text-bg-secondary mb-0">
              <div class="inner">
                <h3><?= number_format($stats['ujian_hari_ini'] ?? 0) ?></h3>
                <p class="mb-0">Sesi Ujian Hari Ini</p>
              </div>
              <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path fill-rule="evenodd" d="M4.5 3.75a3 3 0 00-3 3v10.5a3 3 0 003 3h15a3 3 0 003-3V6.75a3 3 0 00-3-3h-15zm4.125 3a2.25 2.25 0 100 4.5 2.25 2.25 0 000-4.5zm-3.873 8.703a4.126 4.126 0 017.746 0 .75.75 0 01-.351.92 7.47 7.47 0 01-3.522.877 7.47 7.47 0 01-3.522-.877.75.75 0 01-.351-.92zM15 8.25a.75.75 0 000 1.5h3.75a.75.75 0 000-1.5H15zM14.25 12a.75.75 0 01.75-.75h3.75a.75.75 0 010 1.5H15a.75.75 0 01-.75-.75zm.75 2.25a.75.75 0 000 1.5h1.5a.75.75 0 000-1.5H15z" clip-rule="evenodd"></path>
              </svg>
              <a href="<?= base_url('admin/rh') ?>" class="small-box-footer link-light link-underline-opacity-0">
                Data Riwayat Hidup <i class="bi bi-arrow-right-circle ms-1"></i>
              </a>
            </div>
          </div>
        </div>

        <!-- Quick Actions & Active Tokens -->
        <div class="row g-3">
          <div class="col-lg-5">
            <div class="card h-100">
              <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title"><i class="bi bi-lightning-charge text-warning me-2"></i>Akses Cepat</h5>
              </div>
              <div class="card-body">
                <div class="d-grid gap-2">
                  <a href="<?= base_url('admin/hasil') ?>" class="btn btn-outline-primary text-start d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-bar-chart-line me-2"></i>Rekap Hasil &amp; Ekspor Excel / PDF</span>
                    <i class="bi bi-chevron-right"></i>
                  </a>
                  <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-success text-start d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-people me-2"></i>Data Peserta &amp; Reset Individu</span>
                    <i class="bi bi-chevron-right"></i>
                  </a>
                  <a href="<?= base_url('admin/soalsikapkerjamateri') ?>" class="btn btn-outline-dark text-start d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-grid-3x3-gap me-2"></i>Kelola Soal Sikap Kerja Materi</span>
                    <i class="bi bi-chevron-right"></i>
                  </a>
                  <a href="<?= base_url('admin/rh') ?>" class="btn btn-outline-secondary text-start d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-person-vcard me-2"></i>Cetak PDF Riwayat Hidup (RH)</span>
                    <i class="bi bi-chevron-right"></i>
                  </a>
                  <?php if (session()->get('user_group') === 'owner') : ?>
                  <a href="<?= base_url('admin/reset') ?>" class="btn btn-outline-warning text-start d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-arrow-counterclockwise me-2"></i>Reset Jawaban per Satuan</span>
                    <i class="bi bi-chevron-right"></i>
                  </a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-7">
            <div class="card h-100">
              <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title"><i class="bi bi-key text-success me-2"></i>Token Aktif &amp; Mendatang</h5>
                <a href="<?= base_url('admin/token') ?>" class="btn btn-sm btn-outline-success">Kelola Token</a>
              </div>
              <div class="card-body p-0">
                <div class="table-responsive">
                  <table class="table table-hover mb-0">
                    <thead>
                      <tr>
                        <th class="ps-3">Token</th>
                        <th>Materi / Group</th>
                        <th>Periode Berlaku</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if (! empty($recentTokens)) : ?>
                        <?php foreach ($recentTokens as $tk) : ?>
                          <tr>
                            <td class="ps-3"><span class="badge text-bg-dark font-monospace fs-6"><?= esc($tk->token) ?></span></td>
                            <td><?= esc($tk->group_id == 99 ? 'Riwayat Hidup (RH)' : ($tk->group_nm ?? 'Group ' . $tk->group_id)) ?></td>
                            <td class="text-muted small"><?= esc(date('d/m/Y', strtotime($tk->start_date))) ?> &ndash; <?= esc(date('d/m/Y', strtotime($tk->end_date))) ?></td>
                          </tr>
                        <?php endforeach; ?>
                      <?php else : ?>
                        <tr>
                          <td colspan="3" class="text-center text-muted py-4">Belum ada token aktif saat ini.</td>
                        </tr>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="app-footer">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <div><strong>&copy; <?= date('Y') ?> Bagian Psikologi Biro SDM Polda Sumsel.</strong> Sistem CAT Psikologi Terpadu.</div>
      <div class="d-none d-sm-inline text-muted">AdminLTE v4 &bull; PHP <?= PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION ?></div>
    </div>
  </footer>

</div>

<?= $this->include('admin/template/scriptjs') ?>
</body>
</html>
