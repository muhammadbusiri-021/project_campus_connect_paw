<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-21: KATALOG UTAMA ACARA KAMPUS
 * ============================================================================
 * Menampilkan daftar kegiatan akademik terverifikasi dengan informasi kuota transparan.
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Katalog Event -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between pb-6 mb-8 border-b border-slate-200 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Agenda Kegiatan & Seminar Kampus
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Jelajahi konferensi akademik, seminar nasional, dan pameran karya mahasiswa.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="<?= BASE_URL ?>/index.php?page=event-search" 
               class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition inline-flex items-center gap-2">
                <i class="fa-solid fa-magnifying-glass text-slate-400"></i>
                <span>Cari Acara</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=event-filter" 
               class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition inline-flex items-center gap-2">
                <i class="fa-solid fa-sliders text-slate-400"></i>
                <span>Filter Lanjutan</span>
            </a>
            <?php if (Auth::check()): ?>
                <a href="<?= BASE_URL ?>/index.php?page=my-events" 
                   class="px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium rounded-lg transition shadow-sm inline-flex items-center gap-2">
                    <i class="fa-solid fa-ticket text-slate-300"></i>
                    <span>Tiket Saya</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filter Tab Kategori Cepat -->
    <div class="flex flex-wrap items-center gap-2 mb-8 text-xs">
        <a href="<?= BASE_URL ?>/index.php?page=events" 
           class="px-3.5 py-1.5 rounded-full transition <?= empty($categoryId) ? 'bg-[#2d3e50] text-white font-semibold shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
            Semua Rumpun
        </a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= BASE_URL ?>/index.php?page=events&category=<?= $cat['id'] ?>" 
               class="px-3.5 py-1.5 rounded-full transition <?= $categoryId === (int)$cat['id'] ? 'bg-[#2d3e50] text-white font-semibold shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                <?= Security::e($cat['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Grid Kartu Acara Kampus -->
    <?php if (!empty($events)): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($events as $evt): 
                $startDate = strtotime($evt['start_date']);
                $dateFormatted = date('d M Y', $startDate);
                $timeFormatted = date('H:i', $startDate) . ' WIB';

                $quota = (int)$evt['quota'];
                $registered = (int)$evt['registered_count'];
                $remaining = max(0, $quota - $registered);
                $isFull = ($remaining === 0);

                $price = (float)$evt['price'];
                $isFree = ($price <= 0);
            ?>
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm flex flex-col justify-between hover:border-slate-300 hover:shadow-md transition">
                    <div>
                        <!-- Header Kartu: Kategori & Status Format -->
                        <div class="p-5 pb-3 flex items-center justify-between gap-2 border-b border-slate-100">
                            <span class="px-2 py-0.5 text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200 rounded uppercase">
                                <?= Security::e($evt['category_name'] ?? 'Akademik') ?>
                            </span>

                            <span class="text-[11px] font-medium text-slate-500">
                                <?= (int)$evt['is_online'] === 1 ? '<i class="fa-solid fa-video text-slate-400 mr-1"></i>Daring' : '<i class="fa-solid fa-location-dot text-slate-400 mr-1"></i>Luring' ?>
                            </span>
                        </div>

                        <!-- Isi Konten Kartu -->
                        <div class="p-5">
                            <h2 class="text-base font-bold text-slate-900 leading-snug line-clamp-2">
                                <a href="<?= BASE_URL ?>/index.php?page=event-detail&id=<?= $evt['id'] ?>" class="hover:text-slate-700 transition">
                                    <?= Security::e($evt['title']) ?>
                                </a>
                            </h2>

                            <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed">
                                <?= Security::e($evt['description']) ?>
                            </p>

                            <!-- Informasi Tanggal & Pemateri -->
                            <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-600 space-y-1.5">
                                <div class="flex items-center gap-2">
                                    <i class="fa-regular fa-calendar text-slate-400 w-4"></i>
                                    <span><?= $dateFormatted ?> &bull; <?= $timeFormatted ?></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-user-tie text-slate-400 w-4"></i>
                                    <span class="truncate"><?= Security::e($evt['speaker']) ?></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-building text-slate-400 w-4"></i>
                                    <span class="truncate"><?= Security::e($evt['location']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Kartu: Sisa Kuota & Tombol Aksi -->
                    <div class="p-5 pt-0">
                        <div class="py-2.5 border-t border-slate-100 text-xs mb-3">
                            <div class="flex items-center justify-between mb-1.5">
                                <div>
                                    <span class="text-slate-400 block text-[10px] uppercase font-semibold">Biaya</span>
                                    <span class="font-bold text-slate-900"><?= $isFree ? 'Gratis' : ('Rp ' . number_format($price, 0, ',', '.')) ?></span>
                                </div>

                                <div class="text-right">
                                    <span class="text-slate-400 block text-[10px] uppercase font-semibold">Sisa Kuota</span>
                                    <span class="font-semibold <?= $isFull ? 'text-rose-600' : 'text-slate-900' ?>">
                                        <?= $isFull ? 'Kuota Penuh' : ($remaining . ' Kursi') ?>
                                    </span>
                                </div>
                            </div>
                            <!-- Bilah Progres Kuota ala Dicoding -->
                            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                <?php $pct = $quota > 0 ? min(100, round(($registered / $quota) * 100)) : 100; ?>
                                <div class="h-full rounded-full <?= $isFull ? 'bg-rose-500' : ($pct > 80 ? 'bg-amber-500' : 'bg-[#2d3e50]') ?>" style="width: <?= $pct ?>%"></div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="<?= BASE_URL ?>/index.php?page=event-detail&id=<?= $evt['id'] ?>" 
                               class="flex-1 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg text-center transition">
                                Rincian
                            </a>

                            <?php if (Auth::isAdmin()): ?>
                                <a href="<?= BASE_URL ?>/index.php?page=admin-events" 
                                   class="flex-1 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-lg text-center transition shadow-sm">
                                    Kelola Event
                                </a>
                            <?php elseif (!$isFull): ?>
                                <a href="<?= BASE_URL ?>/index.php?page=event-register&id=<?= $evt['id'] ?>" 
                                   class="flex-1 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg text-center transition shadow-sm">
                                    Daftar Tiket
                                </a>
                            <?php else: ?>
                                <button disabled 
                                        class="flex-1 py-2 bg-slate-100 text-slate-400 border border-slate-200 text-xs font-medium rounded-lg text-center cursor-not-allowed">
                                    Penuh
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center max-w-xl mx-auto">
            <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                <i class="fa-regular fa-calendar-xmark text-base"></i>
            </div>
            <h3 class="text-sm font-bold text-slate-900">Belum Ada Kegiatan Dipublikasikan</h3>
            <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto leading-relaxed">
                Tidak ada kegiatan yang sesuai dengan kriteria kategori atau pencarian yang dipilih saat ini.
            </p>
            <div class="mt-4">
                <a href="<?= BASE_URL ?>/index.php?page=events" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium rounded-lg transition inline-block">
                    Tampilkan Semua Kegiatan
                </a>
            </div>
        </div>
    <?php endif; ?>

</main>
