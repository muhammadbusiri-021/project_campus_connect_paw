# Campus Connect - Universitas Trunojoyo Madura

Portal terpadu aktivitas kemahasiswaan, ekosistem kegiatan, pelatihan bersertifikat, direktori beasiswa, dan prestasi akademik Universitas Trunojoyo Madura (UTM) untuk memenuhi tugas projek akhir semester (UAS) Pemrograman Web.

---

## Profil Kelompok 1

- **Ketua / Lead:** Moh. Busiri
  - **Modul 6:** Dashboard Admin & Kontrol Sistem (UI-51 s/d UI-60)
- **Anggota 1:** Muhammad Ariffian Candra Pramana
  - **Modul 1:** Autentikasi & Profil Mahasiswa (UI-01 s/d UI-10)
- **Anggota 2:** David Febrianto
  - **Modul 2:** Dashboard Mahasiswa & Sentralisasi Aktivitas (UI-11 s/d UI-20)
- **Anggota 3:** Muhammad Danial Ahza Latif
  - **Modul 3:** Manajemen Event & Tiket Digital (UI-21 s/d UI-30)
- **Anggota 4:** Robby Augusta Putra
  - **Modul 4:** Pelatihan Bersertifikat & Kompetisi Prestasi (UI-31 s/d UI-40)
- **Anggota 5:** Ahmad Riady
  - **Modul 5:** Forum Komunitas & Direktori Beasiswa (UI-41 s/d UI-50)

---

## Fitur Pembaruan Hasil Revisi Dosen & Asisten

1. **Struktur Peran Berjenjang & Master Jurusan UTM:**
   Sistem mendukung 4 tingkatan hak akses: `super_admin` (Rektorat/BKA), `admin_fakultas` (Dekanat Fakultas), `admin_prodi` (Koordinator Program Studi), dan `mahasiswa`. Seluruh data pengguna terhubung dengan tabel master program studi (`departments`) yang mencakup 19 Program Studi pada 7 Fakultas di Universitas Trunojoyo Madura.

2. **Formulir & Validasi Penghargaan Jurusan (Prodi):**
   Mahasiswa dapat mengajukan rekognisi prestasi juara perlombaan tingkat jurusan atau prodi (`index.php?page=department-awards`). Admin Prodi dan Koorprodi memiliki panel khusus (`index.php?page=admin-department-awards`) untuk memverifikasi berkas piagam penghargaan guna kebutuhan poin SKPI.

3. **Galeri Dokumentasi Kegiatan Kampus:**
   Katalog foto visual kegiatan kampus (`index.php?page=gallery`) yang menampilkan album dokumentasi seminar, workshop, dan kuliah umum. Admin prodi/fakultas/universitas dapat mengunggah dan mengelola galeri melalui panel (`index.php?page=admin-gallery`).

4. **Pendaftaran & Pelacak Status Beasiswa Bertahap (Stepper 4 Tahap):**
   Pelacakan status pendaftaran beasiswa mahasiswa (`index.php?page=scholarship-status`) dengan visualisasi stepper 4 tahap: Pemberkasan, Validasi Administrasi Graha Utama, Wawancara Asesmen Mitra, dan Penetapan SK Rektorat.

5. **Peringatan Deteksi Bentrok Jadwal Pelatihan:**
   Sistem secara otomatis mendeteksi tumpang tindih tanggal pelaksanaan antara kegiatan seminar yang telah terdaftar dengan pelatihan vokasional yang hendak diikuti, memunculkan banner peringatan langsung pada formulir pendaftaran.

6. **Notifikasi Real-time Balasan Diskusi & Web Notification API:**
   Pemberitahuan instan saat pertanyaan di forum diskusi dijawab oleh rekan mahasiswa, terintegrasi dengan Browser Web Notification API untuk notifikasi desktop peramban.

7. **Onboarding Personalisasi Sesuai Program Studi & Minat Umum:**
   Alur onboarding mahasiswa baru (`index.php?page=onboarding`) yang mengelompokkan topik seminar dan pelatihan sesuai rumpun ilmu program studi masing-masing serta peminatan umum lintas fakultas.

8. **Pusat Pengaturan Akun Terintegrasi:**
   Halaman pengaturan akun (`index.php?page=settings`) dengan 4 tab komprehensif: Keamanan & Kata Sandi, Preferensi Notifikasi Pintar, Minat Akademik & Karir, serta Privasi Data Profil.

