<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-19: RINCIAN TIKET DIGITAL & STATUS PRESENSI
 * ============================================================================
 * Tiket digital resmi berstandar verifikasi kode QR untuk presensi kegiatan.
 */

$isEvent = ($type === 'event');
$regStatus = $registration['status'] ?? 'pending';

$statusBadge = 'bg-blue-50 text-blue-700 border-blue-200';
$statusText = 'Terdaftar Resmi';

if ($regStatus === 'attended' || $regStatus === 'completed') {
    $statusBadge = 'bg-emerald-50 text-emerald-700 border-emerald-200';
    $statusText = $isEvent ? 'Presensi Terverifikasi (Hadir)' : 'Pelatihan Selesai';
} elseif ($regStatus === 'cancelled' || $regStatus === 'dropped') {
    $statusBadge = 'bg-rose-50 text-rose-700 border-rose-200';
    $statusText = 'Dibatalkan';
}
?>
<main class="flex-1 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <div class="mb-6 flex items-center justify-between">
        <a href="<?= BASE_URL ?>/index.php?page=my_activities" 
           class="text-xs text-slate-500 hover:text-slate-900 transition inline-flex items-center gap-1.5 font-medium">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali ke Aktivitas Saya</span>
        </a>

        <button onclick="window.print()" 
                class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition inline-flex items-center gap-2 shadow-sm">
            <i class="fa-solid fa-print text-slate-400"></i>
            <span>Cetak / Simpan Tiket</span>
        </button>
    </div>

    <!-- Tiket Digital Boarding Card (Print-Ready) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        
        <!-- Header Tiket -->
        <div class="bg-[#2d3e50] text-white p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-xs font-mono uppercase tracking-widest text-slate-400 block mb-1">
                    CampusConnect &bull; Official Digital Pass
                </span>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight">
                    <?= Security::e($activity['title']) ?>
                </h1>
            </div>

            <div class="sm:text-right flex-shrink-0">
                <span class="px-2.5 py-1 text-xs font-semibold rounded uppercase border <?= $statusBadge ?> bg-white shadow-sm inline-block">
                    <?= $statusText ?>
                </span>
            </div>
        </div>

        <!-- Rincian Informasi Tiket (Grid 2 Kolom) -->
        <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            
            <!-- Kolom Informasi Peserta & Jadwal (md:col-span-8) -->
            <div class="md:col-span-8 space-y-6">
                
                <div class="grid grid-cols-2 gap-4 sm:gap-6 pb-6 border-b border-slate-100">
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block mb-1">
                            Nama Peserta
                        </span>
                        <p class="text-sm sm:text-base font-bold text-slate-900">
                            <?= Security::e($user['name'] ?? '-') ?>
                        </p>
                    </div>

                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block mb-1">
                            Nomor Induk Mahasiswa
                        </span>
                        <p class="text-sm sm:text-base font-mono font-bold text-slate-900">
                            <?= Security::e($user['nim'] ?? '-') ?>
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 sm:gap-6 pb-6 border-b border-slate-100">
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block mb-1">
                            Waktu & Tanggal
                        </span>
                        <p class="text-xs sm:text-sm font-semibold text-slate-900">
                            <?= date('l, d F Y', strtotime($activity['start_date'])) ?>
                        </p>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Pukul <?= date('H:i', strtotime($activity['start_date'])) ?> WIB s/d selesai
                        </p>
                    </div>

                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block mb-1">
                            Lokasi / Ruangan
                        </span>
                        <p class="text-xs sm:text-sm font-semibold text-slate-900">
                            <?= Security::e($activity['location'] ?? 'Kampus Terpadu') ?>
                        </p>
                        <p class="text-xs text-slate-500 mt-0.5">
                            <?= $isEvent ? ('Narasumber: ' . Security::e($activity['speaker'])) : ('Instruktur: ' . Security::e($activity['instructor'])) ?>
                        </p>
                    </div>
                </div>

                <!-- Petunjuk Presensi Lapangan -->
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 text-xs text-slate-600 leading-relaxed">
                    <span class="font-bold text-slate-900 block mb-1">Instruksi Presensi:</span>
                    Tunjukkan barcode atau kode unik tiket ini kepada petugas registrasi di pintu masuk gedung untuk pemindaian presensi otomatis dan validasi sertifikat.
                </div>

            </div>

            <!-- Kolom Kode Tiket & Kode QR (md:col-span-4) -->
            <div class="md:col-span-4 bg-slate-50 border border-slate-200 rounded-xl p-6 text-center flex flex-col items-center justify-center">
                <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-3">
                    Kode Tiket Unik
                </span>

                <!-- QR Code Box Representasional -->
                <div class="w-36 h-36 bg-white p-3 rounded-xl border border-slate-200 shadow-sm flex items-center justify-center mb-3">
                    <svg class="w-full h-full text-slate-900" viewBox="0 0 100 100" fill="currentColor">
                        <!-- Pola SVG QR Code Standar -->
                        <rect x="5" y="5" width="25" height="25" fill="none" stroke="currentColor" stroke-width="4"/>
                        <rect x="11" y="11" width="13" height="13"/>
                        <rect x="70" y="5" width="25" height="25" fill="none" stroke="currentColor" stroke-width="4"/>
                        <rect x="76" y="11" width="13" height="13"/>
                        <rect x="5" y="70" width="25" height="25" fill="none" stroke="currentColor" stroke-width="4"/>
                        <rect x="11" y="76" width="13" height="13"/>
                        <rect x="35" y="10" width="6" height="6"/>
                        <rect x="45" y="10" width="6" height="6"/>
                        <rect x="55" y="20" width="6" height="6"/>
                        <rect x="35" y="35" width="10" height="10"/>
                        <rect x="55" y="40" width="10" height="10"/>
                        <rect x="75" y="45" width="8" height="8"/>
                        <rect x="35" y="60" width="8" height="8"/>
                        <rect x="50" y="70" width="12" height="12"/>
                        <rect x="70" y="75" width="8" height="8"/>
                        <rect x="85" y="85" width="8" height="8"/>
                    </svg>
                </div>

                <span class="font-mono text-xs sm:text-sm font-bold text-slate-900 tracking-wider">
                    <?= Security::e($registration['ticket_code'] ?? 'CC-TRN-2026') ?>
                </span>

                <span class="text-[10px] text-slate-400 mt-1">
                    Diterbitkan oleh Biro Kemahasiswaan
                </span>
            </div>

        </div>

    </div>

</main>
