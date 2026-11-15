# Campus Connect - Master Guidelines & SOP Kolaborasi Tim

Dokumen induk spesifikasi arsitektur, standar desain antarmuka (*Design System*), tata letak responsif, pembagian 60 antarmuka (*User Interface*), serta **Protokol Kerja Agen AI (*Agent Job Locking Protocol*)** untuk Projek Campus Connect (UAS Pemrograman Web - Kelompok 1).

---

## 1. Ikhtisar Projek & Arsitektur Teknologi

### 1.1 Visi Projek
Campus Connect adalah platform ekosistem terpadu civitas akademika kampus yang menyatukan publikasi kegiatan seminar, pendaftaran kelas pelatihan vokasional bersertifikat, direktori kompetisi prestasi nasional, forum komunitas terbuka, serta sentralisasi informasi beasiswa.

### 1.2 Tumpukan Teknologi (*Technology Stack*)
- **Bahasa & Runtime:** PHP 8.2+ Native berorientasi objek dengan pendekatan *Modular Custom MVC*.
- **Pola Arsitektur:** 
  - *Front Controller Pattern* (`index.php` sebagai *Single Entry Point*).
  - *Database Singleton Wrapper* (`core/Database.php` menggunakan PDO dengan *Prepared Statements* penuh).
  - *Security & CSRF Protection Middleware* (`core/Security.php` untuk sanitasi XSS dan verifikasi token pada metode POST).
  - *Authentication & Session Guard* (`core/Auth.php` mengelola enkripsi sandi via `password_hash()` BCRYPT dan kontrol peran *Admin/Mahasiswa*).
- **Basis Data:** MySQL / MariaDB (Skema relasional 3NF, 15 tabel terintegrasi dengan integritas *foreign key* `CASCADE/SET NULL`).
- **Styling & CSS Framework:** Tailwind CSS CDN (dipadukan dengan kustomisasi token warna pada `views/layouts/header.php`).
- **Ikonografi:** FontAwesome 6 Free CDN (ikon monokromatis semantik, dilarang menggunakan emoji visual).
- **Tipografi:** Google Font *Plus Jakarta Sans* (bobot 300, 400, 500, 600, 700, 800).

---

## 2. Sistem Desain Antarmuka (*Design System Standards*)

Seluruh antarmuka dari UI-01 hingga UI-60 wajib mematuhi standar desain seragam berikut:

### 2.1 Palet Warna & Token Visual
| Token | Nilai Hex / Tailwind | Penggunaan Utama |
| :--- | :--- | :--- |
| **Canvas Background** | `slate-50` (`#f8fafc`) | Latar belakang seluruh halaman aplikasi. |
| **Card & Container** | `white` (`#ffffff`) | Latar kartu modul, modal dialog, formulir input. |
| **Border Neutral** | `slate-200` (`#e2e8f0`) / `slate-100` | Garis pemisah, bingkai kartu, divider tabel. |
| **Heading Primary** | `slate-900` (`#0f172a`) / `slate-950` | Judul halaman (H1), tajuk kartu (H2/H3), teks tegas. |
| **Body Text** | `slate-600` (`#475569`) / `slate-700` | Paragraf deskripsi, isi tabel (kontras rasio > 7:1). |
| **Muted & Meta** | `slate-500` (`#64748b`) / `slate-400` | Subtitle kecil, label sekunder, timestamp, placeholder. |
| **Brand Primary** | `brand-600` (`#2563eb`) | Tombol aksi primer, seleksi teks, link navigasi aktif. |
| **Brand Hover** | `brand-700` (`#1d4ed8`) | Status hover tombol utama. |
| **Brand Light** | `brand-50` (`#eff6ff`) | Latar badge aktif dan status informasi. |
| **Success Status** | `emerald-600` (`#059669`) / `bg-emerald-50` | Badge terdaftar, tiket aktif, status terverifikasi. |
| **Warning Status** | `amber-600` (`#d97706`) / `bg-amber-50` | Badge menunggu verifikasi, batas waktu dekat. |
| **Danger Status** | `rose-600` (`#e11d48`) / `bg-rose-50` | Badge kuota habis, acara dibatalkan, pesan galat. |

