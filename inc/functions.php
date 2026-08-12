<?php
require_once __DIR__ . '/../config.php';

/** Generate slug unik dari nama */
function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s_]+/', '-', $text);
    $text = trim($text, '-');
    return $text !== '' ? $text : 'venue-' . substr(md5(uniqid()), 0, 6);
}

/** Ambil venue by slug */
function find_venue_by_slug(string $slug): ?array {
    $st = db()->prepare('SELECT * FROM venues WHERE slug = ? AND is_active = 1');
    $st->execute([$slug]);
    $v = $st->fetch();
    return $v ?: null;
}

/** Ambil venue by id */
function find_venue_by_id(int $id): ?array {
    $st = db()->prepare('SELECT * FROM venues WHERE id = ?');
    $st->execute([$id]);
    $v = $st->fetch();
    return $v ?: null;
}

/** Daftar loket sebuah venue */
function get_counters(int $venueId): array {
    $st = db()->prepare('SELECT * FROM counters WHERE venue_id = ? ORDER BY sort_order, id');
    $st->execute([$venueId]);
    return $st->fetchAll();
}

/** Nomor antrian berikutnya untuk sebuah loket (prefix + urutan harian).
 *  Atomic via LAST_INSERT_ID + row lock — aman dari race condition saat
 *  dua orang mengambil nomor bersamaan. Nomor reset otomatis tiap hari. */
function next_queue_number(PDO $pdo, int $counterId, string $prefix): array {
    $st = $pdo->prepare(
        'UPDATE counters
         SET last_seq = LAST_INSERT_ID(IF(last_seq_date = CURDATE(), last_seq + 1, 1)),
             last_seq_date = CURDATE()
         WHERE id = ?'
    );
    $st->execute([$counterId]);
    $seq = (int)$pdo->lastInsertId();
    $number = strtoupper($prefix) . str_pad((string)$seq, 3, '0', STR_PAD_LEFT);
    return [$number, $seq];
}

/** Hitung jumlah orang di depan antrian tertentu (waiting + called/serving di loket yg sama) */
function position_in_queue(PDO $pdo, int $queueId, int $counterId, int $seq): int {
    $st = $pdo->prepare(
        'SELECT COUNT(*) FROM queues
         WHERE counter_id = ? AND seq < ? AND status IN ("waiting","called","serving")
           AND DATE(created_at) = CURDATE()'
    );
    $st->execute([$counterId, $seq]);
    return (int)$st->fetchColumn();
}

/** Rata-rata waktu layanan (menit) dari antrian yang selesai hari ini di venue */
function avg_service_minutes(PDO $pdo, int $venueId): float {
    $st = $pdo->prepare(
        'SELECT AVG(TIMESTAMPDIFF(MINUTE, created_at, finished_at))
         FROM queues
         WHERE venue_id = ? AND status = "done" AND DATE(created_at) = CURDATE()
           AND finished_at IS NOT NULL'
    );
    $st->execute([$venueId]);
    $avg = $st->fetchColumn();
    $avg = $avg !== null && $avg > 0 ? (float)$avg : DEFAULT_SERVICE_MINUTES;
    return max(1, round($avg, 1));
}

/** Statistik ringkas venue */
function venue_stats(PDO $pdo, int $venueId): array {
    $st = $pdo->prepare(
        'SELECT
           SUM(status = "waiting") AS waiting,
           SUM(status = "called" OR status = "serving") AS active,
           SUM(status = "done") AS done,
           COUNT(*) AS total
         FROM queues WHERE venue_id = ? AND DATE(created_at) = CURDATE()'
    );
    $st->execute([$venueId]);
    $row = $st->fetch() ?: [];
    return [
        'waiting' => (int)($row['waiting'] ?? 0),
        'active'  => (int)($row['active'] ?? 0),
        'done'    => (int)($row['done'] ?? 0),
        'total'   => (int)($row['total'] ?? 0),
    ];
}

/** Queue yang sedang dipanggil / dilayani per loket (untuk TV & board) */
function current_calls(PDO $pdo, int $venueId): array {
    $st = $pdo->prepare(
        'SELECT q.*, c.name AS counter_name, c.prefix
         FROM queues q JOIN counters c ON c.id = q.counter_id
         WHERE q.venue_id = ? AND q.status IN ("called","serving")
         ORDER BY q.called_at ASC'
    );
    $st->execute([$venueId]);
    return $st->fetchAll();
}

/** Antrian menunggu terurut (untuk TV) */
function waiting_queues(PDO $pdo, int $venueId, int $limit = 12): array {
    $st = $pdo->prepare(
        'SELECT q.*, c.name AS counter_name, c.prefix
         FROM queues q JOIN counters c ON c.id = q.counter_id
         WHERE q.venue_id = ? AND q.status = "waiting" AND DATE(q.created_at) = CURDATE()
         ORDER BY q.created_at ASC LIMIT ?'
    );
    $st->bindValue(1, $venueId, PDO::PARAM_INT);
    $st->bindValue(2, $limit, PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
}

/** Statistik loket: antrian aktif & berikutnya */
function counter_status(PDO $pdo, int $venueId): array {
    $counters = get_counters($venueId);
    $out = [];
    foreach ($counters as $c) {
        $now = current_calls($pdo, $venueId);
        $cur = null;
        foreach ($now as $q) {
            if ($q['counter_id'] == $c['id']) { $cur = $q; break; }
        }
        $st = $pdo->prepare(
            'SELECT number FROM queues WHERE counter_id = ? AND status = "waiting"
             AND DATE(created_at) = CURDATE() ORDER BY created_at ASC LIMIT 1'
        );
        $st->execute([$c['id']]);
        $next = $st->fetchColumn();
        $out[] = [
            'id'       => (int)$c['id'],
            'name'     => $c['name'],
            'prefix'   => $c['prefix'],
            'current'  => $cur ? $cur['number'] : null,
            'next'     => $next ?: null,
            'status'   => $cur ? $cur['status'] : 'idle',
        ];
    }
    return $out;
}

/** JSON response helper */
function json_out($data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/** Versi venue yang aman dikirim ke klien (tanpa hash password) */
function venue_public(array $v): array {
    unset($v['admin_password']);
    return $v;
}

/** Ambil dan validasi input JSON (untuk API) */
function json_input(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}
