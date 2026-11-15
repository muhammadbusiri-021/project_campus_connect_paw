<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-51: ANALITIK PARTISIPASI MAHASISWA & SEBARAN FAKULTAS
 * ============================================================================
 * Modul 6: Moh. Busiri (Admin Dashboard & Control)
 * Standar Desain: Dicoding Dark Slate (#2d3e50).
 */

$topFaculty = !empty($facultyDistribution) ? $facultyDistribution[0]['faculty_name'] : 'Semua Fakultas';
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=admin-dashboard" class="hover:text-slate-900 transition flex items-center gap-1.5 font-medium">
            <i class="fa-solid fa-gauge-high text-slate-400"></i>
            <span>Dashboard</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
        <span class="text-slate-800 font-semibold">Analitik Portal</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200/80 pb-6">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-amber-50 text-amber-700 rounded">
                    Intelijen Data
                </span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs text-slate-500">Universitas Trunojoyo Madura</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Analitik &amp; Statistik Kemahasiswaan
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                Visualisasi distribusi partisipasi kegiatan, sebaran 7 fakultas, dan rasio kehadiran presensi mahasiswa UTM.
            </p>
        </div>

        <a href="<?= BASE_URL ?>/index.php?page=admin-reports" 
           class="px-3.5 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2 self-start sm:self-auto">
            <i class="fa-solid fa-file-export text-slate-300"></i>
            <span>Ekspor Laporan</span>
        </a>
    </div>

    <!-- 4 Metrik Ringkasan Analitik -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Total Tiket Dipesan</span>
            <span class="text-2xl font-black text-slate-900 mt-1 block"><?= number_format($totalRegistered) ?></span>
            <p class="text-[11px] text-slate-400 mt-1">Akumulasi seluruh kegiatan</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Presensi Hadir</span>
            <span class="text-2xl font-black text-emerald-600 mt-1 block"><?= number_format($totalAttended) ?></span>
            <p class="text-[11px] text-slate-400 mt-1">Terverifikasi di gate UTM</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Rasio Kehadiran</span>
            <span class="text-2xl font-black text-blue-600 mt-1 block"><?= $attendanceRate ?>%</span>
            <p class="text-[11px] text-slate-400 mt-1">Konversi pendaftar ke hadir</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Fakultas Teraktif</span>
            <span class="text-sm font-bold text-slate-900 mt-2 block truncate"><?= Security::e($topFaculty) ?></span>
            <p class="text-[11px] text-slate-400 mt-1">Partisipasi tertinggi</p>
        </div>
    </div>

    <!-- Grid Analisis: Sebaran Fakultas + Sebaran Kategori -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        
        <!-- 1. Distribusi Mahasiswa per Fakultas UTM -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-1 flex items-center gap-2">
                <i class="fa-solid fa-building-columns text-slate-400"></i>
                <span>Sebaran Mahasiswa per Fakultas UTM</span>
            </h2>
            <p class="text-xs text-slate-500 mb-5">Proporsi akun mahasiswa aktif yang terdaftar di sistem dari 7 fakultas</p>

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
                                <div class="h-full bg-[#2d3e50] rounded-full transition-all" style="width: <?= max(8, $pct) ?>%"></div>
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
            <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-1 flex items-center gap-2">
                <i class="fa-solid fa-tags text-slate-400"></i>
                <span>Distribusi Kategori Kegiatan</span>
            </h2>
            <p class="text-xs text-slate-500 mb-5">Klasifikasi program kegiatan yang diselenggarakan di kampus UTM</p>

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
                                <div class="h-full bg-slate-700 rounded-full transition-all" style="width: <?= max(8, $pct) ?>%"></div>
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
        <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-1 flex items-center gap-2">
            <i class="fa-solid fa-fire text-amber-500"></i>
            <span>Top Kegiatan Paling Diminati</span>
        </h2>
        <p class="text-xs text-slate-500 mb-5">Kegiatan dengan jumlah registrasi peserta terbanyak di UTM</p>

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
                                <td class="px-4 py-3 font-bold text-slate-900">
                                    <?= Security::e($te['title']) ?>
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    <?= $quota ?> Kursi
                                </td>
                                <td class="px-4 py-3 font-bold text-[#2d3e50]">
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
