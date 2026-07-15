<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

requireLogin();

$pdo = getDBConnection();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM events WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$event = $stmt->fetch();

if (!$event) {
    $_SESSION['flash_message'] = 'Event tidak ditemukan.';
    header('Location: dashboard.php');
    exit;
}

$kategoriList = $pdo->query('SELECT * FROM kategori_event ORDER BY nama_kategori')->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul           = trim($_POST['judul'] ?? '');
    $deskripsi       = trim($_POST['deskripsi'] ?? '');
    $kategoriId      = (int) ($_POST['kategori_id'] ?? 0);
    $tanggalMulai    = $_POST['tanggal_mulai'] ?? '';
    $tanggalSelesai  = $_POST['tanggal_selesai'] ?? '';
    $lokasi          = trim($_POST['lokasi'] ?? '');
    $penyelenggara   = trim($_POST['penyelenggara'] ?? '');
    $kuota           = (int) ($_POST['kuota'] ?? 0);
    $status          = $_POST['status'] ?? 'draft';

    if ($judul === '')            $errors[] = 'Judul wajib diisi.';
    if ($deskripsi === '')        $errors[] = 'Deskripsi wajib diisi.';
    if ($kategoriId <= 0)         $errors[] = 'Kategori wajib dipilih.';
    if ($tanggalMulai === '')     $errors[] = 'Tanggal mulai wajib diisi.';
    if ($tanggalSelesai === '')   $errors[] = 'Tanggal selesai wajib diisi.';
    if ($lokasi === '')           $errors[] = 'Lokasi wajib diisi.';
    if ($penyelenggara === '')    $errors[] = 'Penyelenggara wajib diisi.';

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "UPDATE events SET
                judul = :judul,
                deskripsi = :deskripsi,
                kategori_id = :kategori_id,
                tanggal_mulai = :tanggal_mulai,
                tanggal_selesai = :tanggal_selesai,
                lokasi = :lokasi,
                penyelenggara = :penyelenggara,
                kuota = :kuota,
                status = :status
             WHERE id = :id"
        );
        $stmt->execute([
            'judul'           => $judul,
            'deskripsi'       => $deskripsi,
            'kategori_id'     => $kategoriId,
            'tanggal_mulai'   => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'lokasi'          => $lokasi,
            'penyelenggara'   => $penyelenggara,
            'kuota'           => $kuota,
            'status'          => $status,
            'id'              => $id,
        ]);

        $_SESSION['flash_message'] = 'Event berhasil diperbarui.';
        header('Location: dashboard.php');
        exit;
    } else {
        // Supaya form tetap menampilkan input terakhir milik user meski gagal validasi
        $event = array_merge($event, $_POST);
    }
}

$pageTitle = 'Edit Event';
require_once 'includes/header.php';
?>

<div class="form-box">
    <h1>Edit Event</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="event_edit.php?id=<?php echo $event['id']; ?>">
        <?php include 'includes/event_form_fields.php'; ?>
        <button type="submit" class="btn btn-primary">Update Event</button>
        <a href="dashboard.php" class="btn btn-outline">Batal</a>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
