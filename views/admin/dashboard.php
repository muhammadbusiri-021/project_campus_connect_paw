<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-52: RINGKASAN EKSEKUTIF PORTAL & STATISTIK GLOBAL
 * ============================================================================
 * Modul 6: Moh. Busiri (Admin Dashboard & Control)
 * Panel kendali ekosistem kemahasiswaan Universitas Trunojoyo Madura (UTM).
 * Standar Desain: Dicoding Dark Slate (#2d3e50).
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Dashboard Admin -->
    <div class="mb-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 border-b border-[#d0d7de] pb-6">
        <div class="min-w-0 flex-1">
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-[#2d3e50] text-white rounded">
                    Pusat Kendali Sistem
                </span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs text-slate-500">Universitas Trunojoyo Madura</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Panel Administrator Kemahasiswaan
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 max-w-2xl leading-relaxed">
                Ikhtisar metrik portal lintas 7 fakultas, validasi presensi Graha Utama, dan log operasional sistem UTM.
            </p>
        </div>

        <!-- Tombol Aksi Cepat Admin -->
        <div class="flex flex-wrap items-center gap-2.5 flex-shrink-0 self-start lg:self-center">
            <a href="<?= BASE_URL ?>/index.php?page=admin-event-verification" 
               class="px-4 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-md border border-[#1e2b37] transition shadow-sm inline-flex items-center gap-2 whitespace-nowrap">
                <i class="fa-solid fa-qrcode text-slate-300"></i>
                <span>Verifikasi Presensi</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=admin-reports" 
               class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-[#d0d7de] text-xs font-semibold rounded-md transition shadow-sm inline-flex items-center gap-2 whitespace-nowrap">
                <i class="fa-solid fa-file-invoice text-slate-400"></i>
                <span>Rekap Laporan</span>
            </a>
        </div>
    </div>

    <!-- 6 Kotak Metrik Agregat Portal -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm hover:border-slate-300 transition">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Mahasiswa</span>
            <span class="text-2xl font-black text-slate-900 mt-1 block"><?= number_format($totalUsers) ?></span>
            <a href="<?= BASE_URL ?>/index.php?page=admin-users" class="text-[11px] font-semibold text-blue-600 hover:text-blue-700 mt-1 inline-block">
                Kelola User
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm hover:border-slate-300 transition">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Kegiatan Event</span>
            <span class="text-2xl font-black text-slate-900 mt-1 block"><?= number_format($totalEvents) ?></span>
            <a href="<?= BASE_URL ?>/index.php?page=admin-events" class="text-[11px] font-semibold text-blue-600 hover:text-blue-700 mt-1 inline-block">
                Kelola Event
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm hover:border-slate-300 transition">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Pelatihan</span>
            <span class="text-2xl font-black text-slate-900 mt-1 block"><?= number_format($totalTrainings) ?></span>
            <a href="<?= BASE_URL ?>/index.php?page=admin-training" class="text-[11px] font-semibold text-blue-600 hover:text-blue-700 mt-1 inline-block">
                Kelola Kelas
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm hover:border-slate-300 transition">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Beasiswa</span>
            <span class="text-2xl font-black text-slate-900 mt-1 block"><?= number_format($totalScholarships) ?></span>
            <a href="<?= BASE_URL ?>/index.php?page=admin-scholarships" class="text-[11px] font-semibold text-blue-600 hover:text-blue-700 mt-1 inline-block">
                Direktori
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm hover:border-slate-300 transition">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Tiket Terbit</span>
            <span class="text-2xl font-black text-slate-900 mt-1 block"><?= number_format($totalTickets) ?></span>
            <a href="<?= BASE_URL ?>/index.php?page=admin-event-verification" class="text-[11px] font-semibold text-blue-600 hover:text-blue-700 mt-1 inline-block">
                Presensi
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm hover:border-slate-300 transition">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Topik Forum</span>
            <span class="text-2xl font-black text-slate-900 mt-1 block"><?= number_format($totalDiscussions) ?></span>
            <a href="<?= BASE_URL ?>/index.php?page=forum" class="text-[11px] font-semibold text-blue-600 hover:text-blue-700 mt-1 inline-block">
                Buka Forum
            </a>
        </div>
    </div>

    <!-- Grid Konten: Pendaftaran Terkini & Event Mendatang -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        
        <!-- Tabel Pendaftaran Terkini -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">
                        Registrasi Kegiatan Terkini
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pendaftaran mahasiswa yang masuk ke sistem UTM</p>
                </div>
                <a href="<?= BASE_URL ?>/index.php?page=admin-event-verification" class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                    Semua Presensi
                </a>
            </div>

            <?php if (!empty($recentRegistrations)): ?>
                <div class="divide-y divide-slate-100">
                    <?php foreach ($recentRegistrations as $reg): ?>
                        <div class="p-4 hover:bg-slate-50 transition flex items-center justify-between gap-3 text-xs">
                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-slate-900 truncate"><?= Security::e($reg['user_name']) ?></p>
                                <p class="text-slate-500 mt-0.5">
                                    NIM: <?= Security::e($reg['user_nim']) ?> &bull; Tiket: <code class="font-mono text-[11px] bg-slate-100 px-1 py-0.5 rounded"><?= Security::e($reg['ticket_code']) ?></code>
                                </p>
                                <p class="text-[11px] text-slate-400 mt-0.5 truncate"><?= Security::e($reg['event_title']) ?></p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <span class="px-2 py-0.5 font-bold rounded text-[10px] uppercase <?= $reg['status'] === 'attended' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-blue-700 border border-blue-200' ?>">
                                    <?= $reg['status'] === 'attended' ? 'Hadir' : 'Terdaftar' ?>
                                </span>
                                <p class="text-[10px] text-slate-400 mt-1 font-mono"><?= date('d M, H:i', strtotime($reg['registered_at'])) ?></p>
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
                    <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">
                        Agenda Kegiatan Mendatang
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Status kuota pendaftar kegiatan</p>
                </div>
                <a href="<?= BASE_URL ?>/index.php?page=admin-events" class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                    Kelola Semua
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
                                    <span class="px-1.5 py-0.5 text-[9px] font-bold uppercase bg-slate-100 text-slate-600 rounded">
                                        <?= Security::e($evt['category_name'] ?? 'Akademik') ?>
                                    </span>
                                    <span class="text-[11px] text-slate-400 font-mono"><?= date('d M Y', strtotime($evt['start_date'])) ?></span>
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
                                   class="px-2.5 py-1 bg-white hover:bg-slate-50 border border-slate-300 rounded text-[11px] font-semibold text-slate-700 transition shadow-xs">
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
           class="p-5 bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition flex items-start gap-4 group">
            <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-base border border-blue-100 flex-shrink-0 group-hover:bg-[#2d3e50] group-hover:text-white transition">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Manajemen Mahasiswa</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Verifikasi NIM, aktivasi akun, dan rekam portofolio 7 fakultas.</p>
            </div>
        </a>

        <a href="<?= BASE_URL ?>/index.php?page=admin-events" 
           class="p-5 bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition flex items-start gap-4 group">
            <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-base border border-purple-100 flex-shrink-0 group-hover:bg-[#2d3e50] group-hover:text-white transition">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Publikasi Kegiatan</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Kelola jadwal seminar Graha Utama, workshop, dan kuota.</p>
            </div>
        </a>

        <a href="<?= BASE_URL ?>/index.php?page=admin-training" 
           class="p-5 bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition flex items-start gap-4 group">
            <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-base border border-emerald-100 flex-shrink-0 group-hover:bg-[#2d3e50] group-hover:text-white transition">
                <i class="fa-solid fa-chalkboard-user"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Kelas Pelatihan</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Kelola sertifikasi, silabus, dan daftar mahasiswa aktif UTM.</p>
            </div>
        </a>

        <a href="<?= BASE_URL ?>/index.php?page=admin-analytics" 
           class="p-5 bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition flex items-start gap-4 group">
            <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-base border border-amber-100 flex-shrink-0 group-hover:bg-[#2d3e50] group-hover:text-white transition">
                <i class="fa-solid fa-chart-pie"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Analitik Portal</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Statistik sebaran 7 fakultas dan rasio kehadiran kegiatan.</p>
            </div>
        </a>
    </div>
</main>
