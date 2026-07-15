<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

$pdo = getDBConnection();

// Ambil filter kategori (opsional)
$kategoriId = isset($_GET['kategori']) ? (int) $_GET['kategori'] : 0;

$sql = "SELECT e.*, k.nama_kategori
        FROM events e
        JOIN kategori_event k ON e.kategori_id = k.id
        WHERE e.status = 'dipublikasikan'";

if ($kategoriId > 0) {
    $sql .= " AND e.kategori_id = :kategori_id";
}
$sql .= " ORDER BY e.tanggal_mulai ASC";

$stmt = $pdo->prepare($sql);
if ($kategoriId > 0) {
    $stmt->execute(['kategori_id' => $kategoriId]);
} else {
    $stmt->execute();
}
$events = $stmt->fetchAll();

$kategoriList = $pdo->query('SELECT * FROM kategori_event ORDER BY nama_kategori')->fetchAll();

$pageTitle = 'Beranda';
require_once 'includes/header.php';
?>

<section class="hero">
    <h1>Info Kegiatan Kampus</h1>
    <p>Temukan seminar, workshop, lomba, dan pelatihan mahasiswa terbaru di sini.</p>
</section>

<div class="filter-bar">
    <a href="index.php" class="chip <?php echo $kategoriId === 0 ? 'chip-active' : ''; ?>">Semua</a>
    <?php foreach ($kategoriList as $kat): ?>
        <a href="index.php?kategori=<?php echo $kat['id']; ?>"
           class="chip <?php echo $kategoriId === (int)$kat['id'] ? 'chip-active' : ''; ?>">
            <?php echo htmlspecialchars($kat['nama_kategori']); ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="event-grid">
    <?php if (count($events) === 0): ?>
        <p class="text-muted">Belum ada event yang dipublikasikan.</p>
    <?php else: ?>
        <?php foreach ($events as $event): ?>
            <div class="event-card">
                <div class="event-card-badge"><?php echo htmlspecialchars($event['nama_kategori']); ?></div>
                <h3><?php echo htmlspecialchars($event['judul']); ?></h3>
                <p class="event-meta">
                    📅 <?php echo date('d M Y, H:i', strtotime($event['tanggal_mulai'])); ?> WIB<br>
                    📍 <?php echo htmlspecialchars($event['lokasi']); ?><br>
                    🏢 <?php echo htmlspecialchars($event['penyelenggara']); ?>
                </p>
                <p><?php echo nl2br(htmlspecialchars(mb_strimwidth($event['deskripsi'], 0, 150, '...'))); ?></p>
                <a href="event_detail.php?id=<?php echo $event['id']; ?>" class="btn btn-outline">Lihat Detail</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
