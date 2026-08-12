<?php
require_once __DIR__ . '/inc/functions.php';
require_once __DIR__ . '/inc/ads.php';

// Daftar semua venue aktif untuk dicari
$search = trim($_GET['q'] ?? '');
$venues = [];
try {
    $pdo = db();
    if ($search !== '') {
        $st = $pdo->prepare('SELECT * FROM venues WHERE is_active = 1 AND (name LIKE ? OR description LIKE ? OR address LIKE ?) ORDER BY name LIMIT 30');
        $like = '%' . $search . '%';
        $st->execute([$like, $like, $like]);
    } else {
        $st = $pdo->query('SELECT * FROM venues WHERE is_active = 1 ORDER BY name LIMIT 30');
    }
    $venues = $st->fetchAll();
} catch (Throwable $e) {
    $venues = [];
}
$totalCount = 0;
try {
    $totalCount = (int)db()->query('SELECT COUNT(*) FROM venues WHERE is_active = 1')->fetchColumn();
} catch (Throwable $e) {}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= APP_NAME ?> — <?= APP_TAGLINE ?></title>
<link rel="stylesheet" href="assets/css/style.css">
<?= ads_loader_script() ?>
</head>
<body class="landing">

<header class="navbar">
  <div class="container nav-inner">
    <a href="<?= base_url() ?>/" class="brand">
      <span class="brand-mark">📋</span>
      <span class="brand-name"><?= APP_NAME ?></span>
    </a>
    <nav>
      <a href="#cari">Cari Tempat</a>
      <a href="#daftar" class="btn btn-primary btn-sm">Daftarkan Usaha</a>
    </nav>
  </div>
</header>

<section class="hero">
  <div class="container hero-inner">
    <div class="hero-copy">
      <span class="badge">🆓 Gratis & universal untuk semua</span>
      <h1>Ambil antrian dari HP.<br><span class="grad">Datang saat giliranmu tiba.</span></h1>
      <p>Rumah sakit, klinik, cuci motor, bank, dinas — semuanya bisa pakai <?= APP_NAME ?>. Ambil nomor antrian online, pantau giliranmu secara live, dan tunggu di mana pun kamu mau.</p>
      <div class="hero-actions">
        <a href="#cari" class="btn btn-primary">Cari Tempat Antrian</a>
        <a href="#daftar" class="btn btn-ghost">Daftarkan Usahaku →</a>
      </div>
    </div>
    <div class="hero-phone">
      <div class="phone-frame">
        <div class="phone-status"><span>📶</span><span>09:41</span><span>🔋</span></div>
        <div class="phone-venue">
          <div class="venue-logo">🏥</div>
          <div><strong>RS Harapan Sehat</strong><small>Pendaftaran Poli</small></div>
        </div>
        <div class="ticket">
          <small>NOMOR ANTRIAN KAMU</small>
          <div class="ticket-number">A 007</div>
          <div class="ticket-meta">
            <span>⏳ Menunggu <b>3</b> orang</span>
            <span>⏱️ ± <b>12</b> menit</span>
          </div>
          <div class="ticket-progress"><i style="width:70%"></i></div>
        </div>
        <div class="phone-call">
          <div class="call-label">SEDANG DIPANGGIL</div>
          <div class="call-number">A 003</div>
          <div class="call-dots"><i></i><i></i><i></i></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="features">
  <div class="container">
    <div class="feature-grid">
      <div class="feature">
        <div class="feature-icon">🏢</div>
        <h3>Untuk Semua Instansi</h3>
        <p>Rumah sakit, cuci motor, bank, restoran, dinas pemerintah — daftarkan usaha kamu gratis dan langsung dapatkan link antrian sendiri.</p>
      </div>
      <div class="feature">
        <div class="feature-icon">📺</div>
        <h3>Tampilan TV Display</h3>
        <p>Layar antrian di tempat kamu tetap ada — dengan suara panggilan otomatis. Pelanggan juga bisa pantau dari HP mereka.</p>
      </div>
      <div class="feature">
        <div class="feature-icon">🕐</div>
        <h3>Estimasi Giliran</h3>
        <p>Setiap orang bisa lihat berapa antrian lagi di depannya dan perkiraan waktu gilirannya tiba. Tidak ada lagi menunggu tanpa kepastian.</p>
      </div>
    </div>
  </div>
</section>

