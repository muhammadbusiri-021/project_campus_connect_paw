<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-08: USER PROFILE VIEW (CANDRA)
 * ============================================================================
 * Tampilan detail profil mahasiswa & administrator yang bersih, terstruktur,
 * dan bebas dari elemen dekoratif berlebihan.
 */

$pageTitle = $pageTitle ?? 'Profil Pengguna';
$user      = $user ?? [];
$stats     = $stats ?? ['events' => 0, 'trainings' => 0, 'discussions' => 0, 'bookmarks' => 0];

require_once ROOT_PATH . '/views/layouts/header.php';
require_once ROOT_PATH . '/views/layouts/navbar.php';
require_once ROOT_PATH . '/views/layouts/alerts.php';

// Inisial nama untuk avatar minimalis
$nameParts = explode(' ', trim($user['name'] ?? 'Akun'));
$initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
?>

<main class="flex-1 py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto space-y-6">
        
        <!-- Header Kartu Profil Utama -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                
                <!-- Avatar & Identitas Singkat -->
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-[#2d3e50] text-white flex items-center justify-center font-bold text-lg tracking-wider flex-shrink-0 shadow-sm">
                        <?= Security::e($initials) ?>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">
                                <?= Security::e($user['name'] ?? '-') ?>
                            </h1>
                            <span class="px-2 py-0.5 text-[10px] font-semibold bg-slate-100 text-slate-700 border border-slate-200 rounded uppercase tracking-wider">
                                <?= Security::e($user['role'] === 'admin' ? 'Administrator' : 'Mahasiswa') ?>
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            <?= Security::e($user['nim'] ? 'NIM: ' . $user['nim'] : 'Akun Resmi Kampus') ?>
                            <span class="text-slate-300 mx-1.5">&bull;</span>
                            <span class="text-emerald-700 font-medium">Status Aktif</span>
                        </p>
                    </div>
                </div>

                <!-- Tombol Aksi Profil -->
                <div class="flex items-center gap-2.5">
                    <a href="<?= BASE_URL ?>/index.php?page=edit-profile" 
                       class="px-4 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-xs font-semibold transition shadow-sm inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-pen text-[10px]"></i>
                        <span>Edit Profil</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=settings" 
                       class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg text-xs font-medium transition inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-gear text-[10px] text-slate-400"></i>
                        <span>Pengaturan</span>
                    </a>
                </div>

            </div>
        </div>

        <!-- Ringkasan Statistik Partisipasi Kegiatan -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                <span class="text-xs font-medium text-slate-500 block">Event Terdaftar</span>
                <span class="text-xl font-bold text-slate-900 mt-1 block"><?= $stats['events'] ?></span>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                <span class="text-xs font-medium text-slate-500 block">Pelatihan Diikuti</span>
                <span class="text-xl font-bold text-slate-900 mt-1 block"><?= $stats['trainings'] ?></span>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                <span class="text-xs font-medium text-slate-500 block">Diskusi Dibuat</span>
                <span class="text-xl font-bold text-slate-900 mt-1 block"><?= $stats['discussions'] ?></span>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                <span class="text-xs font-medium text-slate-500 block">Item Tersimpan</span>
                <span class="text-xl font-bold text-slate-900 mt-1 block"><?= $stats['bookmarks'] ?></span>
            </div>
        </div>

        <!-- Rincian Informasi Lengkap Akun -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Blok Informasi Akademik -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">
                    Informasi Akademik
                </h2>
                
                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-slate-400 block mb-0.5">Program Studi</span>
                        <span class="font-medium text-slate-900"><?= Security::e($user['prodi'] ?? '-') ?></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-0.5">Fakultas</span>
                        <span class="font-medium text-slate-900"><?= Security::e($user['fakultas'] ?? '-') ?></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-0.5">Nomor Induk Mahasiswa</span>
                        <span class="font-mono font-medium text-slate-900"><?= Security::e($user['nim'] ?? '-') ?></span>
                    </div>
                </div>
            </div>

            <!-- Blok Kontak & Biodata -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">
                    Kontak &amp; Biodata
                </h2>
                
                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-slate-400 block mb-0.5">Alamat Email Resmi</span>
                        <span class="font-mono text-slate-900"><?= Security::e($user['email'] ?? '-') ?></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-0.5">Nomor Telepon</span>
                        <span class="font-mono text-slate-900"><?= Security::e($user['phone'] ?? '-') ?></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-0.5">Biodata Singkat</span>
                        <p class="text-slate-600 leading-relaxed italic">
                            <?= !empty($user['bio']) ? Security::e($user['bio']) : 'Belum ada biodata yang ditambahkan.' ?>
                        </p>
                    </div>
                </div>
            </div>

        </div>

    </div>
</main>

<?php require_once ROOT_PATH . '/views/layouts/footer.php'; ?>
