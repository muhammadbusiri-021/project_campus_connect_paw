<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-03: REGISTRATION INTERFACE (CANDRA)
 * ============================================================================
 * Antarmuka pendaftaran akun mahasiswa baru dengan verifikasi NIM dan email resmi kampus.
 */

$pageTitle = $pageTitle ?? 'Pendaftaran Akun Mahasiswa';
require_once ROOT_PATH . '/views/layouts/header.php';
require_once ROOT_PATH . '/views/layouts/navbar.php';
require_once ROOT_PATH . '/views/layouts/alerts.php';
?>

<main class="flex-1 flex items-center justify-center py-12 sm:py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-lg w-full space-y-6">
        
        <!-- Header Identitas Halaman -->
        <div class="text-center">
            <a href="<?= BASE_URL ?>/index.php" class="inline-block mb-3 focus:outline-none group">
                <img src="<?= BASE_URL ?>/assets/img/logo_campus_connect.png" alt="Campus Connect Logo" class="h-12 w-auto mx-auto object-contain transition group-hover:scale-105">
            </a>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                Pendaftaran Akun Mahasiswa
            </h1>
            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                Lengkapi data identitas kemahasiswaan Anda untuk mengakses seluruh ekosistem kegiatan
            </p>
        </div>

        <!-- Kartu Formulir Registrasi -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <form action="<?= BASE_URL ?>/index.php?page=register" method="POST" class="space-y-4">
                
                <!-- Token CSRF Proteksi Wajib -->
                <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">

                <!-- Bidang Input: Nama Lengkap -->
                <div>
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nama Lengkap
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           required 
                           placeholder="contoh: Muhammad Ariffian" 
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <!-- Grid Baris: NIM & Email Kampus -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nim" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nomor Induk Mahasiswa (NIM)
                        </label>
                        <input type="text" 
                               id="nim" 
                               name="nim" 
                               required 
                               placeholder="contoh: 230101007" 
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                            Email Kampus Resmi
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               required 
                               placeholder="nim@student.trunojoyo.ac.id" 
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    </div>
                </div>

                <!-- Bidang Input: Program Studi (Universitas Trunojoyo Madura) -->
                <div>
                    <label for="prodi" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Fakultas &amp; Program Studi
                    </label>
                    <select id="prodi" 
                            name="prodi" 
                            required 
                            class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                        <option value="" disabled selected>Pilih Program Studi (7 Fakultas UTM)</option>
                        
                        <optgroup label="Fakultas Teknik (FT)">
                            <option value="Teknik Informatika">S1 Teknik Informatika</option>
                            <option value="Sistem Informasi">S1 Sistem Informasi</option>
                            <option value="Teknik Industri">S1 Teknik Industri</option>
                            <option value="Teknik Elektro">S1 Teknik Elektro</option>
                            <option value="Teknik Mesin">S1 Teknik Mesin</option>
                            <option value="Teknik Mekatronika">S1 Teknik Mekatronika</option>
                            <option value="D3 Manajemen Informatika">D3 Manajemen Informatika</option>
                            <option value="D3 Teknik Mesin">D3 Teknik Mesin</option>
                        </optgroup>

                        <optgroup label="Fakultas Ekonomi dan Bisnis (FEB)">
                            <option value="Manajemen">S1 Manajemen</option>
                            <option value="Akuntansi">S1 Akuntansi</option>
                            <option value="Ekonomi Pembangunan">S1 Ekonomi Pembangunan</option>
                            <option value="D3 Akuntansi Sektor Publik">D3 Akuntansi Sektor Publik</option>
                        </optgroup>

                        <optgroup label="Fakultas Hukum (FH)">
                            <option value="Ilmu Hukum">S1 Ilmu Hukum</option>
                        </optgroup>

                        <optgroup label="Fakultas Pertanian (Faperta)">
                            <option value="Agribisnis">S1 Agribisnis</option>
                            <option value="Agroekoteknologi">S1 Agroekoteknologi</option>
                            <option value="Teknologi Industri Pertanian">S1 Teknologi Industri Pertanian (TIP)</option>
                            <option value="Ilmu Kelautan">S1 Ilmu Kelautan</option>
                            <option value="Manajemen Sumberdaya Perairan">S1 Manajemen Sumberdaya Perairan (MSP)</option>
                        </optgroup>

                        <optgroup label="Fakultas Ilmu Sosial dan Ilmu Budaya (FISIB)">
                            <option value="Sosiologi">S1 Sosiologi</option>
                            <option value="Ilmu Komunikasi">S1 Ilmu Komunikasi</option>
                            <option value="Sastra Inggris">S1 Sastra Inggris</option>
                            <option value="Psikologi">S1 Psikologi</option>
                        </optgroup>

                        <optgroup label="Fakultas Keguruan dan Ilmu Pendidikan (FKIP)">
                            <option value="Pendidikan Guru Sekolah Dasar">S1 PGSD</option>
                            <option value="Pendidikan Guru PAUD">S1 PG PAUD</option>
                            <option value="Pendidikan Informatika">S1 Pendidikan Informatika</option>
                            <option value="Pendidikan IPA">S1 Pendidikan IPA</option>
                            <option value="Pendidikan Bahasa dan Sastra Indonesia">S1 PBSI</option>
                        </optgroup>

                        <optgroup label="Fakultas Keislaman (FIK)">
                            <option value="Hukum Bisnis Syariah">S1 Hukum Bisnis Syariah</option>
                            <option value="Ekonomi Syariah">S1 Ekonomi Syariah</option>
                            <option value="Manajemen Zakat dan Wakaf">S1 Manajemen Zakat dan Wakaf</option>
                            <option value="Hukum Keluarga Islam">S1 Hukum Keluarga Islam (AHS)</option>
                        </optgroup>
                    </select>
                </div>

                <!-- Grid Baris: Kata Sandi & Konfirmasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                            Kata Sandi
                        </label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required 
                               placeholder="Minimal 8 karakter" 
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    </div>

                    <div>
                        <label for="password_confirm" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                            Konfirmasi Sandi
                        </label>
                        <input type="password" 
                               id="password_confirm" 
                               name="password_confirm" 
                               required 
                               placeholder="Ulangi kata sandi" 
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    </div>
                </div>

                <!-- Ketentuan Informasi -->
                <div class="p-3 bg-slate-50 border border-slate-200/60 rounded-lg text-[11px] text-slate-500 leading-relaxed">
                    <p>
                        Pendaftaran akun mahasiswa akan melalui verifikasi status aktif oleh Administrator Kemahasiswaan sebelum dapat digunakan untuk memesan tiket event dan pelatihan.
                    </p>
                </div>

                <!-- Tombol Submit -->
                <div class="pt-2">
                    <button type="submit" 
                            class="w-full py-2.5 px-4 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-sm font-semibold transition shadow-sm flex items-center justify-center gap-2">
                        <i class="fa-solid fa-user-plus text-slate-300 text-xs"></i>
                        <span>Daftar Akun Mahasiswa</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Tautan Menuju Login -->
        <div class="text-center text-xs text-slate-500">
            <span>Sudah memiliki akun mahasiswa?</span>
            <a href="<?= BASE_URL ?>/index.php?page=login" class="font-semibold text-slate-900 hover:underline ml-1">
                Masuk ke Portal
            </a>
        </div>

    </div>
</main>

<?php require_once ROOT_PATH . '/views/layouts/footer.php'; ?>
