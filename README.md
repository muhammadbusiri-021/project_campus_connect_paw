# Campus Connect

Platform terpadu aktivitas kemahasiswaan dan ekosistem akademik kampus untuk memenuhi tugas projek akhir semester (UAS) Pemrograman Web.

## Profil Kelompok 1

- **Ketua / Lead:** Moh. Busiri
  - **Modul 6:** Dashboard Admin & Kontrol Sistem (UI-51 s/d UI-60)
- **Anggota 1:** Candra Wijaya
  - **Modul 1:** Autentikasi & Profil Mahasiswa (UI-01 s/d UI-10)
- **Anggota 2:** David Pratama
  - **Modul 2:** Dashboard Mahasiswa & Sentralisasi Aktivitas (UI-11 s/d UI-20)
- **Anggota 3:** Danil Saputra
  - **Modul 3:** Manajemen Event & Tiket Digital (UI-21 s/d UI-30)
- **Anggota 4:** Robi Firmansyah
  - **Modul 4:** Pelatihan Bersertifikat & Kompetisi Prestasi (UI-31 s/d UI-40)
- **Anggota 5:** Riadi Santoso
  - **Modul 5:** Forum Komunitas & Direktori Beasiswa (UI-41 s/d UI-50)

---

## Arsitektur & Teknologi

- **Bahasa Pemrograman:** PHP 8.x (Native Custom Modular MVC)
- **Basis Data:** MySQL / MariaDB InnoDB (Normalisasi 3NF, 15 Tabel Terelasi)
- **Desain & Antarmuka:** Tailwind CSS, Tipografi Plus Jakarta Sans, FontAwesome 6 Free
- **Pola Desain:** Front Controller (`index.php`), Singleton Database Wrapper (`core/Database.php`), Session Security & CSRF Guard (`core/Security.php`), Authentication Guard (`core/Auth.php`)

---

## Pembagian 60 Antarmuka (10 UI per Anggota)

### Modul 1: Autentikasi & Profil (Candra Wijaya)
1. `UI-01` (Landing Page): Beranda publik terpadu dengan foto kampus dan agenda kurasi.
2. `UI-02` (Login): Masuk portal mahasiswa dan administrator.
3. `UI-03` (Register): Pendaftaran akun mahasiswa baru berbasis NIM.
4. `UI-04` (Forgot Password): Permintaan tautan pemulihan kata sandi.
5. `UI-05` (Reset Password): Penetapan kata sandi baru berbasis token aman.
6. `UI-06` (Verify Email): Verifikasi email kampus mahasiswa.
7. `UI-07` (Onboarding): Lengkapi minat bidang akademik dan keterampilan.
8. `UI-08` (Profile): Tinjauan biodata akademik mahasiswa.
9. `UI-09` (Edit Profile): Pembaruan nomor telepon, bio, dan prodi.
10. `UI-10` (Settings): Pengaturan privasi akun dan ganti kata sandi.

### Modul 2: Dashboard Mahasiswa & Aktivitas (David Pratama)
11. `UI-11` (Dashboard Index): Ringkasan tiket, agenda terdekat, dan rekomendasi kegiatan.
12. `UI-12` (Global Search): Pencarian terpadu lintas kegiatan dan pelatihan.
13. `UI-13` (Search Results): Hasil pencarian dengan filter terperinci.
14. `UI-14` (Notifications): Daftar notifikasi masuk seputar kegiatan.
15. `UI-15` (Notification Detail): Rincian pemberitahuan sistem.
16. `UI-16` (Calendar): Kalender interaktif jadwal kegiatan akademik.
17. `UI-17` (Bookmarks): Direktori kegiatan dan beasiswa yang disimpan.
18. `UI-18` (My Activities): Linimasa seluruh kegiatan yang pernah diikuti.
19. `UI-19` (Activity Detail): Rincian status keikutsertaan kegiatan.
20. `UI-20` (Help Center): Panduan operasional sistem dan FAQ resmi.

### Modul 3: Event & Ticketing (Danil Saputra)
21. `UI-21` (Event List): Direktori kegiatan seminar dan konferensi kampus.
22. `UI-22` (Event Detail): Rincian narasumber, lokasi, rundown, dan kuota kursi.
23. `UI-23` (Event Categories): Klasifikasi kategori kegiatan mahasiswa.
24. `UI-24` (Event Search): Pencarian spesifik agenda kampus.
25. `UI-25` (Event Filter): Filter kegiatan berdasarkan jadwal dan kategori.
26. `UI-26` (Event Register): Formulir pendaftaran tiket kegiatan.
27. `UI-27` (Event Confirmation): Konfirmasi pemesanan tiket berhasil.
28. `UI-28` (My Events): Sentral tiket aktif dan riwayat kehadiran.
29. `UI-29` (Event Ticket): Tiket digital resmi dengan kode unik untuk check-in.
30. `UI-30` (Event Review): Formulir penilaian ulasan dan rating kegiatan.

