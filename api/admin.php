<?php
/**
 * API Admin
 *  POST /api/admin.php?action=login     { venue, password }
 *  POST /api/admin.php?action=logout
 *  POST /api/admin.php?action=call      { counter_id }        → panggil antrian berikutnya
 *  POST /api/admin.php?action=recall    { queue_id }          → panggil ulang (suara di TV)
 *  POST /api/admin.php?action=done      { queue_id }          → selesaikan antrian
 *  POST /api/admin.php?action=skip      { queue_id }          → lewati antrian
 *  POST /api/admin.php?action=cancel    { queue_id }          → batalkan antrian
 *  POST /api/admin.php?action=add-counter { venue, name, prefix }
 *  POST /api/admin.php?action=del-counter { counter_id }
 *  GET  /api/admin.php?action=state     { venue }             → snapshot utk dashboard
 */
require_once __DIR__ . '/../inc/functions.php';
session_start();

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$pdo = db();

// Hanya aksi 'state' yang boleh lewat GET; semua mutasi wajib POST
$mutating = ['logout','call','recall','done','skip','cancel','add-counter','del-counter','login'];
if (in_array($action, $mutating, true) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['error' => 'Method tidak diizinkan — gunakan POST'], 405);
}

// ---------- Login ----------
if ($action === 'login') {
    $data = json_input();
    $slug = trim($data['venue'] ?? '');
    $password = (string)($data['password'] ?? '');
    $venue = find_venue_by_slug($slug);
    if (!$venue || !password_verify($password, $venue['admin_password'])) {
        json_out(['error' => 'Venue atau password salah'], 401);
    }
    $_SESSION['admin_venue'] = (int)$venue['id'];
    json_out(['ok' => true, 'venue' => venue_public($venue)]);
}

if ($action === 'logout') {
    unset($_SESSION['admin_venue']);
    json_out(['ok' => true]);
}

// ---------- Semua aksi di bawah butuh login ----------
if (empty($_SESSION['admin_venue'])) {
    json_out(['error' => 'Belum login'], 401);
}
$venueId = (int)$_SESSION['admin_venue'];
$venue = find_venue_by_id($venueId);
if (!$venue) json_out(['error' => 'Venue tidak ditemukan'], 404);

// ---------- Snapshot dashboard ----------
if ($action === 'state') {
    json_out([
        'ok' => true,
        'venue' => venue_public($venue),
        'counters' => get_counters($venueId),
        'current' => current_calls($pdo, $venueId),
        'waiting' => waiting_queues($pdo, $venueId, 30),
        'stats' => venue_stats($pdo, $venueId),
        'avg_service_minutes' => avg_service_minutes($pdo, $venueId),
    ]);
}

if ($action === 'call') {
    $data = json_input();
    $counterId = (int)($data['counter_id'] ?? 0);

    // Loket harus milik venue & tidak sedang melayani
    $st = $pdo->prepare('SELECT * FROM counters WHERE id = ? AND venue_id = ?');
    $st->execute([$counterId, $venueId]);
    $counter = $st->fetch();
    if (!$counter) json_out(['error' => 'Loket tidak valid'], 422);

    $st = $pdo->prepare(
        'SELECT id FROM queues WHERE counter_id = ? AND status IN ("called","serving") LIMIT 1'
    );
    $st->execute([$counterId]);
    if ($st->fetch()) json_out(['error' => 'Loket masih memproses antrian lain — selesaikan dulu'], 409);

    // Ambil antrian waiting tertua di loket tsb (hari ini)
    $st = $pdo->prepare(
        'SELECT * FROM queues WHERE counter_id = ? AND status = "waiting"
         AND DATE(created_at) = CURDATE() ORDER BY seq ASC LIMIT 1'
    );
    $st->execute([$counterId]);
    $q = $st->fetch();
    if (!$q) json_out(['error' => 'Tidak ada antrian yang menunggu di loket ini'], 404);

    $st = $pdo->prepare('UPDATE queues SET status = "called", called_at = NOW() WHERE id = ?');
    $st->execute([$q['id']]);

    json_out(['ok' => true, 'queue' => $q['number'], 'counter' => $counter['name']]);
}

