<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-02: LOGIN INTERFACE (CANDRA)
 * ============================================================================
 * Antarmuka autentikasi masuk portal mahasiswa dan administrator kemahasiswaan.
 */

$pageTitle = $pageTitle ?? 'Masuk ke Portal';
require_once ROOT_PATH . '/views/layouts/header.php';
require_once ROOT_PATH . '/views/layouts/navbar.php';
require_once ROOT_PATH . '/views/layouts/alerts.php';
?>

<main class="flex-1 flex items-center justify-center py-12 sm:py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6">
        
        <!-- Header Identitas Halaman -->
        <div class="text-center">
            <a href="<?= BASE_URL ?>/index.php" class="inline-block mb-3 focus:outline-none group">
                <img src="<?= BASE_URL ?>/assets/img/logo_campus_connect.png" alt="Campus Connect Logo" class="h-12 w-auto mx-auto object-contain transition group-hover:scale-105">
            </a>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                Masuk ke CampusConnect
            </h1>
            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                Portal Ekosistem Kemahasiswaan &amp; Kegiatan Akademik
            </p>
        </div>

        <!-- Kartu Formulir Login -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <form action="<?= BASE_URL ?>/index.php?page=login" method="POST" class="space-y-4">
                
                <!-- Token CSRF Proteksi Wajib -->
                <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">

                <!-- Bidang Input: NIM atau Email -->
                <div>
                    <label for="identity" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        NIM atau Alamat Email
                    </label>
                    <input type="text" 
                           id="identity" 
                           name="identity" 
                           required 
                           autocomplete="username"
                           placeholder="contoh: 230101001 atau user@mhs.kampus.ac.id" 
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <!-- Bidang Input: Kata Sandi -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                            Kata Sandi
                        </label>
                        <a href="<?= BASE_URL ?>/index.php?page=forgot_password" class="text-xs text-slate-500 hover:text-[#2d3e50] transition">
                            Lupa kata sandi?
                        </a>
                    </div>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           autocomplete="current-password"
                           placeholder="Masukkan kata sandi Anda" 
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <!-- Tombol Submit -->
                <div class="pt-2">
                    <button type="submit" 
                            class="w-full py-2.5 px-4 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-sm font-semibold transition shadow-sm flex items-center justify-center gap-2">
                        <i class="fa-solid fa-arrow-right-to-bracket text-slate-300 text-xs"></i>
                        <span>Masuk ke Portal</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Box Hint Kredensial Pengujian (Demo Evaluator Dosen) -->
        <div class="bg-slate-50 rounded-xl border border-slate-200/80 p-4 text-xs text-slate-600">
            <div class="flex items-center gap-2 font-semibold text-slate-800 mb-2">
                <i class="fa-solid fa-circle-info text-slate-500 text-xs"></i>
                <span>Kredensial Demo Pengujian Sistem:</span>
            </div>
            <div class="space-y-1 font-mono text-[11px] text-slate-600">
                <p><span class="font-sans font-medium text-slate-700">Admin:</span> admin@kampus.ac.id | sandi: password123</p>
                <p><span class="font-sans font-medium text-slate-700">Mahasiswa:</span> 230101001 | sandi: password123</p>
            </div>
        </div>

        <!-- Tautan Menuju Registrasi -->
        <div class="text-center text-xs text-slate-500">
            <span>Belum memiliki akun mahasiswa?</span>
            <a href="<?= BASE_URL ?>/index.php?page=register" class="font-semibold text-slate-900 hover:underline ml-1">
                Daftar Akun Baru
            </a>
        </div>

    </div>
</main>

<?php require_once ROOT_PATH . '/views/layouts/footer.php'; ?>
