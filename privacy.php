<?php
require_once __DIR__ . '/inc/functions.php';
require_once __DIR__ . '/inc/ads.php';

$legalTitle = 'Kebijakan Privasi';
$legalIcon = '🔒';
include __DIR__ . '/inc/legal-top.php';
?>

<h2>1. Pendahuluan</h2>
<p>Kebijakan Privasi ini menjelaskan bagaimana <b><?= APP_NAME ?></b> ("kami", "kita") mengumpulkan, menggunakan, dan melindungi informasi pribadi pengunjung serta pengguna layanan antrian online. Dengan menggunakan situs ini, kamu menyetujui praktik yang dijelaskan dalam kebijakan ini.</p>

<h2>2. Informasi yang Kami Kumpulkan</h2>
<h3>2.1 Informasi yang kamu berikan secara langsung</h3>
<ul>
  <li><b>Nama</b> — saat mengambil nomor antrian.</li>
  <li><b>Nomor HP</b> — bersifat opsional, digunakan untuk informasi antrian.</li>
  <li><b>Data usaha</b> — nama usaha, logo, alamat, dan deskripsi saat mendaftarkan venue.</li>
</ul>
<h3>2.2 Informasi yang dikumpulkan otomatis</h3>
<ul>
  <li>Alamat IP, jenis perangkat, browser, dan halaman yang dikunjungi (data analitik).</li>
  <li><b>Cookie</b> — file kecil yang tersimpan di perangkat kamu (lihat bagian 3).</li>
</ul>

<h2>3. Penggunaan Cookie dan Iklan Pihak Ketiga (Google AdSense)</h2>
<p>Situs ini menampilkan iklan yang disediakan oleh <b>Google AdSense</b> dan jaringan iklan pihak ketiga lainnya.</p>
<ul>
  <li>Vendor pihak ketiga, termasuk Google, menggunakan cookie untuk menayangkan iklan berdasarkan kunjungan kamu sebelumnya ke situs ini atau situs lain di internet.</li>
  <li>Penggunaan cookie iklan oleh Google dan mitranya memungkinkan mereka menayangkan iklan kepada kamu berdasarkan kunjungan ke situs ini dan/atau situs lain.</li>
  <li>Kamu dapat memilih keluar (<i>opt-out</i>) dari iklan yang dipersonalisasi dengan mengunjungi <b>Pengaturan Iklan Google</b> di <a href="https://adssettings.google.com" target="_blank" rel="noopener">adssettings.google.com</a>.</li>
  <li>Kamu juga dapat mengunjungi <a href="https://www.aboutads.info" target="_blank" rel="noopener">www.aboutads.info</a> untuk menolak cookie pihak ketiga yang digunakan untuk iklan.</li>
</ul>

<div class="legal-note">
ℹ️ <b>Untuk pengguna di Eropa (GDPR / EEA):</b> sebelum iklan dipersonalisasi ditayangkan, kami menampilkan banner persetujuan cookie. Kamu dapat menerima atau menolak cookie non-esensial kapan saja.
</div>

<h2>4. Bagaimana Kami Menggunakan Informasi</h2>
<ul>
  <li>Menyediakan dan mengelola layanan antrian online.</li>
  <li>Menampilkan status antrian secara real-time.</li>
  <li>Memproses pendaftaran usaha/instansi baru.</li>
  <li>Meningkatkan kualitas dan keamanan layanan.</li>
  <li>Menampilkan iklan (melalui Google AdSense).</li>
</ul>

<h2>5. Penyimpanan dan Keamanan Data</h2>
<p>Data disimpan di server dengan perlindungan kata sandi (hashing) dan akses terbatas. Kami mengambil langkah yang wajar untuk melindungi data, namun tidak ada metode transmisi atau penyimpanan elektronik yang 100% aman.</p>

<h2>6. Berbagi Data ke Pihak Ketiga</h2>
<p>Kami <b>tidak menjual</b> data pribadi kamu. Data hanya dibagikan dalam kondisi berikut:</p>
<ul>
  <li>Kepada pemilik venue tempat kamu mengambil antrian (nama & nomor HP untuk keperluan panggilan).</li>
  <li>Kepada penyedia layanan teknis yang membantu operasional situs.</li>
  <li>Kepada pihak ketiga periklanan (seperti Google) sesuai bagian 3.</li>
  <li>Jika diwajibkan oleh hukum.</li>
</ul>

<h2>7. Hak Kamu</h2>
<ul>
  <li>Mengakses dan memperbaiki data pribadi kamu.</li>
  <li>Meminta penghapusan data.</li>
  <li>Menolak (opt-out) iklan yang dipersonalisasi.</li>
  <li>Menarik persetujuan cookie kapan saja.</li>
</ul>

<h2>8. Perubahan Kebijakan</h2>
<p>Kami dapat memperbarui kebijakan ini sewaktu-waktu. Perubahan akan diumumkan di halaman ini dengan tanggal pembaruan terbaru di bagian atas.</p>

<h2>9. Kontak</h2>
<p>Jika kamu memiliki pertanyaan tentang Kebijakan Privasi ini, hubungi kami melalui:</p>
<ul>
  <li>Email: <a href="mailto:<?= htmlspecialchars(CONTACT_EMAIL) ?>"><?= htmlspecialchars(CONTACT_EMAIL) ?></a></li>
  <?php if (CONTACT_PHONE): ?><li>Telepon/WA: <?= htmlspecialchars(CONTACT_PHONE) ?></li><?php endif; ?>
  <li>Pengelola: <?= htmlspecialchars(OWNER_NAME) ?> (<?= htmlspecialchars(OWNER_ADDRESS) ?>)</li>
</ul>

<?php include __DIR__ . '/inc/legal-bottom.php'; ?>
