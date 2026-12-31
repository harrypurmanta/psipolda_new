<?php
$session = session();
$uri     = service('request')->getUri()->setSilent();
$seg2    = strtolower($uri->getSegment(2));
?>
<nav class="app-header navbar navbar-expand-xl navbar-dark psi-navbar">
  <div class="container-fluid px-3 px-lg-4">
    <a href="<?= base_url('admin') ?>" class="navbar-brand">
      <img src="<?= base_url('images/bg/logopsi.jpg') ?>" alt="Logo Psikologi" width="34" height="34" class="brand-logo psi-brand-logo">
      <span class="d-none d-sm-inline">Bagian Psikologi Polda Sumsel</span>
      <span class="d-inline d-sm-none">Psi Polda Sumsel</span>
      <span class="psi-role-pill">Admin</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbarCollapse" aria-controls="adminNavbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="adminNavbarCollapse">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-1">
        <li class="nav-item">
          <a href="<?= base_url('admin') ?>" class="nav-link <?= ($seg2 === '' || $seg2 === 'dashboard') ? 'active' : '' ?>">
            <i class="bi bi-speedometer2 me-1"></i> Home
          </a>
        </li>
        <?php if ($session->get('user_group') === 'owner') : ?>
        <li class="nav-item">
          <a href="<?= base_url('admin/soal') ?>" class="nav-link <?= ($seg2 === 'soal') ? 'active' : '' ?>">
            <i class="bi bi-journal-text me-1"></i> Soal
          </a>
        </li>
        <?php endif; ?>
        <li class="nav-item">
          <a href="<?= base_url('admin/soalsikapkerjamateri') ?>" class="nav-link <?= ($seg2 === 'soalsikapkerjamateri') ? 'active' : '' ?>">
            <i class="bi bi-grid-3x3-gap me-1"></i> SK Materi
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= base_url('admin/users') ?>" class="nav-link <?= ($seg2 === 'users') ? 'active' : '' ?>">
            <i class="bi bi-people me-1"></i> Users
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= base_url('admin/hasil') ?>" class="nav-link <?= ($seg2 === 'hasil') ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-line me-1"></i> Hasil
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= base_url('admin/token') ?>" class="nav-link <?= ($seg2 === 'token') ? 'active' : '' ?>">
            <i class="bi bi-key me-1"></i> Token
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= base_url('admin/rh') ?>" class="nav-link <?= ($seg2 === 'rh') ? 'active' : '' ?>">
            <i class="bi bi-person-vcard me-1"></i> RH
          </a>
        </li>
        <?php if ($session->get('user_group') === 'owner') : ?>
        <li class="nav-item">
          <a href="<?= base_url('admin/reset') ?>" class="nav-link <?= ($seg2 === 'reset') ? 'active' : '' ?>">
            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
          </a>
        </li>
        <?php endif; ?>
      </ul>

      <ul class="navbar-nav ms-auto align-items-xl-center gap-2 mt-2 mt-xl-0">
        <?php if ($session->get('user_nm')) : ?>
        <li class="nav-item d-none d-xl-block">
          <span class="text-white-50 small text-nowrap">
            <i class="bi bi-person-check-fill text-warning me-1"></i>
            <?= esc($session->get('user_nm')) ?>
          </span>
        </li>
        <?php endif; ?>
        <li class="nav-item">
          <a href="<?= base_url('login/logout') ?>" class="btn btn-sm btn-outline-light px-3 text-nowrap">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
