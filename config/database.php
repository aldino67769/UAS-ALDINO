<?php
/**
 * Konfigurasi koneksi database menggunakan PDO
 * Sesuaikan DB_HOST, DB_NAME, DB_USER, DB_PASS dengan environment kamu (XAMPP/hosting)
 *
 * Untuk InfinityFree, nilai ini dilihat di menu "MySQL Databases" cPanel:
 * - DB_HOST -> contoh: sql309.infinityfree.com (BUKAN localhost)
 * - DB_NAME -> nama database yang sudah dibuatkan, contoh: if0_42391930_namadb
 * - DB_USER -> biasanya sama dengan DB_NAME
 * - DB_PASS -> password MySQL yang kamu set di cPanel
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'smart_event_campus');
define('DB_USER', 'root');
define('DB_PASS', '');

function getDBConnection(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die('Koneksi database gagal: ' . $e->getMessage());
        }
    }

    return $pdo;
}
