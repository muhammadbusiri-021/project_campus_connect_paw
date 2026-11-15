<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-09: EDIT PROFILE FORM (CANDRA)
 * ============================================================================
 * Formulir pembaruan nama lengkap, kontak nomor telepon, dan biodata diri.
 */

$pageTitle = $pageTitle ?? 'Perbarui Profil';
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
                Perbarui Profil Mahasiswa
            </h1>
            <p class="text-xs text-slate-500 leading-relaxed">
                Sesuaikan informasi data diri dan kontak yang ditampilkan pada platform
            </p>
        </div>

        <!-- Kartu Formulir Edit Profil -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <form action="<?= BASE_URL ?>/index.php?page=edit-profile" method="POST" class="space-y-5">
                <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">

                <!-- Bidang Nama Lengkap -->
                <div>
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nama Lengkap
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           required 
                           value="<?= Security::e($user['name'] ?? '') ?>" 
                           placeholder="Nama lengkap Anda"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <!-- Baris Readonly Data Institusi (NIM & Prodi) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">
                            Nomor Induk Mahasiswa
                        </label>
                        <input type="text" 
                               readonly 
                               disabled 
                               value="<?= Security::e($user['nim'] ?? '-') ?>" 
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-500 cursor-not-allowed select-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">
                            Program Studi
                        </label>
                        <input type="text" 
                               readonly 
                               disabled 
                               value="<?= Security::e($user['prodi'] ?? '-') ?>" 
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-500 cursor-not-allowed select-none">
                    </div>
                </div>

                <!-- Bidang Nomor Telepon -->
                <div>
                    <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nomor Telepon / WhatsApp
                    </label>
                    <input type="tel" 
                           id="phone" 
                           name="phone" 
                           value="<?= Security::e($user['phone'] ?? '') ?>" 
                           placeholder="contoh: 081234567890"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <!-- Bidang Biodata Diri -->
                <div>
                    <label for="bio" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Biodata Singkat
                    </label>
                    <textarea id="bio" 
                              name="bio" 
                              rows="3" 
                              placeholder="Tuliskan minat akademik, keahlian, atau deskripsi singkat mengenai diri Anda..."
                              class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition"><?= Security::e($user['bio'] ?? '') ?></textarea>
                </div>

                <!-- Tombol Aksi Simpan / Batal -->
                <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-100">
                    <a href="<?= BASE_URL ?>/index.php?page=profile" 
                       class="px-4 py-2 border border-slate-300 hover:bg-slate-50 text-slate-700 rounded-lg text-xs font-medium transition">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-5 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-xs font-semibold transition shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    </div>
</main>

<?php require_once ROOT_PATH . '/views/layouts/footer.php'; ?>
