<?php
declare(strict_types=1);

/**
 * UI-59: Analitik Partisipasi Mahasiswa & Sebaran Fakultas
 * Modul 6: Lead / Aku (Admin Dashboard & Control)
 */

$topFaculty = !empty($facultyDistribution) ? $facultyDistribution[0]['faculty_name'] : 'Semua Fakultas';
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=admin-dashboard" class="hover:text-slate-900 transition flex items-center gap-1.5">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Dashboard</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <span class="text-slate-800 font-medium">Analitik Portal</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200 rounded-full">
                    Intelijen Data
                </span>
                <span class="text-xs text-slate-400">Modul 6 &bull; UI-59</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Analitik & Statistik Kemahasiswaan
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Visualisasi distribusi partisipasi kegiatan, sebaran fakultas, dan rasio kehadiran
            </p>
        </div>

        <a href="<?= BASE_URL ?>/index.php?page=admin-reports" 
           class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2 self-start sm:self-auto">
            <i class="fa-solid fa-file-export"></i>
            <span>Ekspor Laporan</span>
        </a>
    </div>

    <!-- 4 Metrik Ringkasan Analitik -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Total Tiket Dipesan</span>
            <span class="text-2xl font-bold text-slate-900 mt-1 block"><?= number_format($totalRegistered) ?></span>
            <p class="text-[11px] text-slate-400 mt-1">Akumulasi seluruh kegiatan</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Presensi Hadir</span>
            <span class="text-2xl font-bold text-emerald-600 mt-1 block"><?= number_format($totalAttended) ?></span>
            <p class="text-[11px] text-slate-400 mt-1">Terverifikasi di gate</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Rasio Kehadiran</span>
            <span class="text-2xl font-bold text-blue-600 mt-1 block"><?= $attendanceRate ?>%</span>
            <p class="text-[11px] text-slate-400 mt-1">Konversi pendaftar ke hadir</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Fakultas Teraktif</span>
            <span class="text-sm font-bold text-slate-900 mt-2 block truncate"><?= Security::e($topFaculty) ?></span>
            <p class="text-[11px] text-slate-400 mt-1">Partisipasi tertinggi</p>
        </div>
    </div>

    <!-- Grid Analisis: Sebaran Fakultas + Sebaran Kategori -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        
        <!-- 1. Distribusi Mahasiswa per Fakultas -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-1 flex items-center gap-2">
                <i class="fa-solid fa-building-columns text-slate-400"></i>
                <span>Sebaran Mahasiswa per Fakultas</span>
            </h2>
            <p class="text-xs text-slate-500 mb-5">Proporsi akun mahasiswa aktif yang terdaftar di sistem</p>

            <div class="space-y-4">
                <?php if (!empty($facultyDistribution)): 
                    $maxStudents = max(array_column($facultyDistribution, 'student_count'));
                ?>
                    <?php foreach ($facultyDistribution as $fd): 
                        $cnt = (int)$fd['student_count'];
                        $pct = $maxStudents > 0 ? round(($cnt / $maxStudents) * 100) : 0;
                    ?>
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-semibold text-slate-800"><?= Security::e($fd['faculty_name']) ?></span>
                                <span class="font-bold text-slate-900"><?= $cnt ?> Mahasiswa</span>
                            </div>
                            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-600 rounded-full" style="width: <?= max(8, $pct) ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-xs text-slate-400 py-4 text-center">Belum ada data fakultas.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- 2. Sebaran Kategori Kegiatan -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-1 flex items-center gap-2">
                <i class="fa-solid fa-tags text-slate-400"></i>
                <span>Distribusi Kategori Kegiatan</span>
            </h2>
            <p class="text-xs text-slate-500 mb-5">Klasifikasi program kegiatan yang diselenggarakan</p>

            <div class="space-y-4">
                <?php if (!empty($eventCategoryDistribution)): 
                    $maxEvents = max(array_column($eventCategoryDistribution, 'event_count'));
                ?>
                    <?php foreach ($eventCategoryDistribution as $ecd): 
                        $cnt = (int)$ecd['event_count'];
                        $pct = $maxEvents > 0 ? round(($cnt / $maxEvents) * 100) : 0;
                    ?>
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-semibold text-slate-800"><?= Security::e($ecd['category_name']) ?></span>
                                <span class="font-bold text-slate-900"><?= $cnt ?> Agenda</span>
                            </div>
                            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-purple-600 rounded-full" style="width: <?= max(8, $pct) ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-xs text-slate-400 py-4 text-center">Belum ada data kategori kegiatan.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- 3. Top 5 Event Paling Diminati -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-1 flex items-center gap-2">
            <i class="fa-solid fa-fire text-amber-500"></i>
            <span>Top Kegiatan Paling Diminati</span>
        </h2>
        <p class="text-xs text-slate-500 mb-5">Kegiatan dengan jumlah registrasi peserta terbanyak</p>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-4 py-3">Peringkat</th>
                        <th class="px-4 py-3">Nama Kegiatan</th>
                        <th class="px-4 py-3">Kuota Tersedia</th>
                        <th class="px-4 py-3">Total Pendaftar</th>
                        <th class="px-4 py-3">Tingkat Okupansi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (!empty($topEvents)): ?>
                        <?php foreach ($topEvents as $idx => $te): 
                            $quota = (int)$te['quota'];
                            $registered = (int)$te['registered_count'];
                            $occ = $quota > 0 ? round(($registered / $quota) * 100) : 0;
                        ?>
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-3 font-bold text-slate-500">
                                    #<?= $idx + 1 ?>
                                </td>
                                <td class="px-4 py-3 font-semibold text-slate-900">
                                    <?= Security::e($te['title']) ?>
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    <?= $quota ?> Kursi
                                </td>
                                <td class="px-4 py-3 font-bold text-blue-600">
                                    <?= $registered ?> Peserta
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="w-24 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full bg-emerald-600 rounded-full" style="width: <?= min(100, $occ) ?>%"></div>
                                        </div>
                                        <span class="font-semibold text-slate-700"><?= $occ ?>%</span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-400">
                                Belum ada data statistik kegiatan yang memadai.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
