<?php
declare(strict_types=1);

/**
 * UI-41: Beranda Forum & Direktori Topik Diskusi
 * Modul 5: Riadi (Forum Komunitas & Beasiswa)
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Section -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 rounded-full">
                    Komunitas Kampus
                </span>
                <span class="text-xs text-slate-400">Modul 5 &bull; UI-41</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Forum Komunitas Mahasiswa
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Ruang diskusi kolaboratif seputar akademik, pembentukan tim kompetisi, karir, dan riset
            </p>
        </div>

        <!-- Aksi Cepat -->
        <div class="flex flex-wrap items-center gap-3">
            <?php if (Auth::check()): ?>
                <a href="<?= BASE_URL ?>/index.php?page=my-discussions" 
                   class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-sm font-medium rounded-lg transition inline-flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-list-check text-slate-500"></i>
                    <span>Diskusi Saya</span>
                </a>
                <a href="<?= BASE_URL ?>/index.php?page=create-discussion" 
                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition inline-flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-plus"></i>
                    <span>Buat Topik Baru</span>
                </a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/index.php?page=login" 
                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition inline-flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    <span>Masuk untuk Berdiskusi</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Metrik Statistik Forum -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Topik Diskusi</p>
                    <p class="text-2xl font-bold text-slate-900 mt-1"><?= number_format($totalDiscussions) ?></p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100">
                    <i class="fa-solid fa-comments text-lg"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Diskusi Aktif Terbuka</p>
                    <p class="text-2xl font-bold text-slate-900 mt-1"><?= number_format($openDiscussions) ?></p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100">
                    <i class="fa-solid fa-lock-open text-lg"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Tanggapan & Balasan</p>
                    <p class="text-2xl font-bold text-slate-900 mt-1"><?= number_format($totalReplies) ?></p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center border border-purple-100">
                    <i class="fa-solid fa-reply-all text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Grid Konten: Daftar Diskusi + Sidebar -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- Kolom Utama: Filter & Utas Diskusi -->
        <div class="lg:col-span-3 space-y-5">
            
            <!-- Bilah Pencarian & Sortir -->
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                <form method="GET" action="<?= BASE_URL ?>/index.php" class="flex flex-col sm:flex-row gap-3">
                    <input type="hidden" name="page" value="forum">
                    <?php if ($category !== 'all'): ?>
                        <input type="hidden" name="category" value="<?= Security::e($category) ?>">
                    <?php endif; ?>

                    <div class="relative flex-1">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-sm"></i>
                        <input type="text" name="q" value="<?= Security::e($search) ?>" 
                               placeholder="Cari topik diskusi atau nama penulis..." 
                               class="w-full pl-10 pr-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>

                    <div class="flex items-center gap-2">
                        <select name="sort" onchange="this.form.submit()" 
                                class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition">
                            <option value="latest" <?= $sort === 'latest' ? 'selected' : '' ?>>Urutkan: Terbaru</option>
                            <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Urutkan: Paling Dilihat</option>
                            <option value="replies" <?= $sort === 'replies' ? 'selected' : '' ?>>Urutkan: Balasan Terbanyak</option>
                        </select>
                        <button type="submit" 
                                class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium rounded-lg transition shadow-sm">
                            Filter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tab Kategori Horisontal Cepat -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs">
                <a href="<?= BASE_URL ?>/index.php?page=forum<?= $search !== '' ? '&q=' . urlencode($search) : '' ?>" 
                   class="px-3.5 py-1.5 rounded-full font-medium transition whitespace-nowrap <?= $category === 'all' ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                    Semua Kategori
                </a>
                <?php 
                $standardCategories = ['Akademik', 'Kompetisi', 'Karir & Magang', 'Teknologi', 'Organisasi'];
                foreach ($standardCategories as $cat): 
                    $isActive = ($category === $cat);
                ?>
                    <a href="<?= BASE_URL ?>/index.php?page=forum&category=<?= urlencode($cat) ?><?= $search !== '' ? '&q=' . urlencode($search) : '' ?>" 
                       class="px-3.5 py-1.5 rounded-full font-medium transition whitespace-nowrap <?= $isActive ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                        <?= Security::e($cat) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Daftar Topik Diskusi -->
            <div class="space-y-3">
                <?php if (!empty($discussions)): ?>
                    <?php foreach ($discussions as $d): ?>
                        <article class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm hover:border-slate-300 transition">
                            <div class="flex items-start gap-4">
                                
                                <!-- Inisial Avatar Penulis -->
                                <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-sm border border-slate-200 flex-shrink-0">
                                    <?= strtoupper(substr($d['author_name'] ?? 'M', 0, 1)) ?>
                                </div>

                                <!-- Isi Topik -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <span class="px-2 py-0.5 text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200 rounded">
                                            <?= Security::e($d['category']) ?>
                                        </span>
                                        <?php if ($d['status'] === 'closed'): ?>
                                            <span class="px-2 py-0.5 text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200 rounded">
                                                Ditutup
                                            </span>
                                        <?php elseif ($d['status'] === 'locked'): ?>
                                            <span class="px-2 py-0.5 text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200 rounded">
                                                Terkunci
                                            </span>
                                        <?php endif; ?>
                                        <span class="text-xs text-slate-400">&bull;</span>
                                        <span class="text-xs text-slate-500 font-medium">
                                            <?= Security::e($d['author_name']) ?>
                                        </span>
                                        <?php if (!empty($d['author_prodi'])): ?>
                                            <span class="text-xs text-slate-400 hidden sm:inline">&bull;</span>
                                            <span class="text-xs text-slate-400 hidden sm:inline truncate max-w-[200px]">
                                                <?= Security::e($d['author_prodi']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <h2 class="text-base font-semibold text-slate-900 leading-snug">
                                        <a href="<?= BASE_URL ?>/index.php?page=discussion-detail&id=<?= (int)$d['id'] ?>" 
                                           class="hover:text-blue-600 transition">
                                            <?= Security::e($d['title']) ?>
                                        </a>
                                    </h2>

                                    <p class="text-xs sm:text-sm text-slate-600 mt-2 line-clamp-2 leading-relaxed">
                                        <?= Security::e(mb_substr(strip_tags($d['content']), 0, 180)) ?><?= mb_strlen($d['content']) > 180 ? '...' : '' ?>
                                    </p>

                                    <!-- Informasi Footer Diskusi -->
                                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                        <div class="flex items-center gap-4">
                                            <span class="inline-flex items-center gap-1.5">
                                                <i class="fa-regular fa-comment text-slate-400"></i>
                                                <span class="font-medium"><?= (int)$d['reply_count'] ?></span>
                                                <span class="hidden sm:inline">Balasan</span>
                                            </span>
                                            <span class="inline-flex items-center gap-1.5">
                                                <i class="fa-regular fa-eye text-slate-400"></i>
                                                <span><?= (int)$d['view_count'] ?></span>
                                                <span class="hidden sm:inline">Dilihat</span>
                                            </span>
                                            <span class="text-slate-400 hidden md:inline">
                                                Dibuat <?= date('d M Y, H:i', strtotime($d['created_at'])) ?>
                                            </span>
                                        </div>

                                        <a href="<?= BASE_URL ?>/index.php?page=discussion-detail&id=<?= (int)$d['id'] ?>" 
                                           class="font-semibold text-blue-600 hover:text-blue-700 transition inline-flex items-center gap-1">
                                            <span>Lihat Utas</span>
                                            <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="bg-white rounded-xl border border-slate-200 p-12 text-center shadow-sm">
                        <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 border border-slate-200">
                            <i class="fa-regular fa-folder-open text-xl"></i>
                        </div>
                        <h3 class="text-sm font-semibold text-slate-800">Tidak ada topik diskusi</h3>
                        <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                            Belum ada topik diskusi yang sesuai dengan kata kunci atau kategori yang Anda pilih.
                        </p>
                        <?php if (Auth::check()): ?>
                            <div class="mt-4">
                                <a href="<?= BASE_URL ?>/index.php?page=create-discussion" 
                                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition inline-flex items-center gap-2">
                                    <i class="fa-solid fa-plus"></i>
                                    <span>Mulai Topik Pertama</span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Kolom Sidebar Kanan -->
        <div class="space-y-6">
            
            <!-- Banner Direktori Beasiswa -->
            <div class="bg-slate-900 rounded-xl p-5 text-white shadow-sm border border-slate-800">
                <div class="w-9 h-9 rounded-lg bg-blue-600/30 text-blue-400 flex items-center justify-center border border-blue-500/30 mb-3">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <h3 class="text-base font-bold text-white tracking-tight">Direktori Beasiswa</h3>
                <p class="text-xs text-slate-300 mt-1.5 leading-relaxed">
                    Informasi lengkap peluang bantuan pendidikan prestasi, riset, dan program kemitraan industri.
                </p>
                <div class="mt-4 pt-3 border-t border-slate-800 flex items-center justify-between">
                    <a href="<?= BASE_URL ?>/index.php?page=scholarships" 
                       class="text-xs font-semibold text-blue-400 hover:text-blue-300 transition inline-flex items-center gap-1.5">
                        <span>Jelajahi Beasiswa</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=scholarship-requirements" 
                       class="text-xs text-slate-400 hover:text-slate-200 transition">
                        Panduan Berkas
                    </a>
                </div>
            </div>

            <!-- Kategori Diskusi Populer -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100">
                    Statistik Kategori
                </h3>
                <div class="mt-3 space-y-2">
                    <?php if (!empty($categoriesStats)): ?>
                        <?php foreach ($categoriesStats as $cs): ?>
                            <a href="<?= BASE_URL ?>/index.php?page=forum&category=<?= urlencode($cs['category']) ?>" 
                               class="flex items-center justify-between p-2 rounded-lg hover:bg-slate-50 transition text-xs">
                                <span class="font-medium text-slate-700"><?= Security::e($cs['category']) ?></span>
                                <span class="px-2 py-0.5 bg-slate-100 text-slate-600 font-semibold rounded text-[11px]">
                                    <?= (int)$cs['count'] ?>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-xs text-slate-400 py-2">Belum ada statistik kategori.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Panduan Etika Berkomunikasi -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100 flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-slate-500"></i>
                    <span>Etika Komunitas</span>
                </h3>
                <ul class="mt-3 space-y-2.5 text-xs text-slate-600">
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 mt-0.5 flex-shrink-0 text-[11px]"></i>
                        <span>Gunakan bahasa yang sopan, santun, dan saling menghormati pendapat.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 mt-0.5 flex-shrink-0 text-[11px]"></i>
                        <span>Fokus pada topik diskusi akademik, proyek, dan kolaborasi positif.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 mt-0.5 flex-shrink-0 text-[11px]"></i>
                        <span>Dilarang menyebarkan informasi palsu, ujaran kebencian, atau promosi komersial tak berizin.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</main>