<section id="cari" class="section">
  <div class="container">
    <h2 class="section-title">Cari Tempat yang Antrinya Ingin Kamu Ambil</h2>
    <form class="search-bar" action="<?= base_url() ?>/" method="get">
      <input type="text" name="q" placeholder="Cari rumah sakit, cuci motor, klinik…" value="<?= htmlspecialchars($search) ?>">
      <button class="btn btn-primary" type="submit">🔍 Cari</button>
    </form>

    <?php if (count($venues) === 0): ?>
      <div class="empty">
        <p>😕 Belum ada tempat yang terdaftar<?= $search ? ' untuk pencarian <b>' . htmlspecialchars($search) . '</b>' : '' ?>.</p>
        <p>Jadilah yang pertama — <a href="#daftar">daftarkan usaha kamu</a>!</p>
      </div>
    <?php else: ?>
      <div class="venue-grid">
        <?php foreach ($venues as $v): ?>
          <a href="<?= base_url() ?>/v/<?= htmlspecialchars($v['slug']) ?>" class="venue-card">
            <div class="venue-card-logo">
              <?php if ($v['logo']): ?>
                <img src="<?= base_url() ?>/<?= htmlspecialchars($v['logo']) ?>" alt="<?= htmlspecialchars($v['name']) ?>">
              <?php else: ?>
                <span>🏢</span>
              <?php endif; ?>
            </div>
            <div class="venue-card-body">
              <h3><?= htmlspecialchars($v['name']) ?></h3>
              <?php if ($v['address']): ?><p class="venue-addr">📍 <?= htmlspecialchars($v['address']) ?></p><?php endif; ?>
              <?php if ($v['description']): ?><p class="venue-desc"><?= htmlspecialchars(mb_strimwidth($v['description'], 0, 90, '…')) ?></p><?php endif; ?>
              <span class="venue-link">Ambil antrian →</span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section id="daftar" class="section section-alt">
  <div class="container narrow">
    <h2 class="section-title">Daftarkan Usaha / Instansi Kamu</h2>
    <p class="section-sub">Gratis. Isi form di bawah, dapatkan link antrian + dashboard admin dalam hitungan detik.</p>

    <form id="venue-form" class="card-form">
      <div class="form-grid">
        <div class="form-field span-2">
          <label for="f-name">Nama usaha / instansi *</label>
          <input type="text" id="f-name" placeholder="contoh: Cuci Motor Berkah" required>
        </div>
        <div class="form-field">
          <label for="f-address">Alamat</label>
          <input type="text" id="f-address" placeholder="Jl. Contoh No. 1">
        </div>
        <div class="form-field">
          <label for="f-phone">No. HP / telepon</label>
          <input type="text" id="f-phone" placeholder="08xxxxxxxxxx">
        </div>
        <div class="form-field span-2">
          <label for="f-desc">Deskripsi singkat</label>
          <textarea id="f-desc" rows="2" placeholder="Jenis layanan yang kamu sediakan…"></textarea>
        </div>
        <div class="form-field">
          <label>Logo usaha</label>
          <label class="file-drop" for="f-logo">
            <input type="file" id="f-logo" accept="image/png,image/jpeg,image/webp" hidden>
            <span id="logo-hint">⬆️ Klik untuk upload logo</span>
          </label>
        </div>
        <div class="form-field">
          <label for="f-theme">Warna tema</label>
          <input type="color" id="f-theme" value="#0ea5e9">
        </div>
        <div class="form-field span-2">
          <label for="f-password">Password admin * <small>(min. 6 karakter)</small></label>
          <input type="password" id="f-password" placeholder="••••••••" required minlength="6">
        </div>
      </div>
      <div id="form-msg" class="form-msg"></div>
      <button type="submit" class="btn btn-primary btn-block" id="btn-register">🚀 Daftarkan Sekarang — Gratis</button>
    </form>
  </div>
</section>

<!-- Iklan kecil di atas footer (tidak masif) -->
<div class="section" style="padding:8px 20px 0">
  <div class="container">
    <?= ads_unit(ADSENSE_SLOT_WEB, 'ad-banner') ?>
  </div>
</div>

<footer class="footer">
  <div class="container">
    <p><?= APP_NAME ?> — <?= APP_TAGLINE ?>. Dibuat dengan ❤️ untuk Indonesia.</p>
    <p>
      <small>
        <a href="<?= base_url() ?>/privacy.php">Kebijakan Privasi</a> ·
        <a href="<?= base_url() ?>/tos.php">Syarat &amp; Ketentuan</a> ·
        <a href="<?= base_url() ?>/about.php">Tentang Kami</a> ·
        <a href="<?= base_url() ?>/contact.php">Hubungi Kami</a>
        <?php if (basename($_SERVER['SCRIPT_NAME'] ?? '') !== 'install.php'): ?> · <a href="<?= base_url() ?>/install.php">Install / reset DB</a><?php endif; ?>
      </small>
    </p>
  </div>
</footer>

<script src="assets/js/landing.js"></script>
<?php include __DIR__ . '/inc/cookie-banner.php'; ?>
</body>
</html>
