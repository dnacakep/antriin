<?php
/**
 * Layout bawah untuk halaman legal. Include setelah konten.
 */
?>
</main>

<!-- Navigasi antar halaman legal -->
<div class="container legal-nav">
  <a href="<?= base_url() ?>/privacy.php">🔒 Kebijakan Privasi</a>
  <a href="<?= base_url() ?>/tos.php">📜 Syarat &amp; Ketentuan</a>
  <a href="<?= base_url() ?>/about.php">ℹ️ Tentang Kami</a>
  <a href="<?= base_url() ?>/contact.php">✉️ Hubungi Kami</a>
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
      </small>
    </p>
  </div>
</footer>

<?php include __DIR__ . '/cookie-banner.php'; ?>
</body>
</html>
