<?php
declare(strict_types=1);

/**
 * UI-59: Rekapitulasi Laporan Berkala & Ekspor CSV Resmi
 * Modul 6: Lead / Aku (Admin Dashboard & Control)
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=admin-dashboard" class="hover:text-slate-900 transition flex items-center gap-1.5">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Dashboard</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <span class="text-slate-800 font-medium">Rekapitulasi Laporan</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200 rounded-full">
                    Arsip & Pelaporan
                </span>
                <span class="text-xs text-slate-400">Modul 6 &bull; UI-59</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Rekapitulasi Laporan Kemahasiswaan
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Laporan terpadu partisipasi kegiatan, pelatihan bersertifikat, dan penerima beasiswa Universitas Trunojoyo Madura
            </p>
        </div>

        <!-- Tombol Cetak & Ekspor CSV -->
        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
            <button onclick="window.print()" type="button" 
                    class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition shadow-xs inline-flex items-center gap-2">
                <i class="fa-solid fa-print text-slate-400"></i>
                <span>Cetak Dokumen</span>
            </button>
            <a href="<?= BASE_URL ?>/index.php?page=admin-reports&type=<?= urlencode($reportType) ?>&export=1" 
               class="px-4 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
                <i class="fa-solid fa-file-csv"></i>
                <span>Ekspor CSV Resmi</span>
            </a>
        </div>
    </div>

    <!-- Tab Pilihan Jenis Laporan -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 mb-6 text-xs">
        <a href="<?= BASE_URL ?>/index.php?page=admin-reports&type=events" 
           class="px-4 py-2 rounded-lg font-semibold transition whitespace-nowrap <?= $reportType === 'events' ? 'bg-[#2d3e50] text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
            Laporan Agenda Kegiatan
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=admin-reports&type=training" 
           class="px-4 py-2 rounded-lg font-semibold transition whitespace-nowrap <?= $reportType === 'training' ? 'bg-[#2d3e50] text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
            Laporan Kelas Pelatihan
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=admin-reports&type=scholarships" 
           class="px-4 py-2 rounded-lg font-semibold transition whitespace-nowrap <?= $reportType === 'scholarships' ? 'bg-[#2d3e50] text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
            Laporan Program Beasiswa
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=admin-reports&type=users" 
           class="px-4 py-2 rounded-lg font-semibold transition whitespace-nowrap <?= $reportType === 'users' ? 'bg-[#2d3e50] text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
            Laporan Data Mahasiswa
        </a>
    </div>

    <!-- Preview Tabel Laporan Siap Cetak -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-6">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">
                    Pratinjau Data Laporan: <?= strtoupper($reportType) ?> (<?= count($reportData) ?> Data)
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Format baku standar evaluasi tahunan Biro Kemahasiswaan UTM</p>
            </div>
            <span class="text-xs text-slate-400">
                Dicetak pada: <?= date('d M Y, H:i') ?> WIB
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <?php if ($reportType === 'events'): ?>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Judul Kegiatan</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Narasumber</th>
                            <th class="px-4 py-3">Tanggal Pelaksanaan</th>
                            <th class="px-4 py-3">Lokasi</th>
                            <th class="px-4 py-3">Kapasitas</th>
                            <th class="px-4 py-3">Status</th>
                        <?php elseif ($reportType === 'training'): ?>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Judul Pelatihan</th>
                            <th class="px-4 py-3">Instruktur</th>
                            <th class="px-4 py-3">Mulai</th>
                            <th class="px-4 py-3">Selesai</th>
                            <th class="px-4 py-3">Kuota</th>
                            <th class="px-4 py-3">Pendaftar</th>
                            <th class="px-4 py-3">Status</th>
                        <?php elseif ($reportType === 'scholarships'): ?>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Nama Program Beasiswa</th>
                            <th class="px-4 py-3">Mitra Penyelenggara</th>
                            <th class="px-4 py-3">IPK Min</th>
                            <th class="px-4 py-3">Mulai Dibuka</th>
                            <th class="px-4 py-3">Batas Akhir</th>
                            <th class="px-4 py-3">Status</th>
                        <?php else: ?>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">NIM</th>
                            <th class="px-4 py-3">Nama Mahasiswa</th>
                            <th class="px-4 py-3">Email Kampus</th>
                            <th class="px-4 py-3">Program Studi</th>
                            <th class="px-4 py-3">Fakultas</th>
                            <th class="px-4 py-3">Status Akun</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (!empty($reportData)): ?>
                        <?php foreach ($reportData as $row): ?>
                            <tr class="hover:bg-slate-50/80 transition">
                                <?php if ($reportType === 'events'): ?>
                                    <td class="px-4 py-3 font-mono text-slate-500">#<?= $row['id'] ?></td>
                                    <td class="px-4 py-3 font-semibold text-slate-900"><?= Security::e($row['title']) ?></td>
                                    <td class="px-4 py-3 text-slate-600"><?= Security::e($row['category_name'] ?? 'Akademik') ?></td>
                                    <td class="px-4 py-3 text-slate-700"><?= Security::e($row['speaker']) ?></td>
                                    <td class="px-4 py-3 text-slate-600"><?= date('d M Y', strtotime($row['start_date'])) ?></td>
                                    <td class="px-4 py-3 text-slate-500 truncate max-w-[150px]"><?= Security::e($row['location']) ?></td>
                                    <td class="px-4 py-3 font-medium text-slate-800"><?= (int)$row['total_registered'] ?> / <?= (int)$row['quota'] ?></td>
                                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700"><?= Security::e($row['status']) ?></span></td>

                                <?php elseif ($reportType === 'training'): ?>
                                    <td class="px-4 py-3 font-mono text-slate-500">#<?= $row['id'] ?></td>
                                    <td class="px-4 py-3 font-semibold text-slate-900"><?= Security::e($row['title']) ?></td>
                                    <td class="px-4 py-3 text-slate-700"><?= Security::e($row['instructor']) ?></td>
                                    <td class="px-4 py-3 text-slate-600"><?= date('d M Y', strtotime($row['start_date'])) ?></td>
                                    <td class="px-4 py-3 text-slate-600"><?= date('d M Y', strtotime($row['end_date'])) ?></td>
                                    <td class="px-4 py-3 text-slate-700"><?= (int)$row['quota'] ?></td>
                                    <td class="px-4 py-3 font-medium text-[#2d3e50]"><?= (int)$row['total_enrolled'] ?> Peserta</td>
                                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700"><?= Security::e($row['status']) ?></span></td>

                                <?php elseif ($reportType === 'scholarships'): ?>
                                    <td class="px-4 py-3 font-mono text-slate-500">#<?= $row['id'] ?></td>
                                    <td class="px-4 py-3 font-semibold text-slate-900"><?= Security::e($row['title']) ?></td>
                                    <td class="px-4 py-3 text-slate-700"><?= Security::e($row['provider']) ?></td>
                                    <td class="px-4 py-3 font-semibold text-slate-800"><?= number_format((float)$row['min_gpa'], 2) ?></td>
                                    <td class="px-4 py-3 text-slate-600"><?= date('d M Y', strtotime($row['start_date'])) ?></td>
                                    <td class="px-4 py-3 text-slate-600"><?= date('d M Y', strtotime($row['deadline'])) ?></td>
                                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700"><?= Security::e($row['status']) ?></span></td>

                                <?php else: ?>
                                    <td class="px-4 py-3 font-mono text-slate-500">#<?= $row['id'] ?></td>
                                    <td class="px-4 py-3 font-mono font-semibold text-slate-800"><?= Security::e($row['nim']) ?></td>
                                    <td class="px-4 py-3 font-semibold text-slate-900"><?= Security::e($row['name']) ?></td>
                                    <td class="px-4 py-3 text-slate-600"><?= Security::e($row['email']) ?></td>
                                    <td class="px-4 py-3 text-slate-700"><?= Security::e($row['prodi'] ?? 'Biro') ?></td>
                                    <td class="px-4 py-3 text-slate-600"><?= Security::e($row['fakultas'] ?? 'Rektorat') ?></td>
                                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200"><?= Security::e($row['status']) ?></span></td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-slate-400">
                                Tidak ada data yang ditemukan untuk kategori laporan ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Catatan Kebijakan Pelaporan -->
    <div class="bg-slate-50 rounded-xl border border-slate-200 p-5 text-xs text-slate-600 flex items-start gap-3">
        <i class="fa-solid fa-circle-check text-[#2d3e50] text-sm mt-0.5 flex-shrink-0"></i>
        <div>
            <p class="font-bold text-slate-900 mb-0.5">Validasi Dokumen Akreditasi & Kemahasiswaan UTM</p>
            <p class="text-slate-500 leading-relaxed">
                Seluruh berkas yang diekspor melalui modul pelaporan ini telah divalidasi dengan tanda tangan digital sistem dan memenuhi standar instrumen akreditasi program studi perguruan tinggi Universitas Trunojoyo Madura.
            </p>
        </div>
    </div>
</main>
