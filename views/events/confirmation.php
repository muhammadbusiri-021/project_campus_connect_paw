<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-27: KONFIRMASI PENDAFTARAN BERHASIL
 * ============================================================================
 * Halaman konfirmasi penerbitan tiket digital dan rincian e-pass mahasiswa.
 */
?>
<main class="flex-1 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full">
    
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-10 text-center">
        <!-- Ikon Sukses -->
        <div class="w-14 h-14 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200 flex items-center justify-center mx-auto mb-4 text-2xl">
            <i class="fa-solid fa-check"></i>
        </div>

        <span class="px-2.5 py-1 text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded uppercase">
            Pendaftaran Berhasil Dikonfirmasi
        </span>

        <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight mt-3">
            E-Tiket Anda Telah Diterbitkan
        </h1>

        <p class="text-xs sm:text-sm text-slate-500 mt-2 max-w-md mx-auto leading-relaxed">
            Terima kasih telah mendaftar. Data kepesertaan Anda telah tervalidasi pada sistem presensi acara.
        </p>

        <!-- Kotak Rincian Tiket Diterbitkan -->
        <div class="my-6 p-5 rounded-xl bg-slate-50 border border-slate-200 text-left space-y-3">
            <div>
                <span class="text-[10px] uppercase font-bold text-slate-400 block">Kegiatan</span>
                <span class="text-sm font-bold text-slate-900"><?= Security::e($registration['title']) ?></span>
            </div>

            <div class="grid grid-cols-2 gap-4 pt-2 border-t border-slate-200 text-xs">
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Kode Unik Tiket</span>
                    <span class="font-mono font-bold text-slate-900"><?= Security::e($registration['ticket_code']) ?></span>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Waktu Pelaksanaan</span>
                    <span class="font-medium text-slate-900"><?= date('d M Y, H:i', strtotime($registration['start_date'])) ?> WIB</span>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-200 text-xs">
                <span class="text-[10px] uppercase font-bold text-slate-400 block">Lokasi Ruangan</span>
                <span class="font-medium text-slate-900"><?= Security::e($registration['location']) ?></span>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="<?= BASE_URL ?>/index.php?page=event-ticket&id=<?= $registration['id'] ?>" 
               class="w-full sm:w-auto px-5 py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center justify-center gap-2">
                <i class="fa-solid fa-qrcode"></i>
                <span>Buka E-Tiket Saya</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=events" 
               class="w-full sm:w-auto px-5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition inline-flex items-center justify-center">
                Kembali ke Katalog
            </a>
        </div>
    </div>

</main>
