<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-28: EVENT & TIKET SAYA
 * ============================================================================
 * Manajemen seluruh tiket kegiatan yang diikuti oleh mahasiswa aktif.
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Event Saya -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-6 mb-6 border-b border-slate-200 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                Tiket & Event Saya
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Daftar tiket kegiatan aktif dan riwayat presensi seminar yang Anda ikuti.
            </p>
        </div>

        <a href="<?= BASE_URL ?>/index.php?page=events" 
           class="px-3.5 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
            <i class="fa-solid fa-plus text-slate-300"></i>
            <span>Daftar Kegiatan Lain</span>
        </a>
    </div>

    <!-- Banner Peringatan Evaluasi Wajib (Syarat Klaim E-Sertifikat) -->
    <?php if (!empty($pendingEvaluations)): ?>
        <div class="mb-6 p-4 sm:p-5 bg-amber-50 border border-amber-200 rounded-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <i class="fa-solid fa-bell text-base"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-amber-900">
                        Syarat E-Sertifikat: <?= count($pendingEvaluations) ?> Kegiatan Belum Dievaluasi
                    </h3>
                    <p class="text-xs text-amber-700 mt-0.5 leading-relaxed">
                        Sesuai pedoman akademik UTM, Anda wajib mengisi formulir evaluasi kepuasan kegiatan untuk mengaktifkan e-sertifikat kehadiran resmi.
                    </p>
                </div>
            </div>
            <?php 
                $firstPending = reset($pendingEvaluations);
            ?>
            <a href="<?= BASE_URL ?>/index.php?page=event-review&id=<?= (int)$firstPending['event_id'] ?>" 
               class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2 whitespace-nowrap self-start sm:self-auto">
                <i class="fa-solid fa-star text-amber-200"></i>
                <span>Isi Evaluasi Sekarang</span>
            </a>
        </div>
    <?php endif; ?>

    <!-- Filter Tab Waktu Pelaksanaan -->
    <div class="flex items-center gap-2 mb-6 text-xs">
        <a href="<?= BASE_URL ?>/index.php?page=my-events&filter=all" 
           class="px-3.5 py-1.5 rounded-full transition <?= $filter === 'all' ? 'bg-[#2d3e50] text-white font-semibold shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
            Semua (<?= count($myEvents) ?>)
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=my-events&filter=upcoming" 
           class="px-3.5 py-1.5 rounded-full transition <?= $filter === 'upcoming' ? 'bg-[#2d3e50] text-white font-semibold shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
            Akan Datang
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=my-events&filter=past" 
           class="px-3.5 py-1.5 rounded-full transition <?= $filter === 'past' ? 'bg-[#2d3e50] text-white font-semibold shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
            Riwayat Selesai
        </a>
    </div>

    <!-- Daftar Tiket Event -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <?php if (!empty($myEvents)): ?>
            <div class="divide-y divide-slate-100">
                <?php foreach ($myEvents as $evt): 
                    $startDate = strtotime($evt['start_date']);
                    $isPast = ($startDate < time());
                    $status = $evt['status'];
                    $hasReviewed = (int)($evt['has_reviewed'] ?? 0);

                    $statusBadge = 'bg-blue-50 text-blue-700 border-blue-200';
                    $statusLabel = 'Terdaftar';

                    if ($status === 'attended') {
                        $statusBadge = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                        $statusLabel = 'Hadir Terverifikasi';
                    } elseif ($status === 'cancelled') {
                        $statusBadge = 'bg-rose-50 text-rose-700 border-rose-200';
                        $statusLabel = 'Dibatalkan';
                    }
                ?>
                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                                <span class="px-2 py-0.5 text-[10px] font-semibold rounded uppercase border <?= $statusBadge ?>">
                                    <?= $statusLabel ?>
                                </span>
                                <?php if ($status === 'attended' || $isPast): ?>
                                    <?php if ($hasReviewed > 0): ?>
                                        <span class="px-2 py-0.5 text-[10px] font-semibold rounded uppercase border bg-emerald-50 text-emerald-700 border-emerald-200 flex items-center gap-1">
                                            <i class="fa-solid fa-check text-[9px]"></i>
                                            <span>Evaluasi Selesai</span>
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 py-0.5 text-[10px] font-semibold rounded uppercase border bg-amber-50 text-amber-700 border-amber-200 flex items-center gap-1">
                                            <i class="fa-solid fa-triangle-exclamation text-[9px]"></i>
                                            <span>Wajib Evaluasi</span>
                                        </span>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <span class="text-xs text-slate-400">&bull;</span>
                                <span class="text-xs font-mono text-slate-500 font-semibold">
                                    <?= Security::e($evt['ticket_code']) ?>
                                </span>
                            </div>

                            <h2 class="text-sm font-bold text-slate-900">
                                <a href="<?= BASE_URL ?>/index.php?page=event-ticket&id=<?= $evt['id'] ?>" class="hover:text-slate-700 transition">
                                    <?= Security::e($evt['title']) ?>
                                </a>
                            </h2>

                            <p class="text-xs text-slate-500 mt-1 flex flex-wrap items-center gap-3">
                                <span><i class="fa-regular fa-calendar text-slate-400 mr-1"></i><?= date('d M Y, H:i', $startDate) ?> WIB</span>
                                <span class="text-slate-300">&bull;</span>
                                <span><i class="fa-solid fa-location-dot text-slate-400 mr-1"></i><?= Security::e($evt['location']) ?></span>
                                <span class="text-slate-300">&bull;</span>
                                <span><i class="fa-solid fa-user-tie text-slate-400 mr-1"></i><?= Security::e($evt['speaker']) ?></span>
                            </p>
                        </div>

                        <div class="flex items-center gap-2 flex-shrink-0">
                            <a href="<?= BASE_URL ?>/index.php?page=event-ticket&id=<?= $evt['id'] ?>" 
                               class="px-3.5 py-1.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-qrcode text-xs"></i>
                                <span>E-Tiket</span>
                            </a>

                            <?php if ($status === 'attended' || $isPast): ?>
                                <?php if ($hasReviewed === 0): ?>
                                    <a href="<?= BASE_URL ?>/index.php?page=event-review&id=<?= $evt['event_id'] ?>" 
                                       class="px-3.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-star text-xs"></i>
                                        <span>Isi Evaluasi</span>
                                    </a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/index.php?page=event-review&id=<?= $evt['event_id'] ?>" 
                                       class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition">
                                        Edit Ulasan
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <i class="fa-regular fa-ticket text-base"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Belum Ada Tiket Acara</h3>
                <p class="text-xs text-slate-500 mt-1">Anda belum mendaftar kegiatan apapun pada kategori ini.</p>
                <a href="<?= BASE_URL ?>/index.php?page=events" class="inline-block mt-4 text-xs font-semibold text-slate-900 hover:underline">
                    Jelajahi Kegiatan Tersedia
                </a>
            </div>
        <?php endif; ?>
    </div>

</main>
