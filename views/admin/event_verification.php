<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-53: VERIFIKASI TIKET & CHECK-IN PRESENSI KEGIATAN
 * ============================================================================
 * Modul 6: Moh. Busiri (Admin Dashboard & Control)
 * Standar Desain: Dicoding Dark Slate (#2d3e50).
 */

$pctAttended = $totalRegistered > 0 ? round(($totalAttended / $totalRegistered) * 100) : 0;
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=admin-dashboard" class="hover:text-slate-900 transition flex items-center gap-1.5 font-medium">
            <i class="fa-solid fa-gauge-high text-slate-400"></i>
            <span>Dashboard</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
        <a href="<?= BASE_URL ?>/index.php?page=admin-events" class="hover:text-slate-900 transition">
            <span>Manajemen Event</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
        <span class="text-slate-800 font-semibold">Verifikasi Presensi</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200/80 pb-6">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 rounded">
                    Gate Check-in
                </span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs text-slate-500">Universitas Trunojoyo Madura</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Verifikasi Tiket &amp; Presensi Peserta
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                Validasi keabsahan tiket registrasi dan rekam kehadiran fisik peserta di Graha Utama atau aula kegiatan UTM.
            </p>
        </div>

        <a href="<?= BASE_URL ?>/index.php?page=admin-events" 
           class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition shadow-xs inline-flex items-center gap-2 self-start sm:self-auto">
            <i class="fa-solid fa-arrow-left text-slate-400"></i>
            <span>Kembali ke Manajemen Event</span>
        </a>
    </div>

    <!-- 4 Kotak Metrik Presensi -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Total Terdaftar</span>
            <span class="text-2xl font-black text-slate-900 mt-1 block"><?= $totalRegistered ?></span>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Telah Hadir</span>
            <span class="text-2xl font-black text-emerald-600 mt-1 block"><?= $totalAttended ?></span>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Belum Hadir</span>
            <span class="text-2xl font-black text-amber-600 mt-1 block"><?= max(0, $totalRegistered - $totalAttended) ?></span>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Rasio Kehadiran</span>
            <span class="text-2xl font-black text-blue-600 mt-1 block"><?= $pctAttended ?>%</span>
        </div>
    </div>

    <!-- Bilah Pilihan Event & Pencarian Tiket -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm mb-6">
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <input type="hidden" name="page" value="admin-event-verification">

            <div class="sm:col-span-6">
                <label for="event_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Pilih Kegiatan
                </label>
                <select id="event_id" name="event_id" onchange="this.form.submit()" 
                        class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    <?php foreach ($allEvents as $ev): ?>
                        <option value="<?= (int)$ev['id'] ?>" <?= $selectedEventId === (int)$ev['id'] ? 'selected' : '' ?>>
                            <?= Security::e($ev['title']) ?> (<?= date('d M Y', strtotime($ev['start_date'])) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="sm:col-span-5">
                <label for="ticket_code" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Cari Tiket / NIM Mahasiswa
                </label>
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                    <input type="text" id="ticket_code" name="ticket_code" value="<?= Security::e($searchTicket) ?>" 
                           placeholder="Contoh: TIK-EVT... atau 220101003" 
                           class="w-full pl-9 pr-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>
            </div>

            <div class="sm:col-span-1 flex items-end">
                <button type="submit" 
                        class="w-full py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm">
                    Cari
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Peserta & Tombol Check-in -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">
                Daftar Peserta Terdaftar (<?= count($attendees) ?>)
            </h2>
            <?php if ($currentEvent): ?>
                <span class="text-xs text-slate-500 truncate max-w-sm">
                    Kegiatan: <strong class="text-slate-800"><?= Security::e($currentEvent['title']) ?></strong>
                </span>
            <?php endif; ?>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5 min-w-[220px]">Peserta</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[140px]">Kode Tiket</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[160px]">Program Studi</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[150px]">Waktu Daftar</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[130px]">Status Presensi</th>
                        <th class="px-5 py-3.5 text-right whitespace-nowrap min-w-[160px]">Aksi Check-in</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <?php if (!empty($attendees)): ?>
                        <?php foreach ($attendees as $att): ?>
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-4">
                                    <p class="font-bold text-slate-900"><?= Security::e($att['user_name']) ?></p>
                                    <p class="text-[11px] text-slate-500 font-mono mt-0.5">NIM: <?= Security::e($att['user_nim']) ?></p>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="font-mono text-xs font-bold text-slate-800 bg-slate-100 px-2.5 py-1 rounded-lg border border-slate-200">
                                        <?= Security::e($att['ticket_code']) ?>
                                    </span>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="text-slate-700"><?= Security::e($att['prodi'] ?? 'Teknik Informatika') ?></p>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap text-slate-500 text-[11px] font-mono">
                                    <?= date('d M Y, H:i', strtotime($att['registered_at'])) ?>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <?php if ($att['status'] === 'attended'): ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg uppercase inline-flex items-center gap-1">
                                            <i class="fa-solid fa-check"></i>
                                            <span>Hadir</span>
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 rounded-lg uppercase inline-flex items-center gap-1">
                                            <i class="fa-solid fa-clock"></i>
                                            <span>Belum Check-in</span>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <?php if ($att['status'] !== 'attended'): ?>
                                        <form method="POST" action="<?= BASE_URL ?>/index.php?page=admin-event-verification&event_id=<?= (int)$selectedEventId ?>" class="inline m-0">
                                            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                                            <input type="hidden" name="action" value="check_in">
                                            <input type="hidden" name="registration_id" value="<?= (int)$att['id'] ?>">
                                            <button type="submit" 
                                                    class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold transition shadow-sm whitespace-nowrap inline-flex items-center gap-1.5">
                                                <i class="fa-solid fa-clipboard-check"></i>
                                                <span>Check-in Hadir</span>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-[11px] text-emerald-600 font-semibold whitespace-nowrap inline-flex items-center gap-1">
                                            <i class="fa-solid fa-circle-check"></i>
                                            <span>Terverifikasi</span>
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-400">
                                Tidak ada pendaftar yang sesuai untuk kegiatan ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
