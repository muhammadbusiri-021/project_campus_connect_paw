<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-47: RINCIAN PROGRAM BEASISWA & LINK MITRA
 * ============================================================================
 * Modul 5: Riadi Santoso (Forum Komunitas & Beasiswa)
 * Standar Desain: Dicoding Dark Slate (#2d3e50).
 */

$deadlineTime = strtotime($scholarship['deadline']);
$daysLeft     = (int)ceil(($deadlineTime - time()) / 86400);
$isOpen       = ($scholarship['status'] === 'open' && $daysLeft >= 0);
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=scholarships" class="hover:text-slate-900 transition flex items-center gap-1.5 font-medium">
            <i class="fa-solid fa-graduation-cap text-slate-400"></i>
            <span>Direktori Beasiswa</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
        <span class="text-slate-800 font-semibold truncate max-w-xs sm:max-w-md">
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
                        <span class="px-2.5 py-1 text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200 rounded uppercase">
                            <?= Security::e($scholarship['provider']) ?>
                        </span>
                        <?php if ($isOpen): ?>
                            <span class="px-2.5 py-1 text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded uppercase">
                                <?= $daysLeft <= 7 ? 'Segera Tutup (' . $daysLeft . ' Hari)' : 'Pendaftaran Dibuka' ?>
                            </span>
                        <?php else: ?>
                            <span class="px-2.5 py-1 text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200 rounded uppercase">
                                Pendaftaran Ditutup
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if (Auth::check()): ?>
                        <form method="POST" action="<?= BASE_URL ?>/index.php?page=scholarship-detail&id=<?= (int)$scholarship['id'] ?>">
                            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                            <input type="hidden" name="action" value="toggle_bookmark">
                            <button type="submit" 
                                    class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg text-xs font-semibold transition inline-flex items-center gap-2 shadow-xs">
                                <i class="<?= $isBookmarked ? 'fa-solid fa-bookmark text-blue-600' : 'fa-regular fa-bookmark text-slate-400' ?>"></i>
                                <span><?= $isBookmarked ? 'Tersimpan di Beasiswa Saya' : 'Simpan Program Ini' ?></span>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>

                <!-- Judul Utama -->
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-snug tracking-tight">
                    <?= Security::e($scholarship['title']) ?>
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Diselenggarakan oleh <strong class="text-slate-700"><?= Security::e($scholarship['provider']) ?></strong> &bull; Universitas Trunojoyo Madura
                </p>

                <!-- 4 Kotak Parameter Kunci -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 my-7">
                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-center sm:text-left">
                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">IPK Minimal</span>
                        <span class="text-lg font-black text-slate-900 mt-0.5 block">
                            <?= number_format((float)$scholarship['min_gpa'], 2) ?>
                        </span>
                    </div>

                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-center sm:text-left">
                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Batas Pendaftaran</span>
                        <span class="text-sm font-bold text-slate-900 mt-0.5 block">
                            <?= date('d M Y', $deadlineTime) ?>
                        </span>
                    </div>

                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-center sm:text-left">
                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Mulai Dibuka</span>
                        <span class="text-sm font-bold text-slate-900 mt-0.5 block">
                            <?= date('d M Y', strtotime($scholarship['start_date'])) ?>
                        </span>
                    </div>

                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-center sm:text-left">
                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Sisa Waktu</span>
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
                        <div class="leading-relaxed text-slate-700 whitespace-pre-line text-xs sm:text-sm">
                            <?= Security::e($scholarship['description']) ?>
                        </div>
                    </div>

                    <!-- 2. Persyaratan & Kriteria -->
                    <div class="pt-5 border-t border-slate-100">
                        <h2 class="text-base font-bold text-slate-900 mb-2.5 flex items-center gap-2">
                            <i class="fa-solid fa-list-check text-blue-600 text-xs"></i>
                            <span>Persyaratan &amp; Kriteria Pelamar</span>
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
                                Unduh format surat rekomendasi, permohonan transkrip nilai, dan checklist verifikasi resmi UTM.
                            </p>
                        </div>
                        <a href="<?= BASE_URL ?>/index.php?page=scholarship-requirements&id=<?= (int)$scholarship['id'] ?>" 
                           class="px-4 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition inline-flex items-center gap-1.5 shadow-sm whitespace-nowrap self-start sm:self-auto">
                            <span>Buka Panduan Berkas</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <!-- Footer Aksi Daftar Mitra -->
                <div class="mt-8 pt-6 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <a href="<?= BASE_URL ?>/index.php?page=scholarships" 
                       class="text-xs font-semibold text-slate-600 hover:text-slate-900 transition inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-arrow-left text-[11px]"></i>
                        <span>Kembali ke Daftar Beasiswa</span>
                    </a>

                    <div class="flex items-center gap-2 flex-wrap">
                        <?php if (Auth::isAdmin()): ?>
                            <span class="px-3 py-2 bg-slate-100 text-slate-600 border border-slate-200 text-xs font-semibold rounded-lg inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-shield-halved text-slate-500"></i>
                                <span>Mode Administrator (Tidak Bisa Mendaftar)</span>
                            </span>
                            <a href="<?= BASE_URL ?>/index.php?page=admin-scholarships" 
                               class="px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold uppercase tracking-wider rounded-lg transition shadow-sm inline-flex items-center justify-center gap-2">
                                <i class="fa-solid fa-gear text-xs"></i>
                                <span>Kelola di Admin Panel</span>
                            </a>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>/index.php?page=scholarship-status" 
                               class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold uppercase tracking-wider rounded-lg transition shadow-sm inline-flex items-center justify-center gap-2">
                                <i class="fa-solid fa-list-check text-xs text-emerald-200"></i>
                                <span>Daftar Seleksi Bertahap UTM</span>
                            </a>

                            <?php if ($isOpen && !empty($scholarship['link_url'])): ?>
                                <a href="<?= Security::e($scholarship['link_url']) ?>" 
                                   target="_blank" 
                                   rel="noopener noreferrer" 
                                   class="px-5 py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-bold uppercase tracking-wider rounded-lg transition shadow-sm inline-flex items-center justify-center gap-2">
                                    <span>Portal Mitra Resmi</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                </a>
                            <?php else: ?>
                                <button disabled 
                                        class="px-5 py-2.5 bg-slate-100 text-slate-400 border border-slate-200 text-xs font-semibold rounded-lg cursor-not-allowed">
                                    Pendaftaran Ditutup
                                </button>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>

        <!-- Kolom Sidebar Kanan -->
        <div class="space-y-6">
            
            <!-- Linimasa Tahapan Seleksi -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100">
                    Tahapan Seleksi
                </h3>
                <div class="mt-4 space-y-4 text-xs">
                    <div class="flex items-start gap-2.5">
                        <div class="w-6 h-6 rounded-full bg-[#2d3e50] text-white flex items-center justify-center font-bold text-[10px] flex-shrink-0">
                            1
                        </div>
                        <div>
                            <p class="font-bold text-slate-800">Pendaftaran Online</p>
                            <p class="text-slate-500 text-[11px] mt-0.5">s/d <?= date('d M Y', $deadlineTime) ?></p>
                        </div>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <div class="w-6 h-6 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-[10px] flex-shrink-0">
                            2
                        </div>
                        <div>
                            <p class="font-bold text-slate-800">Verifikasi Dokumen</p>
                            <p class="text-slate-500 text-[11px] mt-0.5">Biro Kemahasiswaan UTM &amp; Mitra</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <div class="w-6 h-6 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-[10px] flex-shrink-0">
                            3
                        </div>
                        <div>
                            <p class="font-bold text-slate-800">Pengumuman &amp; Wawancara</p>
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
                                <p class="text-xs font-bold text-slate-900 line-clamp-1">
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

            <!-- Bantuan Kontak Kemahasiswaan UTM -->
            <div class="bg-slate-50 rounded-xl border border-slate-200 p-5 text-xs text-slate-600">
                <p class="font-bold text-slate-800 mb-1 flex items-center gap-1.5">
                    <i class="fa-solid fa-headset text-slate-500"></i>
                    <span>Pertanyaan Beasiswa UTM</span>
                </p>
                <p class="text-slate-500 text-[11px] leading-relaxed">
                    Untuk legalisasi transkrip atau pengantar surat rekomendasi, silakan hubungi loket Biro Kemahasiswaan &amp; Kerjasama Gedung Graha Utama Rektorat UTM Lt. 2 pada jam kerja (08.00 s/d 15.30 WIB).
                </p>
            </div>
        </div>
    </div>
</main>
