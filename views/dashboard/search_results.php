<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-13: HASIL PENCARIAN TERPADU
 * ============================================================================
 * Menampilkan hasil pencarian multi-kategori dengan filter interaktif.
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Hasil Pencarian & Form Filter Cepat -->
    <div class="pb-6 mb-8 border-b border-slate-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <a href="<?= BASE_URL ?>/index.php?page=search" class="text-xs text-slate-500 hover:text-slate-900 transition inline-flex items-center gap-1 mb-2">
                    Kembali ke Pusat Pencarian
                </a>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                    Hasil Pencarian: &ldquo;<?= Security::e($q) ?>&rdquo;
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Ditemukan <span class="font-semibold text-slate-900"><?= $totalResults ?></span> entri yang relevan dengan kriteria Anda.
                </p>
            </div>

            <!-- Form Pencarian Ulang Mini -->
            <form method="GET" action="<?= BASE_URL ?>/index.php" class="w-full md:w-80 flex items-center">
                <input type="hidden" name="page" value="search_results">
                <input type="hidden" name="type" value="<?= Security::e($type) ?>">
                <div class="relative w-full">
                    <input type="text" 
                           name="q" 
                           value="<?= Security::e($q) ?>" 
                           placeholder="Ubah kata kunci..." 
                           class="w-full pl-9 pr-16 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                    <button type="submit" class="absolute right-1 top-1 px-2.5 py-1 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-[11px] font-semibold rounded transition">
                        Cari
                    </button>
                </div>
            </form>
        </div>

        <!-- Filter Tab Kategori -->
        <div class="flex flex-wrap items-center gap-2 mt-6 text-xs">
            <a href="<?= BASE_URL ?>/index.php?page=search_results&q=<?= urlencode($q) ?>&type=all" 
               class="px-3.5 py-1.5 rounded-full transition <?= $type === 'all' ? 'bg-[#2d3e50] text-white font-semibold shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                Semua Kategori (<?= $totalResults ?>)
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=search_results&q=<?= urlencode($q) ?>&type=event" 
               class="px-3.5 py-1.5 rounded-full transition <?= $type === 'event' ? 'bg-[#2d3e50] text-white font-semibold shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                Event (<?= count($results['events']) ?>)
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=search_results&q=<?= urlencode($q) ?>&type=training" 
               class="px-3.5 py-1.5 rounded-full transition <?= $type === 'training' ? 'bg-[#2d3e50] text-white font-semibold shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                Pelatihan (<?= count($results['trainings']) ?>)
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=search_results&q=<?= urlencode($q) ?>&type=competition" 
               class="px-3.5 py-1.5 rounded-full transition <?= $type === 'competition' ? 'bg-[#2d3e50] text-white font-semibold shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                Kompetisi (<?= count($results['competitions']) ?>)
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=search_results&q=<?= urlencode($q) ?>&type=scholarship" 
               class="px-3.5 py-1.5 rounded-full transition <?= $type === 'scholarship' ? 'bg-[#2d3e50] text-white font-semibold shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                Beasiswa (<?= count($results['scholarships']) ?>)
            </a>
        </div>
    </div>

    <!-- Konten Hasil Berdasarkan Tab Kategori -->
    <?php if ($totalResults === 0): ?>
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center max-w-xl mx-auto">
            <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-magnifying-glass text-base"></i>
            </div>
            <h2 class="text-base font-bold text-slate-900">Tidak ada hasil yang cocok</h2>
            <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto leading-relaxed">
                Kami tidak menemukan kegiatan atau beasiswa dengan kata kunci &ldquo;<?= Security::e($q) ?>&rdquo;. Coba gunakan kata kunci umum lainnya.
            </p>
            <div class="mt-6 flex justify-center gap-3">
                <a href="<?= BASE_URL ?>/index.php?page=search" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium rounded-lg transition">
                    Kembali ke Pencarian
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="space-y-8">
            
            <!-- Hasil: Event Kampus -->
            <?php if (!empty($results['events'])): ?>
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-4 sm:p-5 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-ticket text-blue-600"></i> Event Kampus (<?= count($results['events']) ?>)
                        </h2>
                    </div>
                    <div class="divide-y divide-slate-100">
                        <?php foreach ($results['events'] as $evt): ?>
                            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="px-2 py-0.5 text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200 rounded uppercase">
                                            <?= Security::e($evt['category_name'] ?? 'Akademik') ?>
                                        </span>
                                        <span class="text-xs text-slate-400">&bull;</span>
                                        <span class="text-xs text-slate-500"><?= date('d M Y, H:i', strtotime($evt['start_date'])) ?> WIB</span>
                                    </div>
                                    <h3 class="text-sm font-semibold text-slate-900">
                                        <a href="<?= BASE_URL ?>/index.php?page=events" class="hover:text-slate-700 transition">
                                            <?= Security::e($evt['title']) ?>
                                        </a>
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-1">
                                        <?= Security::e($evt['description']) ?>
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <a href="<?= BASE_URL ?>/index.php?page=events" class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition">
                                        Lihat Event
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Hasil: Pelatihan & Workshop -->
            <?php if (!empty($results['trainings'])): ?>
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-4 sm:p-5 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-graduation-cap text-emerald-600"></i> Pelatihan Bersertifikat (<?= count($results['trainings']) ?>)
                        </h2>
                    </div>
                    <div class="divide-y divide-slate-100">
                        <?php foreach ($results['trainings'] as $trn): ?>
                            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="px-2 py-0.5 text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded uppercase">
                                            Status: <?= Security::e($trn['status']) ?>
                                        </span>
                                        <span class="text-xs text-slate-400">&bull;</span>
                                        <span class="text-xs text-slate-500">Mulai: <?= date('d M Y', strtotime($trn['start_date'])) ?></span>
                                    </div>
                                    <h3 class="text-sm font-semibold text-slate-900">
                                        <a href="<?= BASE_URL ?>/index.php?page=training" class="hover:text-slate-700 transition">
                                            <?= Security::e($trn['title']) ?>
                                        </a>
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Instruktur: <?= Security::e($trn['instructor']) ?> &bull; Kuota: <?= (int)$trn['quota'] ?> Peserta
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <a href="<?= BASE_URL ?>/index.php?page=training" class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition">
                                        Lihat Pelatihan
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Hasil: Kompetisi Mahasiswa -->
            <?php if (!empty($results['competitions'])): ?>
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-4 sm:p-5 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-trophy text-amber-600"></i> Kompetisi Mahasiswa (<?= count($results['competitions']) ?>)
                        </h2>
                    </div>
                    <div class="divide-y divide-slate-100">
                        <?php foreach ($results['competitions'] as $cmp): ?>
                            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="px-2 py-0.5 text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200 rounded uppercase">
                                            <?= Security::e($cmp['category']) ?>
                                        </span>
                                        <span class="text-xs text-slate-400">&bull;</span>
                                        <span class="text-xs text-rose-600 font-medium">Batas: <?= date('d M Y', strtotime($cmp['deadline'])) ?></span>
                                    </div>
                                    <h3 class="text-sm font-semibold text-slate-900">
                                        <?= Security::e($cmp['title']) ?>
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Penyelenggara: <?= Security::e($cmp['organizer']) ?>
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <a href="<?= Security::e($cmp['registration_url']) ?>" target="_blank" rel="noopener noreferrer" 
                                       class="px-3.5 py-1.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition inline-flex items-center gap-1.5 shadow-sm">
                                        <span>Buka Panduan</span>
                                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Hasil: Beasiswa -->
            <?php if (!empty($results['scholarships'])): ?>
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-4 sm:p-5 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-award text-purple-600"></i> Program Beasiswa (<?= count($results['scholarships']) ?>)
                        </h2>
                    </div>
                    <div class="divide-y divide-slate-100">
                        <?php foreach ($results['scholarships'] as $sch): ?>
                            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="px-2 py-0.5 text-[10px] font-semibold bg-purple-50 text-purple-700 border border-purple-200 rounded uppercase">
                                            Min. IPK: <?= Security::e((string)$sch['min_gpa']) ?>
                                        </span>
                                        <span class="text-xs text-slate-400">&bull;</span>
                                        <span class="text-xs text-slate-500">Deadline: <?= date('d M Y', strtotime($sch['deadline'])) ?></span>
                                    </div>
                                    <h3 class="text-sm font-semibold text-slate-900">
                                        <?= Security::e($sch['title']) ?>
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Penyedia: <?= Security::e($sch['provider']) ?>
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <?php if (Auth::isAdmin()): ?>
                                        <a href="<?= BASE_URL ?>/index.php?page=admin-scholarships" 
                                           class="px-3.5 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-lg transition inline-flex items-center gap-1.5 shadow-sm">
                                            <i class="fa-solid fa-gear text-[10px]"></i>
                                            <span>Kelola Beasiswa</span>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= BASE_URL ?>/index.php?page=scholarship-detail&id=<?= (int)$sch['id'] ?>" 
                                           class="px-3.5 py-1.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition inline-flex items-center gap-1.5 shadow-sm">
                                            <span>Lihat Beasiswa</span>
                                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    <?php endif; ?>

</main>
