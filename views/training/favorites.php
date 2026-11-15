<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-40: FAVORIT PELATIHAN & KOMPETISI SAYA
 * ============================================================================
 * Daftar program pelatihan dan ajang lomba yang disimpan oleh mahasiswa UTM.
 * Standar Desain: Dicoding Dark Slate (#2d3e50).
 */

$hasFavorites = (!empty($favoriteTrainings) || !empty($favoriteCompetitions));
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Favorit -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-6 mb-8 border-b border-slate-200/80 gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-blue-700 bg-blue-50 px-2 py-0.5 rounded">
                    Koleksi Pribadi
                </span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs text-slate-500">Universitas Trunojoyo Madura</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                Favorit Pelatihan &amp; Kompetisi
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                Koleksi program bimbingan teknis dan kompetisi prestasi yang Anda tandai.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="<?= BASE_URL ?>/index.php?page=training" 
               class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition inline-flex items-center gap-2 shadow-xs">
                <i class="fa-solid fa-graduation-cap text-slate-400"></i>
                <span>Cari Pelatihan</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=competitions" 
               class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition inline-flex items-center gap-2 shadow-xs">
                <i class="fa-solid fa-trophy text-slate-400"></i>
                <span>Cari Lomba</span>
            </a>
        </div>
    </div>

    <?php if ($hasFavorites): ?>
        <div class="space-y-8">
            
            <!-- Seksi 1: Pelatihan Favorit -->
            <?php if (!empty($favoriteTrainings)): ?>
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-graduation-cap text-emerald-600"></i> Pelatihan Disimpan (<?= count($favoriteTrainings) ?>)
                        </h2>
                    </div>

                    <div class="divide-y divide-slate-100">
                        <?php foreach ($favoriteTrainings as $trn): ?>
                            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="px-2.5 py-0.5 text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded uppercase">
                                            Status: <?= Security::e($trn['status']) ?>
                                        </span>
                                        <span class="text-xs text-slate-400">&bull;</span>
                                        <span class="text-xs text-slate-500 font-mono">Mulai: <?= date('d M Y', strtotime($trn['start_date'])) ?></span>
                                    </div>

                                    <h3 class="text-sm font-bold text-slate-900 leading-snug">
                                        <a href="<?= BASE_URL ?>/index.php?page=training-detail&id=<?= $trn['id'] ?>" class="hover:text-blue-600 transition">
                                            <?= Security::e($trn['title']) ?>
                                        </a>
                                    </h3>

                                    <p class="text-xs text-slate-500 mt-1">
                                        Instruktur: <?= Security::e($trn['instructor']) ?> &bull; Kuota: <?= (int)$trn['quota'] ?> Peserta
                                    </p>
                                </div>

                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <form method="POST" action="<?= BASE_URL ?>/index.php?page=toggle-bookmark">
                                        <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                                        <input type="hidden" name="item_type" value="training">
                                        <input type="hidden" name="item_id" value="<?= (int)$trn['id'] ?>">
                                        <input type="hidden" name="redirect_url" value="<?= BASE_URL ?>/index.php?page=favorites">
                                        <button type="submit" title="Hapus dari favorit" class="p-2 text-slate-400 hover:text-rose-600 transition text-xs">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>

                                    <a href="<?= BASE_URL ?>/index.php?page=training-detail&id=<?= $trn['id'] ?>" 
                                       class="px-3.5 py-1.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm">
                                        Detail Kelas
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Seksi 2: Kompetisi Favorit -->
            <?php if (!empty($favoriteCompetitions)): ?>
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-trophy text-amber-600"></i> Kompetisi Disimpan (<?= count($favoriteCompetitions) ?>)
                        </h2>
                    </div>

                    <div class="divide-y divide-slate-100">
                        <?php foreach ($favoriteCompetitions as $cmp): 
                            $deadlineTime = strtotime($cmp['deadline']);
                            $diffDays = ceil(($deadlineTime - time()) / 86400);
                        ?>
                            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="px-2.5 py-0.5 text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 rounded uppercase">
                                            <?= Security::e($cmp['category']) ?>
                                        </span>
                                        <span class="text-xs text-slate-400">&bull;</span>
                                        <span class="text-xs font-semibold text-rose-600">
                                            Tenggat: <?= date('d M Y', $deadlineTime) ?> (<?= $diffDays ?> hari tersisa)
                                        </span>
                                    </div>

                                    <h3 class="text-sm font-bold text-slate-900 leading-snug">
                                        <a href="<?= BASE_URL ?>/index.php?page=competition-detail&id=<?= $cmp['id'] ?>" class="hover:text-blue-600 transition">
                                            <?= Security::e($cmp['title']) ?>
                                        </a>
                                    </h3>

                                    <p class="text-xs text-slate-500 mt-1">
                                        Penyelenggara: <?= Security::e($cmp['organizer']) ?>
                                    </p>
                                </div>

                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <form method="POST" action="<?= BASE_URL ?>/index.php?page=toggle-bookmark">
                                        <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                                        <input type="hidden" name="item_type" value="competition">
                                        <input type="hidden" name="item_id" value="<?= (int)$cmp['id'] ?>">
                                        <input type="hidden" name="redirect_url" value="<?= BASE_URL ?>/index.php?page=favorites">
                                        <button type="submit" title="Hapus dari favorit" class="p-2 text-slate-400 hover:text-rose-600 transition text-xs">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>

                                    <a href="<?= BASE_URL ?>/index.php?page=competition-detail&id=<?= $cmp['id'] ?>" 
                                       class="px-3.5 py-1.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm">
                                        Lihat Panduan
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    <?php else: ?>
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center max-w-xl mx-auto shadow-sm">
            <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                <i class="fa-regular fa-bookmark text-base"></i>
            </div>
            <h3 class="text-sm font-bold text-slate-900">Belum Ada Favorit Disimpan</h3>
            <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto leading-relaxed">
                Anda dapat menandai kelas pelatihan atau ajang lomba yang menarik untuk ditinjau kemudian melalui tombol simpan.
            </p>
        </div>
    <?php endif; ?>

</main>
