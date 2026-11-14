<?php
declare(strict_types=1);

/**
 * UI-51: Ringkasan Eksekutif Portal & Statistik Global
 * Modul 6: Lead / Aku (Admin Dashboard & Control)
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Dashboard Admin -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 text-xs font-semibold bg-slate-900 text-white rounded-full">
                    Pusat Kendali Sistem
                </span>
                <span class="text-xs text-slate-400">Modul 6 &bull; UI-51</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Panel Administrator Kemahasiswaan
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Ikhtisar metrik portal, validasi aktivitas kemahasiswaan, dan log operasional sistem
            </p>
        </div>

        <!-- Tombol Aksi Cepat Admin -->
        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
            <a href="<?= BASE_URL ?>/index.php?page=admin-event-verification" 
               class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
                <i class="fa-solid fa-qrcode"></i>
                <span>Verifikasi Presensi</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=admin-reports" 
               class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
                <i class="fa-solid fa-file-invoice text-slate-400"></i>
                <span>Rekap Laporan</span>
            </a>
        </div>
    </div>

    <!-- 6 Kotak Metrik Agregat Portal -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block">Mahasiswa</span>
            <span class="text-2xl font-bold text-slate-900 mt-1 block"><?= number_format($totalUsers) ?></span>
            <a href="<?= BASE_URL ?>/index.php?page=admin-users" class="text-[11px] font-medium text-blue-600 hover:text-blue-700 mt-1 inline-block">
                Kelola User &rarr;
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block">Kegiatan Event</span>
            <span class="text-2xl font-bold text-slate-900 mt-1 block"><?= number_format($totalEvents) ?></span>
            <a href="<?= BASE_URL ?>/index.php?page=admin-events" class="text-[11px] font-medium text-blue-600 hover:text-blue-700 mt-1 inline-block">
                Kelola Event &rarr;
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block">Pelatihan</span>
            <span class="text-2xl font-bold text-slate-900 mt-1 block"><?= number_format($totalTrainings) ?></span>
            <a href="<?= BASE_URL ?>/index.php?page=admin-training" class="text-[11px] font-medium text-blue-600 hover:text-blue-700 mt-1 inline-block">
                Kelola Kelas &rarr;
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block">Beasiswa</span>
            <span class="text-2xl font-bold text-slate-900 mt-1 block"><?= number_format($totalScholarships) ?></span>
            <a href="<?= BASE_URL ?>/index.php?page=admin-scholarships" class="text-[11px] font-medium text-blue-600 hover:text-blue-700 mt-1 inline-block">
                Direktori &rarr;
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block">Tiket Terbit</span>
            <span class="text-2xl font-bold text-slate-900 mt-1 block"><?= number_format($totalTickets) ?></span>
            <a href="<?= BASE_URL ?>/index.php?page=admin-event-verification" class="text-[11px] font-medium text-blue-600 hover:text-blue-700 mt-1 inline-block">
                Presensi &rarr;
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block">Topik Forum</span>
            <span class="text-2xl font-bold text-slate-900 mt-1 block"><?= number_format($totalDiscussions) ?></span>
            <a href="<?= BASE_URL ?>/index.php?page=forum" class="text-[11px] font-medium text-blue-600 hover:text-blue-700 mt-1 inline-block">
                Buka Forum &rarr;
            </a>
        </div>
    </div>

    <!-- Grid Konten: Pendaftaran Terkini & Event Mendatang -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        
        <!-- Tabel Pendaftaran Terkini -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">
                        Registrasi Kegiatan Terkini
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pendaftaran mahasiswa yang masuk ke sistem</p>
                </div>
                <a href="<?= BASE_URL ?>/index.php?page=admin-event-verification" class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                    Semua Presensi &rarr;
                </a>
            </div>

            <?php if (!empty($recentRegistrations)): ?>
                <div class="divide-y divide-slate-100">
                    <?php foreach ($recentRegistrations as $reg): ?>
                        <div class="p-4 hover:bg-slate-50 transition flex items-center justify-between gap-3 text-xs">
                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-slate-900 truncate"><?= Security::e($reg['user_name']) ?></p>
                                <p class="text-slate-500 mt-0.5">
                                    NIM: <?= Security::e($reg['user_nim']) ?> &bull; Tiket: <code><?= Security::e($reg['ticket_code']) ?></code>
                                </p>
                                <p class="text-[11px] text-slate-400 mt-0.5 truncate"><?= Security::e($reg['event_title']) ?></p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <span class="px-2 py-0.5 font-bold rounded text-[10px] <?= $reg['status'] === 'attended' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-blue-700 border border-blue-200' ?>">
                                    <?= $reg['status'] === 'attended' ? 'Hadir' : 'Terdaftar' ?>
                                </span>
                                <p class="text-[10px] text-slate-400 mt-1"><?= date('d M, H:i', strtotime($reg['registered_at'])) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-xs text-slate-400 p-8 text-center">Belum ada data pendaftaran tiket.</p>
            <?php endif; ?>
        </div>

        <!-- Tabel Event Mendatang -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">
                        Agenda Kegiatan Mendatang
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Status kuota pendaftar kegiatan</p>
                </div>
                <a href="<?= BASE_URL ?>/index.php?page=admin-events" class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                    Kelola Semua &rarr;
                </a>
            </div>

            <?php if (!empty($upcomingEvents)): ?>
                <div class="divide-y divide-slate-100">
                    <?php foreach ($upcomingEvents as $evt): 
                        $pct = (int)$evt['quota'] > 0 ? round(((int)$evt['total_registered'] / (int)$evt['quota']) * 100) : 0;
                    ?>
                        <div class="p-4 hover:bg-slate-50 transition flex items-center justify-between gap-3 text-xs">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 mb-0.5">
                                    <span class="px-1.5 py-0.5 text-[9px] font-semibold bg-slate-100 text-slate-600 rounded">
                                        <?= Security::e($evt['category_name'] ?? 'Akademik') ?>
                                    </span>
                                    <span class="text-[11px] text-slate-400"><?= date('d M Y', strtotime($evt['start_date'])) ?></span>
                                </div>
                                <h3 class="font-bold text-slate-900 truncate">
                                    <?= Security::e($evt['title']) ?>
                                </h3>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    Terisi: <?= (int)$evt['total_registered'] ?> / <?= (int)$evt['quota'] ?> Kursi (<?= $pct ?>%)
                                </p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <a href="<?= BASE_URL ?>/index.php?page=admin-event-verification&event_id=<?= (int)$evt['id'] ?>" 
                                   class="px-2.5 py-1 bg-white hover:bg-slate-50 border border-slate-300 rounded text-[11px] font-semibold text-slate-700 transition">
                                    Presensi
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-xs text-slate-400 p-8 text-center">Belum ada agenda kegiatan mendatang.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Pintasan Cepat 4 Modul Administrasi -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="<?= BASE_URL ?>/index.php?page=admin-users" 
           class="p-5 bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 transition flex items-start gap-4">
            <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-base border border-blue-100 flex-shrink-0">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Manajemen Mahasiswa</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Verifikasi NIM, aktivasi akun, dan riwayat kegiatan.</p>
            </div>
        </a>

        <a href="<?= BASE_URL ?>/index.php?page=admin-events" 
           class="p-5 bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 transition flex items-start gap-4">
            <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-base border border-purple-100 flex-shrink-0">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Publikasi Kegiatan</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Kelola jadwal seminar, workshop, dan kuota pendaftar.</p>
            </div>
        </a>

        <a href="<?= BASE_URL ?>/index.php?page=admin-training" 
           class="p-5 bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 transition flex items-start gap-4">
            <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-base border border-emerald-100 flex-shrink-0">
                <i class="fa-solid fa-chalkboard-user"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Kelas Pelatihan</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Kelola sertifikasi, silabus, dan daftar mahasiswa aktif.</p>
            </div>
        </a>

        <a href="<?= BASE_URL ?>/index.php?page=admin-analytics" 
           class="p-5 bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 transition flex items-start gap-4">
            <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-base border border-amber-100 flex-shrink-0">
                <i class="fa-solid fa-chart-pie"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Analitik Portal</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Statistik sebaran fakultas dan rasio kehadiran kegiatan.</p>
            </div>
        </a>
    </div>
</main>
