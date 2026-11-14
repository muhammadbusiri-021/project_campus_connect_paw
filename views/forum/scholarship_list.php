<?php
declare(strict_types=1);

/**
 * UI-46: Direktori Informasi Beasiswa Aktif
 * Modul 5: Riadi (Forum Komunitas & Beasiswa)
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Section -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full">
                    Bantuan Pendidikan
                </span>
                <span class="text-xs text-slate-400">Modul 5 &bull; UI-46</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Direktori Beasiswa Mahasiswa
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Peluang beasiswa prestasi, bantuan dana riset, dan tunjangan kemitraan industri aktif
            </p>
        </div>

        <!-- Aksi Cepat Beasiswa -->
        <div class="flex flex-wrap items-center gap-3">
            <a href="<?= BASE_URL ?>/index.php?page=scholarship-requirements" 
               class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-sm font-medium rounded-lg transition inline-flex items-center gap-2 shadow-sm">
                <i class="fa-solid fa-file-circle-check text-slate-500"></i>
                <span>Panduan Berkas</span>
            </a>
            <?php if (Auth::check()): ?>
                <a href="<?= BASE_URL ?>/index.php?page=scholarship-bookmarks" 
                   class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-sm font-medium rounded-lg transition inline-flex items-center gap-2 shadow-sm">
                    <i class="fa-regular fa-bookmark text-slate-500"></i>
                    <span>Tersimpan</span>
                </a>
                <a href="<?= BASE_URL ?>/index.php?page=scholarship-status" 
                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition inline-flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Pelacak Linimasa</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bilah Filter & Pencarian -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm mb-8">
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <input type="hidden" name="page" value="scholarships">

            <div class="sm:col-span-6 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-sm"></i>
                <input type="text" name="q" value="<?= Security::e($search) ?>" 
                       placeholder="Cari nama beasiswa atau yayasan/penyelenggara..." 
                       class="w-full pl-10 pr-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition">
            </div>

            <div class="sm:col-span-3">
                <select name="status" 
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition">
                    <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>Semua Status Pendaftaran</option>
                    <option value="open" <?= $status === 'open' ? 'selected' : '' ?>>Pendaftaran Masih Dibuka</option>
                    <option value="closed" <?= $status === 'closed' ? 'selected' : '' ?>>Pendaftaran Sudah Ditutup</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <select name="min_gpa" 
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition">
                    <option value="" <?= $minGpa === '' ? 'selected' : '' ?>>Semua IPK Minimal</option>
                    <option value="3.00" <?= $minGpa === '3.00' ? 'selected' : '' ?>>IPK &le; 3.00</option>
                    <option value="3.25" <?= $minGpa === '3.25' ? 'selected' : '' ?>>IPK &le; 3.25</option>
                    <option value="3.50" <?= $minGpa === '3.50' ? 'selected' : '' ?>>IPK &le; 3.50</option>
                </select>
            </div>

            <div class="sm:col-span-1">
                <button type="submit" 
                        class="w-full py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium rounded-lg transition shadow-sm">
                    Cari
                </button>
            </div>
        </form>
    </div>

    <!-- Grid Kartu Beasiswa -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if (!empty($scholarships)): ?>
            <?php foreach ($scholarships as $s): 
                $deadlineTime = strtotime($s['deadline']);
                $daysLeft     = (int)ceil(($deadlineTime - time()) / 86400);
                $isSaved      = in_array((int)$s['id'], $bookmarkedIds, true);
                $isOpen       = ($s['status'] === 'open' && $daysLeft >= 0);
            ?>
                <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm hover:border-slate-300 transition flex flex-col justify-between">
                    <div>
                        <!-- Header Kartu: Mitra & Status -->
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider line-clamp-1">
                                <?= Security::e($s['provider']) ?>
                            </span>

                            <?php if ($isOpen): ?>
                                <?php if ($daysLeft <= 7): ?>
                                    <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 rounded whitespace-nowrap">
                                        <?= $daysLeft === 0 ? 'Hari Terakhir' : 'Tersisa ' . $daysLeft . ' Hari' ?>
                                    </span>
                                <?php else: ?>
                                    <span class="px-2 py-0.5 text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded whitespace-nowrap">
                                        Pendaftaran Dibuka
                                    </span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200 rounded whitespace-nowrap">
                                    Ditutup
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Judul Beasiswa -->
                        <h2 class="text-base font-bold text-slate-900 leading-snug line-clamp-2">
                            <a href="<?= BASE_URL ?>/index.php?page=scholarship-detail&id=<?= (int)$s['id'] ?>" class="hover:text-blue-600 transition">
                                <?= Security::e($s['title']) ?>
                            </a>
                        </h2>

                        <!-- Ringkasan Deskripsi -->
                        <p class="text-xs text-slate-600 mt-2 line-clamp-3 leading-relaxed">
                            <?= Security::e($s['description']) ?>
                        </p>

                        <!-- Indikator Syarat Kunci -->
                        <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center gap-2">
                            <span class="px-2 py-1 text-[11px] font-semibold bg-slate-100 text-slate-700 rounded inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-graduation-cap text-slate-400"></i>
                                <span>IPK Min. <?= number_format((float)$s['min_gpa'], 2) ?></span>
                            </span>
                            <span class="px-2 py-1 text-[11px] font-medium bg-slate-50 text-slate-600 rounded inline-flex items-center gap-1.5">
                                <i class="fa-regular fa-calendar text-slate-400"></i>
                                <span>Deadline: <?= date('d M Y', $deadlineTime) ?></span>
                            </span>
                        </div>
                    </div>

                    <!-- Footer Kartu: Aksi & Bookmark -->
                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                        <a href="<?= BASE_URL ?>/index.php?page=scholarship-detail&id=<?= (int)$s['id'] ?>" 
                           class="text-xs font-semibold text-blue-600 hover:text-blue-700 transition inline-flex items-center gap-1">
                            <span>Rincian & Persyaratan</span>
                            <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        </a>

                        <?php if (Auth::check()): ?>
                            <form method="POST" action="<?= BASE_URL ?>/index.php?page=scholarship-detail&id=<?= (int)$s['id'] ?>" class="inline">
                                <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                                <input type="hidden" name="action" value="toggle_bookmark">
                                <button type="submit" title="<?= $isSaved ? 'Hapus dari tersimpan' : 'Simpan beasiswa ini' ?>" 
                                        class="p-2 text-slate-400 hover:text-blue-600 transition rounded-lg hover:bg-slate-50">
                                    <i class="<?= $isSaved ? 'fa-solid fa-bookmark text-blue-600' : 'fa-regular fa-bookmark' ?> text-sm"></i>
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full bg-white rounded-xl border border-slate-200 p-12 text-center shadow-sm">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 border border-slate-200">
                    <i class="fa-solid fa-graduation-cap text-xl"></i>
                </div>
                <h3 class="text-sm font-semibold text-slate-800">Tidak ada program beasiswa yang sesuai</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Coba sesuaikan kata kunci pencarian atau ubah kriteria filter status dan IPK minimal.
                </p>
                <div class="mt-4">
                    <a href="<?= BASE_URL ?>/index.php?page=scholarships" 
                       class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium rounded-lg transition inline-flex items-center gap-2">
                        Reset Filter
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>
