<?php
require_once __DIR__ . '/inc/functions.php';
require_once __DIR__ . '/inc/ads.php';

$legalTitle = 'Hubungi Kami';
$legalIcon = '✉️';
include __DIR__ . '/inc/legal-top.php';
?>

<h2>Kami Siap Membantu</h2>
<p>Ada pertanyaan, kendala, atau masukan? Hubungi kami melalui salah satu kanal di bawah. Kami akan merespons secepatnya.</p>

<div class="card-form contact-card">
  <div class="contact-item">
    <div class="ci-icon">📧</div>
    <div>
      <b>Email</b>
      <a href="mailto:<?= htmlspecialchars(CONTACT_EMAIL) ?>"><?= htmlspecialchars(CONTACT_EMAIL) ?></a>
    </div>
  </div>
  <?php if (CONTACT_PHONE): ?>
  <div class="contact-item">
    <div class="ci-icon">📞</div>
    <div>
      <b>Telepon / WhatsApp</b>
      <a href="tel:<?= htmlspecialchars(CONTACT_PHONE) ?>"><?= htmlspecialchars(CONTACT_PHONE) ?></a>
    </div>
  </div>
  <?php endif; ?>
  <div class="contact-item">
    <div class="ci-icon">🏢</div>
    <div>
      <b>Pengelola</b>
      <small><?= htmlspecialchars(OWNER_NAME) ?> — <?= htmlspecialchars(OWNER_ADDRESS) ?></small>
    </div>
  </div>
</div>

<div class="legal-note">
🕐 <b>Waktu respons:</b> umumnya dalam 1–2 hari kerja. Untuk laporan darurat terkait venue aktif, gunakan email dengan subjek <b>[DARURAT]</b>.
</div>

<?php include __DIR__ . '/inc/legal-bottom.php'; ?>