### 2.2 Hierarki Tipografi (Plus Jakarta Sans)
- **Display / Hero Title:** `text-3xl` hingga `text-5xl` font-extrabold, `tracking-tight`, `leading-[1.15]`.
- **H1 (Page Title):** `text-2xl` sm:`text-3xl` font-extrabold `text-slate-900`, `tracking-tight`.
- **H2 (Section Title):** `text-xl` font-bold `text-slate-900`.
- **H3 (Card Title):** `text-base` font-bold `text-slate-900`.
- **Body Text:** `text-sm` font-normal `text-slate-600`, `leading-relaxed`.
- **Microcopy / Meta Badge:** `text-xs` atau `text-[11px]` font-bold uppercase `tracking-wider`.

### 2.3 Standar Navbar Simetris 3-Zona (`views/layouts/navbar.php`)
Navbar master dirancang dengan 3 zona simetris berbasis Flexbox untuk memastikan keteraturan visual:
1. **Zona Kiri (Lebar Tetap `w-48`):** Logo teks `CampusConnect` yang bersih berbobot font-bold ditambah badge peran pengguna (`Admin` atau `Mahasiswa`).
2. **Zona Tengah (`flex-1 flex justify-center`):** Navigasi kapsul (*Pill Navigation*) melayang di tengah dengan latar `bg-slate-100/80 p-1.5 rounded-full border border-slate-200/60`. Teks murni, tanpa penumpukan ikon berlebih.
3. **Zona Kanan (Lebar Tetap `w-48 flex justify-end`):** Aksi kontekstual pengguna (tombol profil, nama pengguna, notifikasi, atau tombol login/daftar untuk tamu).

### 2.4 Standar Formulir & Kartu Data
- **Input Text / Select / Textarea:**
  `w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition shadow-sm`.
- **Tombol Primer:**
  `px-4 py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center justify-center gap-2`.
- **Tombol Sekunder:**
  `px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition inline-flex items-center justify-center gap-2`.
- **Kartu Data (Card Container):**
  `bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 transition hover:border-slate-300 hover:shadow-md`.

### 2.5 Standar Estetika & Komponen Visual Dicoding (Dicoding Paradigm)
Seluruh pengembang antarmuka wajib menerapkan pola tata letak dan visual khas Dicoding Indonesia berikut:

1. **Aksen Warna Utama Dicoding:**
   - **Primary Action (Dark Slate Dicoding):** `#2d3e50` (`bg-[#2d3e50] hover:bg-[#1e2b37]`) digunakan pada tombol utama registrasi, tombol daftar kegiatan, dan elemen identitas penting.
   - **Neutral Canvas:** `#f8fafc` (`bg-slate-50`) dengan kontras kartu putih bersih (`bg-white`).
   - **Border & Pembagi:** `border-slate-200` tipis dan konsisten.

2. **Pola Kartu Katalog Acara & Pelatihan (Dicoding Course Card):**
   - Sudut kartu membulat halus (`rounded-xl` atau `rounded-2xl`).
   - Header kartu menampilkan label rumpun ilmu dan status moda (Daring / Luring) dengan badge minimalis.
   - Judul kegiatan tegas 2 baris (`font-bold text-slate-900 line-clamp-2 text-base sm:text-lg`).
   - Informasi penyelenggara dan narasumber lengkap dengan ikon semantik FontAwesome.
   - Indikator kapasitas dan sisa kuota dilengkapi bilah kemajuan (*progress bar*) visual tipis.
   - Tag biaya (Gratis / Berbayar) dan tombol aksi "Lihat Detail" di footer kartu.

3. **Pola Dashboard Mahasiswa (Dicoding Classroom Style):**
   - **Banner Sapaan Hero:** Spanduk sapaan personal "Semangat Belajar, [Nama Mahasiswa]!" dengan latar Dark Slate atau gradasi biru lembut, menampilkan progres aktivitas semester aktif.
   - **Seksi Lanjutkan Aktivitas:** Kartu horizontal berisi kegiatan yang sedang berjalan, progres kehadiran, serta tautan langsung ke modul materi atau tiket.
   - **Tab Navigasi Ringkas:** Pilihan tab "Aktivitas Terdaftar", "Selesai", dan "Tersimpan".

4. **Pola Halaman Detail Kegiatan (Dicoding 2-Column Sticky Layout):**
   - **Kolom Kiri (Konten Utama 65%):** Deskripsi komprehensif, silabus atau jadwal acara per sesi, profil narasumber, prasyarat pendaftaran, dan FAQ.
   - **Kolom Kanan (Sticky Summary Card 35%):** Kartu ringkasan melayang berisi status pendaftaran, batas waktu, sisa kuota, tombol utama "Daftar Kegiatan Sekarang", dan kontak narahubung.

