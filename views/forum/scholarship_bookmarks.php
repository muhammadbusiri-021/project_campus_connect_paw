<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-49: DAFTAR PROGRAM BEASISWA TERSIMPAN
 * ============================================================================
 * Modul 5: Riadi Santoso (Forum Komunitas & Beasiswa)
 * Standar Desain: Dicoding Dark Slate (#2d3e50).
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=scholarships" class="hover:text-slate-900 transition flex items-center gap-1.5 font-medium">
            <i class="fa-solid fa-graduation-cap text-slate-400"></i>
            <span>Direktori Beasiswa</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
        <span class="text-slate-800 font-semibold">Beasiswa Tersimpan</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200/80 pb-6">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 rounded">
                    Arsip Pribadi
                </span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs text-slate-500">Universitas Trunojoyo Madura</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Beasiswa Tersimpan
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                Daftar program beasiswa yang Anda tandai untuk persiapan berkas dan pemantauan deadline.
            </p>
        </div>

        <div class="flex items-center gap-2.5 self-start sm:self-auto">
            <a href="<?= BASE_URL ?>/index.php?page=scholarships" 
               class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition shadow-xs inline-flex items-center gap-2">
                <i class="fa-solid fa-magnifying-glass text-slate-400"></i>
                <span>Cari Beasiswa Lain</span>
            </a>
            <?php if (Auth::isAdmin()): ?>
                <a href="<?= BASE_URL ?>/index.php?page=admin-scholarships" 
                   class="px-3.5 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
                    <i class="fa-solid fa-gear text-slate-300"></i>
                    <span>Kelola Beasiswa</span>
                </a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/index.php?page=scholarship-status" 
                   class="px-3.5 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-slate-300"></i>
                    <span>Pantau Linimasa</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Konten Daftar Bookmark -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">
                Program Yang Ditandai (<?= count($bookmarks) ?>)
            </h2>
            <span class="text-xs text-slate-500 font-mono">
                Pembaruan berkala otomatis
            </span>
        </div>

        <?php if (!empty($bookmarks)): ?>
            <div class="divide-y divide-slate-100">
                <?php foreach ($bookmarks as $bm): 
                    $deadlineTime = strtotime($bm['deadline']);
                    $daysLeft     = (int)ceil(($deadlineTime - time()) / 86400);
                    $isOpen       = ($bm['status'] === 'open' && $daysLeft >= 0);
                ?>
                    <div class="p-5 sm:p-6 hover:bg-slate-50/70 transition flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200 rounded uppercase">
                                    <?= Security::e($bm['provider']) ?>
                                </span>
                                <?php if ($isOpen): ?>
                                    <?php if ($daysLeft <= 7): ?>
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 rounded uppercase">
                                            Tersisa <?= $daysLeft === 0 ? 'Hari Ini' : $daysLeft . ' Hari' ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded uppercase">
                                            Buka s/d <?= date('d M Y', $deadlineTime) ?>
                                        </span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="px-2 py-0.5 text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200 rounded uppercase">
                                        Pendaftaran Ditutup
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h3 class="text-base font-bold text-slate-900 leading-snug">
                                <a href="<?= BASE_URL ?>/index.php?page=scholarship-detail&id=<?= (int)$bm['id'] ?>" class="hover:text-blue-600 transition">
                                    <?= Security::e($bm['title']) ?>
                                </a>
                            </h3>

                            <p class="text-xs text-slate-600 mt-1.5 line-clamp-2 leading-relaxed">
                                <?= Security::e($bm['description']) ?>
                            </p>

                            <div class="mt-3 flex flex-wrap items-center gap-3 text-xs text-slate-500">
                                <span class="inline-flex items-center gap-1.5 font-medium text-slate-700">
                                    <i class="fa-solid fa-graduation-cap text-slate-400"></i>
                                    <span>IPK Min. <?= number_format((float)$bm['min_gpa'], 2) ?></span>
                                </span>
                                <span class="text-slate-300">&bull;</span>
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="fa-regular fa-bookmark text-slate-400"></i>
                                    <span>Disimpan <?= date('d M Y', strtotime($bm['bookmarked_at'])) ?></span>
                                </span>
                            </div>
                        </div>

                        <!-- Aksi Tombol -->
                        <div class="flex items-center gap-2 self-start md:self-center flex-shrink-0">
                            <a href="<?= BASE_URL ?>/index.php?page=scholarship-detail&id=<?= (int)$bm['id'] ?>" 
                               class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg text-xs font-semibold transition inline-flex items-center gap-1.5 shadow-xs">
                                <span>Lihat Rincian</span>
                            </a>

                            <?php if ($isOpen && !empty($bm['registration_link'])): ?>
                                <a href="<?= Security::e($bm['registration_link']) ?>" target="_blank" rel="noopener noreferrer" 
                                   class="px-3.5 py-1.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-xs font-semibold transition inline-flex items-center gap-1.5 shadow-sm">
                                    <span>Daftar</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                </a>
                            <?php endif; ?>

                            <!-- Tombol Hapus Bookmark -->
                            <form method="POST" action="<?= BASE_URL ?>/index.php?page=scholarship-bookmarks" 
                                  onsubmit="return confirm('Hapus program beasiswa ini dari daftar tersimpan?');" class="inline">
                                <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                                <input type="hidden" name="action" value="remove_bookmark">
                                <input type="hidden" name="item_id" value="<?= (int)$bm['id'] ?>">
                                <button type="submit" title="Hapus dari tersimpan" 
                                        class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition border border-slate-200">
                                    <i class="fa-regular fa-trash-can text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 border border-slate-200">
                    <i class="fa-regular fa-bookmark text-xl"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800">Belum ada beasiswa yang disimpan</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto leading-relaxed">
                    Tandai program beasiswa dari direktori untuk memantau batas akhir pendaftaran dan kelengkapan berkas Anda.
                </p>
                <div class="mt-4">
                    <a href="<?= BASE_URL ?>/index.php?page=scholarships" 
                       class="px-4 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition inline-flex items-center gap-2 shadow-sm">
                        <i class="fa-solid fa-magnifying-glass text-slate-300"></i>
                        <span>Jelajahi Direktori Beasiswa</span>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>
