<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-31: KATALOG PELATIHAN BERSERTIFIKAT
 * ============================================================================
 * Menampilkan daftar program workshop, bootcamp, dan sertifikasi praktis mahasiswa.
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Katalog Pelatihan -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between pb-6 mb-8 border-b border-slate-200 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Program Pelatihan & Sertifikasi
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Kembangkan keterampilan industri melalui kelas bimbingan terstruktur dan sertifikasi kompetensi.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="<?= BASE_URL ?>/index.php?page=competitions" 
               class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition inline-flex items-center gap-2">
                <i class="fa-solid fa-trophy text-slate-400"></i>
                <span>Direktori Lomba</span>
            </a>
            <?php if (Auth::check()): ?>
                <a href="<?= BASE_URL ?>/index.php?page=training-schedule" 
                   class="px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium rounded-lg transition shadow-sm inline-flex items-center gap-2">
                    <i class="fa-solid fa-calendar-days text-slate-300"></i>
                    <span>Jadwal Kelas Saya</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filter Status & Form Pencarian -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <!-- Tab Filter Status -->
        <div class="flex items-center gap-2 text-xs">
            <a href="<?= BASE_URL ?>/index.php?page=training&status=all" 
               class="px-3.5 py-1.5 rounded-full transition <?= $status === 'all' ? 'bg-slate-900 text-white font-medium shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                Semua Status
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=training&status=open" 
               class="px-3.5 py-1.5 rounded-full transition <?= $status === 'open' ? 'bg-slate-900 text-white font-medium shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                Pendaftaran Buka
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=training&status=ongoing" 
               class="px-3.5 py-1.5 rounded-full transition <?= $status === 'ongoing' ? 'bg-slate-900 text-white font-medium shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                Sedang Berjalan
            </a>
        </div>

        <!-- Form Pencarian Singkat -->
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="flex items-center w-full sm:w-72">
            <input type="hidden" name="page" value="training">
            <input type="hidden" name="status" value="<?= Security::e($status) ?>">
            <div class="relative w-full">
                <input type="text" 
                       name="q" 
                       value="<?= Security::e($search) ?>" 
                       placeholder="Cari materi atau instruktur..." 
                       class="w-full pl-9 pr-14 py-1.5 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:ring-2 focus:ring-slate-900 outline-none">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-2 text-slate-400 text-xs"></i>
                <button type="submit" class="absolute right-1 top-1 px-2 py-0.5 bg-slate-900 text-white text-[10px] font-medium rounded transition">
                    Cari
                </button>
            </div>
        </form>
    </div>

    <!-- Grid Kartu Pelatihan -->
    <?php if (!empty($trainings)): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($trainings as $trn): 
                $startDate = strtotime($trn['start_date']);
                $endDate = strtotime($trn['end_date']);
                
                $quota = (int)$trn['quota'];
                $enrolled = (int)$trn['enrolled_count'];
                $remaining = max(0, $quota - $enrolled);
                $isFull = ($remaining === 0);

                $trnStatus = $trn['status'];
                $badgeStyle = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                $badgeText = 'Pendaftaran Buka';

                if ($trnStatus === 'ongoing') {
                    $badgeStyle = 'bg-blue-50 text-blue-700 border-blue-200';
                    $badgeText = 'Kelas Berjalan';
                } elseif ($trnStatus === 'completed') {
                    $badgeStyle = 'bg-slate-100 text-slate-600 border-slate-200';
                    $badgeText = 'Selesai';
                }
            ?>
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm flex flex-col justify-between hover:border-slate-300 hover:shadow-md transition">
                    <div>
                        <!-- Header Kartu -->
                        <div class="p-5 pb-3 flex items-center justify-between gap-2 border-b border-slate-100">
                            <span class="px-2 py-0.5 text-[10px] font-semibold rounded uppercase border <?= $badgeStyle ?>">
                                <?= $badgeText ?>
                            </span>

                            <span class="text-[11px] text-slate-500 font-mono">
                                Kuota: <?= $enrolled ?>/<?= $quota ?>
                            </span>
                        </div>

                        <!-- Konten Utama -->
                        <div class="p-5">
                            <h2 class="text-base font-bold text-slate-900 leading-snug line-clamp-2">
                                <a href="<?= BASE_URL ?>/index.php?page=training-detail&id=<?= $trn['id'] ?>" class="hover:text-slate-700 transition">
                                    <?= Security::e($trn['title']) ?>
                                </a>
                            </h2>

                            <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed">
                                <?= Security::e($trn['description']) ?>
                            </p>

                            <!-- Informasi Instruktur & Tanggal -->
                            <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-600 space-y-1.5">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-chalkboard-user text-slate-400 w-4"></i>
                                    <span class="truncate"><?= Security::e($trn['instructor']) ?></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fa-regular fa-calendar text-slate-400 w-4"></i>
                                    <span><?= date('d M', $startDate) ?> &ndash; <?= date('d M Y', $endDate) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Kartu -->
                    <div class="p-5 pt-0">
                        <div class="pt-3 border-t border-slate-100 flex items-center gap-2">
                            <a href="<?= BASE_URL ?>/index.php?page=training-detail&id=<?= $trn['id'] ?>" 
                               class="flex-1 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg text-center transition">
                                Rincian Silabus
                            </a>

                            <?php if ($trnStatus === 'open' && !$isFull): ?>
                                <a href="<?= BASE_URL ?>/index.php?page=training-register&id=<?= $trn['id'] ?>" 
                                   class="flex-1 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium rounded-lg text-center transition shadow-sm">
                                    Daftar Kelas
                                </a>
                            <?php else: ?>
                                <button disabled 
                                        class="flex-1 py-2 bg-slate-100 text-slate-400 border border-slate-200 text-xs font-medium rounded-lg text-center cursor-not-allowed">
                                    <?= $isFull ? 'Penuh' : 'Ditutup' ?>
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
                <i class="fa-regular fa-folder-open text-base"></i>
            </div>
            <h3 class="text-sm font-bold text-slate-900">Belum Ada Program Pelatihan</h3>
            <p class="text-xs text-slate-500 mt-1">Tidak ada program pelatihan yang sesuai dengan kriteria filter saat ini.</p>
        </div>
    <?php endif; ?>

</main>
