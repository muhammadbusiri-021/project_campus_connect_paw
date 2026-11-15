<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-34: JADWAL KELAS PELATIHAN MAHASISWA
 * ============================================================================
 * Linimasa sesi pelatihan aktif yang diikuti oleh mahasiswa UTM.
 * Standar Desain: Dicoding Dark Slate (#2d3e50).
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Jadwal -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-6 mb-8 border-b border-slate-200/80 gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-blue-700 bg-blue-50 px-2 py-0.5 rounded">
                    Jadwal Belajar
                </span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs text-slate-500">Universitas Trunojoyo Madura</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Jadwal Kelas Pelatihan Saya
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                Pantau linimasa sesi pembelajaran aktif dan akses materi bimbingan teknis terstruktur.
            </p>
        </div>

        <a href="<?= BASE_URL ?>/index.php?page=training" 
           class="px-3.5 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
            <i class="fa-solid fa-plus text-slate-300"></i>
            <span>Daftar Pelatihan Lain</span>
        </a>
    </div>

    <!-- Daftar Kelas Terdaftar -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900">
                Program Pelatihan Diikuti (<?= count($enrolledTrainings) ?> Program)
            </h2>
        </div>

        <?php if (!empty($enrolledTrainings)): ?>
            <div class="divide-y divide-slate-100">
                <?php foreach ($enrolledTrainings as $item): 
                    $startDate = strtotime($item['start_date']);
                    $endDate = strtotime($item['end_date']);
                    $status = $item['status'];

                    $statusBadge = 'bg-blue-50 text-blue-700 border-blue-200';
                    $statusLabel = 'Aktif Mengikuti';

                    if ($status === 'completed') {
                        $statusBadge = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                        $statusLabel = 'Selesai & Bersertifikat';
                    } elseif ($status === 'dropped') {
                        $statusBadge = 'bg-slate-100 text-slate-600 border-slate-200';
                        $statusLabel = 'Berhenti';
                    }
                ?>
                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="px-2.5 py-0.5 text-[10px] font-bold rounded uppercase border <?= $statusBadge ?>">
                                    <?= $statusLabel ?>
                                </span>
                                <span class="text-xs text-slate-400">&bull;</span>
                                <span class="text-xs text-slate-500 font-mono">Terdaftar: <?= date('d M Y', strtotime($item['enrolled_at'])) ?></span>
                            </div>

                            <h3 class="text-sm sm:text-base font-bold text-slate-900 leading-snug">
                                <a href="<?= BASE_URL ?>/index.php?page=training-detail&id=<?= $item['training_id'] ?>" class="hover:text-blue-600 transition">
                                    <?= Security::e($item['title']) ?>
                                </a>
                            </h3>

                            <p class="text-xs text-slate-500 mt-1 flex flex-wrap items-center gap-3">
                                <span><i class="fa-solid fa-chalkboard-user text-slate-400 mr-1.5"></i><?= Security::e($item['instructor']) ?></span>
                                <span class="text-slate-300">&bull;</span>
                                <span><i class="fa-regular fa-calendar text-slate-400 mr-1.5"></i><?= date('d M', $startDate) ?> s/d <?= date('d M Y', $endDate) ?></span>
                            </p>
                        </div>

                        <div class="flex items-center gap-2 flex-shrink-0">
                            <a href="<?= BASE_URL ?>/index.php?page=training-material&id=<?= $item['training_id'] ?>" 
                               class="px-3.5 py-1.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-file-pdf text-xs"></i>
                                <span>Modul Silabus</span>
                            </a>

                            <a href="<?= BASE_URL ?>/index.php?page=training-detail&id=<?= $item['training_id'] ?>" 
                               class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition shadow-xs">
                                Detail
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid fa-graduation-cap text-base"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Belum Ada Pelatihan Diikuti</h3>
                <p class="text-xs text-slate-500 mt-1">Jelajahi katalog pelatihan untuk mendaftarkan diri pada program bimbingan teknis yang sesuai.</p>
            </div>
        <?php endif; ?>
    </div>

</main>
