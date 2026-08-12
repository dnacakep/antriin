<?php
/**
 * Layout atas untuk halaman legal (Kebijakan Privasi, Syarat & Ketentuan, dll).
 * Harus dipanggil setelah require inc/functions.php.
 * Variabel yang harus diset sebelum include: $legalTitle, $legalIcon
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($legalTitle) ?> — <?= APP_NAME ?></title>
<meta name="robots" content="index, follow">
<link rel="stylesheet" href="<?= base_url() ?>/assets/css/style.css">
</head>
<body class="legal-page">

<header class="navbar">
  <div class="container nav-inner">
    <a href="<?= base_url() ?>/" class="brand">
      <span class="brand-mark">📋</span>
      <span class="brand-name"><?= APP_NAME ?></span>
    </a>
    <nav>
      <a href="<?= base_url() ?>/#cari">Cari Tempat</a>
      <a href="<?= base_url() ?>/#daftar" class="btn btn-primary btn-sm">Daftarkan Usaha</a>
    </nav>
  </div>
</header>

<section class="legal-hero">
  <div class="container">
    <div class="legal-hero-inner">
      <div class="legal-icon"><?= htmlspecialchars($legalIcon) ?></div>
      <div>
        <h1><?= htmlspecialchars($legalTitle) ?></h1>
        <p>Terakhir diperbarui: <b><?= date('d F Y') ?></b></p>
      </div>
    </div>
  </div>
</section>

<main class="container legal-main">
