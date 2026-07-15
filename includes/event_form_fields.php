<?php
/**
 * Komponen field form, dipakai di event_create.php dan event_edit.php.
 * Variabel $event (array, opsional) dipakai untuk mode edit agar form terisi otomatis.
 */
$event = $event ?? [];
?>
<div class="form-group">
    <label for="judul">Judul Event</label>
    <input type="text" id="judul" name="judul" required
           value="<?php echo htmlspecialchars($event['judul'] ?? ''); ?>">
</div>

<div class="form-group">
    <label for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="5" required><?php echo htmlspecialchars($event['deskripsi'] ?? ''); ?></textarea>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="kategori_id">Kategori</label>
        <select id="kategori_id" name="kategori_id" required>
            <option value="">-- Pilih Kategori --</option>
            <?php foreach ($kategoriList as $kat): ?>
                <option value="<?php echo $kat['id']; ?>"
                    <?php echo (isset($event['kategori_id']) && (int)$event['kategori_id'] === (int)$kat['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status" required>
            <?php foreach (['draft', 'dipublikasikan', 'selesai', 'dibatalkan'] as $st): ?>
                <option value="<?php echo $st; ?>" <?php echo (($event['status'] ?? 'draft') === $st) ? 'selected' : ''; ?>>
                    <?php echo ucfirst($st); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="tanggal_mulai">Tanggal &amp; Waktu Mulai</label>
        <input type="datetime-local" id="tanggal_mulai" name="tanggal_mulai" required
               value="<?php echo isset($event['tanggal_mulai']) ? date('Y-m-d\TH:i', strtotime($event['tanggal_mulai'])) : ''; ?>">
    </div>
    <div class="form-group">
        <label for="tanggal_selesai">Tanggal &amp; Waktu Selesai</label>
        <input type="datetime-local" id="tanggal_selesai" name="tanggal_selesai" required
               value="<?php echo isset($event['tanggal_selesai']) ? date('Y-m-d\TH:i', strtotime($event['tanggal_selesai'])) : ''; ?>">
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="lokasi">Lokasi</label>
        <input type="text" id="lokasi" name="lokasi" required
               value="<?php echo htmlspecialchars($event['lokasi'] ?? ''); ?>">
    </div>
    <div class="form-group">
        <label for="kuota">Kuota Peserta</label>
        <input type="number" id="kuota" name="kuota" min="0"
               value="<?php echo htmlspecialchars($event['kuota'] ?? 0); ?>">
    </div>
</div>

<div class="form-group">
    <label for="penyelenggara">Penyelenggara</label>
    <input type="text" id="penyelenggara" name="penyelenggara" required
           value="<?php echo htmlspecialchars($event['penyelenggara'] ?? ''); ?>">
</div>
