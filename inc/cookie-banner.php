<?php
/**
 * Cookie consent banner — include di halaman yang menampilkan iklan (index, v).
 * Persyaratan AdSense/GDPR: consent harus muncul di halaman tempat iklan dirender.
 */
?>
<!-- Cookie consent banner (persyaratan AdSense & privasi) -->
<div id="cookie-banner" class="cookie-banner" role="dialog" aria-label="Persetujuan cookie">
  <div class="cookie-banner-body">
    <p>🍪 Kami menggunakan cookie untuk meningkatkan pengalamanmu, termasuk cookie iklan dari pihak ketiga (Google AdSense). Baca <a href="<?= base_url() ?>/privacy.php">Kebijakan Privasi</a> untuk info lengkap.</p>
    <div class="cookie-banner-actions">
      <button id="cookie-accept" class="btn btn-primary btn-sm">Terima</button>
      <button id="cookie-decline" class="btn btn-ghost btn-sm">Tolak</button>
    </div>
  </div>
</div>
<script src="<?= base_url() ?>/assets/js/cookie.js"></script>
