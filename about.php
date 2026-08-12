<?php
require_once __DIR__ . '/inc/functions.php';
require_once __DIR__ . '/inc/ads.php';

$legalTitle = 'Tentang Kami';
$legalIcon = 'ℹ️';
include __DIR__ . '/inc/legal-top.php';
?>

<h2>Misi Kami</h2>
<p><b><?= APP_NAME ?></b> lahir dari satu masalah sederhana yang dialami banyak orang: <b>membuang waktu berjam-jam menunggu antrian</b>, padahal belum tentu giliran kita.</p>
<p>Kami ingin mengubah cara orang mengantri di Indonesia — rumah sakit, klinik, cuci motor, bank, dinas, dan instansi lainnya — sehingga kamu bisa <b>menunggu di mana saja</b> dan datang tepat saat giliranmu tiba.</p>

<h2>Apa yang Kami Lakukan</h2>
<ul>
  <li><b>Ambil antrian online</b> — dari HP, tanpa harus datang ke lokasi lebih dulu.</li>
  <li><b>Pantau giliran real-time</b> — tahu posisi antrianmu dan estimasi waktu giliran.</li>
  <li><b>TV Display</b> — layar antrian di lokasi tetap berfungsi seperti biasa, dengan panggilan otomatis.</li>
  <li><b>Universal</b> — satu platform untuk semua jenis usaha dan instansi.</li>
</ul>

<h2>Nilai Kami</h2>
<ul>
  <li><b>Hemat waktu</b> — waktu kamu berharga, jangan habiskan untuk menunggu.</li>
  <li><b>Transparan</b> — jelas, mudah dipahami, dan jujur.</li>
  <li><b>Inklusif</b> — gratis dan bisa dipakai siapa saja.</li>
</ul>

<h2>Hubungi Kami</h2>
<p>Ada pertanyaan, saran, atau ingin bekerja sama? Jangan ragu untuk <a href="<?= base_url() ?>/contact.php">menghubungi kami</a>.</p>

<?php include __DIR__ . '/inc/legal-bottom.php'; ?>
