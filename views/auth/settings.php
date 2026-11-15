<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-10: ACCOUNT SETTINGS (CANDRA)
 * ============================================================================
 * Antarmuka manajemen keamanan akun, perubahan kata sandi, dan status kredensial.
 */

$pageTitle = $pageTitle ?? 'Pengaturan Akun';
$user      = $user ?? [];

require_once ROOT_PATH . '/views/layouts/header.php';
require_once ROOT_PATH . '/views/layouts/navbar.php';
require_once ROOT_PATH . '/views/layouts/alerts.php';
?>

<main class="flex-1 py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-xl mx-auto space-y-6">
        
        <!-- Header Identitas Halaman -->
        <div class="space-y-1">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                Pengaturan Akun
            </h1>
            <p class="text-xs text-slate-500 leading-relaxed">
                Kelola keamanan kata sandi dan kredensial akses akun CampusConnect Anda
            </p>
        </div>

        <!-- Kartu 1: Formulir Ganti Kata Sandi -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">
                Ubah Kata Sandi
            </h2>

            <form action="<?= BASE_URL ?>/index.php?page=settings" method="POST" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                <input type="hidden" name="action" value="change_password">

                <!-- Kata Sandi Saat Ini -->
                <div>
                    <label for="current_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Kata Sandi Saat Ini
                    </label>
                    <input type="password" 
                           id="current_password" 
                           name="current_password" 
                           required 
                           autocomplete="current-password"
                           placeholder="Masukkan kata sandi lama Anda"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <!-- Kata Sandi Baru -->
                <div>
                    <label for="new_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Kata Sandi Baru
                    </label>
                    <input type="password" 
                           id="new_password" 
                           name="new_password" 
                           required 
                           autocomplete="new-password"
                           placeholder="Minimal 8 karakter"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <!-- Konfirmasi Kata Sandi Baru -->
                <div>
                    <label for="new_password_confirm" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Konfirmasi Kata Sandi Baru
                    </label>
                    <input type="password" 
                           id="new_password_confirm" 
                           name="new_password_confirm" 
                           required 
                           autocomplete="new-password"
                           placeholder="Ketik ulang kata sandi baru"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <!-- Tombol Submit -->
                <div class="pt-2">
                    <button type="submit" 
                            class="px-5 py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-xs font-semibold transition shadow-sm">
                        Simpan Kata Sandi Baru
                    </button>
                </div>
            </form>
        </div>

        <!-- Kartu 2: Ringkasan Status Keamanan Akun -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-3">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">
                Informasi Keamanan Akun
            </h2>

            <div class="space-y-2.5 text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Alamat Email Terdaftar:</span>
                    <span class="font-mono text-slate-900"><?= Security::e($user['email'] ?? '-') ?></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Status Autentikasi:</span>
                    <span class="text-slate-700 font-medium">Terverifikasi (Aktif)</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Terakhir Diperbarui:</span>
                    <span class="text-slate-600"><?= Security::e($user['updated_at'] ?? '-') ?></span>
                </div>
            </div>
        </div>

    </div>
</main>

<?php require_once ROOT_PATH . '/views/layouts/footer.php'; ?>
