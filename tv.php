<?php
require_once __DIR__ . '/inc/functions.php';
require_once __DIR__ . '/inc/ads.php';

$slug = trim($_GET['slug'] ?? '');
$venue = find_venue_by_slug($slug);
if (!$venue) {
    http_response_code(404);
    die('Venue tidak ditemukan');
}
$theme = htmlspecialchars($venue['theme_color'] ?: '#0ea5e9');
$kiosk = isset($_GET['kiosk']);
$venueUrl = base_url() . '/v/' . $venue['slug'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>TV Display — <?= htmlspecialchars($venue['name']) ?> | <?= APP_NAME ?></title>
<link rel="stylesheet" href="<?= base_url() ?>/assets/css/style.css">
<style>
  :root { --theme: <?= $theme ?>; --theme-dark: color-mix(in srgb, <?= $theme ?> 70%, black); }
</style>
<?= ads_loader_script() ?>
</head>
<body class="tv-body <?= $kiosk ? 'kiosk' : '' ?>" data-venue="<?= htmlspecialchars($venue['slug']) ?>" data-venue-url="<?= htmlspecialchars($venueUrl) ?>">

<!-- Overlay kiosk: sekali klik untuk fullscreen + aktifkan suara -->
<div id="tv-kiosk-overlay" class="tv-kiosk-overlay hidden">
  <div class="tv-kiosk-card">
    <div class="tv-kiosk-logo">📺</div>
    <h2>Mode Kiosk TV Display</h2>
    <p>Klik untuk membuka layar penuh & mengaktifkan suara panggilan.</p>
    <button id="tv-kiosk-start" class="btn btn-primary">▶ Mulai Tampilan</button>
  </div>
</div>

<div class="tv-shell">

  <header class="tv-header">
    <div class="tv-brand">
      <?php if ($venue['logo']): ?>
        <img class="tv-logo" src="<?= base_url() ?>/<?= htmlspecialchars($venue['logo']) ?>" alt="">
      <?php else: ?>
        <div class="tv-logo emoji">🏢</div>
      <?php endif; ?>
      <div>
        <h1 class="tv-venue-name"><?= htmlspecialchars($venue['name']) ?></h1>
        <p class="tv-sub">Silakan menuju loket yang dipanggil</p>
      </div>
    </div>
    <div class="tv-header-right">
      <button id="tv-sound" class="tv-icon-btn" title="Aktifkan / nonaktifkan suara">🔊</button>
      <button id="tv-fullscreen" class="tv-icon-btn" title="Layar penuh (F11)">⛶</button>
      <div class="tv-clock" id="tv-clock"></div>
    </div>
  </header>

  <!-- Layar IDLE: tidak ada antrian aktif → branding + iklan -->
  <section id="tv-idle" class="tv-idle">
    <div class="tv-idle-brand">
      <div class="tv-idle-logo">
        <?php if ($venue['logo']): ?>
          <img src="<?= base_url() ?>/<?= htmlspecialchars($venue['logo']) ?>" alt="">
        <?php else: ?><span>🏢</span><?php endif; ?>
      </div>
      <h2 class="tv-idle-title">SELAMAT DATANG</h2>
      <p class="tv-idle-name"><?= htmlspecialchars($venue['name']) ?></p>
      <p class="tv-idle-sub">Ambil nomor antrian langsung dari HP kamu.<br>Scan / buka link: <b><?= htmlspecialchars($venueUrl) ?></b></p>
      <div class="tv-idle-pulse"><i></i><i></i><i></i></div>
    </div>
    <!-- Iklan saat idle (tidak masif, lazy-load oleh JS agar tidak di-push saat tersembunyi) -->
    <div class="tv-idle-ad" id="tv-idle-ad"></div>
  </section>

  <!-- Layar AKTIF: panggilan + antrian -->
  <main class="tv-main hidden" id="tv-live">
    <section class="tv-calling">
      <div class="tv-calling-label">NOMOR DIPANGGIL</div>
      <div class="tv-calling-big" id="tv-now">—</div>
      <div class="tv-calling-sub" id="tv-counter-name">Menunggu panggilan pertama…</div>
    </section>

    <section class="tv-counters" id="tv-counters"></section>

    <section class="tv-waiting-section">
      <div class="tv-waiting-head">MENUNGGU GILIRAN</div>
      <div class="tv-waiting" id="tv-waiting"></div>
    </section>
  </main>

  <!-- Ticker berjalan -->
  <div class="tv-ticker">
    <div class="tv-ticker-track" id="tv-ticker"></div>
  </div>

  <footer class="tv-footer">
    <span>Powered by <b><?= APP_NAME ?></b> — <?= htmlspecialchars($venue['name']) ?></span>
    <span id="tv-status">Terhubung</span>
  </footer>

</div>

<script>
window.APP_BASE = <?= json_encode(base_url()) ?>;
window.VENUE_SLUG = <?= json_encode($venue['slug']) ?>;
window.TV_KIOSK = <?= $kiosk ? 'true' : 'false' ?>;
window.ADS_CONFIG = <?= json_encode(ads_config_js()) ?>;
window.TV_TICKER_TEXT = <?= json_encode(
    trim(($venue['description'] ?? '') . ' — Ambil antrian online di ' . $venueUrl . ' — Jangan menunggu, datang saat giliranmu tiba!')
) ?>;
</script>
<script src="<?= base_url() ?>/assets/js/tv.js"></script>
</body>
</html>
