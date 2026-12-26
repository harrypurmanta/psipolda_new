<?php
$session = session();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Bagian Psikologi Polda Sumsel') ?></title>
  <link rel="icon" href="<?= base_url('images/bg/favicon.ico') ?>" type="image/x-icon">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Icons: Font Awesome 5 + FA4 Shims + Bootstrap Icons -->
  <link rel="stylesheet" href="<?= base_url('plugins/fontawesome-free/css/all.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('plugins/fontawesome-free/css/v4-shims.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte4/icons/bootstrap-icons.min.css') ?>">

  <!-- Plugins (Bootstrap 5 compatible) -->
  <link rel="stylesheet" href="<?= base_url('plugins/select2/css/select2.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte4/plugins/select2-bs5/select2-bootstrap-5-theme.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('plugins/sweetalert2/sweetalert2.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('plugins/toastr/toastr.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte4/plugins/datatables-bs5/dataTables.bootstrap5.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte4/plugins/datatables-bs5/responsive.bootstrap5.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte4/plugins/datatables-bs5/buttons.bootstrap5.min.css') ?>">

  <!-- Unified AdminLTE v4 (Bootstrap 5.3) & Polda Sumsel Theme -->
  <link rel="stylesheet" href="<?= base_url('assets/adminlte4/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte4/css/psipolda-theme.css?v=4.0.6') ?>">
</head>
