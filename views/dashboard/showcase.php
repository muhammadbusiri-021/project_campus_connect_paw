<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI SHOWCASE HUB & PRESENTATION DIRECTORY
 * ============================================================================
 * Peta navigasi visual untuk mempermudah evaluasi dosen dan presentasi tim:
 * Menampilkan 60 antarmuka lengkap (UI-01 s/d UI-60) terklaster per anggota,
 * ditambah antarmuka baru hasil revisi dosen.
 */

$pageTitle = 'Direktori & Peta 60 Antarmuka Presentasi';
require_once ROOT_PATH . '/views/layouts/header.php';
require_once ROOT_PATH . '/views/layouts/navbar.php';

$filter = trim($_GET['member'] ?? 'all');

// Daftar Lengkap 60 Interface + Revisi Dosen
$interfaces = [
    // MODUL 1: CANDRA (UI-01 s/d UI-10)
    ['id' => 'UI-01', 'member' => 'candra', 'memberName' => 'Muhammad Ariffian Candra Pramana', 'modul' => 'Modul 1: Autentikasi & Profil', 'title' => 'Landing Page Beranda Publik UTM', 'route' => 'landing', 'actor' => 'Tamu / Mahasiswa', 'desc' => 'Beranda utama ekosistem kampus terintegrasi 7 fakultas dengan hero gedung Graha Utama UTM.'],
    ['id' => 'UI-02', 'member' => 'candra', 'memberName' => 'Muhammad Ariffian Candra Pramana', 'modul' => 'Modul 1: Autentikasi & Profil', 'title' => 'Formulir Masuk / Login Portal', 'route' => 'login', 'actor' => 'Tamu / Publik', 'desc' => 'Autentikasi kredensial NIM/Email dengan proteksi token CSRF dan hash password BCRYPT.'],
    ['id' => 'UI-03', 'member' => 'candra', 'memberName' => 'Muhammad Ariffian Candra Pramana', 'modul' => 'Modul 1: Autentikasi & Profil', 'title' => 'Pendaftaran Akun Mahasiswa Baru', 'route' => 'register', 'actor' => 'Tamu / Mahasiswa', 'desc' => 'Formulir registrasi akun mahasiswa baru tervalidasi format NIM resmi dan email kampus.'],
    ['id' => 'UI-04', 'member' => 'candra', 'memberName' => 'Muhammad Ariffian Candra Pramana', 'modul' => 'Modul 1: Autentikasi & Profil', 'title' => 'Permohonan Lupa Kata Sandi', 'route' => 'forgot_password', 'actor' => 'Tamu / Mahasiswa', 'desc' => 'Pengajuan token pemulihan kata sandi yang dikirimkan ke alamat email terdaftar.'],
    ['id' => 'UI-05', 'member' => 'candra', 'memberName' => 'Muhammad Ariffian Candra Pramana', 'modul' => 'Modul 1: Autentikasi & Profil', 'title' => 'Penetapan Kata Sandi Baru', 'route' => 'reset_password&token=demo', 'actor' => 'Tamu / Mahasiswa', 'desc' => 'Formulir penetapan kata sandi baru dengan verifikasi kecocokan dan enkripsi ulang.'],
    ['id' => 'UI-06', 'member' => 'candra', 'memberName' => 'Muhammad Ariffian Candra Pramana', 'modul' => 'Modul 1: Autentikasi & Profil', 'title' => 'Verifikasi & Aktivasi Email', 'route' => 'verify_email', 'actor' => 'Mahasiswa Baru', 'desc' => 'Halaman konfirmasi kepemilikan email mahasiswa untuk pengaktifan akun portal.'],
    ['id' => 'UI-07', 'member' => 'candra', 'memberName' => 'Muhammad Ariffian Candra Pramana', 'modul' => 'Modul 1: Autentikasi & Profil', 'title' => 'Onboarding Pemilihan Minat Mahasiswa', 'route' => 'onboarding', 'actor' => 'Mahasiswa Baru', 'desc' => 'Panduan awal personalisasi minat bidang studi, topik seminar, dan bakat kejuaraan.'],
    ['id' => 'UI-08', 'member' => 'candra', 'memberName' => 'Muhammad Ariffian Candra Pramana', 'modul' => 'Modul 1: Autentikasi & Profil', 'title' => 'Profil Akademik Mahasiswa', 'route' => 'profile', 'actor' => 'Mahasiswa', 'desc' => 'Tinjauan biodata lengkap, fakultas, program studi UTM, dan riwayat partisipasi.'],
    ['id' => 'UI-09', 'member' => 'candra', 'memberName' => 'Muhammad Ariffian Candra Pramana', 'modul' => 'Modul 1: Autentikasi & Profil', 'title' => 'Pembaruan Data Diri & Profil', 'route' => 'edit_profile', 'actor' => 'Mahasiswa', 'desc' => 'Form penyuntingan bio, kontak WhatsApp, nomor handphone, dan unggah foto profil.'],
    ['id' => 'UI-10', 'member' => 'candra', 'memberName' => 'Muhammad Ariffian Candra Pramana', 'modul' => 'Modul 1: Autentikasi & Profil', 'title' => 'Pengaturan Privasi & Keamanan Akun', 'route' => 'settings', 'actor' => 'Mahasiswa', 'desc' => 'Ganti kata sandi lama, pengaturan notifikasi sistem, dan privasi visibilitas profil.'],

    // MODUL 2: DAVID (UI-11 s/d UI-20)
    ['id' => 'UI-11', 'member' => 'david', 'memberName' => 'David Febrianto', 'modul' => 'Modul 2: Dashboard & Aktivitas', 'title' => 'Dashboard Utama Mahasiswa', 'route' => 'dashboard', 'actor' => 'Mahasiswa', 'desc' => 'Beranda personal mahasiswa memuat ringkasan tiket aktif, agenda terdekat, dan statistik SKPI.'],
    ['id' => 'UI-12', 'member' => 'david', 'memberName' => 'David Febrianto', 'modul' => 'Modul 2: Dashboard & Aktivitas', 'title' => 'Pencarian Global Terpadu', 'route' => 'search', 'actor' => 'Mahasiswa', 'desc' => 'Antarmuka penelusuran cepat lintas kategori seminar, pelatihan, beasiswa, dan artikel.'],
    ['id' => 'UI-13', 'member' => 'david', 'memberName' => 'David Febrianto', 'modul' => 'Modul 2: Dashboard & Aktivitas', 'title' => 'Halaman Hasil Pencarian Cerdas', 'route' => 'search_results&q=seminar', 'actor' => 'Mahasiswa', 'desc' => 'Daftar penelusuran terfilter dengan tabulasi dinamis berdasar modul kegiatan.'],
    ['id' => 'UI-14', 'member' => 'david', 'memberName' => 'David Febrianto', 'modul' => 'Modul 2: Dashboard & Aktivitas', 'title' => 'Pusat Pemberitahuan & Notifikasi', 'route' => 'notifications', 'actor' => 'Mahasiswa', 'desc' => 'Sentral pesan notifikasi penerbitan tiket QR, perubahan jadwal kelas, dan pengumuman biro.'],
    ['id' => 'UI-15', 'member' => 'david', 'memberName' => 'David Febrianto', 'modul' => 'Modul 2: Dashboard & Aktivitas', 'title' => 'Rincian Pesan Notifikasi Sistem', 'route' => 'notification_detail&id=1', 'actor' => 'Mahasiswa', 'desc' => 'Lembar detail isi pemberitahuan resmi dari pengelola ormawa atau birokrasi kampus.'],
    ['id' => 'UI-16', 'member' => 'david', 'memberName' => 'David Febrianto', 'modul' => 'Modul 2: Dashboard & Aktivitas', 'title' => 'Kalender Terpadu Jadwal Kegiatan', 'route' => 'calendar', 'actor' => 'Mahasiswa', 'desc' => 'Visualisasi kalender interaktif pemetaan tanggal seminar, bootcamp, dan deadline lomba.'],
    ['id' => 'UI-17', 'member' => 'david', 'memberName' => 'David Febrianto', 'modul' => 'Modul 2: Dashboard & Aktivitas', 'title' => 'Arsip Kegiatan & Beasiswa Disimpan', 'route' => 'bookmarks', 'actor' => 'Mahasiswa', 'desc' => 'Daftar item favorit yang ditandai untuk dipantau secara berkala oleh mahasiswa.'],
    ['id' => 'UI-18', 'member' => 'david', 'memberName' => 'David Febrianto', 'modul' => 'Modul 2: Dashboard & Aktivitas', 'title' => 'Sentralisasi Riwayat Aktivitas Saya', 'route' => 'my_activities', 'actor' => 'Mahasiswa', 'desc' => 'Linimasa portofolio seluruh keikutsertaan event, pelatihan, dan pencatatan poin SKPI.'],
    ['id' => 'UI-19', 'member' => 'david', 'memberName' => 'David Febrianto', 'modul' => 'Modul 2: Dashboard & Aktivitas', 'title' => 'Rincian Portofolio Aktivitas & Presensi', 'route' => 'activity_detail&id=1', 'actor' => 'Mahasiswa', 'desc' => 'Lembar verifikasi presensi kehadiran dan unduhan sertifikat resmi satu kegiatan.'],
    ['id' => 'UI-20', 'member' => 'david', 'memberName' => 'David Febrianto', 'modul' => 'Modul 2: Dashboard & Aktivitas', 'title' => 'Pusat Bantuan & Panduan FAQ', 'route' => 'help_center', 'actor' => 'Mahasiswa / Tamu', 'desc' => 'Panduan alur penggunaan sistem, kontak layanan kemahasiswaan, dan FAQ terstruktur.'],

    // MODUL 3: DANIL (UI-21 s/d UI-30)
    ['id' => 'UI-21', 'member' => 'danil', 'memberName' => 'Muhammad Danial Ahza Latif', 'modul' => 'Modul 3: Event & Ticketing', 'title' => 'Katalog Utama Kegiatan & Seminar Kampus', 'route' => 'events', 'actor' => 'Mahasiswa / Tamu', 'desc' => 'Direktori agenda seminar, kuliah tamu, dan workshop dilengkapi sisa kuota dan pemateri.'],
    ['id' => 'UI-22', 'member' => 'danil', 'memberName' => 'Muhammad Danial Ahza Latif', 'modul' => 'Modul 3: Event & Ticketing', 'title' => 'Rincian Acara & Profil Narasumber', 'route' => 'event-detail&id=1', 'actor' => 'Mahasiswa / Tamu', 'desc' => 'Informasi lengkap rundown kegiatan, lokasi aula, denah Graha Utama, dan profil pemateri.'],
    ['id' => 'UI-23', 'member' => 'danil', 'memberName' => 'Muhammad Danial Ahza Latif', 'modul' => 'Modul 3: Event & Ticketing', 'title' => 'Kategori Kegiatan Berbasis Rumpun Ilmu', 'route' => 'event-categories', 'actor' => 'Mahasiswa / Tamu', 'desc' => 'Eksplorasi acara kampus terkelompok berdasar bidang sains, ekonomi, hukum, dan kelautan.'],
    ['id' => 'UI-24', 'member' => 'danil', 'memberName' => 'Muhammad Danial Ahza Latif', 'modul' => 'Modul 3: Event & Ticketing', 'title' => 'Pencarian Khusus Agenda Event', 'route' => 'event-search', 'actor' => 'Mahasiswa / Tamu', 'desc' => 'Antarmuka filter penelusuran spesifik nama pembicara, judul seminar, dan fakultas penyelenggara.'],
    ['id' => 'UI-25', 'member' => 'danil', 'memberName' => 'Muhammad Danial Ahza Latif', 'modul' => 'Modul 3: Event & Ticketing', 'title' => 'Filter Lanjutan Format & Biaya Event', 'route' => 'event-filter', 'actor' => 'Mahasiswa / Tamu', 'desc' => 'Penapisan kegiatan berdasar format luring/daring, status sertifikat, dan rentang tanggal.'],
    ['id' => 'UI-26', 'member' => 'danil', 'memberName' => 'Muhammad Danial Ahza Latif', 'modul' => 'Modul 3: Event & Ticketing', 'title' => 'Formulir Pendaftaran Peserta Acara', 'route' => 'event-register&id=1', 'actor' => 'Mahasiswa', 'desc' => 'Form klaim kuota seminar dengan konfirmasi biodata mahasiswa dan instansi prodi.'],
    ['id' => 'UI-27', 'member' => 'danil', 'memberName' => 'Muhammad Danial Ahza Latif', 'modul' => 'Modul 3: Event & Ticketing', 'title' => 'Konfirmasi Pemesanan Tiket Berhasil', 'route' => 'event-confirmation&id=1', 'actor' => 'Mahasiswa', 'desc' => 'Rangkuman pemesanan tiket sebelum e-ticket resmi diterbitkan ke dasbor peserta.'],
    ['id' => 'UI-28', 'member' => 'danil', 'memberName' => 'Muhammad Danial Ahza Latif', 'modul' => 'Modul 3: Event & Ticketing', 'title' => 'Sentral Tiket & Kegiatan Saya', 'route' => 'my-events', 'actor' => 'Mahasiswa', 'desc' => 'Koleksi kartu tiket aktif untuk seminar mendatang dan arsip kegiatan yang telah selesai.'],
    ['id' => 'UI-29', 'member' => 'danil', 'memberName' => 'Muhammad Danial Ahza Latif', 'modul' => 'Modul 3: Event & Ticketing', 'title' => 'E-Ticket Digital Resmi Ber-Barcode QR', 'route' => 'event-ticket&id=1', 'actor' => 'Mahasiswa', 'desc' => 'Pass elektronik berpelengkap kode unik QR untuk dipindai saat presensi di pintu masuk aula.'],
    ['id' => 'UI-30', 'member' => 'danil', 'memberName' => 'Muhammad Danial Ahza Latif', 'modul' => 'Modul 3: Event & Ticketing', 'title' => 'Evaluasi Rating & Ulasan Acara', 'route' => 'event-review&id=1', 'actor' => 'Mahasiswa', 'desc' => 'Formulir pemberian bintang kepuasan 1-5 dan testimoni setelah kegiatan berlangsung.'],

    // MODUL 4: ROBBY (UI-31 s/d UI-40)
    ['id' => 'UI-31', 'member' => 'robi', 'memberName' => 'Robby Augusta Putra', 'modul' => 'Modul 4: Pelatihan & Kompetisi', 'title' => 'Katalog Program Pelatihan & Bootcamp', 'route' => 'training', 'actor' => 'Mahasiswa / Tamu', 'desc' => 'Direktori pelatihan vokasional bersertifikat dengan kuota kelas dan nama instruktur.'],
    ['id' => 'UI-32', 'member' => 'robi', 'memberName' => 'Robby Augusta Putra', 'modul' => 'Modul 4: Pelatihan & Kompetisi', 'title' => 'Rincian Pelatihan & Silabus Kurikulum', 'route' => 'training-detail&id=1', 'actor' => 'Mahasiswa / Tamu', 'desc' => 'Deskripsi materi per modul, jadwal pertemuan, dan profil kompetensi pengajar.'],
    ['id' => 'UI-33', 'member' => 'robi', 'memberName' => 'Robby Augusta Putra', 'modul' => 'Modul 4: Pelatihan & Kompetisi', 'title' => 'Form Pendaftaran Peserta Pelatihan', 'route' => 'training-register&id=1', 'actor' => 'Mahasiswa', 'desc' => 'Formulir registrasi kelas pelatihan dan konfirmasi jadwal batch perkuliahan.'],
    ['id' => 'UI-34', 'member' => 'robi', 'memberName' => 'Robby Augusta Putra', 'modul' => 'Modul 4: Pelatihan & Kompetisi', 'title' => 'Jadwal Kelas & Sesi Pertemuan', 'route' => 'training-schedule&id=1', 'actor' => 'Mahasiswa', 'desc' => 'Linimasa tanggal pertemuan tatap muka di laboratorium atau tautan tatap maya daring.'],
    ['id' => 'UI-35', 'member' => 'robi', 'memberName' => 'Robby Augusta Putra', 'modul' => 'Modul 4: Pelatihan & Kompetisi', 'title' => 'Repositori Unduhan Modul & Materi', 'route' => 'training-material&id=1', 'actor' => 'Mahasiswa', 'desc' => 'Akses unduhan berkas silabus PDF, tugas praktikum, dan materi presentasi instruktur.'],
    ['id' => 'UI-36', 'member' => 'robi', 'memberName' => 'Robby Augusta Putra', 'modul' => 'Modul 4: Pelatihan & Kompetisi', 'title' => 'Direktori Kompetisi & Prestasi Mahasiswa', 'route' => 'competitions', 'actor' => 'Mahasiswa / Tamu', 'desc' => 'Pusat informasi lomba nasional seperti PKM, Gemastik, KBMK, dan kompetisi saintek.'],
    ['id' => 'UI-37', 'member' => 'robi', 'memberName' => 'Robby Augusta Putra', 'modul' => 'Modul 4: Pelatihan & Kompetisi', 'title' => 'Rincian Kompetisi & Unduhan Rulebook', 'route' => 'competition-detail&id=1', 'actor' => 'Mahasiswa / Tamu', 'desc' => 'Pedoman buku panduan lomba, syarat pendaftaran tim, dan tautan portal resmi.'],
    ['id' => 'UI-38', 'member' => 'robi', 'memberName' => 'Robby Augusta Putra', 'modul' => 'Modul 4: Pelatihan & Kompetisi', 'title' => 'Kategori Bidang Kejuaraan Lomba', 'route' => 'competition-categories', 'actor' => 'Mahasiswa / Tamu', 'desc' => 'Pengelompokan kompetisi berdasar divisi karya tulis ilmiah, UI/UX, robotika, dan bisnis.'],
    ['id' => 'UI-39', 'member' => 'robi', 'memberName' => 'Robby Augusta Putra', 'modul' => 'Modul 4: Pelatihan & Kompetisi', 'title' => 'Linimasa Countdown Deadline Lomba', 'route' => 'competition-deadlines', 'actor' => 'Mahasiswa', 'desc' => 'Pelacak hitung mundur sisa hari batas akhir submit karya dan registrasi kompetisi.'],
    ['id' => 'UI-40', 'member' => 'robi', 'memberName' => 'Robby Augusta Putra', 'modul' => 'Modul 4: Pelatihan & Kompetisi', 'title' => 'Pelatihan & Kompetisi Favorit Saya', 'route' => 'favorites', 'actor' => 'Mahasiswa', 'desc' => 'Koleksi pelatihan incaran dan daftar lomba yang ditargetkan untuk diikuti mahasiswa.'],

    // MODUL 5: RIADI (UI-41 s/d UI-50)
    ['id' => 'UI-41', 'member' => 'riadi', 'memberName' => 'Ahmad Riady', 'modul' => 'Modul 5: Forum & Beasiswa', 'title' => 'Beranda Forum Diskusi Mahasiswa UTM', 'route' => 'forum', 'actor' => 'Mahasiswa / Admin', 'desc' => 'Lini masa topik bahasan ilmiah, riset skripsi, dan kegiatan organisasi kemahasiswaan.'],
    ['id' => 'UI-42', 'member' => 'riadi', 'memberName' => 'Ahmad Riady', 'modul' => 'Modul 5: Forum & Beasiswa', 'title' => 'Rincian Utas Diskusi & Balasan Komentar', 'route' => 'discussion-detail&id=1', 'actor' => 'Mahasiswa / Admin', 'desc' => 'Rantai tanggapan komentar berutas dan interaksi tanya jawab akademik antar-mahasiswa.'],
    ['id' => 'UI-43', 'member' => 'riadi', 'memberName' => 'Ahmad Riady', 'modul' => 'Modul 5: Forum & Beasiswa', 'title' => 'Formulir Pembuatan Topik Diskusi Baru', 'route' => 'create-discussion', 'actor' => 'Mahasiswa', 'desc' => 'Form inisiasi ide diskusi lengkap dengan pemilihan kategori fakultas dan isi pembahasan.'],
    ['id' => 'UI-44', 'member' => 'riadi', 'memberName' => 'Ahmad Riady', 'modul' => 'Modul 5: Forum & Beasiswa', 'title' => 'Penyuntingan Konten & Status Diskusi', 'route' => 'edit-discussion&id=1', 'actor' => 'Mahasiswa', 'desc' => 'Pengeditan kembali tulisan thread oleh pemilik postingan dan opsi penguncian topik.'],
    ['id' => 'UI-45', 'member' => 'riadi', 'memberName' => 'Ahmad Riady', 'modul' => 'Modul 5: Forum & Beasiswa', 'title' => 'Sentral Utas Diskusi Milik Saya', 'route' => 'my-discussions', 'actor' => 'Mahasiswa', 'desc' => 'Arsip kumpulan topik pertanyaan dan tanggapan komentar yang pernah ditulis akun login.'],
    ['id' => 'UI-46', 'member' => 'riadi', 'memberName' => 'Ahmad Riady', 'modul' => 'Modul 5: Forum & Beasiswa', 'title' => 'Direktori Beasiswa Terpadu UTM', 'route' => 'scholarships', 'actor' => 'Mahasiswa / Tamu', 'desc' => 'Katalog peluang beasiswa aktif (KIP-K, Bank Indonesia, Djarum, Pemprov) dan syarat IPK.'],
    ['id' => 'UI-47', 'member' => 'riadi', 'memberName' => 'Ahmad Riady', 'modul' => 'Modul 5: Forum & Beasiswa', 'title' => 'Rincian Program Beasiswa & Link Mitra', 'route' => 'scholarship-detail&id=1', 'actor' => 'Mahasiswa / Tamu', 'desc' => 'Cakupan dana tunjangan, skema seleksi, kuota penerima, dan tautan formulir pendaftaran.'],
    ['id' => 'UI-48', 'member' => 'riadi', 'memberName' => 'Ahmad Riady', 'modul' => 'Modul 5: Forum & Beasiswa', 'title' => 'Checklist Syarat & Berkas Beasiswa', 'route' => 'scholarship-requirements&id=1', 'actor' => 'Mahasiswa', 'desc' => 'Daftar periksa dokumen transkrip KHS, surat rekomendasi dekanat, dan legalisir berkas.'],
    ['id' => 'UI-49', 'member' => 'riadi', 'memberName' => 'Ahmad Riady', 'modul' => 'Modul 5: Forum & Beasiswa', 'title' => 'Daftar Beasiswa Pilihan Tersimpan', 'route' => 'scholarship-bookmarks', 'actor' => 'Mahasiswa', 'desc' => 'Koleksi program pendanaan beasiswa yang disimpan mahasiswa untuk dipantau tenggatnya.'],
    ['id' => 'UI-50', 'member' => 'riadi', 'memberName' => 'Ahmad Riady', 'modul' => 'Modul 5: Forum & Beasiswa', 'title' => 'Pelacak Tahapan Status Beasiswa (Stepper)', 'route' => 'scholarship-status', 'actor' => 'Mahasiswa', 'desc' => 'Pelacak progres bertahap (Pengajuan Berkas, Seleksi Administrasi, Wawancara, Pengumuman).'],

    // MODUL 6: MOH. BUSIRI (UI-51 s/d UI-60)
    ['id' => 'UI-51', 'member' => 'busiri', 'memberName' => 'Moh. Busiri', 'modul' => 'Modul 6 (Lead): Admin & Kontrol', 'title' => 'Ringkasan Eksekutif Admin Dashboard', 'route' => 'admin-dashboard', 'actor' => 'Admin Utama', 'desc' => 'Pusat kontrol operasional: metrik total peserta, antrean verifikasi tiket, dan grafik sebaran prodi.'],
    ['id' => 'UI-52', 'member' => 'busiri', 'memberName' => 'Moh. Busiri', 'modul' => 'Modul 6 (Lead): Admin & Kontrol', 'title' => 'Manajemen Akun Pengguna & Mahasiswa', 'route' => 'admin-users', 'actor' => 'Admin Utama', 'desc' => 'Tabel pengawasan akun mahasiswa, pencarian NIM, filter status, dan tombol aktivasi/suspensi.'],
    ['id' => 'UI-53', 'member' => 'busiri', 'memberName' => 'Moh. Busiri', 'modul' => 'Modul 6 (Lead): Admin & Kontrol', 'title' => 'Rincian Pengguna & Audit Riwayat Akun', 'route' => 'admin-user-detail&id=2', 'actor' => 'Admin Utama', 'desc' => 'Lembar inspeksi biodata akademik mahasiswa, rekam kehadiran seminar, dan audit sesi login.'],
    ['id' => 'UI-54', 'member' => 'busiri', 'memberName' => 'Moh. Busiri', 'modul' => 'Modul 6 (Lead): Admin & Kontrol', 'title' => 'Manajemen Event & Verifikasi Publikasi', 'route' => 'admin-events', 'actor' => 'Admin Utama', 'desc' => 'Kurasi pengajuan kegiatan ormawa, toggle status draft ke published, dan cetak kuota peserta.'],
    ['id' => 'UI-55', 'member' => 'busiri', 'memberName' => 'Moh. Busiri', 'modul' => 'Modul 6 (Lead): Admin & Kontrol', 'title' => 'Pintu Verifikasi Presensi Tiket Lapangan', 'route' => 'admin-event-verification', 'actor' => 'Admin Utama', 'desc' => 'Check-in gate presensi barcode tiket QR peserta seminar di Auditorium Graha Utama UTM.'],
    ['id' => 'UI-56', 'member' => 'busiri', 'memberName' => 'Moh. Busiri', 'modul' => 'Modul 6 (Lead): Admin & Kontrol', 'title' => 'Manajemen Program Kelas Pelatihan', 'route' => 'admin-training', 'actor' => 'Admin Utama', 'desc' => 'Pengaturan status kelas pelatihan (Buka, Sedang Berjalan, Selesai) dan penugasan pengajar.'],
    ['id' => 'UI-57', 'member' => 'busiri', 'memberName' => 'Moh. Busiri', 'modul' => 'Modul 6 (Lead): Admin & Kontrol', 'title' => 'Manajemen Direktori Kompetisi Prestasi', 'route' => 'admin-competitions', 'actor' => 'Admin Utama', 'desc' => 'Publikasi info lomba nasional, tautan pedoman rulebook, dan pembaruan tenggat submit.'],
    ['id' => 'UI-58', 'member' => 'busiri', 'memberName' => 'Moh. Busiri', 'modul' => 'Modul 6 (Lead): Admin & Kontrol', 'title' => 'Manajemen Program Direktori Beasiswa', 'route' => 'admin-scholarships', 'actor' => 'Admin Utama', 'desc' => 'Kelola status pendaftaran beasiswa (Buka/Tutup Program), kuota penerima, dan ketentuan IPK.'],
    ['id' => 'UI-59', 'member' => 'busiri', 'memberName' => 'Moh. Busiri', 'modul' => 'Modul 6 (Lead): Admin & Kontrol', 'title' => 'Analitik Partisipasi & Demografi Kampus', 'route' => 'admin-analytics', 'actor' => 'Admin Utama', 'desc' => 'Visualisasi grafik tingkat okupansi kegiatan, tren pendaftar, dan peringkat fakultas teraktif.'],
    ['id' => 'UI-60', 'member' => 'busiri', 'memberName' => 'Moh. Busiri', 'modul' => 'Modul 6 (Lead): Admin & Kontrol', 'title' => 'Rekapitulasi Laporan & Ekspor CSV Resmi', 'route' => 'admin-reports', 'actor' => 'Admin Utama', 'desc' => 'Generator berkas laporan data kegiatan, peserta seminar, dan transkrip SKPI format Excel/CSV.'],

    // REVISI DOSEN: BONUS UI FITUR BARU
    ['id' => 'REV-01', 'member' => 'revisi', 'memberName' => 'Revisi Dosen (Robby/Riadi)', 'modul' => 'Fitur Baru: Rekognisi Prestasi', 'title' => 'Form Pengajuan Penghargaan Jurusan (Prodi)', 'route' => 'department-awards', 'actor' => 'Mahasiswa', 'desc' => 'Formulir klaim prestasi mahasiswa tingkat jurusan/prodi dengan upload piagam untuk SKPI.'],
    ['id' => 'REV-02', 'member' => 'revisi', 'memberName' => 'Revisi Dosen (Busiri/Lead)', 'modul' => 'Fitur Baru: Validasi Prodi', 'title' => 'Panel Validasi Penghargaan Prodi (Admin)', 'route' => 'admin-department-awards', 'actor' => 'Admin & Koorprodi', 'desc' => 'Tinjauan verifikasi bukti sertifikat kejuaraan mahasiswa tingkat jurusan oleh Koorprodi.'],
    ['id' => 'REV-03', 'member' => 'revisi', 'memberName' => 'Revisi Dosen (Danil/Event)', 'modul' => 'Fitur Baru: Dokumentasi', 'title' => 'Galeri Foto Dokumentasi Kegiatan Kampus', 'route' => 'gallery', 'actor' => 'Mahasiswa / Tamu', 'desc' => 'Album visual dokumentasi foto pasca-kegiatan seminar dan workshop resmi UTM.'],
    ['id' => 'REV-04', 'member' => 'revisi', 'memberName' => 'Revisi Dosen (Busiri/Lead)', 'modul' => 'Fitur Baru: Kelola Dokumentasi', 'title' => 'Manajemen Unggah Galeri Foto (Admin)', 'route' => 'admin-gallery', 'actor' => 'Admin Utama', 'desc' => 'Panel admin untuk mengunggah foto dokumentasi pasca acara dan memberi caption resmi.'],
];

