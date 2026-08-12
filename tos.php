<?php
require_once __DIR__ . '/inc/functions.php';
require_once __DIR__ . '/inc/ads.php';

$legalTitle = 'Syarat & Ketentuan';
$legalIcon = '📜';
include __DIR__ . '/inc/legal-top.php';
?>

<h2>1. Penerimaan Ketentuan</h2>
<p>Dengan mengakses atau menggunakan <?= APP_NAME ?>, kamu menyetujui Syarat &amp; Ketentuan ini. Jika kamu tidak setuju, mohon jangan gunakan layanan ini.</p>

<h2>2. Deskripsi Layanan</h2>
<p><?= APP_NAME ?> adalah platform antrian online yang memungkinkan:</p>
<ul>
  <li>Usaha/instansi mendaftarkan venue beserta loket antrian.</li>
  <li>Pelanggan mengambil nomor antrian dari perangkat mereka dan memantau giliran secara real-time.</li>
  <li>Pemilik venue mengelola antrian melalui dashboard admin dan TV Display.</li>
</ul>

<h2>3. Pendaftaran Venue</h2>
<ul>
  <li>Kamu bertanggung jawab atas keakuratan data usaha yang didaftarkan.</li>
  <li>Kamu wajib menjaga kerahasiaan password admin venue.</li>
  <li>Kami berhak menonaktifkan venue yang melanggar ketentuan atau berlaku curang.</li>
  <li>Layanan gratis selama tidak ada ketentuan lain yang diumumkan di masa depan.</li>
</ul>

<h2>4. Penggunaan oleh Pelanggan</h2>
<ul>
  <li>Nomor antrian bersifat tidak dapat dipindahtangankan.</li>
  <li>Penyalahgunaan antrian (mis. menimbun nomor antrian palsu) dapat mengakibatkan pembatalan nomor.</li>
  <li>Estimasi waktu giliran bersifat <b>perkiraan</b> dan tidak mengikat.</li>
</ul>

<h2>5. Konten dan Kekayaan Intelektual</h2>
<p>Seluruh konten situs (teks, desain, logo aplikasi) adalah milik <?= APP_NAME ?> atau pemegang lisensinya. Logo dan data usaha yang diunggah tetap milik pemilik venue masing-masing.</p>

<h2>6. Iklan Pihak Ketiga</h2>
<p>Layanan ini menampilkan iklan pihak ketiga, termasuk Google AdSense. Kami tidak bertanggung jawab atas isi iklan atau situs tujuan dari iklan tersebut.</p>

<h2>7. Batasan Tanggung Jawab</h2>
<ul>
  <li>Layanan disediakan "sebagaimana adanya" tanpa jaminan tertentu.</li>
  <li>Kami tidak bertanggung jawab atas gangguan layanan, keterlambatan giliran, atau kehilangan data akibat force majeure.</li>
  <li>Tanggung jawab kami dibatasi sebesar nilai layanan yang kamu bayarkan (jika ada).</li>
</ul>

<h2>8. Penghentian Layanan</h2>
<p>Kami dapat menghentikan atau mengubah sebagian/seluruh layanan sewaktu-waktu dengan atau tanpa pemberitahuan.</p>

<h2>9. Perubahan Ketentuan</h2>
<p>Ketentuan ini dapat diperbarui sewaktu-waktu. Penggunaan lanjutan setelah perubahan berarti kamu menerima ketentuan terbaru.</p>

<h2>10. Hukum yang Berlaku</h2>
<p>Syarat &amp; Ketentuan ini diatur oleh hukum yang berlaku di Indonesia. Sengketa akan diselesaikan secara musyawarah terlebih dahulu.</p>

<h2>11. Kontak</h2>
<p>Pertanyaan seputar Syarat &amp; Ketentuan dapat dikirim ke <a href="mailto:<?= htmlspecialchars(CONTACT_EMAIL) ?>"><?= htmlspecialchars(CONTACT_EMAIL) ?></a>.</p>

<?php include __DIR__ . '/inc/legal-bottom.php'; ?>
