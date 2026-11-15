<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-06: EMAIL VERIFICATION & ACTIVATION (CANDRA)
 * ============================================================================
 * Antarmuka verifikasi email mahasiswa dan aktivasi akun baru.
 */

$pageTitle = $pageTitle ?? 'Verifikasi Status Akun Mahasiswa';
$email     = $email ?? ($_GET['email'] ?? '');
$user      = $user ?? null;

require_once ROOT_PATH . '/views/layouts/header.php';
require_once ROOT_PATH . '/views/layouts/navbar.php';
require_once ROOT_PATH . '/views/layouts/alerts.php';
?>

<main class="flex-1 flex items-center justify-center py-12 sm:py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6">
        
        <!-- Header Identitas Halaman -->
        <div class="text-center">
            <a href="<?= BASE_URL ?>/index.php" class="inline-block mb-3 focus:outline-none group">
                <img src="<?= BASE_URL ?>/assets/img/logo_campus_connect.png" alt="Campus Connect Logo" class="h-14 w-auto mx-auto object-contain transition group-hover:scale-105">
            </a>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                Aktivasi Akun Mahasiswa
            </h1>
            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                Verifikasi status pendaftaran Anda untuk mengaktifkan akses seluruh layanan portal kampus
            </p>
        </div>

        <!-- Kartu Formulir Verifikasi & Aktivasi -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <?php if ($user): ?>
                <!-- Informasi Akun Mahasiswa Ditemukan -->
                <div class="space-y-4">
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-lg space-y-2 text-xs">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                            <span class="text-slate-500">Nama Mahasiswa:</span>
                            <span class="font-semibold text-slate-900"><?= Security::e($user['name']) ?></span>
                        </div>
                        <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                            <span class="text-slate-500">NIM:</span>
                            <span class="font-mono font-semibold text-slate-900"><?= Security::e($user['nim'] ?? '-') ?></span>
                        </div>
                        <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                            <span class="text-slate-500">Email Kampus:</span>
                            <span class="font-mono text-slate-700"><?= Security::e($user['email']) ?></span>
                        </div>
                        <div class="flex items-center justify-between pt-1">
                            <span class="text-slate-500">Status Saat Ini:</span>
                            <?php if ($user['status'] === 'active'): ?>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Aktif
                                </span>
                            <?php else: ?>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                    Menunggu Aktivasi
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($user['status'] !== 'active'): ?>
                        <form action="<?= BASE_URL ?>/index.php?page=verify-email" method="POST" class="space-y-3">
                            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                            <input type="hidden" name="email" value="<?= Security::e($user['email']) ?>">

                            <button type="submit" 
                                    class="w-full py-2.5 px-4 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-sm font-semibold transition shadow-sm flex items-center justify-center gap-2">
                                <i class="fa-solid fa-circle-check text-emerald-400 text-xs"></i>
                                <span>Aktifkan Akun Sekarang</span>
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="pt-2">
                            <a href="<?= BASE_URL ?>/index.php?page=login" 
                               class="w-full py-2.5 px-4 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-sm font-semibold transition shadow-sm flex items-center justify-center gap-2">
                                <i class="fa-solid fa-arrow-right-to-bracket text-slate-300 text-xs"></i>
                                <span>Akun Aktif, Masuk ke Portal</span>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

            <?php else: ?>
                <!-- Formulir Pencarian Email untuk Aktivasi -->
                <form action="<?= BASE_URL ?>/index.php?page=verify-email" method="POST" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                            Alamat Email Kampus Terdaftar
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               required 
                               value="<?= Security::e($email) ?>"
                               placeholder="contoh: nim@mhs.kampus.ac.id" 
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    </div>

                    <div class="p-3 bg-slate-50 border border-slate-200/60 rounded-lg text-[11px] text-slate-500 leading-relaxed">
                        Masukkan email mahasiswa resmi yang Anda daftarkan pada sistem untuk mengaktifkan status akun Anda secara instan.
                    </div>

                    <div class="pt-2">
                        <button type="submit" 
                                class="w-full py-2.5 px-4 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-sm font-semibold transition shadow-sm flex items-center justify-center gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-400 text-xs"></i>
                            <span>Aktifkan Akun Sekarang</span>
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>

        <!-- Tautan Kembali ke Login -->
        <div class="text-center text-xs text-slate-500">
            <a href="<?= BASE_URL ?>/index.php?page=login" class="font-medium text-slate-700 hover:text-slate-900 inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                <span>Kembali ke Halaman Masuk</span>
            </a>
        </div>

    </div>
</main>

<?php require_once ROOT_PATH . '/views/layouts/footer.php'; ?>
