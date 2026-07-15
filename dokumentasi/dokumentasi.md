---
title: "Dokumentasi Sistem"
subtitle: "Smart Event Campus — Website Informasi Kegiatan Kampus"
date: "Juli 2026"
---

# 1. Deskripsi Umum

**Smart Event Campus** adalah website yang digunakan oleh sebuah universitas
untuk menampilkan informasi kegiatan kampus seperti seminar, workshop, lomba,
dan pelatihan mahasiswa.

Aplikasi ini memiliki dua sisi pengguna:

- **Pengunjung (publik)** — dapat melihat daftar dan detail event tanpa perlu login.
- **Administrator kampus** — dapat mencatat, mengubah, menghapus, dan melihat
  data event. Administrator **wajib login terlebih dahulu** sebelum dapat
  mengakses menu pengelolaan event, sesuai ketentuan keamanan sistem.

# 2. Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Bahasa pemrograman | PHP (native, prosedural, PDO) |
| Basis data | MySQL |
| Antarmuka | HTML5, CSS3 |
| Arsitektur | Multi-file procedural dengan pemisahan `config`, `includes`, halaman utama |
| Keamanan password | `password_hash()` / `password_verify()` (bcrypt) |
| Keamanan query | Prepared statement (PDO) — mencegah SQL Injection |

# 3. Struktur Folder Proyek

```
smart-event-campus/
├── config/
│   └── database.php          # Konfigurasi & koneksi PDO ke MySQL
├── includes/
│   ├── auth.php               # Middleware autentikasi (requireLogin, isLoggedIn)
│   ├── header.php             # Layout header (navbar)
│   ├── footer.php             # Layout footer
│   └── event_form_fields.php  # Komponen form event (dipakai create & edit)
├── assets/
│   └── css/
│       └── style.css          # Stylesheet utama
├── database/
│   └── smart_event_campus.sql # Skema database + data awal (seed)
├── index.php                  # Beranda publik — daftar event
├── event_detail.php           # Detail event (publik)
├── login.php                  # Login administrator
├── logout.php                 # Logout administrator
├── dashboard.php              # Dashboard admin — daftar & aksi CRUD (proteksi login)
├── event_create.php           # Tambah event (Create, proteksi login)
├── event_edit.php             # Edit event (Update, proteksi login)
└── event_delete.php           # Hapus event (Delete, proteksi login)
```

# 4. Entity Relationship Diagram (ERD)

```
+------------------+          +---------------------+          +----------------------+
|     admins       |          |       events         |          |   kategori_event     |
+------------------+          +---------------------+          +----------------------+
| PK id             |<----+   | PK id                |   +---->| PK id                |
|    nama_lengkap   |     |   |    judul              |   |     |    nama_kategori      |
|    username       |     |   |    deskripsi          |   |     +----------------------+
|    password       |     +---| FK dibuat_oleh        |   |
|    created_at     |         | FK kategori_id --------+---+
+------------------+         |    tanggal_mulai      |
                              |    tanggal_selesai    |
                              |    lokasi             |
                              |    penyelenggara      |
                              |    kuota              |
                              |    gambar             |
                              |    status              |
                              |    created_at          |
                              |    updated_at          |
                              +---------------------+
```

**Relasi:**

- Satu **admin** dapat membuat banyak **event** (relasi 1-ke-banyak melalui `dibuat_oleh`).
- Satu **kategori_event** dapat memiliki banyak **event** (relasi 1-ke-banyak melalui `kategori_id`).

# 5. Use Case Diagram (Deskripsi Tekstual)

**Aktor 1: Pengunjung (Publik)**

- Melihat daftar event yang dipublikasikan
- Memfilter event berdasarkan kategori
- Melihat detail event

**Aktor 2: Administrator**

- Login ke sistem
- Logout dari sistem
- Melihat daftar seluruh event (dashboard)
- Menambah data event baru (Create)
- Mengubah data event (Update)
- Menghapus data event (Delete)

