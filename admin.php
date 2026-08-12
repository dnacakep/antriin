<?php
require_once __DIR__ . '/inc/functions.php';
session_start();

$slug = trim($_GET['venue'] ?? '');
$venue = null;
if ($slug !== '') {
    $venue = find_venue_by_slug($slug);
    if (!$venue) {
        http_response_code(404);
        die('Venue tidak ditemukan');
    }
}

$isLoggedIn = $venue !== null
    && !empty($_SESSION['admin_venue'])
    && (int)$_SESSION['admin_venue'] === (int)$venue['id'];

$theme = $venue ? htmlspecialchars($venue['theme_color'] ?: '#0ea5e9') : '#0ea5e9';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $isLoggedIn ? 'Dashboard — ' . htmlspecialchars($venue['name']) : 'Login Admin' ?> | <?= APP_NAME ?></title>
<link rel="stylesheet" href="<?= base_url() ?>/assets/css/style.css">
<style>:root { --theme: <?= $theme ?>; --theme-dark: color-mix(in srgb, <?= $theme ?> 70%, black); }</style>
</head>
<body class="admin-body" data-venue="<?= htmlspecialchars($slug) ?>" data-logged="<?= $isLoggedIn ? '1' : '0' ?>">

<?php if (!$venue): ?>
  <!-- Pilih venue -->
  <div class="center-page">
    <div class="card-form narrow">
      <h2>⚙️ Login Admin</h2>
      <p>Masukkan slug / link venue kamu untuk login sebagai admin.</p>
      <form method="get" action="<?= base_url() ?>/admin.php" class="stack">
        <div class="form-field">
          <label for="vslug">Slug venue</label>
          <input type="text" id="vslug" name="venue" placeholder="contoh: rs-harapan-sehat" required>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Lanjut →</button>
      </form>
      <p class="muted"><a href="<?= base_url() ?>/">← Kembali ke beranda</a></p>
    </div>
  </div>

<?php elseif (!$isLoggedIn): ?>
  <!-- Form login -->
  <div class="center-page">
    <div class="card-form narrow">
      <div class="venue-id">
        <?php if ($venue['logo']): ?>
          <img class="venue-logo-lg" src="<?= base_url() ?>/<?= htmlspecialchars($venue['logo']) ?>" alt="">
        <?php else: ?><div class="venue-logo-lg">🏢</div><?php endif; ?>
        <h2><?= htmlspecialchars($venue['name']) ?></h2>
      </div>
      <p>Masuk sebagai admin untuk mengelola antrian.</p>
      <form id="login-form" class="stack">
        <div class="form-field">
          <label for="a-pass">Password admin</label>
          <input type="password" id="a-pass" required autofocus>
        </div>
        <div id="login-msg" class="form-msg"></div>
        <button class="btn btn-primary btn-block" type="submit">Masuk</button>
      </form>
      <p class="muted"><a href="<?= base_url() ?>/">← Kembali ke beranda</a></p>
    </div>
  </div>

<?php else: ?>
  <!-- Dashboard -->
  <header class="navbar">
    <div class="container nav-inner">
      <a class="brand" href="<?= base_url() ?>/admin.php?venue=<?= htmlspecialchars($slug) ?>">
        <span class="brand-mark">⚙️</span>
        <span class="brand-name"><?= htmlspecialchars($venue['name']) ?></span>
      </a>
      <nav>
        <a href="<?= base_url() ?>/v/<?= htmlspecialchars($slug) ?>" target="_blank">📱 Halaman Publik</a>
        <a href="<?= base_url() ?>/tv/<?= htmlspecialchars($slug) ?>" target="_blank">📺 TV Display</a>
        <button class="btn btn-ghost btn-sm" id="btn-logout">Keluar</button>
      </nav>
    </div>
  </header>

  <main class="container admin-main">

    <!-- Statistik -->
    <section class="stat-grid" id="stat-grid">
      <div class="stat"><span class="stat-label">Menunggu</span><b id="st-waiting">–</b></div>
      <div class="stat"><span class="stat-label">Dipanggil / Dilayani</span><b id="st-active">–</b></div>
      <div class="stat"><span class="stat-label">Selesai Hari Ini</span><b id="st-done">–</b></div>
      <div class="stat"><span class="stat-label">Total Hari Ini</span><b id="st-total">–</b></div>
    </section>

    <!-- Papan panggilan per loket -->
    <section class="panel">
      <div class="panel-head">
        <h2>🎛️ Papan Panggilan</h2>
        <button class="btn btn-primary btn-sm" id="btn-add-counter">+ Tambah Loket</button>
      </div>
      <div id="admin-counters" class="counter-grid">
        <!-- diisi JS -->
      </div>
    </section>

    <!-- Daftar menunggu -->
    <section class="panel">
      <div class="panel-head"><h2>📋 Antrian Menunggu</h2></div>
      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>No.</th><th>Loket</th><th>Nama</th><th>No. HP</th><th>Waktu</th><th>Aksi</th></tr></thead>
          <tbody id="admin-waiting"></tbody>
        </table>
      </div>
    </section>

    <!-- Kelola loket -->
    <section class="panel hidden" id="panel-counters">
      <div class="panel-head"><h2>🏢 Kelola Loket</h2></div>
      <div class="counter-manage" id="counter-manage-list"></div>
    </section>

  </main>

  <!-- Modal tambah loket -->
  <div class="modal-backdrop hidden" id="modal-add-counter">
    <div class="modal card-form">
      <h3>Tambah Loket</h3>
      <div class="form-grid">
        <div class="form-field">
          <label for="mc-name">Nama loket *</label>
          <input type="text" id="mc-name" placeholder="contoh: Pendaftaran, Kasir, Cuci Motor">
        </div>
        <div class="form-field">
          <label for="mc-prefix">Prefix nomor * <small>(1-3 huruf)</small></label>
          <input type="text" id="mc-prefix" placeholder="contoh: A" maxlength="3" style="text-transform:uppercase">
        </div>
      </div>
      <div id="mc-msg" class="form-msg"></div>
      <div class="modal-actions">
        <button class="btn btn-ghost" id="mc-cancel">Batal</button>
        <button class="btn btn-primary" id="mc-save">Simpan</button>
      </div>
    </div>
  </div>
<?php endif; ?>

<script>
window.APP_BASE = <?= json_encode(base_url()) ?>;
window.VENUE_SLUG = <?= json_encode($slug) ?>;
window.VENUE_NAME = <?= json_encode($venue ? $venue['name'] : '') ?>;
</script>
<script src="<?= base_url() ?>/assets/js/admin.js"></script>
</body>
</html>
