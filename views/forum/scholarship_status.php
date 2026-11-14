<?php
declare(strict_types=1);

/**
 * UI-50: Pelacak Tahapan Seleksi & Linimasa Berkas
 * Modul 5: Riadi (Forum Komunitas & Beasiswa)
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=scholarships" class="hover:text-slate-900 transition flex items-center gap-1.5">
            <i class="fa-solid fa-graduation-cap"></i>
            <span>Direktori Beasiswa</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <span class="text-slate-800 font-medium">Pelacak Status & Linimasa</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 rounded-full">
                    Monitoring Seleksi
                </span>
                <span class="text-xs text-slate-400">Modul 5 &bull; UI-50</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Pelacak Status & Linimasa Beasiswa
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Pantau linimasa batas waktu pendaftaran dan tahapan seleksi beasiswa mahasiswa
            </p>
        </div>

        <a href="<?= BASE_URL ?>/index.php?page=scholarship-requirements" 
           class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition shadow-sm inline-flex items-center gap-2 self-start sm:self-auto">
            <i class="fa-solid fa-file-circle-check text-slate-500"></i>
            <span>Cek Kelengkapan Berkas</span>
        </a>
    </div>

    <!-- Metrik Ringkas -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Program Dipantau</p>
            <p class="text-2xl font-bold text-slate-900 mt-1"><?= count($trackedScholarships) ?></p>
            <p class="text-[11px] text-slate-400 mt-1">Tersimpan di akun Anda</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Mendekati Batas Akhir</p>
            <p class="text-2xl font-bold text-amber-600 mt-1"><?= count($urgentDeadlines) ?></p>
            <p class="text-[11px] text-slate-400 mt-1">Dalam 30 hari ke depan</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Status Validasi Biro</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">Siap</p>
            <p class="text-[11px] text-slate-400 mt-1">Layanan legalisasi aktif</p>
        </div>
    </div>

    <!-- Grid: Linimasa & Tahapan Seleksi -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        
        <!-- Kolom Kiri & Tengah: Program Dipantau & Deadline -->
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <h2 class="text-base font-bold text-slate-900 mb-1 flex items-center gap-2">
                    <i class="fa-regular fa-calendar-check text-blue-600"></i>
                    <span>Jadwal Penutupan Beasiswa Terdekat</span>
                </h2>
                <p class="text-xs text-slate-500 mb-5">
                    Pastikan seluruh dokumen rekomendasi dan transkrip selesai sebelum batas waktu
                </p>

                <?php if (!empty($urgentDeadlines)): ?>
                    <div class="space-y-3">
                        <?php foreach ($urgentDeadlines as $ud): 
                            $udTime = strtotime($ud['deadline']);
                            $daysLeft = (int)ceil(($udTime - time()) / 86400);
                        ?>
                            <div class="p-4 rounded-lg border border-slate-200 hover:border-slate-300 transition flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div>
                                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                                        <?= Security::e($ud['provider']) ?>
                                    </span>
                                    <h3 class="text-sm font-bold text-slate-900 mt-0.5">
                                        <a href="<?= BASE_URL ?>/index.php?page=scholarship-detail&id=<?= (int)$ud['id'] ?>" class="hover:text-blue-600 transition">
                                            <?= Security::e($ud['title']) ?>
                                        </a>
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Batas Akhir: <strong class="text-slate-700"><?= date('d M Y', $udTime) ?></strong> &bull; IPK Min: <?= number_format((float)$ud['min_gpa'], 2) ?>
                                    </p>
                                </div>

                                <div class="flex items-center gap-3 self-start sm:self-center">
                                    <span class="px-2.5 py-1 text-xs font-bold rounded <?= $daysLeft <= 7 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200' ?>">
                                        <?= $daysLeft === 0 ? 'Hari Ini' : $daysLeft . ' Hari Lagi' ?>
                                    </span>
                                    <a href="<?= BASE_URL ?>/index.php?page=scholarship-detail&id=<?= (int)$ud['id'] ?>" 
                                       class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium rounded-lg transition">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-xs text-slate-400 py-4 text-center">
                        Tidak ada program beasiswa yang mendekati batas waktu dalam 30 hari ke depan.
                    </p>
                <?php endif; ?>
            </div>

            <!-- Program Tersimpan Mahasiswa -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <i class="fa-regular fa-bookmark text-slate-500"></i>
                        <span>Program Yang Anda Pantau (<?= count($trackedScholarships) ?>)</span>
                    </h2>
                    <a href="<?= BASE_URL ?>/index.php?page=scholarship-bookmarks" class="text-xs font-medium text-blue-600 hover:text-blue-700">
                        Kelola Arsip &rarr;
                    </a>
                </div>

                <?php if (!empty($trackedScholarships)): ?>
                    <div class="divide-y divide-slate-100">
                        <?php foreach ($trackedScholarships as $ts): 
                            $tsDeadline = strtotime($ts['deadline']);
                            $tsDays = (int)ceil(($tsDeadline - time()) / 86400);
                        ?>
                            <div class="py-3.5 flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">
                                        <?= Security::e($ts['title']) ?>
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        <?= Security::e($ts['provider']) ?> &bull; Ditutup: <?= date('d M Y', $tsDeadline) ?>
                                    </p>
                                </div>
                                <span class="px-2 py-0.5 text-xs font-semibold rounded <?= $tsDays >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                    <?= $tsDays >= 0 ? 'Aktif' : 'Selesai' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-xs text-slate-400 py-3">
                        Anda belum menandai beasiswa apapun. Kunjungi direktori untuk menyimpan program impian Anda.
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Kolom Kanan: 4 Tahapan Seleksi Beasiswa -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100">
                    Alur Seleksi Kemahasiswaan
                </h3>
                
                <div class="mt-5 space-y-5 text-xs">
                    <!-- Tahap 1 -->
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs flex-shrink-0">
                            1
                        </div>
                        <div>
                            <p class="font-bold text-slate-900">Pemberkasan Online</p>
                            <p class="text-slate-500 text-[11px] mt-0.5 leading-relaxed">
                                Mahasiswa mengisi formulir mitra dan mengunggah berkas syarat (KTM, KHS, Transkrip).
                            </p>
                        </div>
                    </div>

                    <!-- Tahap 2 -->
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xs border border-slate-200 flex-shrink-0">
                            2
                        </div>
                        <div>
                            <p class="font-bold text-slate-900">Validasi Administrasi</p>
                            <p class="text-slate-500 text-[11px] mt-0.5 leading-relaxed">
                                Verifikasi keabsahan data nilai IPK dan surat bebas beasiswa ganda oleh Biro Rektorat.
                            </p>
                        </div>
                    </div>

                    <!-- Tahap 3 -->
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xs border border-slate-200 flex-shrink-0">
                            3
                        </div>
                        <div>
                            <p class="font-bold text-slate-900">Wawancara & Asesmen</p>
                            <p class="text-slate-500 text-[11px] mt-0.5 leading-relaxed">
                                Seleksi kepribadian, kepemimpinan, dan komitmen kontribusi oleh tim penyeleksi mitra.
                            </p>
                        </div>
                    </div>

                    <!-- Tahap 4 -->
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xs border border-slate-200 flex-shrink-0">
                            4
                        </div>
                        <div>
                            <p class="font-bold text-slate-900">Penetapan SK & Pencairan</p>
                            <p class="text-slate-500 text-[11px] mt-0.5 leading-relaxed">
                                Penerbitan Surat Keputusan penerima beasiswa dan penyaluran dana bantuan pendidikan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jam Kerja Pelayanan BAAK -->
            <div class="bg-slate-50 rounded-xl border border-slate-200 p-5 text-xs text-slate-600">
                <p class="font-bold text-slate-900 mb-1 flex items-center gap-1.5">
                    <i class="fa-regular fa-clock text-slate-500"></i>
                    <span>Jadwal Loket Kemahasiswaan</span>
                </p>
                <p class="text-slate-500 text-[11px] leading-relaxed">
                    Pelayanan tanda tangan dekanat dan pengesahan transkrip dibuka setiap hari kerja pukul 08.00 hingga 15.30 WIB di Gd. Rektorat Sayap Timur.
                </p>
            </div>
        </div>
    </div>
</main>
