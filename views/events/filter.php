<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-25: FILTER LANJUTAN KEGIATAN KAMPUS
 * ============================================================================
 * Panel penyaringan multi-parameter berdasarkan format, biaya, dan kategori.
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Filter Lanjutan -->
    <div class="pb-6 mb-8 border-b border-slate-200">
        <a href="<?= BASE_URL ?>/index.php?page=events" class="text-xs text-slate-500 hover:text-slate-900 transition inline-flex items-center gap-1 mb-2">
            Kembali ke Katalog Kegiatan
        </a>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
            Filter Lanjutan Kegiatan
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Saring kegiatan akademik berdasarkan format pelaksanaan, skema biaya, dan rumpun keilmuan.
        </p>
    </div>

    <!-- Panel Form Filter Lanjutan -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm mb-8">
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-6 gap-4 items-end">
            <input type="hidden" name="page" value="event-filter">

            <!-- Filter Format Pelaksanaan -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Format Acara
                </label>
                <select name="format" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none">
                    <option value="all" <?= $format === 'all' ? 'selected' : '' ?>>Semua Format</option>
                    <option value="online" <?= $format === 'online' ? 'selected' : '' ?>>Daring (Online)</option>
                    <option value="offline" <?= $format === 'offline' ? 'selected' : '' ?>>Luring (Di Kampus)</option>
                </select>
            </div>

            <!-- Filter Skema Biaya -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Biaya Registrasi
                </label>
                <select name="price_type" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none">
                    <option value="all" <?= $priceType === 'all' ? 'selected' : '' ?>>Semua Biaya</option>
                    <option value="free" <?= $priceType === 'free' ? 'selected' : '' ?>>Gratis</option>
                    <option value="paid" <?= $priceType === 'paid' ? 'selected' : '' ?>>Berbayar</option>
                </select>
            </div>

            <!-- Filter Kategori Rumpun -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Rumpun Kategori
                </label>
                <select name="category_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none">
                    <option value="0">Semua Rumpun</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $categoryId === (int)$cat['id'] ? 'selected' : '' ?>>
                            <?= Security::e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Filter Tanggal Mulai -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Dari Tanggal
                </label>
                <input type="date" 
                       name="start_date" 
                       value="<?= Security::e($startDate ?? '') ?>" 
                       class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none">
            </div>

            <!-- Filter Tanggal Selesai -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Sampai Tanggal
                </label>
                <input type="date" 
                       name="end_date" 
                       value="<?= Security::e($endDate ?? '') ?>" 
                       class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none">
            </div>

            <!-- Tombol Terapkan Filter -->
            <div>
                <button type="submit" 
                        class="w-full py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center justify-center gap-2">
                    <i class="fa-solid fa-filter text-slate-300"></i>
                    <span>Terapkan</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Hasil Kegiatan Berdasarkan Filter -->
    <div class="mb-4 flex items-center justify-between text-xs text-slate-500">
        <span>Menampilkan <strong class="text-slate-900"><?= count($events) ?></strong> kegiatan sesuai kriteria filter.</span>
        <a href="<?= BASE_URL ?>/index.php?page=event-filter" class="text-slate-600 hover:text-slate-900 underline">
            Reset Filter
        </a>
    </div>

    <?php if (!empty($events)): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($events as $evt): 
                $startDate = strtotime($evt['start_date']);
                $dateFormatted = date('d M Y, H:i', $startDate);
                $isFree = ((float)$evt['price'] <= 0);
            ?>
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between hover:border-slate-300 transition">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="px-2 py-0.5 text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200 rounded uppercase">
                                <?= Security::e($evt['category_name'] ?? 'Akademik') ?>
                            </span>
                            <span class="text-[11px] font-medium text-slate-500">
                                <?= (int)$evt['is_online'] === 1 ? 'Daring' : 'Luring' ?>
                            </span>
                        </div>

                        <h2 class="text-sm font-bold text-slate-900 line-clamp-2">
                            <a href="<?= BASE_URL ?>/index.php?page=event-detail&id=<?= $evt['id'] ?>" class="hover:text-slate-700 transition">
                                <?= Security::e($evt['title']) ?>
                            </a>
                        </h2>

                        <div class="mt-3 text-xs text-slate-500 space-y-1">
                            <p><i class="fa-regular fa-calendar text-slate-400 mr-1.5"></i><?= $dateFormatted ?> WIB</p>
                            <p><i class="fa-solid fa-user-tie text-slate-400 mr-1.5"></i><?= Security::e($evt['speaker']) ?></p>
                            <p><i class="fa-solid fa-location-dot text-slate-400 mr-1.5"></i><?= Security::e($evt['location']) ?></p>
                        </div>
                    </div>

                    <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="font-bold text-slate-900"><?= $isFree ? 'Gratis' : ('Rp ' . number_format((float)$evt['price'], 0, ',', '.')) ?></span>
                        <a href="<?= BASE_URL ?>/index.php?page=event-detail&id=<?= $evt['id'] ?>" 
                           class="px-3 py-1.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white font-semibold rounded-lg transition shadow-sm">
                            Lihat Tiket
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center max-w-xl mx-auto">
            <h3 class="text-sm font-bold text-slate-900">Tidak ada kegiatan yang cocok</h3>
            <p class="text-xs text-slate-500 mt-1">Coba ubah kombinasi filter format atau biaya untuk melihat opsi kegiatan lainnya.</p>
        </div>
    <?php endif; ?>

</main>
