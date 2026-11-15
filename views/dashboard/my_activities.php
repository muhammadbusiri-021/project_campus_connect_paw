<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-18: SENTRALISASI AKTIVITAS SAYA
 * ============================================================================
 * Riwayat lengkap registrasi kegiatan seminar, workshop, dan kelas pelatihan.
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Aktivitas Saya -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-6 mb-6 border-b border-slate-200 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                Aktivitas & Partisipasi Saya
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Catatan terpusat tiket event terdaftar, kelas pelatihan aktif, dan status verifikasi presensi.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="<?= BASE_URL ?>/index.php?page=events" 
               class="px-3.5 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
                <i class="fa-solid fa-plus text-slate-300"></i>
                <span>Daftar Kegiatan Baru</span>
            </a>
        </div>
    </div>

    <!-- Filter Tab Kategori Aktivitas -->
    <div class="flex items-center gap-2 mb-6 text-xs">
        <a href="<?= BASE_URL ?>/index.php?page=my_activities&tab=all" 
           class="px-3.5 py-1.5 rounded-full transition <?= $tab === 'all' ? 'bg-[#2d3e50] text-white font-semibold shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
            Semua Aktivitas (<?= count($events) + count($trainings) ?>)
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=my_activities&tab=event" 
           class="px-3.5 py-1.5 rounded-full transition <?= $tab === 'event' ? 'bg-[#2d3e50] text-white font-semibold shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
            Event Terdaftar (<?= count($events) ?>)
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=my_activities&tab=training" 
           class="px-3.5 py-1.5 rounded-full transition <?= $tab === 'training' ? 'bg-[#2d3e50] text-white font-semibold shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
            Pelatihan Diikuti (<?= count($trainings) ?>)
        </a>
    </div>

    <div class="space-y-8">
        
        <!-- Seksi 1: Event Terdaftar -->
        <?php if ($tab === 'all' || $tab === 'event'): ?>
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-4 sm:p-5 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-ticket text-blue-600"></i> Tiket Event Akademik
                    </h2>
                    <span class="text-xs text-slate-500 font-medium"><?= count($events) ?> Pendaftaran</span>
                </div>

                <?php if (!empty($events)): ?>
                    <div class="divide-y divide-slate-100">
                        <?php foreach ($events as $evt): 
                            $status = $evt['reg_status'];
                            $badge = 'bg-blue-50 text-blue-700 border-blue-200';
                            $statusText = 'Terdaftar';

                            if ($status === 'attended') {
                                $badge = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                                $statusText = 'Hadir (Terverifikasi)';
                            } elseif ($status === 'cancelled') {
                                $badge = 'bg-rose-50 text-rose-700 border-rose-200';
                                $statusText = 'Dibatalkan';
                            }
                        ?>
                            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="px-2 py-0.5 text-[10px] font-semibold rounded uppercase border <?= $badge ?>">
                                            <?= $statusText ?>
                                        </span>
                                        <span class="text-xs text-slate-400">&bull;</span>
                                        <span class="text-xs text-slate-500 font-mono">Tiket: <?= Security::e($evt['ticket_code']) ?></span>
                                    </div>
                                    
                                    <h3 class="text-sm font-semibold text-slate-900">
                                        <a href="<?= BASE_URL ?>/index.php?page=activity_detail&type=event&id=<?= $evt['event_id'] ?>" class="hover:text-slate-700 transition">
                                            <?= Security::e($evt['title']) ?>
                                        </a>
                                    </h3>
                                    
                                    <p class="text-xs text-slate-500 mt-1 flex flex-wrap items-center gap-3">
                                        <span><i class="fa-regular fa-calendar text-slate-400 mr-1"></i><?= date('d M Y, H:i', strtotime($evt['start_date'])) ?> WIB</span>
                                        <span class="text-slate-300">&bull;</span>
                                        <span><i class="fa-solid fa-location-dot text-slate-400 mr-1"></i><?= Security::e($evt['location']) ?></span>
                                        <span class="text-slate-300">&bull;</span>
                                        <span><i class="fa-solid fa-user-tie text-slate-400 mr-1"></i><?= Security::e($evt['speaker']) ?></span>
                                    </p>
                                </div>

                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <a href="<?= BASE_URL ?>/index.php?page=activity_detail&type=event&id=<?= $evt['event_id'] ?>" 
                                       class="px-3.5 py-1.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-qrcode text-xs"></i>
                                        <span>Lihat E-Tiket</span>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="p-8 text-center text-xs text-slate-500">
                        Belum ada event yang Anda daftarkan.
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Seksi 2: Pelatihan Diikuti -->
        <?php if ($tab === 'all' || $tab === 'training'): ?>
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-4 sm:p-5 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-graduation-cap text-emerald-600"></i> Kelas Pelatihan & Workshop
                    </h2>
                    <span class="text-xs text-slate-500 font-medium"><?= count($trainings) ?> Program</span>
                </div>

                <?php if (!empty($trainings)): ?>
                    <div class="divide-y divide-slate-100">
                        <?php foreach ($trainings as $trn): 
                            $status = $trn['reg_status'];
                            $badge = 'bg-blue-50 text-blue-700 border-blue-200';
                            $statusText = 'Aktif Mengikuti';

                            if ($status === 'completed') {
                                $badge = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                                $statusText = 'Selesai';
                            } elseif ($status === 'dropped') {
                                $badge = 'bg-slate-100 text-slate-600 border-slate-200';
                                $statusText = 'Berhenti';
                            }
                        ?>
                            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="px-2 py-0.5 text-[10px] font-semibold rounded uppercase border <?= $badge ?>">
                                            <?= $statusText ?>
                                        </span>
                                        <span class="text-xs text-slate-400">&bull;</span>
                                        <span class="text-xs text-slate-500">Terdaftar: <?= date('d M Y', strtotime($trn['enrolled_at'])) ?></span>
                                    </div>

                                    <h3 class="text-sm font-semibold text-slate-900">
                                        <a href="<?= BASE_URL ?>/index.php?page=activity_detail&type=training&id=<?= $trn['training_id'] ?>" class="hover:text-slate-700 transition">
                                            <?= Security::e($trn['title']) ?>
                                        </a>
                                    </h3>

                                    <p class="text-xs text-slate-500 mt-1 flex flex-wrap items-center gap-3">
                                        <span><i class="fa-solid fa-chalkboard-user text-slate-400 mr-1"></i>Instruktur: <?= Security::e($trn['instructor']) ?></span>
                                        <span class="text-slate-300">&bull;</span>
                                        <span><i class="fa-regular fa-calendar text-slate-400 mr-1"></i>Mulai: <?= date('d M Y', strtotime($trn['start_date'])) ?></span>
                                    </p>
                                </div>

                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <a href="<?= BASE_URL ?>/index.php?page=activity_detail&type=training&id=<?= $trn['training_id'] ?>" 
                                       class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition">
                                        Rincian Kelas
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="p-8 text-center text-xs text-slate-500">
                        Belum ada kelas pelatihan yang Anda ikuti.
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>

</main>