if ($action === 'recall') {
    $data = json_input();
    $queueId = (int)($data['queue_id'] ?? 0);
    $st = $pdo->prepare('SELECT * FROM queues WHERE id = ? AND venue_id = ?');
    $st->execute([$queueId, $venueId]);
    $q = $st->fetch();
    if (!$q) json_out(['error' => 'Antrian tidak ditemukan'], 404);
    if ($q['status'] !== 'called' && $q['status'] !== 'serving') {
        json_out(['error' => 'Antrian ini tidak sedang dipanggil'], 422);
    }
    $st = $pdo->prepare('UPDATE queues SET status = "called", called_at = NOW() WHERE id = ?');
    $st->execute([$queueId]);
    json_out(['ok' => true, 'queue' => $q['number']]);
}

if ($action === 'done') {
    $data = json_input();
    $queueId = (int)($data['queue_id'] ?? 0);
    $st = $pdo->prepare('SELECT * FROM queues WHERE id = ? AND venue_id = ?');
    $st->execute([$queueId, $venueId]);
    $q = $st->fetch();
    if (!$q) json_out(['error' => 'Antrian tidak ditemukan'], 404);

    $st = $pdo->prepare('UPDATE queues SET status = "done", finished_at = NOW() WHERE id = ?');
    $st->execute([$queueId]);
    json_out(['ok' => true, 'queue' => $q['number']]);
}

if ($action === 'skip') {
    $data = json_input();
    $queueId = (int)($data['queue_id'] ?? 0);
    $st = $pdo->prepare('SELECT * FROM queues WHERE id = ? AND venue_id = ?');
    $st->execute([$queueId, $venueId]);
    $q = $st->fetch();
    if (!$q) json_out(['error' => 'Antrian tidak ditemukan'], 404);
    if ($q['status'] !== 'waiting' && $q['status'] !== 'called') {
        json_out(['error' => 'Antrian ini tidak bisa dilewati'], 422);
    }
    $st = $pdo->prepare('UPDATE queues SET status = "skipped" WHERE id = ?');
    $st->execute([$queueId]);
    json_out(['ok' => true, 'queue' => $q['number']]);
}

if ($action === 'cancel') {
    $data = json_input();
    $queueId = (int)($data['queue_id'] ?? 0);
    $st = $pdo->prepare('SELECT * FROM queues WHERE id = ? AND venue_id = ?');
    $st->execute([$queueId, $venueId]);
    $q = $st->fetch();
    if (!$q) json_out(['error' => 'Antrian tidak ditemukan'], 404);
    $st = $pdo->prepare('UPDATE queues SET status = "canceled" WHERE id = ?');
    $st->execute([$queueId]);
    json_out(['ok' => true, 'queue' => $q['number']]);
}

// ---------- Kelola loket ----------
if ($action === 'add-counter') {
    $data = json_input();
    $name = trim($data['name'] ?? '');
    $prefix = strtoupper(trim($data['prefix'] ?? ''));
    if ($name === '' || $prefix === '' || !preg_match('/^[A-Z]{1,3}$/', $prefix)) {
        json_out(['error' => 'Nama wajib diisi dan prefix 1-3 huruf (A-Z)'], 422);
    }
    $st = $pdo->prepare('SELECT id FROM counters WHERE venue_id = ? AND prefix = ?');
    $st->execute([$venueId, $prefix]);
    if ($st->fetch()) json_out(['error' => 'Prefix sudah dipakai loket lain'], 422);

    $max = $pdo->prepare('SELECT COALESCE(MAX(sort_order),0)+1 FROM counters WHERE venue_id = ?');
    $max->execute([$venueId]);
    $st = $pdo->prepare('INSERT INTO counters (venue_id, name, prefix, sort_order) VALUES (?,?,?,?)');
    $st->execute([$venueId, $name, $prefix, (int)$max->fetchColumn()]);
    json_out(['ok' => true, 'counter_id' => (int)$pdo->lastInsertId()], 201);
}

if ($action === 'del-counter') {
    $data = json_input();
    $counterId = (int)($data['counter_id'] ?? 0);
    $st = $pdo->prepare('SELECT id FROM counters WHERE id = ? AND venue_id = ?');
    $st->execute([$counterId, $venueId]);
    if (!$st->fetch()) json_out(['error' => 'Loket tidak ditemukan'], 404);

    // Cek masih ada antrian aktif
    $st = $pdo->prepare('SELECT id FROM queues WHERE counter_id = ? AND status IN ("waiting","called","serving") LIMIT 1');
    $st->execute([$counterId]);
    if ($st->fetch()) json_out(['error' => 'Loket masih punya antrian aktif'], 409);

    $st = $pdo->prepare('DELETE FROM counters WHERE id = ?');
    $st->execute([$counterId]);
    json_out(['ok' => true]);
}

json_out(['error' => 'Action tidak dikenal'], 400);
