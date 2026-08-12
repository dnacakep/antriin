<?php
/**
 * API Antrian
 *  POST /api/queue.php?action=take   { venue, counter_id, name, phone? }
 *  GET  /api/queue.php?action=status { venue, queue_id }
 *  GET  /api/queue.php?action=board  { venue }   → data papan antrian utk polling
 */
require_once __DIR__ . '/../inc/functions.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

$pdo = db();

if ($action === 'take') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['error' => 'Method tidak diizinkan'], 405);
    $data = json_input();
    $slug = trim($data['venue'] ?? '');
    $counterId = (int)($data['counter_id'] ?? 0);
    $name = trim($data['name'] ?? '');
    $phone = trim($data['phone'] ?? '');

    $venue = find_venue_by_slug($slug);
    if (!$venue) json_out(['error' => 'Venue tidak ditemukan'], 404);
    if ($name === '') json_out(['error' => 'Nama wajib diisi'], 422);

    // Pastikan counter milik venue
    $st = $pdo->prepare('SELECT * FROM counters WHERE id = ? AND venue_id = ?');
    $st->execute([$counterId, $venue['id']]);
    $counter = $st->fetch();
    if (!$counter) json_out(['error' => 'Loket tidak valid'], 422);

    [$number, $seq] = next_queue_number($pdo, $counterId, $counter['prefix']);

    $st = $pdo->prepare(
        'INSERT INTO queues (venue_id, counter_id, number, seq, customer_name, phone, status)
         VALUES (?,?,?,?,?,?, "waiting")'
    );
    $st->execute([$venue['id'], $counterId, $number, $seq, $name, $phone]);
    $queueId = (int)$pdo->lastInsertId();

    $pos = position_in_queue($pdo, $queueId, $counterId, $seq);
    $avg = avg_service_minutes($pdo, $venue['id']);
    $eta = (int)ceil($pos * $avg);

    json_out([
        'ok' => true,
        'queue' => [
            'id'          => $queueId,
            'number'      => $number,
            'counter'     => $counter['name'],
            'counter_id'  => (int)$counterId,
            'position'    => $pos,
            'eta_minutes' => $eta,
            'venue'       => ['name' => $venue['name'], 'slug' => $venue['slug']],
        ],
    ], 201);
}

if ($action === 'status') {
    $slug = trim($_GET['venue'] ?? '');
    $queueId = (int)($_GET['queue_id'] ?? 0);
    $venue = find_venue_by_slug($slug);
    if (!$venue) json_out(['error' => 'Venue tidak ditemukan'], 404);

    $st = $pdo->prepare(
        'SELECT q.*, c.name AS counter_name, c.prefix FROM queues q
         JOIN counters c ON c.id = q.counter_id WHERE q.id = ? AND q.venue_id = ?'
    );
    $st->execute([$queueId, $venue['id']]);
    $q = $st->fetch();
    if (!$q) json_out(['error' => 'Antrian tidak ditemukan'], 404);

    $pos = position_in_queue($pdo, $q['id'], $q['counter_id'], $q['seq']);
    $avg = avg_service_minutes($pdo, $venue['id']);

    // Nomor yang sedang dipanggil di loket yang sama
    $st = $pdo->prepare(
        'SELECT number FROM queues WHERE counter_id = ? AND status = "serving"
         AND DATE(created_at) = CURDATE() ORDER BY served_at DESC LIMIT 1'
    );
    $st->execute([$q['counter_id']]);
    $serving = $st->fetchColumn();

    json_out([
        'ok' => true,
        'queue' => [
            'id'           => (int)$q['id'],
            'number'       => $q['number'],
            'counter'      => $q['counter_name'],
            'counter_id'   => (int)$q['counter_id'],
            'status'       => $q['status'],
            'position'     => $pos,
            'eta_minutes'  => $q['status'] === 'waiting' ? (int)ceil($pos * $avg) : 0,
            'serving_now'  => $serving ?: null,
        ],
        'venue' => ['name' => $venue['name'], 'slug' => $venue['slug']],
    ]);
}

if ($action === 'board') {
    $slug = trim($_GET['venue'] ?? '');
    $venue = find_venue_by_slug($slug);
    if (!$venue) json_out(['error' => 'Venue tidak ditemukan'], 404);

    $counters = counter_status($pdo, $venue['id']);
    $waiting = waiting_queues($pdo, $venue['id'], 15);
    $avg = avg_service_minutes($pdo, $venue['id']);

    json_out([
        'ok' => true,
        'venue' => ['name' => $venue['name'], 'slug' => $venue['slug'], 'theme_color' => $venue['theme_color']],
        'counters' => $counters,
        'waiting' => array_map(fn($w) => [
            'number' => $w['number'],
            'counter' => $w['counter_name'],
            'name' => $w['customer_name'],
            'created' => $w['created_at'],
        ], $waiting),
        'avg_service_minutes' => $avg,
        'stats' => venue_stats($pdo, $venue['id']),
    ]);
}

json_out(['error' => 'Action tidak dikenal'], 400);
