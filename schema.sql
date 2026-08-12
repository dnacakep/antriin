-- ============================================================
-- AntriIn — Skema Database (MySQL / MariaDB)
-- Jalankan lewat /install.php atau import manual.
-- ============================================================

CREATE DATABASE IF NOT EXISTS antrian_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE antrian_db;

-- ---------- Venue (instansi/bisnis yang memakai antrian) ----------
CREATE TABLE IF NOT EXISTS venues (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  logo VARCHAR(255) DEFAULT NULL,
  description TEXT,
  address VARCHAR(255) DEFAULT NULL,
  phone VARCHAR(30) DEFAULT NULL,
  theme_color VARCHAR(20) DEFAULT '#0ea5e9',
  admin_password VARCHAR(255) NOT NULL,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- Loket (counter) per venue ----------
CREATE TABLE IF NOT EXISTS counters (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  venue_id INT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  prefix VARCHAR(10) NOT NULL,
  sort_order INT DEFAULT 0,
  last_seq INT UNSIGNED NOT NULL DEFAULT 0,     -- nomor terakhir (reset harian)
  last_seq_date DATE DEFAULT NULL,              -- tanggal last_seq berlaku
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_venue_prefix (venue_id, prefix),
  CONSTRAINT fk_counter_venue FOREIGN KEY (venue_id)
    REFERENCES venues(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- Antrian (queue) ----------
CREATE TABLE IF NOT EXISTS queues (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  venue_id INT UNSIGNED NOT NULL,
  counter_id INT UNSIGNED NOT NULL,
  number VARCHAR(20) NOT NULL,          -- contoh: A001
  seq INT UNSIGNED NOT NULL,            -- urutan ke-N di loket tsb hari ini
  customer_name VARCHAR(120) NOT NULL,
  phone VARCHAR(30) DEFAULT NULL,
  status ENUM('waiting','called','serving','done','skipped','canceled')
    DEFAULT 'waiting',
  called_at DATETIME DEFAULT NULL,
  served_at DATETIME DEFAULT NULL,
  finished_at DATETIME DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_queue_counter_seq (counter_id, seq),  -- backstop anti nomor ganda
  KEY idx_queue_venue_status (venue_id, status),
  KEY idx_queue_counter_status (counter_id, status),
  CONSTRAINT fk_queue_venue FOREIGN KEY (venue_id)
    REFERENCES venues(id) ON DELETE CASCADE,
  CONSTRAINT fk_queue_counter FOREIGN KEY (counter_id)
    REFERENCES counters(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- Demo venue: Rumah Sakit Harapan Sehat ----------
INSERT INTO venues (id, name, slug, logo, description, address, phone, theme_color, admin_password)
VALUES (1, 'RS Harapan Sehat', 'rs-harapan-sehat', NULL,
        'Rumah sakit umum dengan pendaftaran poliklinik, laboratorium, dan kasir.',
        'Jl. Sehat No. 45, Jakarta', '021-5551234', '#0ea5e9',
        '$2y$10$XIL7rreTAmTX7oT5ik8QYeH2aYpp11PvR3d5BBT3En8ng4BXxOa/e')  -- password: admin123
ON DUPLICATE KEY UPDATE id = id;

INSERT INTO counters (venue_id, name, prefix, sort_order, last_seq, last_seq_date) VALUES
  (1, 'Pendaftaran Poli', 'A', 1, 4, CURDATE()),
  (1, 'Laboratorium', 'B', 2, 2, CURDATE()),
  (1, 'Kasir', 'C', 3, 1, CURDATE())
ON DUPLICATE KEY UPDATE id = id;

-- Contoh antrian agar TV display langsung hidup
INSERT INTO queues (venue_id, counter_id, number, seq, customer_name, phone, status, created_at) VALUES
  (1, 1, 'A001', 1, 'Budi Santoso', '081234567801', 'serving', NOW() - INTERVAL 6 MINUTE),
  (1, 1, 'A002', 2, 'Siti Aminah',  '081234567802', 'waiting', NOW() - INTERVAL 5 MINUTE),
  (1, 1, 'A003', 3, 'Andi Wijaya',  '081234567803', 'waiting', NOW() - INTERVAL 4 MINUTE),
  (1, 1, 'A004', 4, 'Rina Marlina', '081234567804', 'waiting', NOW() - INTERVAL 2 MINUTE),
  (1, 2, 'B001', 1, 'Dewi Lestari', '081234567805', 'waiting', NOW() - INTERVAL 7 MINUTE),
  (1, 2, 'B002', 2, 'Joko Susilo',  '081234567806', 'waiting', NOW() - INTERVAL 3 MINUTE),
  (1, 3, 'C001', 1, 'Maya Anggraini', '081234567807', 'waiting', NOW() - INTERVAL 1 MINUTE)
ON DUPLICATE KEY UPDATE id = id;
