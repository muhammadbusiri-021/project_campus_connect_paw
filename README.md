# Campus Connect - Universitas Trunojoyo Madura

**Campus Connect** adalah portal web ekosistem kemahasiswaan terpadu Universitas Trunojoyo Madura (UTM) yang mengintegrasikan manajemen agenda seminar dan workshop, sistem e-tiket dan presensi QR, katalog pelatihan bersertifikat, direktori kompetisi prestasi, pengajuan rekognisi penghargaan program studi (SKPI), forum diskusi komunitas, serta pelacakan seleksi beasiswa bertahap.

---

## Pengembang Sistem

- **Nama:** Moh. Busiri
- **Peran:** Web Developer & Designer
- **Institusi:** Universitas Trunojoyo Madura (UTM)

---

## Fitur Utama Sistem

1. **Struktur Peran Berjenjang & Master Jurusan UTM**
   Sistem menerapkan kontrol akses berbasis peran (_Role-Based Access Control_) dalam 4 tingkatan: `super_admin` (Rektorat / Kemahasiswaan), `admin_fakultas` (Administrator Fakultas), `admin_prodi` (Koordinator Program Studi), dan `mahasiswa`. Seluruh data akademik terhubung dengan tabel master program studi (`departments`) yang mencakup 7 Fakultas di Universitas Trunojoyo Madura.

2. **Autentikasi, Onboarding & Pengaturan Akun Terpadu**
   Mendukung pendaftaran dan masuk menggunakan NIM atau alamat email kampus, pemulihan kata sandi berbasis token, alur _onboarding_ personalisasi minat program studi (`index.php?page=onboarding`), serta pusat pengaturan akun komprehensif meliputi keamanan sandi, preferensi notifikasi, minat akademik, dan privasi profil.

3. **Manajemen Event, Tiket QR & Galeri Dokumentasi**
   Mendukung publikasi kegiatan bersifat umum maupun internal kampus/fakultas/prodi, penetapan tarif tiket (Gratis / HTM Berbayar dengan unggah bukti transfer), penerbitan e-tiket otomatis, verifikasi presensi peserta melalui kode tiket/QR di lokasi acara, serta galeri dokumentasi foto kegiatan (`index.php?page=gallery`).

4. **Evaluasi Pasca Acara sebagai Syarat Klaim E-Sertifikat**
   Peserta yang telah hadir diwajibkan mengisi kuesioner evaluasi kegiatan (`index.php?page=event-review`) sebelum dapat mengaktifkan dan mengunduh e-sertifikat resmi kepesertaan.

5. **Pelatihan Bersertifikat & Deteksi Bentrok Jadwal Otomatis**
   Katalog pelatihan praktikum dan _bootcamp_ dilengkapi mekanisme deteksi otomatis untuk memperingatkan peserta apabila jadwal pelatihan tumpang tindih dengan agenda event yang sudah diikuti sebelumnya.

6. **Direktori Kompetisi & Validasi Penghargaan Prodi (SKPI)**
   Menyediakan daftar lomba tingkat nasional beserta _rulebook_ dan tenggat pengumpulan proposal, serta modul pengajuan prestasi mahasiswa (`index.php?page=department-awards`) yang divalidasi langsung oleh Admin Prodi (`index.php?page=admin-department-awards`).

7. **Forum Komunitas & Notifikasi Real-Time**
   Ruang diskusi akademik mahasiswa dengan filter kategori, manajemen utas diskusi pribadi, dan pembaruan notifikasi balasan secara otomatis yang terintegrasi dengan Browser Web Notification API.

8. **Direktori Beasiswa & Pelacak Seleksi 4 Tahap**
   Informasi program beasiswa lengkap dengan persyaratan IPK minimal, daftar berkas administrasi, daftar simpanan (_bookmarks_), serta pemantauan progres seleksi bertahap (`index.php?page=scholarship-status`): Pemberkasan, Seleksi Administrasi, Wawancara, hingga Penetapan SK.

9. **Pencarian Global, Kalender Interaktif & Filter Rentang Tanggal**
   Pencarian lintas modul (event, pelatihan, kompetisi, beasiswa, forum), kalender agenda personal mahasiswa, serta filter lanjutan rentang tanggal pelaksanaan acara.

