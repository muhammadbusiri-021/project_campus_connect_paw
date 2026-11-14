<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-35: UNDUHAN MODUL MATERI & SILABUS
 * ============================================================================
 * Halaman distribusi materi belajar, modul PDF, dan repositori latihan.
 */
?>
<main class="flex-1 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <div class="mb-6">
        <a href="<?= BASE_URL ?>/index.php?page=training-schedule" 
           class="text-xs text-slate-500 hover:text-slate-900 transition inline-flex items-center gap-1.5 font-medium">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali ke Jadwal Pelatihan</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        
        <!-- Header Materi -->
        <div class="pb-6 mb-6 border-b border-slate-100">
            <span class="px-2.5 py-0.5 text-[10px] font-bold uppercase rounded bg-emerald-50 text-emerald-700 border border-emerald-200">
                Pusat Sumber Belajar
            </span>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight mt-2">
                <?= Security::e($training['title']) ?>
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Instruktur Pengampu: <?= Security::e($training['instructor']) ?>
            </p>
        </div>

        <!-- Daftar Berkas Materi -->
        <div class="space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900">
                Modul Pembelajaran & Silabus Resmi
            </h2>

            <!-- Item Berkas 1: Silabus Utama -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-lg bg-white border border-slate-200 text-rose-600 flex items-center justify-center flex-shrink-0 text-base">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-xs sm:text-sm font-semibold text-slate-900 truncate">
                            Silabus & Panduan Praktikum (PDF)
                        </h3>
                        <p class="text-[11px] text-slate-500">
                            Berkas resmi instruktur &bull; Berisi alur sesi dan tugas mingguan
                        </p>
                    </div>
                </div>

                <a href="<?= BASE_URL ?>/<?= Security::e($training['material_file_url'] ?? 'materials/silabus.pdf') ?>" 
                   download
                   class="px-3.5 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium rounded-lg transition shadow-sm inline-flex items-center gap-1.5 flex-shrink-0">
                    <i class="fa-solid fa-download text-[11px]"></i>
                    <span>Unduh</span>
                </a>
            </div>

            <!-- Item Berkas 2: Starter Code Repository Placeholder -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-lg bg-white border border-slate-200 text-slate-800 flex items-center justify-center flex-shrink-0 text-base">
                        <i class="fa-brands fa-github"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-xs sm:text-sm font-semibold text-slate-900 truncate">
                            Repositori Praktikum Kode Sumber
                        </h3>
                        <p class="text-[11px] text-slate-500">
                            Template proyek terstandarisasi untuk studi kasus mahasiswa
                        </p>
                    </div>
                </div>

                <a href="https://github.com" 
                   target="_blank" 
                   rel="noopener noreferrer" 
                   class="px-3.5 py-1.5 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition inline-flex items-center gap-1.5 flex-shrink-0">
                    <span>Buka Repo</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
            </div>
        </div>

        <!-- Ketentuan Akademik Kelulusan -->
        <div class="mt-8 p-4 rounded-xl bg-blue-50/50 border border-blue-200 text-xs text-slate-700 space-y-1.5">
            <span class="font-bold text-blue-900 block"><i class="fa-solid fa-circle-info mr-1.5 text-blue-600"></i>Standar Kelulusan Sertifikasi:</span>
            <p class="text-slate-600 leading-relaxed">
                1. Mahasiswa wajib menghadiri minimal 80% dari total sesi kelas terjadwal.<br>
                2. Pengumpulan tugas proyek akhir dilakukan sebelum batas akhir masa perkuliahan.<br>
                3. Sertifikat digital bertanda tangan resmi instruktur akan diterbitkan otomatis setelah verifikasi selesai.
            </p>
        </div>

    </div>

</main>
