<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-23: KATEGORI KEGIATAN AKADEMIK
 * ============================================================================
 * Eksplorasi direktori acara berdasarkan klasifikasi rumpun keilmuan dan minat.
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Kategori -->
    <div class="pb-6 mb-8 border-b border-slate-200">
        <a href="<?= BASE_URL ?>/index.php?page=events" class="text-xs text-slate-500 hover:text-slate-900 transition inline-flex items-center gap-1 mb-2">
            &larr; Kembali ke Katalog Kegiatan
        </a>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
            Rumpun Kategori Kegiatan
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Temukan agenda acara dan seminar kampus yang sesuai dengan bidang studi dan minat pengembangan diri Anda.
        </p>
    </div>

    <!-- Grid Kartu Kategori -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($categories as $cat): 
            $iconClass = !empty($cat['icon']) ? $cat['icon'] : 'fa-shapes';
            $count = (int)$cat['total_events'];
        ?>
            <a href="<?= BASE_URL ?>/index.php?page=events&category=<?= $cat['id'] ?>" 
               class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:border-slate-300 hover:shadow-md transition flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center text-lg mb-4 group-hover:bg-slate-900 group-hover:text-white transition">
                        <i class="fa-solid <?= Security::e($iconClass) ?>"></i>
                    </div>

                    <h2 class="text-base font-bold text-slate-900 leading-snug">
                        <?= Security::e($cat['name']) ?>
                    </h2>

                    <p class="text-xs text-slate-500 mt-1 font-mono">
                        <?= Security::e($cat['slug']) ?>
                    </p>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500 font-medium"><?= $count ?> Kegiatan Aktif</span>
                    <span class="text-slate-900 font-semibold group-hover:translate-x-1 transition-transform inline-block">
                        &rarr;
                    </span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>

</main>
