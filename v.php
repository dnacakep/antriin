<?php
require_once __DIR__ . '/inc/functions.php';
require_once __DIR__ . '/inc/ads.php';

$slug = trim($_GET['slug'] ?? '');
$venue = find_venue_by_slug($slug);
if (!$venue) {
    http_response_code(404);
    ?>
    <!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Venue tidak ditemukan</title>
    <link rel="stylesheet" href="<?= base_url() ?>/assets/css/style.css"></head>
    <body class="center-page"><div class="card-form narrow"><h2>😕 Venue tidak ditemukan</h2>
    <p>Link mungkin salah atau tempat ini sudah tidak aktif.</p>
    <a href="<?= base_url() ?>/" class="btn btn-primary">← Kembali ke beranda</a></div></body></html>
    <?php
    exit;
}

$counters = get_counters((int)$venue['id']);
$theme = htmlspecialchars($venue['theme_color'] ?: '#0ea5e9');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ambil Antrian — <?= htmlspecialchars($venue['name']) ?> | <?= APP_NAME ?></title>
<link rel="stylesheet" href="<?= base_url() ?>/assets/css/style.css">
<style>
  :root { --theme: <?= $theme ?>; --theme-dark: color-mix(in srgb, <?= $theme ?> 70%, black); }
</style>
<?= ads_loader_script() ?>
</head>
<body data-venue="<?= htmlspecialchars($venue['slug']) ?>" data-venue-name="<?= htmlspecialchars($venue['name']) ?>">

<header class="venue-header">
  <div class="container venue-header-inner">
    <div class="venue-id">
      <?php if ($venue['logo']): ?>
        <img class="venue-logo-lg" src="<?= base_url() ?>/<?= htmlspecialchars($venue['logo']) ?>" alt="">
      <?php else: ?>
        <div class="venue-logo-lg">🏢</div>
      <?php endif; ?>
      <div>
        <h1><?= htmlspecialchars($venue['name']) ?></h1>
        <?php if ($venue['address']): ?><p class="venue-addr">📍 <?= htmlspecialchars($venue['address']) ?></p><?php endif; ?>
      </div>
    </div>
    <a class="btn btn-ghost btn-sm" href="<?= base_url() ?>/tv/<?= htmlspecialchars($venue['slug']) ?>" target="_blank">📺 Lihat TV Display</a>
  </div>
</header>

<main class="container venue-main">

  <!-- STEP 1: pilih loket & ambil nomor -->
  <section id="step-take">
    <div class="section-head">
      <h2>Ambil Nomor Antrian</h2>
      <p>Pilih loket, isi nama, dan kamu akan dapat nomor antrian langsung.</p>
    </div>

    <div class="counter-picker">
      <?php foreach ($counters as $i => $c): ?>
        <label class="counter-card" data-counter-id="<?= (int)$c['id'] ?>">
          <input type="radio" name="counter" value="<?= (int)$c['id'] ?>" <?= $i === 0 ? 'checked' : '' ?>>
          <span class="counter-prefix"><?= htmlspecialchars($c['prefix']) ?></span>
          <span class="counter-name"><?= htmlspecialchars($c['name']) ?></span>
        </label>
      <?php endforeach; ?>
    </div>

    <form id="take-form" class="card-form narrow">
      <div class="form-grid">
        <div class="form-field">
          <label for="c-name">Nama kamu *</label>
          <input type="text" id="c-name" placeholder="Nama lengkap" required autocomplete="name">
        </div>
        <div class="form-field">
          <label for="c-phone">No. HP <small>(opsional)</small></label>
          <input type="text" id="c-phone" placeholder="08xxxxxxxxxx" autocomplete="tel">
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-block">🎫 Ambil Nomor Antrian</button>
      <div id="take-msg" class="form-msg"></div>
    </form>
  </section>

  <!-- STEP 2: tiket + status live -->
  <section id="step-ticket" class="hidden">
    <div class="ticket-card">
      <div class="ticket-logo">🎫</div>
      <div class="ticket-venue"><?= htmlspecialchars($venue['name']) ?></div>
      <div class="ticket-counter" id="t-counter"></div>
      <div class="ticket-number" id="t-number">A 001</div>
      <div class="ticket-meta">
        <div class="meta-item"><span>Antrian di depan</span><b id="t-pos">–</b></div>
        <div class="meta-item"><span>Estimasi giliran</span><b id="t-eta">–</b></div>
      </div>
      <div class="ticket-bar"><i id="t-bar"></i></div>
      <div class="ticket-hint" id="t-hint">🟢 Antrian kamu sedang diproses!</div>
      <div class="ticket-actions">
        <button class="btn btn-ghost btn-sm" id="btn-another">Ambil antrian lain</button>
        <a class="btn btn-ghost btn-sm" target="_blank" id="t-wa" href="#">💬 Kirim ke WA</a>
      </div>
    </div>
  </section>

  <!-- Iklan kecil (tidak masif) -->
  <section class="section" style="padding:10px 20px 0">
    <?= ads_unit(ADSENSE_SLOT_WEB, 'ad-banner') ?>
  </section>

  <!-- Papan live (untuk yang menunggu) -->
  <section id="live-board" class="section">
    <div class="section-head">
      <h2>Papan Antrian Live</h2>
      <p>Update otomatis — pantau dari mana saja.</p>
    </div>
    <div class="live-current" id="live-current">
      <!-- diisi JS -->
    </div>
    <div class="live-waiting" id="live-waiting">
      <!-- diisi JS -->
    </div>
  </section>

</main>

<footer class="footer">
  <div class="container">
    <p><?= APP_NAME ?> — ambil antrian online, datang saat giliranmu.</p>
    <p>
      <small>
        <a href="<?= base_url() ?>/privacy.php">Kebijakan Privasi</a> ·
        <a href="<?= base_url() ?>/tos.php">Syarat &amp; Ketentuan</a> ·
        <a href="<?= base_url() ?>/about.php">Tentang Kami</a> ·
        <a href="<?= base_url() ?>/contact.php">Hubungi Kami</a>
      </small>
    </p>
  </div>
</footer>

<script>
window.APP_BASE = <?= json_encode(base_url()) ?>;
window.VENUE_SLUG = <?= json_encode($venue['slug']) ?>;
</script>
<script src="<?= base_url() ?>/assets/js/venue.js"></script>
<?php include __DIR__ . '/inc/cookie-banner.php'; ?>
</body>
</html>