10. **Analitik Lintas Fakultas & Template Cetak Kop Surat UTM**
    Panel eksekutif administrator menyajikan metrik partisipasi mahasiswa per 7 fakultas UTM, ekspor laporan CSV resmi, serta template cetak tiket dan laporan berkala yang bersih dengan Kop Surat Resmi Universitas Trunojoyo Madura.

---

## Arsitektur & Teknologi

- **Bahasa & Runtime:** PHP 8.x (Custom Modular MVC)
- **Basis Data:** MySQL / MariaDB InnoDB (Normalisasi 3NF, Skema Relasional Terintegrasi)
- **Antarmuka & Desain:** Tailwind CSS, Google Fonts _Plus Jakarta Sans_, FontAwesome 6, dengan pendekatan desain hibrida **Dicoding Dark Slate (`#2d3e50`)** dan struktur kartu berbingkai **GitHub Primer (`#d0d7de` / `#f6f8fa`)**
- **Pola & Keamanan Inti:**
  - _Front Controller_ (`index.php`) sebagai pintu rute terpusat
  - _Singleton PDO Wrapper_ (`core/Database.php`) dengan _Prepared Statements_ penuh
  - _Security Middleware_ (`core/Security.php`) untuk proteksi CSRF, sanitasi XSS, dan flash notification
  - _Authentication Guard_ (`core/Auth.php`) dengan enkripsi kata sandi BCRYPT dan proteksi sesi

---

## Struktur Modul Aplikasi

1. **Modul Autentikasi & Profil (`AuthController.php`, `views/auth/*`)**
   Beranda utama, Login, Registrasi, Lupa/Reset Kata Sandi, Verifikasi Email, Onboarding Minat, Profil, Sunting Profil, dan Pengaturan Akun.
2. **Modul Dashboard & Utilitas (`DashboardController.php`, `views/dashboard/*`)**
   Dashboard Mahasiswa, Pencarian Global & Hasil Pencarian, Pusat Notifikasi, Kalender Akademik, Daftar Simpanan (_Bookmarks_), Riwayat Aktivitas, dan Pusat Bantuan.
3. **Modul Event & Ticketing (`EventController.php`, `views/events/*`)**
   Katalog Event, Rincian Acara, Kategori, Pencarian & Filter Tanggal, Pendaftaran Tiket & HTM, Konfirmasi, E-Tiket & E-Sertifikat, Evaluasi Pasca Acara, serta Galeri Foto Kegiatan.
4. **Modul Pelatihan, Kompetisi & Prestasi (`TrainingController.php`, `views/training/*`)**
   Katalog Pelatihan, Silabus & Materi, Pendaftaran dengan Deteksi Bentrok Jadwal, Jadwal Pelatihan, Direktori Kompetisi & Tenggat Lomba, Favorit, serta Pengajuan Penghargaan Prodi.
5. **Modul Forum & Beasiswa (`ForumController.php`, `views/forum/*`)**
   Beranda Forum Diskusi, Detail Utas & Komentar, Buat/Sunting Diskusi, Daftar Diskusi Saya, Direktori Beasiswa, Panduan Berkas, Bookmark Beasiswa, dan Pelacak Status Seleksi Bertahap.
6. **Modul Panel Administrator (`AdminController.php`, `views/admin/*`)**
   Dashboard Eksekutif Admin, Manajemen Pengguna & Rincian Mahasiswa, Manajemen Event & Verifikasi Presensi QR, Manajemen Galeri, Validasi Penghargaan Prodi, Manajemen Pelatihan, Kompetisi & Beasiswa, Analitik Fakultas, dan Laporan Resmi.

---

## Akun Percobaan (Demo Credentials)

Berikut akun bawaan dari data _seeder_ untuk keperluan pengujian sistem:

### 1. Administrator & Pimpinan

