-- =========================================================
-- Database: smart_event_campus
-- Deskripsi : Skema database untuk Website Smart Event Campus
--
-- CATATAN UNTUK SHARED HOSTING (InfinityFree, dsb):
-- Baris CREATE DATABASE / USE SENGAJA TIDAK disertakan karena
-- kebanyakan shared hosting gratis sudah membuatkan nama database
-- sendiri (contoh: if0_xxxxxxx_namadb) dan TIDAK mengizinkan user
-- membuat database baru lewat query. Cukup pilih database yang
-- sudah ada tersebut di phpMyAdmin, lalu Impor file ini ke sana.
--
-- Kalau menjalankan di lokal (XAMPP/Laragon), silakan buat manual
-- database bernama "smart_event_campus" dulu di phpMyAdmin sebelum
-- mengimpor file ini.
-- =========================================================

-- ---------------------------------------------------------
-- Tabel: admins
-- Menyimpan akun administrator yang berhak mengelola event
-- ---------------------------------------------------------
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,   -- disimpan dalam bentuk hash (bcrypt)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------
-- Tabel: kategori_event
-- Kategori kegiatan: seminar, workshop, lomba, pelatihan, dll
-- ---------------------------------------------------------
CREATE TABLE kategori_event (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL UNIQUE
);

-- ---------------------------------------------------------
-- Tabel: events
-- Data kegiatan kampus yang dikelola admin
-- ---------------------------------------------------------
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    deskripsi TEXT NOT NULL,
    kategori_id INT NOT NULL,
    tanggal_mulai DATETIME NOT NULL,
    tanggal_selesai DATETIME NOT NULL,
    lokasi VARCHAR(150) NOT NULL,
    penyelenggara VARCHAR(100) NOT NULL,
    kuota INT DEFAULT 0,
    gambar VARCHAR(255) DEFAULT NULL,
    status ENUM('draft','dipublikasikan','selesai','dibatalkan') NOT NULL DEFAULT 'draft',
    dibuat_oleh INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori_event(id) ON DELETE RESTRICT,
    FOREIGN KEY (dibuat_oleh) REFERENCES admins(id) ON DELETE CASCADE
);

-- ---------------------------------------------------------
-- Data awal (seed)
-- ---------------------------------------------------------

-- Admin default -> username: admin | password: admin123
-- Hash bcrypt untuk 'admin123' (dibuat dengan password_hash PHP)
INSERT INTO admins (nama_lengkap, username, password) VALUES
('Administrator Kampus', 'admin', '$2b$04$kEyiquYBfuysQkoD6s.Lye6U7l6DBQ48D8rWliLAlEy6Fa/nKJp/W');

INSERT INTO kategori_event (nama_kategori) VALUES
('Seminar'),
('Workshop'),
('Lomba'),
('Pelatihan Mahasiswa');

INSERT INTO events
(judul, deskripsi, kategori_id, tanggal_mulai, tanggal_selesai, lokasi, penyelenggara, kuota, gambar, status, dibuat_oleh)
VALUES
('Seminar Nasional Teknologi AI', 'Seminar membahas perkembangan kecerdasan buatan di dunia industri.', 1, '2026-08-10 09:00:00', '2026-08-10 12:00:00', 'Aula Kampus A', 'Fakultas Ilmu Komputer', 200, NULL, 'dipublikasikan', 1),
('Workshop Pengembangan Web', 'Pelatihan hands-on membangun aplikasi web modern.', 2, '2026-08-15 08:00:00', '2026-08-16 16:00:00', 'Lab Komputer 3', 'Himpunan Mahasiswa Informatika', 40, NULL, 'dipublikasikan', 1);