9. **Syarat Evaluasi Pasca Acara Sebelum Klaim E-Sertifikat:**
   Ketentuan wajib mengisi kuesioner evaluasi kepuasan peserta pasca kegiatan (`index.php?page=event-review`) agar barcode e-sertifikat resmi kepesertaan dapat aktif dan diunduh.

10. **Filter Lanjutan Rentang Tanggal Kegiatan:**
    Pencarian kegiatan kampus (`index.php?page=event-filter`) dilengkapi input kalender tanggal mulai dan tanggal selesai untuk mempermudah pencarian agenda terjadwal.

11. **Pembayaran Tiket Event (HTM) & Pembatasan Hak Akses Khusus Mahasiswa:**
    Dukungan kegiatan berbayar (HTM) dengan nomor rekening BNI Virtual Account resmi UTM dan unggah bukti transfer. Kegiatan bertaraf internal kampus dibatasi pendaftarannya khusus bagi mahasiswa aktif.

12. **Template Cetak Dokumen Resmi Ber-Kop Surat UTM:**
    Format cetak laporan berkala dan tiket digital yang bersih dari navigasi web dengan menyertakan Kop Surat Resmi Universitas Trunojoyo Madura dan blok tanda tangan pengesahan pimpinan.

---

## Arsitektur & Teknologi

- **Bahasa Pemrograman:** PHP 8.x (Native Custom Modular MVC)
- **Basis Data:** MySQL / MariaDB InnoDB (Normalisasi 3NF, 18 Tabel Terelasi)
- **Desain & Antarmuka:** Tailwind CSS, Tipografi Plus Jakarta Sans, Sistem Desain Dicoding Indonesia (Palet Dark Slate `#2d3e50`)
- **Pola Desain:** Front Controller (`index.php`), Singleton Database Wrapper (`core/Database.php`), Session Security & CSRF Guard (`core/Security.php`), Authentication Guard (`core/Auth.php`)
- **Cakupan Kampus:** Lintas 7 Fakultas Universitas Trunojoyo Madura (FT, FEB, FH, Faperta, FISIB, FKIP, FIK)

---

## Akun Percobaan untuk Pengujian (Test Credentials)

Berikut daftar akun uji coba sistem berdasarkan hierarki peran pengguna:

### 1. Tingkat Administrator & Pimpinan

| Peran | Nama Pengguna | Email Login | Kata Sandi | Wewenang & Lingkup |
| :--- | :--- | :--- | :--- | :--- |
| **Super Admin** | Administrator Kemahasiswaan | `admin@kampus.ac.id` | `admin123` | Akses Penuh Universitas, Rektorat Graha Utama |
| **Super Admin** | Moh. Busiri (Lead Pengembang) | `busiri@student.trunojoyo.ac.id` | `admin123` | Kendali Penuh Modul 6 & Konfigurasi Core |
| **Admin Fakultas** | Administrator Fakultas Teknik | `admin.ft@trunojoyo.ac.id` | `password123` | Khusus Agenda & Mahasiswa Fakultas Teknik |
| **Admin Prodi** | Koordinator Prodi Informatika | `admin.tif@trunojoyo.ac.id` | `password123` | Validasi Penghargaan & Event Prodi TIF |
| **Admin Prodi** | Koordinator Prodi Manajemen | `admin.manajemen@trunojoyo.ac.id` | `password123` | Validasi Penghargaan & Event Prodi Manajemen |

### 2. Tingkat Mahasiswa Aktif

| Nama Mahasiswa | NIM | Email Login | Kata Sandi | Program Studi & Fakultas |
| :--- | :--- | :--- | :--- | :--- |
| **Muhammad Ariffian Candra Pramana** | `230411100002` | `candra@mhs.kampus.ac.id` | `password123` | S1 Teknik Informatika (Fakultas Teknik) |
| **David Febrianto** | `230411100003` | `david@mhs.kampus.ac.id` | `password123` | S1 Sistem Informasi (Fakultas Teknik) |
| **Muhammad Danial Ahza Latif** | `230411100004` | `danil@mhs.kampus.ac.id` | `password123` | S1 Teknik Industri (Fakultas Teknik) |
| **Robby Augusta Putra** | `230411100005` | `robi@mhs.kampus.ac.id` | `password123` | S1 Teknik Mekatronika (Fakultas Teknik) |
| **Ahmad Riady** | `230211100006` | `riadi@mhs.kampus.ac.id` | `password123` | S1 Manajemen (Fakultas Ekonomi dan Bisnis) |
| **Siti Nurhaliza** | `230111100007` | `siti@mhs.kampus.ac.id` | `password123` | S1 Ilmu Hukum (Fakultas Hukum) |
| **Ahmad Baihaqi** | `230311100008` | `baihaqi@mhs.kampus.ac.id` | `password123` | S1 Agroteknologi (Fakultas Pertanian) |
| **Dewi Sartika** | `230511100009` | `dewi@mhs.kampus.ac.id` | `password123` | S1 Ilmu Komunikasi (FISIB) |
| **Fajar Pratama** | `230611100010` | `fajar@mhs.kampus.ac.id` | `password123` | S1 Pendidikan Informatika (FKIP) |
| **Nurul Aini** | `230711100011` | `nurul@mhs.kampus.ac.id` | `password123` | S1 Ekonomi Syariah (Fakultas Keislaman) |