| Peran              | Nama Pengguna                 | Email Login                       | Kata Sandi    | Lingkup Wewenang                          |
| :----------------- | :---------------------------- | :-------------------------------- | :------------ | :---------------------------------------- |
| **Super Admin**    | Administrator Kemahasiswaan   | `admin@kampus.ac.id`              | `admin123`    | Akses Penuh Universitas / Rektorat        |
| **Super Admin**    | Moh. Busiri                   | `busiri@student.trunojoyo.ac.id`  | `admin123`    | Akses Penuh Sistem & Panel Admin          |
| **Admin Fakultas** | Administrator Fakultas Teknik | `admin.ft@trunojoyo.ac.id`        | `password123` | Pengelolaan Lingkup Fakultas Teknik       |
| **Admin Prodi**    | Koordinator Prodi Informatika | `admin.tif@trunojoyo.ac.id`       | `password123` | Validasi Prestasi & Event Prodi TIF       |
| **Admin Prodi**    | Koordinator Prodi Manajemen   | `admin.manajemen@trunojoyo.ac.id` | `password123` | Validasi Prestasi & Event Prodi Manajemen |

### 2. Data Demo Mahasiswa Lintas Fakultas

| Nama Demo                        | NIM            | Email Login                | Kata Sandi    | Program Studi & Fakultas         |
| :------------------------------- | :------------- | :------------------------- | :------------ | :------------------------------- |
| **Mahasiswa Teknik Informatika** | `230411100002` | `candra@mhs.kampus.ac.id`  | `password123` | S1 Teknik Informatika (FT)       |
| **Mahasiswa Sistem Informasi**   | `230411100003` | `david@mhs.kampus.ac.id`   | `password123` | S1 Sistem Informasi (FT)         |
| **Mahasiswa Teknik Industri**    | `230411100004` | `danil@mhs.kampus.ac.id`   | `password123` | S1 Teknik Industri (FT)          |
| **Mahasiswa Teknik Mekatronika** | `230411100005` | `robi@mhs.kampus.ac.id`    | `password123` | S1 Teknik Mekatronika (FT)       |
| **Mahasiswa Manajemen**          | `230211100006` | `riadi@mhs.kampus.ac.id`   | `password123` | S1 Manajemen (FEB)               |
| **Siti Nurhaliza**               | `230111100007` | `siti@mhs.kampus.ac.id`    | `password123` | S1 Ilmu Hukum (FH)               |
| **Ahmad Baihaqi**                | `230311100008` | `baihaqi@mhs.kampus.ac.id` | `password123` | S1 Agroteknologi (Faperta)       |
| **Dewi Sartika**                 | `230511100009` | `dewi@mhs.kampus.ac.id`    | `password123` | S1 Ilmu Komunikasi (FISIB)       |
| **Fajar Pratama**                | `230611100010` | `fajar@mhs.kampus.ac.id`   | `password123` | S1 Pendidikan Informatika (FKIP) |
| **Nurul Aini**                   | `230711100011` | `nurul@mhs.kampus.ac.id`   | `password123` | S1 Ekonomi Syariah (FIK)         |

---

## Panduan Instalasi & Penggunaan (XAMPP)

1. **Salin Folder Projek**
   Letakkan folder `projek_campus_connect` ke dalam direktori `htdocs` XAMPP:
   `c:/xampp/htdocs/belajarphp/projek/projek_campus_connect/`

2. **Jalankan Layanan XAMPP**
   Buka XAMPP Control Panel dan jalankan modul **Apache** serta **MySQL**.

3. **Impor Basis Data**
   - Buka `http://localhost/phpmyadmin` melalui peramban.
   - Masuk ke tab **Import** lalu pilih berkas `database/campus_connect.sql` (atau `database/campus_connect_infinityfree.sql` untuk impor ke _shared hosting_).
   - Klik tombol **Import / Kirim** untuk membuat skema tabel dan mengisi data awal.

4. **Konfigurasi Koneksi (`config/database.php`)**
   Koneksi database sudah mendukung deteksi lingkungan otomatis antara server lokal (`localhost` / `127.0.0.1`) dan lingkungan _hosting_. Sesuaikan kredensial pada `config/database.php` apabila menggunakan konfigurasi database tersendiri.

5. **Akses Aplikasi**
   Buka peramban dan kunjungi:
   `http://localhost/belajarphp/projek/projek_campus_connect/index.php`
