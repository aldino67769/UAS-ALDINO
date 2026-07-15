# Smart Event Campus

Website informasi kegiatan kampus (seminar, workshop, lomba, pelatihan
mahasiswa) dengan modul pengelolaan event (CRUD) khusus administrator yang
diproteksi login.

## Teknologi
- PHP native (PDO)
- MySQL
- HTML5 & CSS3

## Instalasi Singkat
1. Copy folder ini ke `htdocs` (XAMPP) / `www` (Laragon).
2. Import `database/smart_event_campus.sql` ke MySQL/phpMyAdmin.
3. Sesuaikan `config/database.php` jika perlu.
4. Buka `http://localhost/smart-event-campus/`.
5. Login admin: **admin** / **admin123**.

Dokumentasi lengkap (ERD, use case, panduan instalasi, dan skenario
pengujian) ada di folder `dokumentasi/dokumentasi.pdf`.

## Struktur Fitur
- Publik: lihat daftar & detail event, filter kategori
- Admin (wajib login): dashboard, tambah, edit, hapus event
