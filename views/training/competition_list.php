<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-36: DIREKTORI KOMPETISI PRESTASI MAHASISWA
 * ============================================================================
 * Pusat pemantauan ajang perlombaan inovasi, olimpiade, dan kompetisi nasional mahasiswa UTM.
 * Standar Desain: Dicoding Dark Slate (#2d3e50).
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Kompetisi -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between pb-6 mb-8 border-b border-slate-200/80 gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-amber-700 bg-amber-50 px-2 py-0.5 rounded">
                    Pusat Prestasi &amp; Inovasi
                </span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs text-slate-500">Universitas Trunojoyo Madura</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Direktori Kompetisi &amp; Prestasi Mahasiswa
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                Pantau batas akhir pendaftaran lomba inovasi nasional, kompetisi proposal bisnis, PKM, dan hackathon.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="<?= BASE_URL ?>/index.php?page=competition-deadlines" 
               class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition inline-flex items-center gap-2 shadow-xs">
                <i class="fa-solid fa-clock text-slate-400"></i>
                <span>Tenggat Waktu</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=competition-categories" 
               class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition inline-flex items-center gap-2 shadow-xs">
                <i class="fa-solid fa-shapes text-slate-400"></i>
                <span>Divisi Lomba</span>
            </a>
            <?php if (Auth::check()): ?>
                <a href="<?= BASE_URL ?>/index.php?page=favorites" 
                   class="px-3.5 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
                    <i class="fa-solid fa-bookmark text-slate-300"></i>
                    <span>Favorit Saya</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filter Tab Rumpun Kategori (Gaya Pill Dicoding) -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <a href="<?= BASE_URL ?>/index.php?page=competitions&category=all" 
               class="px-3.5 py-1.5 rounded-full transition <?= $category === 'all' ? 'bg-[#2d3e50] text-white font-semibold shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                Semua Bidang
            </a>
            <?php foreach ($categories as $catItem): ?>
                <a href="<?= BASE_URL ?>/index.php?page=competitions&category=<?= urlencode($catItem['category']) ?>" 
                   class="px-3.5 py-1.5 rounded-full transition <?= $category === $catItem['category'] ? 'bg-[#2d3e50] text-white font-semibold shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                    <?= Security::e($catItem['category']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Form Pencarian Singkat -->
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="flex items-center w-full sm:w-80">
            <input type="hidden" name="page" value="competitions">
            <input type="hidden" name="category" value="<?= Security::e($category) ?>">
            <div class="relative w-full">
                <input type="text" 
                       name="q" 
                       value="<?= Security::e($search) ?>" 
                       placeholder="Cari nama kompetisi..." 
                       class="w-full pl-9 pr-16 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                <button type="submit" class="absolute right-1.5 top-1 px-2.5 py-1 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-[10px] font-semibold rounded transition shadow-sm">
                    Cari
                </button>
            </div>
        </form>
    </div>

    <!-- Grid Kartu Kompetisi -->
    <?php if (!empty($competitions)): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($competitions as $cmp): 
                $deadlineTime = strtotime($cmp['deadline']);
                $now = time();
                $diffDays = ceil(($deadlineTime - $now) / 86400);
                $isUrgent = ($diffDays <= 7 && $diffDays >= 0);
            ?>
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm flex flex-col justify-between hover:border-slate-300 hover:shadow-md transition group">
                    <div>
                        <!-- Header Kartu: Kategori & Tenggat Waktu -->
                        <div class="p-5 pb-3 flex items-center justify-between gap-2 border-b border-slate-100">
                            <span class="px-2.5 py-0.5 text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 rounded uppercase">
                                <?= Security::e($cmp['category']) ?>
                            </span>

                            <span class="text-[11px] font-bold <?= $isUrgent ? 'text-rose-600' : 'text-slate-500' ?>">
                                <i class="fa-regular fa-clock mr-1"></i><?= $diffDays > 0 ? ($diffDays . ' Hari Tersisa') : 'Tutup' ?>
                            </span>
                        </div>

                        <!-- Isi Konten Kartu -->
                        <div class="p-5">
                            <h2 class="text-base font-bold text-slate-900 leading-snug line-clamp-2 group-hover:text-blue-600 transition">
                                <a href="<?= BASE_URL ?>/index.php?page=competition-detail&id=<?= $cmp['id'] ?>">
                                    <?= Security::e($cmp['title']) ?>
                                </a>
                            </h2>

                            <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed">
                                <?= Security::e($cmp['description']) ?>
                            </p>

                            <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-600 space-y-1.5">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-building-columns text-slate-400 w-4 text-center"></i>
                                    <span class="truncate font-medium text-slate-800"><?= Security::e($cmp['organizer']) ?></span>
                                </div>
                                <div class="flex items-center gap-2 text-slate-500">
                                    <i class="fa-regular fa-calendar-xmark text-slate-400 w-4 text-center"></i>
                                    <span>Tenggat: <?= date('d F Y', $deadlineTime) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Kartu -->
                    <div class="p-5 pt-0">
                        <div class="pt-3 border-t border-slate-100 flex items-center gap-2">
                            <a href="<?= BASE_URL ?>/index.php?page=competition-detail&id=<?= $cmp['id'] ?>" 
                               class="flex-1 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg text-center transition">
                                Panduan Lengkap
                            </a>

                            <a href="<?= Security::e($cmp['registration_url']) ?>" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="flex-1 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg text-center transition shadow-sm inline-flex items-center justify-center gap-1.5">
                                <span>Daftar Lomba</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center max-w-xl mx-auto shadow-sm">
            <h3 class="text-sm font-bold text-slate-900">Belum Ada Informasi Kompetisi</h3>
            <p class="text-xs text-slate-500 mt-1">Tidak ada ajang kompetisi yang sesuai dengan kriteria filter saat ini.</p>
        </div>
    <?php endif; ?>

</main>
