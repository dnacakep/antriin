<?php
/**
 * API Venue — registrasi usaha baru.
 * POST /api/venue.php  { name, description, address, phone, logo?, theme_color?, password }
 */
require_once __DIR__ . '/../inc/functions.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['error' => 'Method tidak diizinkan'], 405);
}

$data = json_input();
$name = trim($data['name'] ?? '');
$desc = trim($data['description'] ?? '');
$addr = trim($data['address'] ?? '');
$phone = trim($data['phone'] ?? '');
$password = (string)($data['password'] ?? '');
$theme = trim($data['theme_color'] ?? '#0ea5e9');
// Validasi ketat: hanya hex color — mencegah CSS injection lewat variabel tema
if (!preg_match('/^#[0-9a-fA-F]{3,8}$/', $theme)) {
    $theme = '#0ea5e9';
}

if ($name === '' || $password === '') {
    json_out(['error' => 'Nama usaha dan password wajib diisi'], 422);
}
if (strlen($password) < 6) {
    json_out(['error' => 'Password minimal 6 karakter'], 422);
}

$pdo = db();

// Buat slug unik
$base = slugify($name);
$slug = $base;
$i = 2;
while (true) {
    $st = $pdo->prepare('SELECT id FROM venues WHERE slug = ?');
    $st->execute([$slug]);
    if (!$st->fetch()) break;
    $slug = $base . '-' . $i++;
}

// Simpan logo base64 (jika ada)
$logoPath = null;
if (!empty($data['logo'])) {
    $logoData = (string)$data['logo'];
    if (preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,([A-Za-z0-9+\/=]+)$/', $logoData, $m)) {
        $ext = $m[1] === 'jpeg' ? 'jpg' : $m[1];
        $bytes = base64_decode($m[2], true);
        // Verifikasi magic bytes — hanya terima file gambar sungguhan
        $info = $bytes !== false ? @getimagesizefromstring($bytes) : false;
        $expected = [
            'png'  => IMAGETYPE_PNG,
            'jpg'  => IMAGETYPE_JPEG,
            'webp' => IMAGETYPE_WEBP,
        ];
        if ($info !== false && ($info[2] ?? 0) === ($expected[$ext] ?? -1)) {
            $dir = __DIR__ . '/../uploads/';
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            $fname = 'logo_' . $slug . '_' . time() . '.' . $ext;
            file_put_contents($dir . $fname, $bytes);
            $logoPath = 'uploads/' . $fname;
        }
    }
}

// Insert dengan fallback slug unik bila terjadi tabrakan bersamaan
$venueId = null;
$maxTries = 5;
for ($t = 0; $t < $maxTries; $t++) {
    try {
        $st = $pdo->prepare(
            'INSERT INTO venues (name, slug, logo, description, address, phone, theme_color, admin_password)
             VALUES (?,?,?,?,?,?,?,?)'
        );
        $st->execute([$name, $slug, $logoPath, $desc, $addr, $phone, $theme, password_hash($password, PASSWORD_DEFAULT)]);
        $venueId = (int)$pdo->lastInsertId();
        break;
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'slug') !== false && $t < $maxTries - 1) {
            $slug = $base . '-' . random_int(1000, 9999); // retry dengan slug baru
            continue;
        }
        throw $e;
    }
}
if ($venueId === null) {
    json_out(['error' => 'Gagal mendaftarkan venue, coba lagi'], 500);
}

// Buat loket default "Antrian Utama" prefix "A"
$st = $pdo->prepare('INSERT INTO counters (venue_id, name, prefix, sort_order) VALUES (?,?,?,1)');
$st->execute([$venueId, 'Antrian Utama', 'A']);

// Auto-login admin
$_SESSION['admin_venue'] = $venueId;

json_out([
    'ok' => true,
    'venue' => [
        'id'   => $venueId,
        'name' => $name,
        'slug' => $slug,
        'url'  => base_url() . '/v/' . $slug,
        'tv'   => base_url() . '/tv/' . $slug,
    ],
], 201);