// Filter berdasarkan anggota
$filteredList = $interfaces;
if ($filter !== 'all') {
    $filteredList = array_filter($interfaces, fn($i) => $i['member'] === $filter);
}
?>

<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    <!-- Header Section -->
    <div class="mb-8 pb-6 border-b border-slate-200">
        <div class="flex items-center gap-2 mb-1.5">
            <span class="px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-[#2d3e50] text-white rounded">
                Showcase Evaluasi
            </span>
            <span class="text-xs text-slate-400">Universitas Trunojoyo Madura &bull; Kelompok 1</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Peta Direktori 60 Antarmuka Campus Connect UTM
        </h1>
        <p class="text-xs sm:text-sm text-slate-600 mt-1 max-w-3xl leading-relaxed">
            Katalog navigasi satu pintu untuk memudahkan pengujian antarmuka di hadapan dosen penguji. Klik pada tombol demo untuk langsung membuka antarmuka yang bersangkutan tanpa perlu repot mengetik rute URL.
        </p>

        <!-- Bar Ganti Aktor Cepat -->
        <div class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap items-center gap-2 text-xs">
            <span class="font-bold text-slate-700 mr-1">Simulasi Peran Akses:</span>
            <a href="<?= BASE_URL ?>/index.php?switch_role=guest" class="px-3 py-1 bg-white hover:bg-slate-100 border border-slate-300 rounded-lg font-semibold text-slate-700 transition shadow-xs">
                Mode Tamu
            </a>
            <a href="<?= BASE_URL ?>/index.php?switch_role=mahasiswa" class="px-3 py-1 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg font-semibold text-blue-700 transition">
                Mode Mahasiswa UTM
            </a>
            <a href="<?= BASE_URL ?>/index.php?switch_role=admin" class="px-3 py-1 bg-[#2d3e50] hover:bg-[#1e2b37] rounded-lg font-semibold text-white transition shadow-xs">
                Mode Admin Rektorat
            </a>
            <span class="text-slate-400 text-[11px] ml-auto">
                Total Terdaftar: <strong class="text-slate-900"><?= count($interfaces) ?> Antarmuka</strong>
            </span>
        </div>
    </div>

    <!-- Filter Tabs per Anggota Tim -->
    <div class="flex items-center gap-1.5 overflow-x-auto pb-4 mb-6 border-b border-slate-100">
        <a href="<?= BASE_URL ?>/index.php?page=showcase&member=all" 
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition <?= $filter === 'all' ? 'bg-[#2d3e50] text-white' : 'bg-slate-100 text-slate-600 hover:text-slate-900' ?>">
            Semua (<?= count($interfaces) ?>)
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=showcase&member=candra" 
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition <?= $filter === 'candra' ? 'bg-[#2d3e50] text-white' : 'bg-slate-100 text-slate-600 hover:text-slate-900' ?>">
            Candra (UI-01 s/d UI-10)
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=showcase&member=david" 
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition <?= $filter === 'david' ? 'bg-[#2d3e50] text-white' : 'bg-slate-100 text-slate-600 hover:text-slate-900' ?>">
            David (UI-11 s/d UI-20)
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=showcase&member=danil" 
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition <?= $filter === 'danil' ? 'bg-[#2d3e50] text-white' : 'bg-slate-100 text-slate-600 hover:text-slate-900' ?>">
            Danil (UI-21 s/d UI-30)
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=showcase&member=robi" 
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition <?= $filter === 'robi' ? 'bg-[#2d3e50] text-white' : 'bg-slate-100 text-slate-600 hover:text-slate-900' ?>">
            Robby (UI-31 s/d UI-40)
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=showcase&member=riadi" 
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition <?= $filter === 'riadi' ? 'bg-[#2d3e50] text-white' : 'bg-slate-100 text-slate-600 hover:text-slate-900' ?>">
            Riadi (UI-41 s/d UI-50)
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=showcase&member=busiri" 
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition <?= $filter === 'busiri' ? 'bg-[#2d3e50] text-white' : 'bg-slate-100 text-slate-600 hover:text-slate-900' ?>">
            Busiri (UI-51 s/d UI-60)
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=showcase&member=revisi" 
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition <?= $filter === 'revisi' ? 'bg-amber-600 text-white' : 'bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100' ?>">
            Revisi Dosen (4 Fitur Baru)
        </a>
    </div>

    <!-- Grid Kartu Antarmuka -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php foreach ($filteredList as $item): ?>
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between group">
                <div>
                    <!-- Badge Header -->
                    <div class="flex items-center justify-between gap-2 mb-2.5">
                        <span class="px-2.5 py-1 text-xs font-mono font-extrabold bg-slate-100 text-slate-800 rounded-lg group-hover:bg-[#2d3e50] group-hover:text-white transition">
                            <?= Security::e($item['id']) ?>
                        </span>
                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-slate-50 text-slate-600 border border-slate-200 rounded">
                            <?= Security::e($item['actor']) ?>
                        </span>
                    </div>

                    <!-- Judul & Modul -->
                    <h3 class="text-sm font-bold text-slate-900 leading-snug group-hover:text-blue-600 transition">
                        <?= Security::e($item['title']) ?>
                    </h3>
                    <p class="text-[11px] font-semibold text-slate-400 mt-1">
                        <?= Security::e($item['modul']) ?> &bull; <?= Security::e($item['memberName']) ?>
                    </p>

                    <!-- Deskripsi Singkat -->
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        <?= Security::e($item['desc']) ?>
                    </p>
                </div>

                <!-- Footer Aksi Tautan -->
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="font-mono text-[11px] text-slate-400 truncate max-w-[140px]">
                        ?page=<?= Security::e($item['route']) ?>
                    </span>
                    <a href="<?= BASE_URL ?>/index.php?page=<?= $item['route'] ?>" 
                       class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg text-xs font-semibold transition inline-flex items-center gap-1.5 shadow-xs group-hover:border-[#2d3e50] group-hover:text-[#2d3e50]">
                        <span>Buka Halaman</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php require_once ROOT_PATH . '/views/layouts/footer.php'; ?>
