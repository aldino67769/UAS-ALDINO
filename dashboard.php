<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

// Wajib login sebelum mengakses menu pengelolaan event
requireLogin();

$pdo = getDBConnection();

$sql = "SELECT e.*, k.nama_kategori
        FROM events e
        JOIN kategori_event k ON e.kategori_id = k.id
        ORDER BY e.created_at DESC";
$events = $pdo->query($sql)->fetchAll();

$pageTitle = 'Dashboard Admin';
require_once 'includes/header.php';
?>

<div class="dashboard-head">
    <div>
        <h1>Dashboard Pengelolaan Event</h1>
        <p class="text-muted">Halo, <b><?php echo htmlspecialchars($_SESSION['admin_nama']); ?></b> — kelola data event kampus di sini.</p>
    </div>
    <a href="event_create.php" class="btn btn-primary">+ Tambah Event</a>
</div>

<?php if (!empty($_SESSION['flash_message'])): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['flash_message']); unset($_SESSION['flash_message']); ?></div>
<?php endif; ?>

<div class="table-wrapper">
    <table class="data-table">
        <thead>
        <tr>
            <th>#</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Tanggal Mulai</th>
            <th>Lokasi</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php if (count($events) === 0): ?>
            <tr><td colspan="7" class="text-muted">Belum ada data event.</td></tr>
        <?php else: ?>
            <?php foreach ($events as $i => $event): ?>
                <tr>
                    <td><?php echo $i + 1; ?></td>
                    <td><?php echo htmlspecialchars($event['judul']); ?></td>
                    <td><?php echo htmlspecialchars($event['nama_kategori']); ?></td>
                    <td><?php echo date('d M Y H:i', strtotime($event['tanggal_mulai'])); ?></td>
                    <td><?php echo htmlspecialchars($event['lokasi']); ?></td>
                    <td><span class="badge badge-<?php echo htmlspecialchars($event['status']); ?>"><?php echo htmlspecialchars($event['status']); ?></span></td>
                    <td class="actions">
                        <a href="event_edit.php?id=<?php echo $event['id']; ?>" class="btn-sm btn-edit">Edit</a>
                        <a href="event_delete.php?id=<?php echo $event['id']; ?>"
                           class="btn-sm btn-delete"
                           onclick="return confirm('Yakin ingin menghapus event ini?');">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
