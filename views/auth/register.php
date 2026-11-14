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
                           placeholder="contoh: Candra Wijaya" 
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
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
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                            Email Kampus Resmi
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               required 
                               placeholder="nim@mhs.kampus.ac.id" 
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>
                </div>

                <!-- Bidang Input: Program Studi -->
                <div>
                    <label for="prodi" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Program Studi
                    </label>
                    <select id="prodi" 
                            name="prodi" 
                            required 
                            class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        <option value="" disabled selected>Pilih Program Studi Anda</option>
                        <option value="Teknik Informatika">Teknik Informatika (Fakultas Ilmu Komputer)</option>
                        <option value="Sistem Informasi">Sistem Informasi (Fakultas Ilmu Komputer)</option>
                        <option value="Teknik Komputer">Teknik Komputer (Fakultas Ilmu Komputer)</option>
                        <option value="Teknik Elektro">Teknik Elektro (Fakultas Teknik)</option>
                        <option value="Teknik Industri">Teknik Industri (Fakultas Teknik)</option>
                        <option value="Manajemen Bisnis">Manajemen Bisnis (Fakultas Ekonomi &amp; Bisnis)</option>
                        <option value="Akuntansi">Akuntansi (Fakultas Ekonomi &amp; Bisnis)</option>
                        <option value="Desain Komunikasi Visual">Desain Komunikasi Visual (Fakultas Seni &amp; Desain)</option>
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
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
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
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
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
                            class="w-full py-2.5 px-4 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-sm font-medium transition shadow-sm flex items-center justify-center gap-2">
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