5. **Pola Forum Komunitas (Dicoding Forum Style):**
   - Daftar thread interaktif dengan kolom voting di sisi kiri, judul diskusi dan tag kategori di tengah, serta avatar penanya dan jumlah jawaban di sisi kanan.
   - Penandaan status "Terpecahkan" (*Solved*) dengan badge warna hijau zamrud (`emerald`).

---

## 3. Standar Tata Letak Responsif (*Mobile Layout Standards*)

Mengacu pada prinsip arsitektur antarmuka modern:
1. **Aturan Reflow 3-Keadaan (*Three-State Layout*):**
   - **Layar Ponsel (< 640px):** Tata letak wajib melebur menjadi 1 kolom vertikal (`grid-cols-1`). Seluruh tabel dibungkus kontainer `overflow-x-auto`.
   - **Layar Tablet (640px - 1024px):** Tata letak bergeser menjadi 2 kolom (`sm:grid-cols-2` atau `md:grid-cols-2`).
   - **Layar Desktop (> 1024px):** Tata letak penuh 3 hingga 4 kolom (`lg:grid-cols-3` atau `lg:grid-cols-4`).
2. **Keterjangkauan Area Sentuh (*Tap Targets*):**
   - Seluruh elemen interaktif (tombol, tab, tautan, input) wajib memiliki tinggi dan lebar sentuh minimal **44px x 44px**.
3. **Bebas *Horizontal Scroll*:**
   - Tidak boleh ada elemen teks atau kontainer yang menyebabkan *horizontal scrollbar* pada layar selebar 360px ke atas.

---

## 4. Gerbang Kualitas Anti-Slop (*Anti-Slop Hard Gates*)

Setiap kode antarmuka yang ditulis oleh developer maupun agen AI wajib lolos 3 gerbang mutlak:
1. **Dilarang Menggunakan Tanda Em Dash:**
   - Karakter em dash (tanda pisah panjang atau kode UTF-8 `\xE2\x80\x94`) **dilarang keras** di seluruh teks bahasa Indonesia maupun kode. Gunakan tanda koma, titik dua, tanda kurung, atau tanda hubung biasa (`-`).
2. **Dilarang Menggunakan Emoji Visual:**
   - Karakter emoji Unicode (misal: topi toga, piala, roket, kalender grafis) **dilarang keras** disematkan dalam antarmuka. Seluruh representasi grafis wajib menggunakan ikon FontAwesome 6 semantik monokrom (contoh: `<i class="fa-solid fa-graduation-cap"></i>`).
3. **Bebas Dari Kosakata Klise AI (*No AI Buzzwords*):**
   - Dilarang menggunakan frasa klise seperti *delve, elevate, robust, game-changer, seamless, revolutionize, empower*. Gunakan kosakata bahasa Indonesia akademis yang lugas, resmi, dan mudah dipahami.

---

## 5. Distribusi 60 Antarmuka Tim Kelompok 1 (10 UI per Anggota)

Total 60 antarmuka terbagi secara berimbang ke 6 anggota kelompok. Masing-masing anggota bertanggung jawab penuh atas kontroler, logika bisnis, serta berkas antarmuka (*view template*) miliknya:

### Modul 1: Autentikasi, Profil & Pengaturan Akun
- **Penanggung Jawab:** Muhammad Ariffian Candra Pramana
- **Berkas Kontroler:** `controllers/AuthController.php`
- **Direktori Tampilan:** `views/auth/`
- **Daftar Antarmuka:**
  1. `UI-01` (Landing Page): Beranda publik terintegrasi kampus dan kurasi agenda (`index.php?page=landing`).
  2. `UI-02` (Login Page): Autentikasi masuk mahasiswa dan admin (`views/auth/login.php`).
  3. `UI-03` (Register Page): Registrasi akun mahasiswa baru tervalidasi NIM (`views/auth/register.php`).
  4. `UI-04` (Forgot Password): Formulir permohonan tautan pemulihan kata sandi (`views/auth/forgot_password.php`).
  5. `UI-05` (Reset Password): Penetapan kata sandi baru dengan verifikasi token (`views/auth/reset_password.php`).
  6. `UI-06` (Verify Email): Konfirmasi kepemilikan email institusi kampus (`views/auth/verify_email.php`).
  7. `UI-07` (Onboarding): Pemilihan minat bidang studi dan keahlian bakat (`views/auth/onboarding.php`).
  8. `UI-08` (Profile): Tinjauan biodata akademik mahasiswa lengkap (`views/auth/profile.php`).
  9. `UI-09` (Edit Profile): Pembaruan kontak, program studi, dan bio pribadi (`views/auth/profile_edit.php`).
  10. `UI-10` (Account Settings): Pengaturan privasi profil dan pembaruan keamanan sandi (`views/auth/settings.php`).

