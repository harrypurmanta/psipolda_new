<?php
$session = session();
$uri     = service('request')->getUri()->setSilent();
$seg1    = strtolower($uri->getSegment(1));
$seg2    = strtolower($uri->getSegment(2));
?>
<nav class="app-header navbar navbar-expand-lg navbar-dark psi-navbar">
  <div class="container-fluid px-3 px-lg-4">
    <a href="<?= base_url('home') ?>" class="navbar-brand">
      <img src="<?= base_url('images/bg/logopsi.jpg') ?>" alt="Logo Psikologi" width="34" height="34" class="brand-logo psi-brand-logo">
      <span class="d-none d-sm-inline">Bagian Psikologi Polda Sumsel</span>
      <span class="d-inline d-sm-none">Psi Polda Sumsel</span>
      <span class="psi-role-pill d-none d-sm-inline-block">Peserta</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#frontNavbarCollapse" aria-controls="frontNavbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="frontNavbarCollapse">
      <?php if ($seg1 !== 'tryout') : ?>
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-1">
          <li class="nav-item">
            <a href="<?= base_url('home') ?>" class="nav-link <?= ($seg1 === '' || $seg1 === 'home') ? 'active' : '' ?>">
              <i class="bi bi-house-door me-1"></i> Home
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= base_url('materi/pilihanMateri/1') ?>" class="nav-link <?= ($seg1 === 'materi') ? 'active' : '' ?>">
              <i class="bi bi-journal-check me-1"></i> Materi
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= base_url('rh') ?>" class="nav-link <?= ($seg1 === 'rh') ? 'active' : '' ?>">
              <i class="bi bi-person-vcard me-1"></i> RH
            </a>
          </li>
        </ul>
      <?php elseif ($seg2 !== 'hasiltryout') : ?>
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-1">
          <li class="nav-item">
            <a href="<?= base_url('home') ?>" class="nav-link">
              <i class="bi bi-house-door me-1"></i> Home
            </a>
          </li>
        </ul>
      <?php endif; ?>

      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item dropdown user-menu">
          <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="<?= base_url('dist/img/user2-160x160.jpg') ?>" class="user-image rounded-circle shadow-sm" alt="User Image" style="width:30px;height:30px;object-fit:cover;">
            <span class="d-inline"><?= esc($session->get('person_nm') ?? $session->get('user_nm') ?? 'Peserta') ?></span>
          </a>
          <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end shadow border-0 mt-2">
            <li class="user-header text-bg-success text-center p-3" style="background: linear-gradient(135deg, #143526, #1f4e38) !important;">
              <img src="<?= base_url('dist/img/user2-160x160.jpg') ?>" class="rounded-circle shadow mb-2" alt="User Image" style="width:64px;height:64px;object-fit:cover;">
              <p class="mb-0 fw-semibold">
                <?= esc($session->get('person_nm') ?? '-') ?>
                <?php if ($session->get('satuan')) : ?>
                  <span class="d-block small fw-normal opacity-75">Satuan: <?= esc($session->get('satuan')) ?></span>
                <?php endif; ?>
                <?php if ($session->get('birth_dttm')) : ?>
                  <small class="d-block opacity-75"><?= esc($session->get('birth_dttm')) ?></small>
                <?php endif; ?>
              </p>
            </li>
            <li class="user-footer d-flex justify-content-between p-2 bg-light">
              <a href="<?= base_url('home') ?>" class="btn btn-sm btn-outline-secondary">Beranda</a>
              <a href="<?= base_url('login/logout') ?>" class="btn btn-sm btn-danger">
                <i class="bi bi-box-arrow-right me-1"></i> Sign out
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>
