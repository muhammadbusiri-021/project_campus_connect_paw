<?php
declare(strict_types=1);

/**
 * UI-47: Rincian Program Beasiswa & Link Mitra
 * Modul 5: Riadi (Forum Komunitas & Beasiswa)
 */

$deadlineTime = strtotime($scholarship['deadline']);
$daysLeft     = (int)ceil(($deadlineTime - time()) / 86400);
$isOpen       = ($scholarship['status'] === 'open' && $daysLeft >= 0);
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=scholarships" class="hover:text-slate-900 transition flex items-center gap-1.5">
            <i class="fa-solid fa-graduation-cap"></i>
            <span>Direktori Beasiswa</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <span class="text-slate-800 font-medium truncate max-w-xs sm:max-w-md">
            <?= Security::e($scholarship['title']) ?>
        </span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- Kolom Utama: Rincian Beasiswa -->
        <div class="lg:col-span-3 space-y-6">
            
            <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                
                <!-- Header Atas: Mitra & Status -->
                <div class="flex flex-wrap items-center justify-between gap-3 pb-5 mb-5 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200 rounded">
                            <?= Security::e($scholarship['provider']) ?>
                        </span>
                        <?php if ($isOpen): ?>
                            <span class="px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded">
                                <?= $daysLeft <= 7 ? 'Segera Tutup (' . $daysLeft . ' Hari)' : 'Pendaftaran Dibuka' ?>
                            </span>
                        <?php else: ?>
                            <span class="px-2.5 py-1 text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200 rounded">
                                Pendaftaran Ditutup
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if (Auth::check()): ?>
                        <form method="POST" action="<?= BASE_URL ?>/index.php?page=scholarship-detail&id=<?= (int)$scholarship['id'] ?>">
                            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                            <input type="hidden" name="action" value="toggle_bookmark">
                            <button type="submit" 
                                    class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg text-xs font-medium transition inline-flex items-center gap-2 shadow-sm">
                                <i class="<?= $isBookmarked ? 'fa-solid fa-bookmark text-blue-600' : 'fa-regular fa-bookmark text-slate-400' ?>"></i>
                                <span><?= $isBookmarked ? 'Tersimpan di Beasiswa Saya' : 'Simpan Program Ini' ?></span>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>

                <!-- Judul Utama -->
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 leading-snug tracking-tight">
                    <?= Security::e($scholarship['title']) ?>
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Diselenggarakan oleh <strong class="text-slate-700"><?= Security::e($scholarship['provider']) ?></strong>
                </p>

                <!-- 4 Kotak Parameter Kunci -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 my-7">
                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-center sm:text-left">
                        <span class="text-[11px] font-medium text-slate-500 uppercase tracking-wider block">IPK Minimal</span>
                        <span class="text-lg font-bold text-slate-900 mt-0.5 block">
                            <?= number_format((float)$scholarship['min_gpa'], 2) ?>
                        </span>
                    </div>

                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-center sm:text-left">
                        <span class="text-[11px] font-medium text-slate-500 uppercase tracking-wider block">Batas Pendaftaran</span>
                        <span class="text-sm font-bold text-slate-900 mt-0.5 block">
                            <?= date('d M Y', $deadlineTime) ?>
                        </span>
                    </div>

                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-center sm:text-left">
                        <span class="text-[11px] font-medium text-slate-500 uppercase tracking-wider block">Mulai Dibuka</span>
                        <span class="text-sm font-bold text-slate-900 mt-0.5 block">
                            <?= date('d M Y', strtotime($scholarship['start_date'])) ?>
                        </span>
                    </div>

                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-center sm:text-left">
                        <span class="text-[11px] font-medium text-slate-500 uppercase tracking-wider block">Sisa Waktu</span>
                        <span class="text-sm font-bold <?= $daysLeft <= 7 ? 'text-amber-600' : 'text-emerald-600' ?> mt-0.5 block">
                            <?= $daysLeft >= 0 ? $daysLeft . ' Hari Lagi' : 'Telah Berakhir' ?>
                        </span>
                    </div>
                </div>

                <!-- 1. Deskripsi Program -->
                <div class="space-y-6 text-sm text-slate-700">
                    <div>
                        <h2 class="text-base font-bold text-slate-900 mb-2.5 flex items-center gap-2">
                            <i class="fa-solid fa-circle-info text-blue-600 text-xs"></i>
                            <span>Tentang Program Beasiswa</span>
                        </h2>
                        <div class="leading-relaxed text-slate-700 whitespace-pre-line">
                            <?= Security::e($scholarship['description']) ?>
                        </div>
                    </div>

                    <!-- 2. Persyaratan & Kriteria -->
                    <div class="pt-5 border-t border-slate-100">
                        <h2 class="text-base font-bold text-slate-900 mb-2.5 flex items-center gap-2">
                            <i class="fa-solid fa-list-check text-blue-600 text-xs"></i>
                            <span>Persyaratan & Kriteria Pelamar</span>
                        </h2>
                        <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 text-slate-800 leading-relaxed whitespace-pre-line font-normal text-xs sm:text-sm">
                            <?= Security::e($scholarship['requirements']) ?>
                        </div>
                    </div>

                    <!-- 3. Tautan Panduan Berkas Khusus -->
                    <div class="pt-5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-4 rounded-lg bg-blue-50/60 border border-blue-100">
                        <div>
                            <h3 class="text-xs font-bold text-blue-900">Perlu Bantuan Persiapan Berkas?</h3>
                            <p class="text-xs text-blue-700 mt-0.5">
                                Unduh format surat rekomendasi, permohonan transkrip nilai, dan checklist verifikasi.
                            </p>
                        </div>
                        <a href="<?= BASE_URL ?>/index.php?page=scholarship-requirements&id=<?= (int)$scholarship['id'] ?>" 
                           class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition inline-flex items-center gap-1.5 shadow-sm whitespace-nowrap self-start sm:self-auto">
                            <span>Buka Panduan Berkas</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <!-- 4. Tombol Aksi Pendaftaran Luar -->
                <div class="mt-8 pt-6 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
                    <a href="<?= BASE_URL ?>/index.php?page=scholarships" 
                       class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition inline-flex items-center gap-2">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Kembali ke Direktori</span>
                    </a>

                    <?php if ($isOpen && !empty($scholarship['registration_link'])): ?>
                        <a href="<?= Security::e($scholarship['registration_link']) ?>" target="_blank" rel="noopener noreferrer" 
                           class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
                            <span>Lanjut ke Portal Mitra Pendaftaran</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </a>
                    <?php else: ?>
                        <button disabled 
                                class="px-6 py-2.5 bg-slate-100 text-slate-400 text-sm font-medium rounded-lg cursor-not-allowed">
                            Pendaftaran Tidak Aktif
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Kolom Sidebar Kanan -->
        <div class="space-y-6">
            
            <!-- Linimasa Singkat -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100">
                    Jadwal Seleksi
                </h3>
                <div class="mt-4 space-y-3 text-xs">
                    <div class="flex items-start gap-2.5">
                        <div class="w-6 h-6 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-[10px] flex-shrink-0">
                            1
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">Pendaftaran Online</p>
                            <p class="text-slate-500 text-[11px] mt-0.5">s/d <?= date('d M Y', $deadlineTime) ?></p>
                        </div>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <div class="w-6 h-6 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-[10px] flex-shrink-0">
                            2
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">Verifikasi Dokumen</p>
                            <p class="text-slate-500 text-[11px] mt-0.5">Biro Kemahasiswaan & Mitra</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <div class="w-6 h-6 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-[10px] flex-shrink-0">
                            3
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">Pengumuman & Wawancara</p>
                            <p class="text-slate-500 text-[11px] mt-0.5">Melalui email pelamar resmi</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rekomendasi Beasiswa Lain -->
            <?php if (!empty($otherScholarships)): ?>
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100">
                        Beasiswa Lainnya
                    </h3>
                    <div class="mt-3 space-y-3">
                        <?php foreach ($otherScholarships as $os): ?>
                            <a href="<?= BASE_URL ?>/index.php?page=scholarship-detail&id=<?= (int)$os['id'] ?>" 
                               class="block p-2 rounded-lg hover:bg-slate-50 transition border border-transparent hover:border-slate-100">
                                <p class="text-xs font-semibold text-slate-900 line-clamp-1">
                                    <?= Security::e($os['title']) ?>
                                </p>
                                <p class="text-[11px] text-slate-500 mt-0.5 flex items-center justify-between">
                                    <span><?= Security::e($os['provider']) ?></span>
                                    <span>Deadline: <?= date('d M', strtotime($os['deadline'])) ?></span>
                                </p>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Bantuan Kontak Kemahasiswaan -->
            <div class="bg-slate-50 rounded-xl border border-slate-200 p-5 text-xs text-slate-600">
                <p class="font-semibold text-slate-800 mb-1 flex items-center gap-1.5">
                    <i class="fa-solid fa-headset text-slate-500"></i>
                    <span>Pertanyaan Beasiswa</span>
                </p>
                <p class="text-slate-500 text-[11px] leading-relaxed">
                    Untuk legalisasi transkrip atau pengantar surat rekomendasi, silakan hubungi loket Biro Kemahasiswaan Gd. Rektorat Lt. 2 pada jam kerja (08.00 - 15.30 WIB).
                </p>
            </div>
        </div>
    </div>
</main>
