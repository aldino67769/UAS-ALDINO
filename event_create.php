<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

requireLogin();

$pdo = getDBConnection();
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
            "INSERT INTO events
             (judul, deskripsi, kategori_id, tanggal_mulai, tanggal_selesai, lokasi, penyelenggara, kuota, status, dibuat_oleh)
             VALUES (:judul, :deskripsi, :kategori_id, :tanggal_mulai, :tanggal_selesai, :lokasi, :penyelenggara, :kuota, :status, :dibuat_oleh)"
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
            'dibuat_oleh'     => $_SESSION['admin_id'],
        ]);

        $_SESSION['flash_message'] = 'Event baru berhasil ditambahkan.';
        header('Location: dashboard.php');
        exit;
    }
}

$pageTitle = 'Tambah Event';
require_once 'includes/header.php';
?>

<div class="form-box">
    <h1>Tambah Event Baru</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="event_create.php">
        <?php include 'includes/event_form_fields.php'; ?>
        <button type="submit" class="btn btn-primary">Simpan Event</button>
        <a href="dashboard.php" class="btn btn-outline">Batal</a>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