---

## Pembagian 60 Antarmuka Utama (10 UI per Anggota)

### Modul 1: Autentikasi & Profil (Muhammad Ariffian Candra Pramana)
1. `UI-01` (Landing Page): Beranda publik terpadu dengan foto landmark Graha Utama UTM dan agenda kurasi.
2. `UI-02` (Login): Masuk portal mahasiswa dan administrator tanpa tampilan kredensial terbuka.
3. `UI-03` (Register): Pendaftaran akun mahasiswa baru berbasis NIM dan pilihan 7 fakultas UTM.
4. `UI-04` (Forgot Password): Permintaan tautan pemulihan kata sandi.
5. `UI-05` (Reset Password): Penetapan kata sandi baru berbasis token aman.
6. `UI-06` (Verify Email): Verifikasi email kampus mahasiswa.
7. `UI-07` (Onboarding): Personalisasi minat bidang prodi dan peminatan umum.
8. `UI-08` (Profile): Tinjauan biodata akademik mahasiswa.
9. `UI-09` (Edit Profile): Pembaruan nomor telepon, bio, dan prodi.
10. `UI-10` (Settings): Pengaturan privasi akun, ganti kata sandi, dan notifikasi pintar.

### Modul 2: Dashboard Mahasiswa & Aktivitas (David Febrianto)
11. `UI-11` (Dashboard Index): Ringkasan tiket, agenda terdekat, dan rekomendasi kegiatan.
12. `UI-12` (Global Search): Pencarian terpadu lintas kegiatan dan pelatihan.
13. `UI-13` (Search Results): Hasil pencarian dengan filter terperinci.
14. `UI-14` (Notifications): Daftar notifikasi masuk seputar kegiatan dan interaksi forum.
15. `UI-15` (Notification Detail): Rincian pemberitahuan sistem.
16. `UI-16` (Calendar): Kalender interaktif jadwal kegiatan akademik.
17. `UI-17` (Bookmarks): Direktori kegiatan dan beasiswa yang disimpan.
18. `UI-18` (My Activities): Linimasa seluruh kegiatan yang pernah diikuti.
19. `UI-19` (Activity Detail): Rincian status keikutsertaan kegiatan.
20. `UI-20` (Help Center): Panduan operasional sistem dan FAQ resmi.

### Modul 3: Event & Ticketing (Muhammad Danial Ahza Latif)
21. `UI-21` (Event List): Direktori kegiatan seminar dan konferensi kampus.
22. `UI-22` (Event Detail): Rincian narasumber, lokasi Graha Utama / Cakra Hall, cakupan scope, dan kuota kursi.
23. `UI-23` (Event Categories): Klasifikasi kategori kegiatan mahasiswa.
24. `UI-24` (Event Search): Pencarian spesifik agenda kampus.
25. `UI-25` (Event Filter): Filter kegiatan berdasarkan jadwal, rentang tanggal, dan biaya.
26. `UI-26` (Event Register): Formulir pendaftaran tiket kegiatan dan pembayaran HTM.
27. `UI-27` (Event Confirmation): Konfirmasi pemesanan tiket berhasil.
28. `UI-28` (My Events): Sentral tiket aktif dan peringatan wajib evaluasi pasca acara.
29. `UI-29` (Event Ticket): Tiket digital resmi dengan kode unik dan lembar e-sertifikat resmi.
30. `UI-30` (Event Review): Formulir penilaian ulasan dan evaluasi kepuasan kegiatan.

