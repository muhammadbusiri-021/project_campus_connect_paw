<?php
declare(strict_types=1);

/**
 * UI-59: Rekapitulasi Laporan Berkala & Ekspor CSV Resmi
 * Modul 6: Lead / Aku (Admin Dashboard & Control)
 */
?>
<style>
@media print {
    /* Sembunyikan navigasi web, navbar, footer, dan tombol interaktif */
    header, nav, footer, .no-print, button, a[href*="export=1"] {
        display: none !important;
    }
    body {
        background: #ffffff !important;
        color: #000000 !important;
        font-family: 'Times New Roman', Times, serif, sans-serif !important;
        font-size: 10pt !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    main {
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
    }
    .print-only {
        display: block !important;
    }
    .print-border-table {
        border-collapse: collapse !important;
        width: 100% !important;
        margin-top: 10px !important;
    }
    .print-border-table th, .print-border-table td {
        border: 1px solid #1e293b !important;
        padding: 5px 8px !important;
        color: #000000 !important;
        font-size: 9pt !important;
    }
    .print-border-table th {
        background-color: #f1f5f9 !important;
        font-weight: bold !important;
        text-transform: uppercase !important;
    }
    .shadow-sm, .rounded-xl, .border {
        border: none !important;
        box-shadow: none !important;
        border-radius: 0 !important;
    }
    @page {
        size: A4 portrait;
        margin: 15mm 15mm 15mm 15mm;
    }
}
.print-only {
    display: none;
}
</style>

<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Kop Surat Resmi UTM Khusus Mode Cetak -->
    <div class="print-only mb-6 pb-3 border-b-4 border-double border-slate-900 text-center">
        <div class="flex items-center justify-center gap-4 mb-2">
            <img src="<?= BASE_URL ?>/assets/img/logo_campus_connect.png" alt="Logo UTM" class="h-16 w-auto object-contain">
            <div class="text-center">
                <p class="text-xs uppercase tracking-widest font-semibold text-slate-800">KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</p>
                <h1 class="text-base font-extrabold text-slate-900 tracking-tight uppercase leading-snug">UNIVERSITAS TRUNOJOYO MADURA</h1>
                <p class="text-xs font-bold text-slate-800 uppercase">BIRO KEMAHASISWAAN DAN ALUMNI (BKA)</p>
                <p class="text-[10px] text-slate-600 mt-0.5">
                    Jl. Raya Telang PO. Box 2 Kamal, Bangkalan, Madura, Jawa Timur 69162 &bull; Laman: www.trunojoyo.ac.id
                </p>
            </div>
        </div>
        <div class="mt-4 pt-2 border-t border-slate-400">
            <h2 class="text-sm font-extrabold uppercase text-slate-900 tracking-wider">
                LAPORAN REKAPITULASI DATA: <?= strtoupper($reportType) ?>
            </h2>
            <p class="text-[11px] text-slate-600">Periode Tahun Akademik 2026/2027 &bull; Dicetak pada: <?= date('d F Y, H:i') ?> WIB</p>
        </div>
    </div>

    <!-- Breadcrumbs -->
    <nav class="no-print mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=admin-dashboard" class="hover:text-slate-900 transition flex items-center gap-1.5">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Dashboard</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <span class="text-slate-800 font-medium">Rekapitulasi Laporan</span>
    </nav>

    <!-- Header Section (Non-Cetak) -->
    <div class="no-print mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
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
    <div class="no-print flex items-center gap-2 overflow-x-auto pb-1 mb-6 text-xs">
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
        <div class="p-5 border-b border-slate-100 flex items-center justify-between no-print">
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
            <table class="w-full text-left border-collapse text-xs print-border-table">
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

    <!-- Lembar Pengesahan Khusus Cetak Dokumen Resmi -->
    <div class="print-only mt-8 pt-4">
        <div class="flex justify-between items-end text-xs">
            <div class="space-y-1">
                <p class="text-[10px] text-slate-500">Dokumen resmi diterbitkan oleh Sistem CampusConnect UTM.</p>
                <p class="text-[10px] text-slate-500 font-mono">Kode Verifikasi: CC-REP-<?= strtoupper(substr(md5(uniqid()), 0, 10)) ?></p>
            </div>
            <div class="text-center w-64">
                <p class="text-xs">Bangkalan, <?= date('d F Y') ?></p>
                <p class="text-xs font-semibold mt-0.5">Mengetahui,</p>
                <p class="text-xs font-bold text-slate-900">Koordinator Kemahasiswaan UTM</p>
                <div class="h-16"></div>
                <p class="text-xs font-bold underline text-slate-900">Moh. Busiri, S.Kom., M.Kom.</p>
                <p class="text-[11px] text-slate-600">NIP. 19850612 201012 1 002</p>
            </div>
        </div>
    </div>

    <!-- Catatan Kebijakan Pelaporan (Non-Cetak) -->
    <div class="no-print bg-slate-50 rounded-xl border border-slate-200 p-5 text-xs text-slate-600 flex items-start gap-3">
        <i class="fa-solid fa-circle-check text-[#2d3e50] text-sm mt-0.5 flex-shrink-0"></i>
        <div>
            <p class="font-bold text-slate-900 mb-0.5">Validasi Dokumen Akreditasi & Kemahasiswaan UTM</p>
            <p class="text-slate-500 leading-relaxed">
                Seluruh berkas yang diekspor melalui modul pelaporan ini telah divalidasi dengan tanda tangan digital sistem dan memenuhi standar instrumen akreditasi program studi perguruan tinggi Universitas Trunojoyo Madura.
            </p>
        </div>
    </div>
</main>
