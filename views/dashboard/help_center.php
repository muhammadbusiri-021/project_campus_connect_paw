<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-20: PUSAT BANTUAN & PANDUAN MAHASISWA
 * ============================================================================
 * Dokumentasi operasional terpadu, tanya-jawab (FAQ), dan kontak layanan resmi.
 */
?>
<main class="flex-1 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Pusat Bantuan -->
    <div class="text-center max-w-xl mx-auto mb-10">
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
            Pusat Bantuan & Panduan Sistem
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-2">
            Pertanyaan yang sering diajukan seputar registrasi kegiatan, sertifikasi pelatihan, dan beasiswa mahasiswa.
        </p>
    </div>

    <!-- 4 Kategori FAQ Utama -->
    <div class="space-y-6 mb-12">
        
        <!-- Seksi FAQ 1: Pendaftaran Event & E-Tiket -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900 pb-3 mb-4 border-b border-slate-100 flex items-center gap-2">
                <i class="fa-solid fa-ticket text-blue-600"></i> Pendaftaran Acara & E-Tiket Digital
            </h2>
            
            <div class="space-y-4 text-xs sm:text-sm">
                <div>
                    <h3 class="font-semibold text-slate-900 mb-1">Bagaimana cara mendapatkan e-tiket setelah mendaftar event?</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Setelah melakukan konfirmasi pendaftaran pada halaman event, tiket digital otomatis diterbitkan dengan kode unik. Anda dapat melihat dan mencetak e-tiket tersebut kapan saja melalui menu <a href="<?= BASE_URL ?>/index.php?page=my_activities" class="text-blue-600 font-medium underline">Aktivitas Saya</a>.
                    </p>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <h3 class="font-semibold text-slate-900 mb-1">Apakah e-tiket wajib dicetak fisik saat hari pelaksanaan?</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Tidak wajib. Petugas registrasi presensi di lokasi dapat memindai barcode atau memeriksa kode tiket langsung dari layar ponsel Anda.
                    </p>
                </div>
            </div>
        </div>

        <!-- Seksi FAQ 2: Pelatihan Bersertifikat -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900 pb-3 mb-4 border-b border-slate-100 flex items-center gap-2">
                <i class="fa-solid fa-graduation-cap text-emerald-600"></i> Pelatihan & Sertifikat Kelulusan
            </h2>
            
            <div class="space-y-4 text-xs sm:text-sm">
                <div>
                    <h3 class="font-semibold text-slate-900 mb-1">Kapan sertifikat pelatihan dapat diunduh?</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Sertifikat pelatihan akan diterbitkan oleh instruktur setelah seluruh sesi pembelajaran selesai dan kehadiran mahasiswa memenuhi kuota minimal 80%. Status akan diperbarui menjadi 'Selesai' di dashboard Anda.
                    </p>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <h3 class="font-semibold text-slate-900 mb-1">Di mana saya bisa mengakses materi atau silabus workshop?</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Tautan berkas materi dan repository praktikum dapat diakses langsung pada halaman rincian pelatihan yang Anda ikuti.
                    </p>
                </div>
            </div>
        </div>

        <!-- Seksi FAQ 3: Kompetisi & Beasiswa -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900 pb-3 mb-4 border-b border-slate-100 flex items-center gap-2">
                <i class="fa-solid fa-award text-purple-600"></i> Kompetisi Mahasiswa & Program Beasiswa
            </h2>
            
            <div class="space-y-4 text-xs sm:text-sm">
                <div>
                    <h3 class="font-semibold text-slate-900 mb-1">Apakah mahasiswa boleh mendaftar lebih dari satu program beasiswa?</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Mahasiswa diizinkan mengajukan beberapa pendaftaran beasiswa, namun sesuai regulasi universitas, mahasiswa hanya berhak menerima 1 (satu) beasiswa pembiayaan aktif pada periode semester yang sama.
                    </p>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <h3 class="font-semibold text-slate-900 mb-1">Bagaimana alur pengajuan surat tugas delegasi lomba kampus?</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Silakan unggah proposal tim atau bukti lolos tahap seleksi ke loket layanan kemahasiswaan atau hubungi admin fakultas melalui email resmi.
                    </p>
                </div>
            </div>
        </div>

    </div>

    <!-- Informasi Kontak Layanan Resmi -->
    <div class="bg-[#2d3e50] text-white rounded-2xl p-6 sm:p-8">
        <div class="max-w-2xl">
            <h2 class="text-lg sm:text-xl font-bold tracking-tight">Butuh Dukungan Teknis Tambahan?</h2>
            <p class="text-xs sm:text-sm text-slate-300 mt-1 leading-relaxed">
                Tim layanan Biro Kemahasiswaan dan Administrasi Sistem siap membantu kendala akun, tiket presensi, atau verifikasi data Anda.
            </p>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="p-3 bg-[#1e2b37] rounded-lg border border-slate-700/60">
                    <span class="text-slate-400 block mb-1">Loket Fisik Layanan:</span>
                    <p class="font-medium text-white">Gedung Pusat Rektorat Lt. 2, Sayap Timur</p>
                    <p class="text-slate-400 mt-0.5">Senin &ndash; Jumat (08.00 &ndash; 16.00 WIB)</p>
                </div>

                <div class="p-3 bg-[#1e2b37] rounded-lg border border-slate-700/60">
                    <span class="text-slate-400 block mb-1">Surel & Kontak Bantuan:</span>
                    <p class="font-medium text-white">kemahasiswaan@kampus.ac.id</p>
                    <p class="text-slate-400 mt-0.5">Layanan Helpdesk Pusat Kampus</p>
                </div>
            </div>
        </div>
    </div>

</main>
