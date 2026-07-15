<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$pdo = getDBConnection();
$stmt = $pdo->prepare(
    "SELECT e.*, k.nama_kategori
     FROM events e
     JOIN kategori_event k ON e.kategori_id = k.id
     WHERE e.id = :id AND e.status = 'dipublikasikan'
     LIMIT 1"
);
$stmt->execute(['id' => $id]);
$event = $stmt->fetch();

if (!$event) {
    header('Location: index.php');
    exit;
}

$pageTitle = $event['judul'];
require_once 'includes/header.php';
?>

<div class="detail-box">
    <a href="index.php" class="back-link">&larr; Kembali ke daftar event</a>
    <span class="event-card-badge"><?php echo htmlspecialchars($event['nama_kategori']); ?></span>
    <h1><?php echo htmlspecialchars($event['judul']); ?></h1>

    <ul class="detail-meta">
        <li>📅 Mulai: <?php echo date('d M Y, H:i', strtotime($event['tanggal_mulai'])); ?> WIB</li>
        <li>📅 Selesai: <?php echo date('d M Y, H:i', strtotime($event['tanggal_selesai'])); ?> WIB</li>
        <li>📍 Lokasi: <?php echo htmlspecialchars($event['lokasi']); ?></li>
        <li>🏢 Penyelenggara: <?php echo htmlspecialchars($event['penyelenggara']); ?></li>
        <li>👥 Kuota: <?php echo (int) $event['kuota']; ?> peserta</li>
    </ul>

    <h3>Deskripsi</h3>
    <p><?php echo nl2br(htmlspecialchars($event['deskripsi'])); ?></p>
</div>

<?php require_once 'includes/footer.php'; ?>
