<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-38: DIVISI & KATEGORI KOMPETISI MAHASISWA
 * ============================================================================
 * Pengelompokan ajang lomba berdasarkan rumpun minat dan disiplin keilmuan.
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Divisi Lomba -->
    <div class="pb-6 mb-8 border-b border-slate-200">
        <a href="<?= BASE_URL ?>/index.php?page=competitions" class="text-xs text-slate-500 hover:text-slate-900 transition inline-flex items-center gap-1 mb-2">
            &larr; Kembali ke Direktori Kompetisi
        </a>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
            Divisi & Cabang Lomba Mahasiswa
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Eksplorasi kompetisi akademik dan non-akademik berdasarkan bidang keahlian tim Anda.
        </p>
    </div>

    <!-- Grid Kartu Kategori Lomba -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($categories as $cat): 
            $count = (int)$cat['total_count'];
            $nearest = strtotime($cat['nearest_deadline']);
        ?>
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between hover:border-slate-300 transition">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-800 flex items-center justify-center text-lg mb-4">
                        <i class="fa-solid fa-trophy"></i>
                    </div>

                    <h2 class="text-base font-bold text-slate-900 leading-snug">
                        <?= Security::e($cat['category']) ?>
                    </h2>

                    <p class="text-xs text-slate-500 mt-2">
                        Tenggat terdekat: <strong class="text-slate-800"><?= date('d F Y', $nearest) ?></strong>
                    </p>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500 font-medium"><?= $count ?> Kompetisi Aktif</span>
                    <a href="<?= BASE_URL ?>/index.php?page=competitions&category=<?= urlencode($cat['category']) ?>" 
                       class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white font-medium rounded-lg transition shadow-sm">
                        Jelajahi &rarr;
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</main>
