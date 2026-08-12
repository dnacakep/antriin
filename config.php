<?php
/**
 * Config — koneksi database & konfigurasi dasar
 * Sesuaikan jika MySQL kamu memakai user/password berbeda.
 */

const DB_HOST = 'localhost';
const DB_NAME = 'antrian_db';
const DB_USER = 'root';
const DB_PASS = '';

const APP_NAME = 'AntriIn';
const APP_TAGLINE = 'Antrian online untuk semua';

/** Identitas pengelola website — WAJIB diisi dengan data asli untuk lolos review AdSense */
const OWNER_NAME = 'Pengelola AntriIn';          // nama pengelola / badan usaha
const OWNER_ADDRESS = 'Indonesia';               // alamat lengkap pengelola
const CONTACT_EMAIL = 'admin@example.com';       // email kontak yang aktif
const CONTACT_PHONE = '';                        // no. HP / telepon (opsional)

/**
 * Google AdSense — isi setelah akun kamu disetujui Google.
 * Contoh:
 *   ADSENSE_CLIENT = 'ca-pub-1234567890123456';
 *   ADSENSE_SLOT_TV  = '1234567890';  // slot untuk TV Display (layar idle)
 *   ADSENSE_SLOT_WEB = '0987654321';  // slot untuk halaman web (HP / landing)
 * Kosongkan untuk menampilkan placeholder (belum ada iklan).
 */
const ADSENSE_CLIENT = '';
const ADSENSE_SLOT_TV = '';
const ADSENSE_SLOT_WEB = '';

/** Waktu rata-rata layanan (menit) yang dipakai untuk estimasi jika belum ada data */
const DEFAULT_SERVICE_MINUTES = 8;

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            die('Koneksi database gagal. Pastikan MySQL berjalan dan database sudah di-install (buka /install.php).<br><small>' . htmlspecialchars($e->getMessage()) . '</small>');
        }
    }
    return $pdo;
}

function base_url(): string {
    static $base = null;
    if ($base === null) {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        $scheme = $https ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

        // Root aplikasi = folder tempat config.php berada (bukan folder file yang memanggil)
        $appDir = str_replace('\\', '/', realpath(__DIR__) ?: __DIR__);
        $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
        $rel = '';
        if ($docRoot !== '' && strpos($appDir, $docRoot) === 0) {
            $rel = substr($appDir, strlen($docRoot));
        }
        $base = rtrim($scheme . '://' . $host . $rel, '/');
    }
    return $base;
}

/** Cek apakah tabel sudah ada (untuk redirect ke install.php) */
function db_ready(): bool {
    try {
        db()->query('SELECT 1 FROM venues LIMIT 1');
        return true;
    } catch (Throwable $e) {
        return false;
    }
}
