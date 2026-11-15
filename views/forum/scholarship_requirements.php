<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-48: PANDUAN BERKAS & CHECKLIST VERIFIKASI BEASISWA
 * ============================================================================
 * Modul 5: Riadi Santoso (Forum Komunitas & Beasiswa)
 * Standar Desain: Dicoding Dark Slate (#2d3e50).
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=scholarships" class="hover:text-slate-900 transition flex items-center gap-1.5 font-medium">
            <i class="fa-solid fa-graduation-cap text-slate-400"></i>
            <span>Direktori Beasiswa</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
        <span class="text-slate-800 font-semibold">Panduan &amp; Checklist Berkas</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 border-b border-slate-200/80 pb-6">
        <div class="flex items-center gap-2 mb-1">
            <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 rounded">
                Standar Kelengkapan
            </span>
            <span class="text-xs text-slate-400">&bull;</span>
            <span class="text-xs text-slate-500">Universitas Trunojoyo Madura</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Panduan &amp; Checklist Berkas Beasiswa
        </h1>
        <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
            Panduan verifikasi administrasi, syarat berkas standar, dan format surat resmi kemahasiswaan Universitas Trunojoyo Madura.
        </p>
    </div>

    <?php if (!empty($scholarship)): ?>
        <div class="mb-8 p-4 bg-blue-50 border border-blue-200 rounded-xl flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-[#2d3e50] text-white flex items-center justify-center font-bold text-sm flex-shrink-0">
                    <i class="fa-solid fa-bookmark"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-blue-900">Beasiswa yang Dipilih:</p>
                    <p class="text-sm font-bold text-blue-950"><?= Security::e($scholarship['title']) ?></p>
                </div>
            </div>
            <a href="<?= BASE_URL ?>/index.php?page=scholarship-detail&id=<?= (int)$scholarship['id'] ?>" 
               class="px-3.5 py-1.5 bg-white text-[#2d3e50] hover:bg-slate-50 border border-slate-300 rounded-lg text-xs font-semibold transition whitespace-nowrap shadow-xs">
                Lihat Detail Program
            </a>
        </div>
    <?php endif; ?>

    <!-- Grid 3 Kategori Checklist Dokumen -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <!-- 1. Berkas Identitas -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-base mb-4 border border-slate-200">
                    <i class="fa-regular fa-id-card"></i>
                </div>
                <h2 class="text-base font-bold text-slate-900">1. Dokumen Identitas</h2>
                <p class="text-xs text-slate-500 mt-1 mb-4">
                    Berkas dasar verifikasi status kependudukan dan status kemahasiswaan aktif UTM.
                </p>

                <ul class="space-y-3 text-xs text-slate-600">
                    <li class="flex items-start gap-2.5">
                        <i class="fa-regular fa-square-check text-emerald-600 mt-0.5 text-sm flex-shrink-0"></i>
                        <span><strong>KTM Aktif:</strong> Kartu Tanda Mahasiswa UTM yang masih berlaku pada semester berjalan.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="fa-regular fa-square-check text-emerald-600 mt-0.5 text-sm flex-shrink-0"></i>
                        <span><strong>KTP &amp; KK:</strong> Salinan Kartu Tanda Penduduk dan Kartu Keluarga yang terbaca jelas.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="fa-regular fa-square-check text-emerald-600 mt-0.5 text-sm flex-shrink-0"></i>
                        <span><strong>Pasfoto Terbaru:</strong> Berlatar merah atau biru dengan pakaian kemeja formal almamater.</span>
                    </li>
                </ul>
            </div>
            <div class="mt-6 pt-3 border-t border-slate-100 text-[11px] text-slate-400">
                Format yang disarankan: PDF / JPG (maks. 1 MB per berkas)
            </div>
        </div>

        <!-- 2. Berkas Akademik -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-base mb-4 border border-blue-100">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <h2 class="text-base font-bold text-slate-900">2. Berkas Akademik</h2>
                <p class="text-xs text-slate-500 mt-1 mb-4">
                    Bukti prestasi akademik dan validasi semester aktif oleh Rektorat UTM.
                </p>

                <ul class="space-y-3 text-xs text-slate-600">
                    <li class="flex items-start gap-2.5">
                        <i class="fa-regular fa-square-check text-blue-600 mt-0.5 text-sm flex-shrink-0"></i>
                        <span><strong>Transkrip Nilai Resmi:</strong> Memuat IPK kumulatif dengan legalisasi BAAK Graha Utama UTM.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="fa-regular fa-square-check text-blue-600 mt-0.5 text-sm flex-shrink-0"></i>
                        <span><strong>Surat Keterangan Aktif (SKMA):</strong> Diterbitkan bagian kemahasiswaan fakultas masing-masing.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="fa-regular fa-square-check text-blue-600 mt-0.5 text-sm flex-shrink-0"></i>
                        <span><strong>Surat Rekomendasi Dosen:</strong> Rekomendasi tertulis dari Dosen Pembimbing Akademik / Kaprodi.</span>
                    </li>
                </ul>
            </div>
            <div class="mt-6 pt-3 border-t border-slate-100 text-[11px] text-slate-400">
                Pengurusan transkrip legalisir: 1 s/d 2 hari kerja di BAAK Graha Utama UTM
            </div>
        </div>

        <!-- 3. Berkas Penunjang -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-base mb-4 border border-purple-100">
                    <i class="fa-solid fa-award"></i>
                </div>
                <h2 class="text-base font-bold text-slate-900">3. Portofolio &amp; Finansial</h2>
                <p class="text-xs text-slate-500 mt-1 mb-4">
                    Dokumen pendukung untuk menambah bobot penilaian komite penyeleksi beasiswa.
                </p>

                <ul class="space-y-3 text-xs text-slate-600">
                    <li class="flex items-start gap-2.5">
                        <i class="fa-regular fa-square-check text-purple-600 mt-0.5 text-sm flex-shrink-0"></i>
                        <span><strong>Curriculum Vitae (CV):</strong> Format ATS-friendly memuat pengalaman organisasi dan proyek.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="fa-regular fa-square-check text-purple-600 mt-0.5 text-sm flex-shrink-0"></i>
                        <span><strong>Sertifikat Prestasi:</strong> Bukti kejuaraan lomba atau kepanitiaan dalam 3 tahun terakhir.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="fa-regular fa-square-check text-purple-600 mt-0.5 text-sm flex-shrink-0"></i>
                        <span><strong>Surat Keterangan Penghasilan:</strong> Slip gaji orang tua atau SKTM dari aparat kelurahan.</span>
                    </li>
                </ul>
            </div>
            <div class="mt-6 pt-3 border-t border-slate-100 text-[11px] text-slate-400">
                Pastikan dokumen tersusun urut sesuai petunjuk mitra
            </div>
        </div>
    </div>

    <!-- Unduhan Dokumen Format Resmi -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-7 shadow-sm mb-8">
        <h2 class="text-base font-bold text-slate-900 mb-1">
            Format Dokumen Kemahasiswaan Resmi UTM
        </h2>
        <p class="text-xs text-slate-500 mb-5">
            Gunakan format baku resmi berikut untuk mempercepat proses legalisasi di tingkat biro rektorat Graha Utama
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded-lg border border-slate-200 bg-slate-50/60 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-blue-100 text-[#2d3e50] flex items-center justify-center font-bold text-sm">
                        <i class="fa-regular fa-file-word"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-slate-900">Format Surat Rekomendasi Dosen</h3>
                        <p class="text-[11px] text-slate-500">Standar Kemahasiswaan UTM (DOCX &bull; 45 KB)</p>
                    </div>
                </div>
                <a href="<?= BASE_URL ?>/index.php?page=help_center" 
                   class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded text-xs font-semibold transition shadow-xs">
                    Unduh Format
                </a>
            </div>

            <div class="p-4 rounded-lg border border-slate-200 bg-slate-50/60 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-blue-100 text-[#2d3e50] flex items-center justify-center font-bold text-sm">
                        <i class="fa-regular fa-file-word"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-slate-900">Surat Pernyataan Bebas Beasiswa Ganda</h3>
                        <p class="text-[11px] text-slate-500">Bermeterai Rp 10.000 (DOCX &bull; 38 KB)</p>
                    </div>
                </div>
                <a href="<?= BASE_URL ?>/index.php?page=help_center" 
                   class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded text-xs font-semibold transition shadow-xs">
                    Unduh Format
                </a>
            </div>
        </div>
    </div>

    <!-- Tips Lolos Seleksi Berkas -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-3 flex items-center gap-2">
            <i class="fa-solid fa-lightbulb text-amber-500 text-sm"></i>
            <span>Tips Lolos Seleksi Administrasi Beasiswa</span>
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs text-slate-600 mt-4">
            <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80">
                <p class="font-bold text-slate-900 mb-1">Standarisasi Nama Berkas</p>
                <p class="text-slate-500 leading-relaxed">
                    Gunakan format nama file seragam, contoh: <code>Transkrip_NIM_NamaLengkap.pdf</code> agar panitia mudah memverifikasi.
                </p>
            </div>
            <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80">
                <p class="font-bold text-slate-900 mb-1">Periksa Kejelasan Scan</p>
                <p class="text-slate-500 leading-relaxed">
                    Hindari hasil foto kamera yang buram atau miring. Gunakan pemindai dokumen beresolusi minimal 300 DPI.
                </p>
            </div>
            <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80">
                <p class="font-bold text-slate-900 mb-1">Ajukan Sebelum H-3</p>
                <p class="text-slate-500 leading-relaxed">
                    Jangan menunggu batas akhir penutupan untuk menghindari kegagalan upload akibat lonjakan lalu lintas server mitra.
                </p>
            </div>
        </div>
    </div>
</main>
