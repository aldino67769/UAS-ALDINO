<?php
/**
 * Fungsi bantu autentikasi.
 * File ini WAJIB di-include di setiap halaman admin (dashboard, tambah,
 * edit, hapus event) untuk memastikan hanya admin yang sudah login yang
 * bisa mengakses menu pengelolaan event.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Mengecek apakah admin sudah login.
 * Jika belum, redirect paksa ke halaman login.
 */
function requireLogin(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Mengecek status login (dipakai di navbar, dsb) tanpa memaksa redirect.
 */
function isLoggedIn(): bool
{
    return !empty($_SESSION['admin_id']);
}
