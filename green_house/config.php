<?php
/**
 * =======================================================================================
 * KONFIGURASI DATABASE - GREENHOUSE TELEMETRY
 * =======================================================================================
 *
 * CARA SET KREDENSIAL:
 * 1. Edit bagian berikut sesuai setup MySQL Anda
 * 2. Pastikan database 'greenhouse' sudah dibuat
 * 3. Import database_schema.sql terlebih dahulu
 *
 * Keamanan: Jangan commit file ini dengan kredensial sensitif ke repository publik!
 * =======================================================================================
 */

// Jangan redeclare jika sudah didefinisikan
if (defined('DB_CONFIG_LOADED')) {
    return $db_config;
}

define('DB_CONFIG_LOADED', true);

$db_config = [
    'host'     => 'localhost',
    'dbname'   => 'greenhouse',
    'username' => 'root',
    'password' => '',  // Set password MySQL Anda di sini
    'charset'  => 'utf8mb4'
];

return $db_config;

