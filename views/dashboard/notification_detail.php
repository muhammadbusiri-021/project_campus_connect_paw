<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-15: RINCIAN NOTIFIKASI
 * ============================================================================
 * Tampilan detail pesan pemberitahuan sistem dan tombol aksi langsung.
 */
?>
<main class="flex-1 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <div class="mb-6">
        <a href="<?= BASE_URL ?>/index.php?page=notifications" 
           class="text-xs text-slate-500 hover:text-slate-900 transition inline-flex items-center gap-1.5 font-medium">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali ke Pusat Pemberitahuan</span>
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <!-- Header Rincian -->
        <div class="pb-5 mb-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase">
                        Terbaca
                    </span>
                    <span class="text-xs text-slate-400">&bull;</span>
                    <span class="text-xs text-slate-500">
                        <?= date('l, d F Y - H:i', strtotime($notification['created_at'])) ?> WIB
                    </span>
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 leading-snug">
                    <?= Security::e($notification['title']) ?>
                </h1>
            </div>
        </div>

        <!-- Isi Pesan Notifikasi -->
        <div class="py-4 text-sm text-slate-700 leading-relaxed space-y-4">
            <p>
                <?= nl2br(Security::e($notification['message'])) ?>
            </p>
        </div>

        <!-- Tindakan Terkait -->
        <?php if (!empty($notification['link_url'])): ?>
            <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-500">Terdapat halaman tindak lanjut untuk pengumuman ini:</span>
                <a href="<?= Security::e($notification['link_url']) ?>" 
                   class="px-4 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition inline-flex items-center gap-2 shadow-sm">
                    <span>Buka Halaman Terkait</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        <?php endif; ?>
    </div>

</main>
