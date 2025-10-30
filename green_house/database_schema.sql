-- =======================================================================================
-- SKEMA DATABASE GREENHOUSE TELEMETRY
-- =======================================================================================
-- Database untuk menyimpan data telemetri dari sistem green house otomatis
--
-- CARA IMPORT:
-- 1. Login ke MySQL: mysql -u root -p
-- 2. CREATE DATABASE greenhouse;
-- 3. USE greenhouse;
-- 4. SOURCE /path/to/database_schema.sql;
-- ATAU
-- mysql -u root -p greenhouse < database_schema.sql
-- =======================================================================================

DROP TABLE IF EXISTS telemetry;

CREATE TABLE telemetry (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    suhu_c DECIMAL(5,2) NULL COMMENT 'Suhu dalam Celcius',
    lembab_pct DECIMAL(5,2) NULL COMMENT 'Kelembapan dalam persen',
    fan1 TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Status kipas 1 (0=OFF, 1=ON)',
    fan2 TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Status kipas 2 (0=OFF, 1=ON)',
    pompa TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Status pompa (0=OFF, 1=ON)',
    ip VARCHAR(45) NULL COMMENT 'IP address pengirim'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Index pada created_at untuk query rentang waktu yang efisien
CREATE INDEX idx_created_at ON telemetry(created_at);

-- Tabel untuk kontrol manual dari web
DROP TABLE IF EXISTS control_commands;

CREATE TABLE control_commands (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fan1 TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Command untuk kipas 1',
    fan2 TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Command untuk kipas 2',
    pompa TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Command untuk pompa',
    executed TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Sudah dieksekusi Arduino?',
    executed_at TIMESTAMP NULL COMMENT 'Waktu eksekusi',
    ip VARCHAR(45) NULL COMMENT 'IP pengirim command'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Index untuk query command yang belum dieksekusi
CREATE INDEX idx_executed ON control_commands(executed, created_at);

-- Query contoh untuk testing
-- SELECT * FROM telemetry ORDER BY created_at DESC LIMIT 10;
-- SELECT * FROM control_commands WHERE executed = 0 ORDER BY created_at ASC;

