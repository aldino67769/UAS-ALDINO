<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

requireLogin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $pdo  = getDBConnection();
    $stmt = $pdo->prepare('DELETE FROM events WHERE id = :id');
    $stmt->execute(['id' => $id]);

    $_SESSION['flash_message'] = 'Event berhasil dihapus.';
}

header('Location: dashboard.php');
exit;