---

### Modul 2: Dashboard Mahasiswa & Sentralisasi Aktivitas
- **Penanggung Jawab:** David Febrianto
- **Berkas Kontroler:** `controllers/DashboardController.php`
- **Direktori Tampilan:** `views/dashboard/`
- **Daftar Antarmuka:**
  11. `UI-11` (Dashboard Home): Ringkasan tiket, agenda terdekat, dan statistik keaktifan (`views/dashboard/index.php`).
  12. `UI-12` (Global Search): Pencarian terpadu lintas modul kegiatan dan pelatihan (`views/dashboard/search.php`).
  13. `UI-13` (Search Results): Hasil filter penelusuran dengan kategori dinamis (`views/dashboard/search_results.php`).
  14. `UI-14` (Notification Center): Pusat pemberitahuan dan pengumuman akademik (`views/dashboard/notifications.php`).
  15. `UI-15` (Notification Detail): Lembar rincian pesan pemberitahuan sistem (`views/dashboard/notification_detail.php`).
  16. `UI-16` (Academic Calendar): Kalender interaktif jadwal kegiatan terintegrasi (`views/dashboard/calendar.php`).
  17. `UI-17` (Bookmarks): Direktori agenda dan peluang beasiswa yang disimpan (`views/dashboard/bookmarks.php`).
  18. `UI-18` (My Activities): Linimasa histori seluruh kegiatan yang pernah diikuti (`views/dashboard/my_activities.php`).
  19. `UI-19` (Activity Detail): Lembar portofolio keikutsertaan kegiatan (`views/dashboard/activity_detail.php`).
  20. `UI-20` (Help Center & FAQ): Panduan penggunaan portal dan kontak pusat bantuan (`views/dashboard/help_center.php`).

---

### Modul 3: Manajemen Event, Ticketing & Presensi
- **Penanggung Jawab:** Muhammad Danial Ahza Latif
- **Berkas Kontroler:** `controllers/EventController.php`
- **Direktori Tampilan:** `views/events/`
- **Daftar Antarmuka:**
  21. `UI-21` (Event Catalog): Direktori seminar, webinar, dan konferensi kampus (`views/events/index.php`).
  22. `UI-22` (Event Detail): Rincian narasumber, lokasi, susunan acara, dan kuota (`views/events/detail.php`).
  23. `UI-23` (Event Categories): Pengelompokan kegiatan berdasarkan divisi keilmuan (`views/events/categories.php`).
  24. `UI-24` (Event Search): Penelusuran spesifik agenda kemahasiswaan (`views/events/search.php`).
  25. `UI-25` (Event Filter): Penapisan acara berdasar tanggal, status, dan harga (`views/events/filter.php`).
  26. `UI-26` (Event Register): Formulir pendaftaran dan klaim kuota seminar (`views/events/register.php`).
  27. `UI-27` (Event Confirmation): Konfirmasi status pemesanan tiket berhasil (`views/events/confirmation.php`).
  28. `UI-28` (My Events): Sentralisasi tiket aktif dan arsip tiket lampau (`views/events/my_events.php`).
  29. `UI-29` (Digital Ticket): Tiket elektronik resmi berpelengkap kode unik QR check-in (`views/events/ticket.php`).
  30. `UI-30` (Event Review): Formulir evaluasi feedback dan ulasan peserta (`views/events/review.php`).

---

### Modul 4: Pelatihan Bersertifikat & Kompetisi Prestasi
- **Penanggung Jawab:** Robby Augusta Putra
- **Berkas Kontroler:** `controllers/TrainingController.php`
- **Direktori Tampilan:** `views/training/`
- **Daftar Antarmuka:**
  31. `UI-31` (Training Catalog): Katalog kelas pelatihan dan lokakarya bersertifikat (`views/training/index.php`).
  32. `UI-32` (Training Detail): Rincian silabus materi, profil mentor, dan kapasitas (`views/training/detail.php`).
  33. `UI-33` (Training Register): Registrasi pendaftaran kelas pelatihan praktis (`views/training/register.php`).
  34. `UI-34` (Training Schedule): Linimasa jadwal pertemuan kelas dan praktikum (`views/training/schedule.php`).
  35. `UI-35` (Training Materials): Portal unduh materi pelatihan dan berkas silabus (`views/training/materials.php`).
  36. `UI-36` (Competition Directory): Pusat informasi lomba karya tulis, debat, dan hackathon (`views/training/competitions.php`).
  37. `UI-37` (Competition Detail): Rincian ketentuan tim, tahapan seleksi, dan tautan panduan (`views/training/competition_detail.php`).
  38. `UI-38` (Competition Categories): Klasifikasi divisi cabang lomba inovasi (`views/training/competition_categories.php`).
  39. `UI-39` (Competition Deadlines): Pemantau hitung mundur batas submisi proposal lomba (`views/training/competition_deadlines.php`).
  40. `UI-40` (Favorites): Arsip kelas pelatihan dan kompetisi favorit mahasiswa (`views/training/favorites.php`).

