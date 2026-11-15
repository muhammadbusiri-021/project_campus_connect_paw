<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-39: LINIMASA TENGGAT WAKTU KOMPETISI
 * ============================================================================
 * Pemantauan batas waktu penutupan proposal dan berkas administrasi lomba UTM.
 * Standar Desain: Dicoding Dark Slate (#2d3e50).
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Tenggat Waktu -->
    <div class="pb-6 mb-8 border-b border-slate-200/80">
        <a href="<?= BASE_URL ?>/index.php?page=competitions" class="text-xs text-slate-500 hover:text-slate-900 transition inline-flex items-center gap-1.5 mb-2 font-medium">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali ke Direktori Kompetisi</span>
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Linimasa Tenggat Waktu (Deadlines)
        </h1>
        <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
            Urutan batas akhir pendaftaran kompetisi mendatang untuk membantu manajemen waktu pengumpulan karya delegasi UTM.
        </p>
    </div>

    <!-- Linimasa Daftar Tenggat Waktu -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900">
                Kompetisi Mendatang (<?= count($competitions) ?> Lomba Aktif)
            </h2>
        </div>

        <?php if (!empty($competitions)): ?>
            <div class="divide-y divide-slate-100">
                <?php foreach ($competitions as $cmp): 
                    $deadlineTime = strtotime($cmp['deadline']);
                    $now = time();
                    $diffDays = ceil(($deadlineTime - $now) / 86400);
                    $isUrgent = ($diffDays <= 7);
                ?>
                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                        <div class="flex items-start gap-4">
                            <!-- Kotak Tanggal Tenggat -->
                            <div class="w-14 h-14 rounded-xl <?= $isUrgent ? 'bg-rose-50 border-rose-200 text-rose-700' : 'bg-slate-100 border-slate-200 text-slate-800' ?> border flex flex-col items-center justify-center flex-shrink-0 text-center shadow-xs">
                                <span class="text-[10px] font-bold uppercase leading-none"><?= date('M', $deadlineTime) ?></span>
                                <span class="text-lg font-black leading-tight mt-0.5"><?= date('d', $deadlineTime) ?></span>
                                <span class="text-[9px] leading-none text-slate-500"><?= date('Y', $deadlineTime) ?></span>
                            </div>

                            <!-- Detail Lomba -->
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="px-2.5 py-0.5 text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 rounded uppercase">
                                        <?= Security::e($cmp['category']) ?>
                                    </span>
                                    <span class="text-xs text-slate-400">&bull;</span>
                                    <span class="text-xs font-semibold <?= $isUrgent ? 'text-rose-600' : 'text-slate-500' ?>">
                                        <?= $diffDays > 0 ? ($diffDays . ' Hari Tersisa') : 'Hari Terakhir' ?>
                                    </span>
                                </div>

                                <h3 class="text-sm sm:text-base font-bold text-slate-900 truncate">
                                    <a href="<?= BASE_URL ?>/index.php?page=competition-detail&id=<?= $cmp['id'] ?>" class="hover:text-blue-600 transition">
                                        <?= Security::e($cmp['title']) ?>
                                    </a>
                                </h3>

                                <p class="text-xs text-slate-500 mt-1">
                                    Penyelenggara: <?= Security::e($cmp['organizer']) ?>
                                </p>
                            </div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex items-center gap-2 flex-shrink-0 self-start sm:self-center pl-18 sm:pl-0">
                            <a href="<?= BASE_URL ?>/index.php?page=competition-detail&id=<?= $cmp['id'] ?>" 
                               class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition shadow-xs">
                                Panduan
                            </a>
                            <a href="<?= Security::e($cmp['registration_url']) ?>" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="px-3.5 py-1.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-1.5">
                                <span>Portal Lomba</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-12 text-center text-xs text-slate-500">
                Tidak ada tenggat waktu kompetisi dalam waktu dekat.
            </div>
        <?php endif; ?>
    </div>

</main>
