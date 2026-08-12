<?php
/**
 * Router untuk PHP built-in server (php -S localhost:8000 router.php)
 * Meniru pretty URL dari .htaccess agar bisa diuji tanpa Apache.
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = ltrim($path, '/');

// Hapus prefix direktori jika project dijalankan dari subfolder
$dir = ltrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if ($dir !== '' && strpos($path, $dir) === 0) {
    $path = substr($path, strlen($dir));
    $path = ltrim($path, '/');
}

if (preg_match('#^v/([a-z0-9-]+)$#', $path, $m)) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/v.php';
    return true;
}
if (preg_match('#^tv/([a-z0-9-]+)$#', $path, $m)) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/tv.php';
    return true;
}

// File statis / API / halaman lain
$file = __DIR__ . '/' . $path;
if (is_file($file)) {
    return false; // biarkan server built-in menangani
}
return false;