### Modul 4: Pelatihan & Kompetisi (Robby Augusta Putra)
31. `UI-31` (Training List): Katalog bootcamp dan pelatihan bersertifikat.
32. `UI-32` (Training Detail): Rincian silabus kelas, instruktur, dan kuota.
33. `UI-33` (Training Register): Pendaftaran peserta kelas pelatihan dengan deteksi bentrok jadwal.
34. `UI-34` (Training Schedule): Linimasa jadwal sesi perkuliahan praktikum.
35. `UI-35` (Training Material): Akses modul materi dan unduhan silabus.
36. `UI-36` (Competition List): Direktori kompetisi prestasi dan hackathon nasional.
37. `UI-37` (Competition Detail): Rincian persyaratan tim dan unduhan rulebook.
38. `UI-38` (Competition Categories): Klasifikasi bidang divisi lomba.
39. `UI-39` (Competition Deadlines): Pemantauan batas akhir pengumpulan proposal.
40. `UI-40` (Favorites): Arsip kompetisi dan pelatihan favorit mahasiswa.

### Modul 5: Forum Komunitas & Beasiswa (Ahmad Riady)
41. `UI-41` (Forum Home): Direktori topik diskusi mahasiswa dan filter kategori.
42. `UI-42` (Discussion Detail): Utas diskusi lengkap dan form balasan ber-notifikasi real-time.
43. `UI-43` (Create Discussion): Formulir pembuatan topik bahasan baru.
44. `UI-44` (Edit Discussion): Sunting isi diskusi dan status keterbukaan topik.
45. `UI-45` (My Discussions): Sentral topik yang dibuat oleh mahasiswa yang login.
46. `UI-46` (Scholarship List): Direktori program beasiswa aktif dan syarat IPK minimal.
47. `UI-47` (Scholarship Detail): Rincian beasiswa, persyaratan, dan link pendaftaran seleksi bertahap.
48. `UI-48` (Scholarship Requirements): Checklist berkas administrasi dan format surat resmi.
49. `UI-49` (Scholarship Bookmarks): Program beasiswa yang disimpan oleh mahasiswa.
50. `UI-50` (Scholarship Status): Pelacak progres bertahap (Pemberkasan, Administrasi, Wawancara, Pengumuman).

### Modul 6: Dashboard Admin & Kontrol Sistem (Moh. Busiri)
51. `UI-51` (Admin Dashboard): Ringkasan eksekutif 6 metrik portal dan agenda mendatang.
52. `UI-52` (Manage Users): Manajemen akun pengguna, pencarian NIM, dan toggle status akun.
53. `UI-53` (User Detail): Rincian biodata akademik mahasiswa dan riwayat kegiatan.
54. `UI-54` (Manage Events): Manajemen direktori kegiatan, penerbitan agenda baru, dan penetapan HTM.
55. `UI-55` (Event Verification): Pintu gate check-in presensi tiket peserta di lokasi.
56. `UI-56` (Manage Training): Manajemen kelas pelatihan, kapasitas kuota, dan status.
57. `UI-57` (Manage Competition): Kurasi informasi kompetisi nasional dan tautan rulebook.
58. `UI-58` (Manage Scholarship): Pengaturan status pembukaan direktori beasiswa.
59. `UI-59` (Analytics): Statistik sebaran mahasiswa per 7 fakultas UTM dan rasio kehadiran.
60. `UI-60` (Reports): Rekapitulasi laporan berkala terpadu dan template cetak resmi Kop Surat UTM.

---

## Petunjuk Instalasi & Penggunaan di XAMPP

1. **Pindahkan Folder Projek:**
   Salin atau letakkan folder `projek_campus_connect` ke direktori htdocs XAMPP Anda:
   `c:/xampp/htdocs/belajarphp/projek/projek_campus_connect/`

2. **Aktifkan Modul XAMPP:**
   Buka XAMPP Control Panel, lalu klik **Start** pada modul **Apache** dan **MySQL**.

3. **Impor Basis Data:**
   - Buka peramban dan akses phpMyAdmin: `http://localhost/phpmyadmin`
   - Klik tab **Import**, pilih berkas:
     `database/campus_connect.sql`
   - Klik tombol **Import / Kirim**. Skema 18 tabel dan seluruh data seeder UTM akan terpasang secara otomatis.

4. **Akses Aplikasi:**
   Buka peramban dan akses alamat berikut:
   `http://localhost/belajarphp/projek/projek_campus_connect/index.php`

5. **Peta Seluruh Interface:**
   Untuk melihat ringkasan navigasi dan direct link ke seluruh 60 antarmuka tim:
   `http://localhost/belajarphp/projek/projek_campus_connect/index.php?page=showcase`