### Modul 4: Pelatihan & Kompetisi (Robi Firmansyah)
31. `UI-31` (Training List): Katalog bootcamp dan pelatihan bersertifikat.
32. `UI-32` (Training Detail): Rincian silabus kelas, instruktur, dan kuota.
33. `UI-33` (Training Register): Pendaftaran peserta kelas pelatihan.
34. `UI-34` (Training Schedule): Linimasa jadwal sesi perkuliahan praktikum.
35. `UI-35` (Training Material): Akses modul materi dan unduhan silabus.
36. `UI-36` (Competition List): Direktori kompetisi prestasi dan hackathon nasional.
37. `UI-37` (Competition Detail): Rincian persyaratan tim dan unduhan rulebook.
38. `UI-38` (Competition Categories): Klasifikasi bidang divisi lomba.
39. `UI-39` (Competition Deadlines): Pemantauan batas akhir pengumpulan proposal.
40. `UI-40` (Favorites): Arsip kompetisi dan pelatihan favorit mahasiswa.

### Modul 5: Forum Komunitas & Beasiswa (Riadi Santoso)
41. `UI-41` (Forum Home): Direktori topik diskusi mahasiswa dan filter kategori.
42. `UI-42` (Discussion Detail): Utas diskusi lengkap dan form balasan terlindungi CSRF.
43. `UI-43` (Create Discussion): Formulir pembuatan topik bahasan baru.
44. `UI-44` (Edit Discussion): Sunting isi diskusi dan status keterbukaan topik.
45. `UI-45` (My Discussions): Sentral topik yang dibuat oleh mahasiswa yang login.
46. `UI-46` (Scholarship List): Direktori program beasiswa aktif dan syarat IPK minimal.
47. `UI-47` (Scholarship Detail): Rincian beasiswa, persyaratan, dan link pendaftaran mitra.
48. `UI-48` (Scholarship Requirements): Checklist berkas administrasi dan format surat resmi.
49. `UI-49` (Scholarship Bookmarks): Program beasiswa yang disimpan oleh mahasiswa.
50. `UI-50` (Scholarship Status): Pelacak tahapan seleksi beasiswa dan kalender penutupan.

### Modul 6: Dashboard Admin & Kontrol Sistem (Moh. Busiri)
51. `UI-51` (Admin Dashboard): Ringkasan eksekutif 6 metrik portal dan agenda mendatang.
52. `UI-52` (Manage Users): Manajemen akun pengguna, pencarian NIM, dan toggle status akun.
53. `UI-53` (User Detail): Rincian biodata akademik mahasiswa dan riwayat kegiatan.
54. `UI-54` (Manage Events): Manajemen direktori kegiatan dan verifikasi status publikasi.
55. `UI-55` (Event Verification): Pintu gate check-in presensi tiket peserta di lokasi.
56. `UI-56` (Manage Training): Manajemen kelas pelatihan, kapasitas kuota, dan status.
57. `UI-57` (Manage Competition): Kurasi informasi kompetisi nasional dan tautan rulebook.
58. `UI-58` (Manage Scholarship): Pengaturan status pembukaan direktori beasiswa.
59. `UI-59` (Analytics): Statistik sebaran mahasiswa per fakultas dan rasio kehadiran.
60. `UI-60` (Reports): Rekapitulasi laporan berkala terpadu dan fitur ekspor file CSV resmi.

---

## Petunjuk Instalasi & Menjalankan di XAMPP

1. Pindahkan folder `projek_campus_connect` ke direktori `c:/xampp/htdocs/belajarphp/projek/`.
2. Aktifkan modul **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. Buka peramban (browser) dan akses:
   `http://localhost/belajarphp/projek/projek_campus_connect/index.php`

### Akun Percobaan (Demo Credentials)
- **Akun Administrator Kemahasiswaan:**
  - Email: `admin@kampus.ac.id`
  - Kata Sandi: `admin123`
- **Akun Mahasiswa:**
  - Email: `david@mhs.kampus.ac.id`
  - Kata Sandi: `password123`