---

### Modul 5: Forum Komunitas & Direktori Beasiswa
- **Penanggung Jawab:** Ahmad Riady
- **Berkas Kontroler:** `controllers/ForumController.php`
- **Direktori Tampilan:** `views/forum/`
- **Daftar Antarmuka:**
  41. `UI-41` (Forum Home): Lini masa topik diskusi mahasiswa dan filter kategori (`views/forum/index.php`).
  42. `UI-42` (Discussion Detail): Rantai utas diskusi dan formulir tanggapan komentar (`views/forum/detail.php`).
  43. `UI-43` (Create Discussion): Formulir inisiasi topik bahasan baru (`views/forum/create.php`).
  44. `UI-44` (Edit Discussion): Sunting isi diskusi dan status keterbukaan topik (`views/forum/edit.php`).
  45. `UI-45` (My Discussions): Sentral topik diskusi yang dipublikasikan akun login (`views/forum/my_discussions.php`).
  46. `UI-46` (Scholarship Directory): Katalog peluang beasiswa aktif dan syarat IPK (`views/forum/scholarships.php`).
  47. `UI-47` (Scholarship Detail): Rincian tunjangan beasiswa dan link pendaftaran mitra (`views/forum/scholarship_detail.php`).
  48. `UI-48` (Scholarship Requirements): Daftar periksa kelengkapan dokumen beasiswa (`views/forum/scholarship_requirements.php`).
  49. `UI-49` (Scholarship Bookmarks): Program beasiswa yang disimpan oleh mahasiswa (`views/forum/scholarship_bookmarks.php`).
  50. `UI-50` (Scholarship Status Tracker): Pelacak tahapan seleksi administrasi dan wawancara (`views/forum/scholarship_status.php`).

---

### Modul 6: Dashboard Admin & Kontrol Sistem
- **Penanggung Jawab:** Moh. Busiri (Ketua Kelompok / Lead Developer)
- **Berkas Kontroler:** `controllers/AdminController.php`
- **Direktori Tampilan:** `views/admin/`
- **Daftar Antarmuka:**
  51. `UI-51` (Admin Dashboard): Ringkasan eksekutif 6 indikator operasional portal (`views/admin/dashboard.php`).
  52. `UI-52` (Manage Users): Manajemen akun pengguna, pencarian NIM, dan toggle status akun (`views/admin/users.php`).
  53. `UI-53` (User Detail): Rincian profil akademik mahasiswa dan rekam aktivitas (`views/admin/user_detail.php`).
  54. `UI-54` (Manage Events): Pengelolaan kurasi kegiatan dan persetujuan publikasi (`views/admin/events.php`).
  55. `UI-55` (Event Verification Gate): Pintu check-in presensi tiket peserta di lapangan (`views/admin/event_verification.php`).
  56. `UI-56` (Manage Training): Manajemen kelas pelatihan, kuota, dan status pelaksanaan (`views/admin/training.php`).
  57. `UI-57` (Manage Competitions): Kurasi kompetisi nasional dan distribusi rulebook lomba (`views/admin/competitions.php`).
  58. `UI-58` (Manage Scholarships): Kelola direktori pendanaan dan tenggat beasiswa (`views/admin/scholarships.php`).
  59. `UI-59` (Analytics & KPI): Visualisasi performa data kegiatan dan keaktifan mahasiswa (`views/admin/analytics.php`).
  60. `UI-60` (System Logs & Reports): Rekam jejak audit keamanan dan ekspor laporan berkas (`views/admin/reports.php`).

---

## 6. Protokol Kerja Agen AI (*Agent Job Locking Protocol*)

