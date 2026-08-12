<?php
/**
 * Installer — buat database, tabel, dan data demo.
 * Aman dijalankan berulang kali. Setelah selesai, hapus file ini di produksi.
 */
require_once __DIR__ . '/config.php';

$error = null;
$done  = false;
$messages = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Bootstrap koneksi tanpa dbname dulu
    $pdo = null;
    try {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
        $done = true;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Install — <?= APP_NAME ?></title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: system-ui, -apple-system, sans-serif; background: linear-gradient(135deg,#0f172a,#1e293b); min-height: 100vh; display: flex; align-items: center; justify-content: center; color: #e2e8f0; }
  .card { background: #1e293b; border: 1px solid #334155; border-radius: 20px; padding: 40px; max-width: 480px; width: 90%; text-align: center; box-shadow: 0 25px 60px rgba(0,0,0,.4); }
  h1 { font-size: 26px; margin-bottom: 8px; color: #fff; }
  p { color: #94a3b8; line-height: 1.6; margin-bottom: 16px; }
  button { background: #0ea5e9; color: #fff; border: 0; padding: 14px 28px; border-radius: 12px; font-size: 16px; font-weight: 600; cursor: pointer; transition: .2s; }
  button:hover { background: #0284c7; transform: translateY(-1px); }
  .ok, .err { padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; font-size: 14px; text-align: left; }
  .ok { background: #052e16; border: 1px solid #16a34a; color: #86efac; }
  .err { background: #450a0a; border: 1px solid #dc2626; color: #fca5a5; }
  .btn-row { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
  .btn-row a { color: #0ea5e9; text-decoration: none; padding: 14px; display: block; }
</style>
</head>
<body>
<div class="card">
  <h1>🛠️ Install <?= APP_NAME ?></h1>
  <p>Installer akan membuat database <code>antrian_db</code>, tabel, dan data contoh (RS Harapan Sehat).</p>

  <?php if ($error): ?>
    <div class="err">❌ Gagal: <br><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <?php if ($done): ?>
    <div class="ok">
      ✅ Database berhasil dibuat!<br>
      • Demo venue: <strong>RS Harapan Sehat</strong> (slug: rs-harapan-sehat)<br>
      • Password admin: <strong>admin123</strong><br>
      • Loket: A (Pendaftaran), B (Laboratorium), C (Kasir)
    </div>
    <div class="btn-row">
      <a href="<?= base_url() ?>/">🏠 Buka Beranda</a>
      <a href="<?= base_url() ?>/v/rs-harapan-sehat">📱 Ambil Antrian</a>
      <a href="<?= base_url() ?>/tv/rs-harapan-sehat">📺 TV Display</a>
      <a href="<?= base_url() ?>/admin.php?venue=rs-harapan-sehat">⚙️ Dashboard Admin</a>
    </div>
  <?php else: ?>
    <form method="post">
      <button type="submit">Mulai Install</button>
    </form>
    <?php if (db_ready()): ?>
      <p style="margin-top:14px">💡 Database sudah terpasang — tidak perlu install ulang.</p>
    <?php endif; ?>
  <?php endif; ?>
</div>
</body>
</html>
