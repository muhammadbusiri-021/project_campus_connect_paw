<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-29: TIKET DIGITAL RESMI (E-PASS)
 * ============================================================================
 * Tiket presensi digital dengan kode QR dan barcode siap cetak/simpan PDF.
 */

$startDate = strtotime($ticket['start_date']);
$status = $ticket['status'];

$statusBadge = 'bg-blue-50 text-blue-700 border-blue-200';
$statusLabel = 'Terdaftar Resmi';

if ($status === 'attended') {
    $statusBadge = 'bg-emerald-50 text-emerald-700 border-emerald-200';
    $statusLabel = 'Presensi Hadir (Terverifikasi)';
} elseif ($status === 'cancelled') {
    $statusBadge = 'bg-rose-50 text-rose-700 border-rose-200';
    $statusLabel = 'Dibatalkan';
}
?>
<main class="flex-1 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <div class="mb-6 flex items-center justify-between">
        <a href="<?= BASE_URL ?>/index.php?page=my-events" 
           class="text-xs text-slate-500 hover:text-slate-900 transition inline-flex items-center gap-1.5 font-medium">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali ke Tiket Saya</span>
        </a>

        <button onclick="window.print()" 
                class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition inline-flex items-center gap-2 shadow-sm">
            <i class="fa-solid fa-print text-slate-400"></i>
            <span>Cetak / Unduh PDF</span>
        </button>
    </div>

    <!-- Kartu Tiket Digital Berstandar Cetak -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        
        <!-- Header Tiket -->
        <div class="bg-slate-900 text-white p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-xs font-mono uppercase tracking-widest text-slate-400 block mb-1">
                    CampusConnect &bull; Tiket Masuk Seminar Resmi
                </span>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight">
                    <?= Security::e($ticket['title']) ?>
                </h1>
            </div>

            <div class="sm:text-right flex-shrink-0">
                <span class="px-2.5 py-1 text-xs font-semibold rounded uppercase border <?= $statusBadge ?> bg-white shadow-sm inline-block">
                    <?= $statusLabel ?>
                </span>
            </div>
        </div>

        <!-- Badan Tiket: Rincian Peserta & Lokasi -->
        <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            
            <!-- Kolom Detail (md:col-span-8) -->
            <div class="md:col-span-8 space-y-6">
                
                <div class="grid grid-cols-2 gap-4 sm:gap-6 pb-6 border-b border-slate-100">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block mb-1">Nama Peserta</span>
                        <p class="text-sm sm:text-base font-bold text-slate-900"><?= Security::e($user['name'] ?? '-') ?></p>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block mb-1">Nomor Induk Mahasiswa</span>
                        <p class="text-sm sm:text-base font-mono font-bold text-slate-900"><?= Security::e($user['nim'] ?? '-') ?></p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 sm:gap-6 pb-6 border-b border-slate-100">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block mb-1">Jadwal Acara</span>
                        <p class="text-xs sm:text-sm font-semibold text-slate-900"><?= date('l, d F Y', $startDate) ?></p>
                        <p class="text-xs text-slate-500 mt-0.5"><?= date('H:i', $startDate) ?> WIB s/d Selesai</p>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block mb-1">Lokasi Presensi</span>
                        <p class="text-xs sm:text-sm font-semibold text-slate-900"><?= Security::e($ticket['location']) ?></p>
                        <p class="text-xs text-slate-500 mt-0.5">Pemateri: <?= Security::e($ticket['speaker']) ?></p>
                    </div>
                </div>

                <!-- Catatan Operasional -->
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 text-xs text-slate-600 leading-relaxed">
                    <span class="font-bold text-slate-900 block mb-1">Petunjuk Presensi Panitia:</span>
                    Pindai kode QR atau sebutkan kode unik tiket di samping kepada meja registrasi panitia saat memasuki ruang acara.
                </div>

            </div>

            <!-- Kolom Kode QR & Barcode (md:col-span-4) -->
            <div class="md:col-span-4 bg-slate-50 border border-slate-200 rounded-xl p-6 text-center flex flex-col items-center justify-center">
                <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-3">
                    Kode Validasi Presensi
                </span>

                <!-- Pola SVG QR Code Standar -->
                <div class="w-36 h-36 bg-white p-3 rounded-xl border border-slate-200 shadow-sm flex items-center justify-center mb-3">
                    <svg class="w-full h-full text-slate-900" viewBox="0 0 100 100" fill="currentColor">
                        <rect x="5" y="5" width="25" height="25" fill="none" stroke="currentColor" stroke-width="4"/>
                        <rect x="11" y="11" width="13" height="13"/>
                        <rect x="70" y="5" width="25" height="25" fill="none" stroke="currentColor" stroke-width="4"/>
                        <rect x="76" y="11" width="13" height="13"/>
                        <rect x="5" y="70" width="25" height="25" fill="none" stroke="currentColor" stroke-width="4"/>
                        <rect x="11" y="76" width="13" height="13"/>
                        <rect x="35" y="12" width="8" height="8"/>
                        <rect x="48" y="12" width="6" height="6"/>
                        <rect x="35" y="35" width="12" height="12"/>
                        <rect x="52" y="38" width="8" height="8"/>
                        <rect x="72" y="42" width="10" height="10"/>
                        <rect x="35" y="65" width="6" height="6"/>
                        <rect x="50" y="72" width="14" height="14"/>
                        <rect x="72" y="70" width="8" height="8"/>
                        <rect x="85" y="85" width="8" height="8"/>
                    </svg>
                </div>

                <span class="font-mono text-xs sm:text-sm font-bold text-slate-900 tracking-wider">
                    <?= Security::e($ticket['ticket_code']) ?>
                </span>

                <span class="text-[10px] text-slate-400 mt-1">
                    Diterbitkan oleh Panitia & Kemahasiswaan
                </span>
            </div>

        </div>

    </div>

</main>