Untuk memastikan tidak terjadi tabrakan kode (*code conflict* / *race condition*) saat berbagai anggota tim meminta bantuan Agen AI (Antigravity, Claude Code, Gemini CLI, Cursor, dsb.), seluruh agen **WAJIB MEMATUHI 4 ATURAN UTAMA** berikut:

```
+--------------------------------------------------------------------------+
|                  SOP PROTOKOL WAJIB AGEN AI (AGENT JOB LOCK)             |
+--------------------------------------------------------------------------+
| 1. WAJIB BERTANYA: "Nama kamu siapa?" pada giliran pertama sebelum aksi.  |
| 2. PENGUNCIAN JOB DESK: Cocokkan nama dengan daftar 6 anggota di atas.   |
| 3. HANYA SENTUH MODUL SENDIRI: Agen dilarang keras mengubah modul orang  |
|    lain tanpa izin tertulis dari Ketua Kelompok (Moh. Busiri).           |
| 4. GERBANG KUALITAS: Jalankan verifikasi php -l, 0 em dash, dan 0 emoji  |
|    sebelum menyerahkan hasil pekerjaan.                                  |
+--------------------------------------------------------------------------+
```

### Langkah demi Langkah bagi Agen AI:

1. **Langkah 1 (Identifikasi Anggota):**
   Setiap kali sesi kerja baru dimulai atau instruksi baru masuk tanpa identitas anggota, agen **WAJIB** menyapa dan menanyakan identitas terlebih dahulu:
   > *"Halo! Sebelum kita mulai mengedit kode atau menambahkan fitur, nama kamu siapa ya? (Pilih: Ariffian Candra, David Febrianto, Danial, Robby, Ahmad Riady, atau Moh. Busiri)"*

2. **Langkah 2 (Penguncian Ruang Lingkup / *Scope Locking*):**
   Setelah pengguna menyebutkan namanya, agen secara otomatis mengunci ruang lingkup pekerjaan pada modul yang bersangkutan:
   - Jika pengguna adalah **Muhammad Ariffian Candra Pramana (Candra)**: Agen **HANYA** boleh memodifikasi `controllers/AuthController.php` dan `views/auth/` (UI-01 s/d UI-10).
   - Jika pengguna adalah **David Febrianto**: Agen **HANYA** boleh memodifikasi `controllers/DashboardController.php` dan `views/dashboard/` (UI-11 s/d UI-20).
   - Jika pengguna adalah **Muhammad Danial Ahza Latif (Danial)**: Agen **HANYA** boleh memodifikasi `controllers/EventController.php` dan `views/events/` (UI-21 s/d UI-30).
   - Jika pengguna adalah **Robby Augusta Putra**: Agen **HANYA** boleh memodifikasi `controllers/TrainingController.php` dan `views/training/` (UI-31 s/d UI-40).
   - Jika pengguna adalah **Ahmad Riady**: Agen **HANYA** boleh memodifikasi `controllers/ForumController.php` dan `views/forum/` (UI-41 s/d UI-50).
   - Jika pengguna adalah **Moh. Busiri (Lead)**: Moh. Busiri memiliki hak akses penuh ke `controllers/AdminController.php` dan `views/admin/` (UI-51 s/d UI-60), serta berkas master arsitektur (`index.php`, `core/`, `config/`).

3. **Langkah 3 (Pencegahan Tabrakan Kode / *Anti-Collision Guard*):**
   - Apabila seorang anggota meminta agen mengedit berkas modul milik anggota lain (misal: Robby meminta agen mengubah `views/forum/detail.php`), agen **WAJIB MENOLAK SECARA SOPAN**:
     > *"Mohon maaf Robby, berkas views/forum/detail.php adalah bagian dari Modul 5 yang merupakan tanggung jawab Ahmad Riady. Agar pekerjaan tidak saling bertabrakan, mari kita fokus pada modul kamu (Modul 4: Pelatihan & Kompetisi, UI-31 s/d UI-40)."*

4. **Langkah 4 (Verifikasi Sebelum Penyelesaian / *Delivery Gate*):**
   Sebelum menyatakan tugas selesai, agen wajib memvalidasi:
   - Perintah sintaks PHP: `php -l <berkas_yang_diubah>` (wajib menghasilkan `No syntax errors detected`).
   - Pemindaian Antislop: Bebas dari karakter em dash (tanda pisah panjang) dan bebas dari emoji visual grafis.
   - Responsivitas: Tampilan tidak merusak tata letak ponsel (kontainer tabel memiliki `overflow-x-auto`, tombol minimal 44px).
