<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-05: RESET PASSWORD INTERFACE (CANDRA)
 * ============================================================================
 * Antarmuka penetapan kata sandi baru menggunakan token pemulihan tervalidasi.
 */

$pageTitle = $pageTitle ?? 'Atur Ulang Kata Sandi Baru';
$token     = $token ?? ($_GET['token'] ?? '');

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
                Atur Ulang Kata Sandi Baru
            </h1>
            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                Tentukan kata sandi baru Anda untuk memulihkan akses masuk ke akun CampusConnect
            </p>
        </div>

        <!-- Kartu Formulir Reset Password -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <form action="<?= BASE_URL ?>/index.php?page=reset-password" method="POST" class="space-y-4">
                
                <!-- Token CSRF Proteksi Wajib -->
                <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">

                <!-- Token Pemulihan Akun Tersembunyi -->
                <input type="hidden" name="token" value="<?= Security::e($token) ?>">

                <!-- Bidang Input: Kata Sandi Baru -->
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Kata Sandi Baru
                    </label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           autocomplete="new-password"
                           placeholder="Minimal 8 karakter" 
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <!-- Bidang Input: Konfirmasi Kata Sandi Baru -->
                <div>
                    <label for="password_confirm" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Konfirmasi Kata Sandi Baru
                    </label>
                    <input type="password" 
                           id="password_confirm" 
                           name="password_confirm" 
                           required 
                           autocomplete="new-password"
                           placeholder="Ketik ulang kata sandi baru" 
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <!-- Petunjuk Keamanan Sandi -->
                <div class="p-3 bg-slate-50 border border-slate-200/60 rounded-lg text-[11px] text-slate-500 leading-relaxed">
                    Gunakan kombinasi huruf, angka, atau simbol unik dengan panjang minimal 8 karakter demi keamanan data akun Anda.
                </div>

                <!-- Tombol Submit -->
                <div class="pt-2">
                    <button type="submit" 
                            class="w-full py-2.5 px-4 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-sm font-semibold transition shadow-sm flex items-center justify-center gap-2">
                        <i class="fa-solid fa-lock text-slate-300 text-xs"></i>
                        <span>Perbarui Kata Sandi</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Tautan Kembali ke Login -->
        <div class="text-center text-xs text-slate-500">
            <a href="<?= BASE_URL ?>/index.php?page=login" class="font-medium text-slate-700 hover:text-slate-900 inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                <span>Batal dan Kembali ke Halaman Masuk</span>
            </a>
        </div>

    </div>
</main>

<?php require_once ROOT_PATH . '/views/layouts/footer.php'; ?>
