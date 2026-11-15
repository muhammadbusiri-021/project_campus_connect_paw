<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-16: KALENDER AKTIVITAS & AGENDA AKADEMIK
 * ============================================================================
 * Tampilan linimasa agenda terpadu: event terdaftar, kelas pelatihan, 
 * batas akhir kompetisi, dan penutupan pendaftaran beasiswa.
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Kalender Agenda -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-6 mb-8 border-b border-slate-200 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                Kalender Aktivitas & Agenda Kampus
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Linimasa terpadu kegiatan terdaftar, sesi pelatihan, dan tenggat waktu akademik penting.
            </p>
        </div>

        <!-- Legenda Jenis Agenda -->
        <div class="flex flex-wrap items-center gap-3 text-xs">
            <span class="inline-flex items-center gap-1.5 text-slate-600">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span> Event
            </span>
            <span class="inline-flex items-center gap-1.5 text-slate-600">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span> Pelatihan
            </span>
            <span class="inline-flex items-center gap-1.5 text-slate-600">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-600"></span> Batas Lomba
            </span>
            <span class="inline-flex items-center gap-1.5 text-slate-600">
                <span class="w-2.5 h-2.5 rounded-full bg-purple-600"></span> Beasiswa
            </span>
        </div>
    </div>

    <!-- Linimasa Agenda Kronologis -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">
                Jadwal Mendatang (<?= count($allAgendas) ?> Agenda Terjadwal)
            </h2>
            <span class="text-xs text-slate-500 font-medium">Bulan Berjalan: <?= date('F Y') ?></span>
        </div>

        <?php if (!empty($allAgendas)): ?>
            <div class="divide-y divide-slate-100">
                <?php foreach ($allAgendas as $item): 
                    $timestamp = strtotime($item['start_date']);
                    $dayNum = date('d', $timestamp);
                    $monthShort = date('M', $timestamp);
                    $dayName = date('l', $timestamp);
                    $timeStr = date('H:i', $timestamp);

                    $type = $item['type'];
                    $badgeStyle = 'bg-slate-100 text-slate-700 border-slate-200';
                    $badgeLabel = 'Agenda';

                    if ($type === 'event') {
                        $badgeStyle = 'bg-blue-50 text-blue-700 border-blue-200';
                        $badgeLabel = 'Event Terdaftar';
                    } elseif ($type === 'training') {
                        $badgeStyle = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                        $badgeLabel = 'Kelas Pelatihan';
                    } elseif ($type === 'competition') {
                        $badgeStyle = 'bg-amber-50 text-amber-700 border-amber-200';
                        $badgeLabel = 'Batas Pendaftaran Lomba';
                    } elseif ($type === 'scholarship') {
                        $badgeStyle = 'bg-purple-50 text-purple-700 border-purple-200';
                        $badgeLabel = 'Penutupan Beasiswa';
                    }
                ?>
                    <div class="p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                        <div class="flex items-start gap-4">
                            <!-- Kotak Tanggal Monokromatik -->
                            <div class="w-14 h-14 rounded-xl bg-slate-100 border border-slate-200 flex flex-col items-center justify-center flex-shrink-0 text-center">
                                <span class="text-[10px] font-bold text-slate-500 uppercase leading-none"><?= $monthShort ?></span>
                                <span class="text-lg font-black text-slate-900 leading-tight mt-0.5"><?= $dayNum ?></span>
                                <span class="text-[9px] text-slate-400 leading-none"><?= substr($dayName, 0, 3) ?></span>
                            </div>

                            <!-- Detail Agenda -->
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 mb-1.5">
                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded uppercase border <?= $badgeStyle ?>">
                                        <?= $badgeLabel ?>
                                    </span>
                                    <span class="text-xs text-slate-400">&bull;</span>
                                    <span class="text-xs text-slate-500"><?= $timeStr ?> WIB</span>
                                </div>
                                <h3 class="text-sm sm:text-base font-semibold text-slate-900">
                                    <?= Security::e($item['title']) ?>
                                </h3>
                                <p class="text-xs text-slate-500 mt-1 flex items-center gap-2">
                                    <i class="fa-solid fa-location-dot text-slate-400"></i>
                                    <span><?= Security::e($item['location'] ?? 'Kampus') ?></span>
                                </p>
                            </div>
                        </div>

                        <!-- Tombol Aksi Sesuai Jenis Agenda -->
                        <div class="flex items-center gap-2 flex-shrink-0 sm:self-center pl-18 sm:pl-0">
                            <?php if ($type === 'event' || $type === 'training'): ?>
                                <a href="<?= BASE_URL ?>/index.php?page=activity_detail&type=<?= $type ?>&id=<?= $item['id'] ?>" 
                                   class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition">
                                    Detail Tiket
                                </a>
                            <?php elseif ($type === 'competition'): ?>
                                <a href="<?= BASE_URL ?>/index.php?page=training" 
                                   class="px-3.5 py-1.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm">
                                    Katalog Lomba
                                </a>
                            <?php elseif ($type === 'scholarship'): ?>
                                <a href="<?= BASE_URL ?>/index.php?page=forum" 
                                   class="px-3.5 py-1.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm">
                                    Info Beasiswa
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <i class="fa-regular fa-calendar-xmark text-base"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Belum Ada Agenda Terjadwal</h3>
                <p class="text-xs text-slate-500 mt-1">Daftar kegiatan atau simpan agenda ke bookmark untuk menampilkannya di kalender ini.</p>
            </div>
        <?php endif; ?>
    </div>

</main>
