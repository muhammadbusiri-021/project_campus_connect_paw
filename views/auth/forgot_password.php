<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-04: FORGOT PASSWORD INTERFACE (CANDRA)
 * ============================================================================
 * Antarmuka permintaan tautan pemulihan kata sandi bagi mahasiswa dan admin.
 */

$pageTitle = $pageTitle ?? 'Pemulihan Kata Sandi';
require_once ROOT_PATH . '/views/layouts/header.php';
require_once ROOT_PATH . '/views/layouts/navbar.php';
require_once ROOT_PATH . '/views/layouts/alerts.php';

// Ambil dan bersihkan tautan simulasi demo jika ada
$demoResetLink = $_SESSION['demo_reset_link'] ?? null;
unset($_SESSION['demo_reset_link']);
?>

<main class="flex-1 flex items-center justify-center py-12 sm:py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6">
        
        <!-- Header Identitas Halaman -->
        <div class="text-center">
            <a href="<?= BASE_URL ?>/index.php" class="inline-block mb-3 focus:outline-none group">
                <img src="<?= BASE_URL ?>/assets/img/logo_campus_connect.png" alt="Campus Connect Logo" class="h-12 w-auto mx-auto object-contain transition group-hover:scale-105">
            </a>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                Pemulihan Kata Sandi
            </h1>
            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                Masukkan alamat email institusi yang terdaftar untuk menerima tautan atur ulang kata sandi
            </p>
        </div>

        <?php if (!empty($demoResetLink)): ?>
            <!-- Box Simulasi Localhost (Pengujian Tanpa Server SMTP) -->
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-xs text-blue-900 shadow-sm">
                <div class="flex items-center gap-2 font-semibold mb-1.5">
                    <i class="fa-solid fa-flask text-blue-600"></i>
                    <span>Simulasi Pengujian Localhost:</span>
                </div>
                <p class="text-blue-700 leading-relaxed mb-3">
                    Karena berjalan di lingkungan localhost tanpa server SMTP, gunakan tombol langsung di bawah untuk melanjutkan pengujian reset sandi:
                </p>
                <a href="<?= Security::e($demoResetLink) ?>" 
                   class="inline-flex items-center justify-center gap-2 w-full py-2 px-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition shadow-sm">
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                    <span>Buka Halaman Atur Ulang Sandi Sekarang</span>
                </a>
            </div>
        <?php endif; ?>

        <!-- Kartu Formulir Pemulihan -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <form action="<?= BASE_URL ?>/index.php?page=forgot-password" method="POST" class="space-y-4">
                
                <!-- Token CSRF Proteksi Wajib -->
                <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">

                <!-- Bidang Input: Email -->
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Alamat Email Terdaftar
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           required 
                           autocomplete="email"
                           placeholder="contoh: user@mhs.kampus.ac.id atau admin@kampus.ac.id" 
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <!-- Tombol Submit -->
                <div class="pt-2">
                    <button type="submit" 
                            class="w-full py-2.5 px-4 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-sm font-semibold transition shadow-sm flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane text-slate-300 text-xs"></i>
                        <span>Kirim Tautan Pemulihan</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Tautan Kembali ke Login -->
        <div class="text-center text-xs text-slate-500">
            <a href="<?= BASE_URL ?>/index.php?page=login" class="font-medium text-slate-700 hover:text-[#2d3e50] inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                <span>Kembali ke Halaman Masuk</span>
            </a>
        </div>

    </div>
</main>

<?php require_once ROOT_PATH . '/views/layouts/footer.php'; ?>
