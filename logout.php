<?php
require_once 'includes/auth.php';

// Hapus semua data sesi dan hancurkan sesi
$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;