Semua use case milik Administrator berada di dalam *boundary* sistem yang
diproteksi oleh proses **Login**, artinya use case tersebut hanya dapat
diakses setelah proses login berhasil (relasi `<<include>>` terhadap use case
Login).

# 6. Alur Autentikasi (Keamanan Sistem)

1. Administrator membuka halaman `login.php` dan memasukkan username & password.
2. Sistem memeriksa kredensial ke tabel `admins` menggunakan `password_verify()`.
3. Jika valid, sistem membuat session (`$_SESSION['admin_id']`) dan mengarahkan
   ke `dashboard.php`.
4. Setiap halaman pengelolaan event (`dashboard.php`, `event_create.php`,
   `event_edit.php`, `event_delete.php`) memanggil fungsi `requireLogin()`
   di baris paling atas. Jika session admin tidak ditemukan, pengguna otomatis
   diarahkan kembali ke halaman login sehingga menu pengelolaan event tidak
   dapat diakses tanpa login.
5. Administrator dapat mengakhiri sesi melalui `logout.php`, yang menghapus
   session secara menyeluruh.

# 7. Panduan Instalasi (Lokal — XAMPP/Laragon)

1. Salin folder `smart-event-campus` ke dalam folder `htdocs` (XAMPP) atau
   `www` (Laragon).
2. Buka **phpMyAdmin**, buat database baru atau langsung import file
   `database/smart_event_campus.sql` (perintah ini juga otomatis membuat
   database `smart_event_campus`).
3. Sesuaikan kredensial koneksi database pada `config/database.php` apabila
   berbeda dari default (`DB_HOST`, `DB_USER`, `DB_PASS`).
4. Jalankan Apache & MySQL melalui XAMPP/Laragon.
5. Akses aplikasi melalui browser: `http://localhost/smart-event-campus/`.
6. Login sebagai administrator menggunakan akun default:
   - **Username:** `admin`
   - **Password:** `admin123`

# 8. Akun Default

| Username | Password | Peran |
|---|---|---|
| admin | admin123 | Administrator |

> Disarankan untuk mengganti password default setelah login pertama kali
> pada implementasi produksi.

# 9. Fitur Utama

- ✅ Halaman publik menampilkan info event (judul, kategori, tanggal, lokasi, penyelenggara)
- ✅ Filter event berdasarkan kategori
- ✅ Halaman detail event
- ✅ Login administrator dengan password ter-enkripsi (bcrypt)
- ✅ Proteksi halaman pengelolaan event — wajib login
- ✅ CRUD lengkap data event (Create, Read, Update, Delete)
- ✅ Validasi input pada form tambah/edit event
- ✅ Manajemen status event (draft, dipublikasikan, selesai, dibatalkan)
- ✅ Logout & manajemen session

# 10. Pengujian (Testing)

Pengujian dilakukan secara manual (black-box testing) terhadap seluruh fitur.
Tabel skenario pengujian:

| No | Skenario | Hasil yang Diharapkan |
|---|---|---|
| 1 | Akses `dashboard.php` tanpa login | Diarahkan otomatis ke `login.php` |
| 2 | Login dengan username/password salah | Muncul pesan error "Username atau password salah" |
| 3 | Login dengan kredensial benar | Berhasil masuk ke dashboard |
| 4 | Tambah event dengan field kosong | Muncul pesan validasi, data tidak tersimpan |
| 5 | Tambah event dengan data lengkap | Event tersimpan dan tampil di dashboard & beranda (jika status dipublikasikan) |
| 6 | Edit event | Data event ter-update sesuai perubahan |
| 7 | Hapus event | Event terhapus dari database dan daftar |
| 8 | Filter event berdasarkan kategori di beranda | Hanya event dengan kategori terpilih yang tampil |
| 9 | Logout | Session dihapus, kembali ke halaman login saat mencoba akses dashboard |

*(Tempelkan screenshot hasil pengujian pada masing-masing skenario di sini
sebagai bukti pengujian.)*
