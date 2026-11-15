<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-41: BERANDA FORUM & DIREKTORI TOPIK DISKUSI
 * ============================================================================
 * Modul 5: Riadi Santoso (Forum Komunitas & Beasiswa)
 * Ruang diskusi kolaboratif mahasiswa Universitas Trunojoyo Madura (UTM).
 * Standar Desain: Dicoding Dark Slate (#2d3e50).
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Section -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-slate-200/80 pb-6">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 rounded">
                    Komunitas Kampus UTM
                </span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs text-slate-500">Lintas 7 Fakultas</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Forum Komunitas Mahasiswa
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                Ruang diskusi kolaboratif seputar akademik, pembentukan tim kompetisi, karir, beasiswa, dan riset mahasiswa Universitas Trunojoyo Madura.
            </p>
        </div>

        <!-- Aksi Cepat -->
        <div class="flex flex-wrap items-center gap-2.5">
            <?php if (Auth::check()): ?>
                <a href="<?= BASE_URL ?>/index.php?page=my-discussions" 
                   class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition inline-flex items-center gap-2 shadow-xs">
                    <i class="fa-solid fa-list-check text-slate-400"></i>
                    <span>Diskusi Saya</span>
                </a>
                <a href="<?= BASE_URL ?>/index.php?page=create-discussion" 
                   class="px-3.5 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition inline-flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-plus text-slate-300"></i>
                    <span>Buat Topik Baru</span>
                </a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/index.php?page=login" 
                   class="px-3.5 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition inline-flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-arrow-right-to-bracket text-slate-300"></i>
                    <span>Masuk untuk Berdiskusi</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Metrik Statistik Forum (Gaya Dicoding Metric Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Topik Diskusi</p>
                    <p class="text-2xl font-black text-slate-900 mt-1"><?= number_format($totalDiscussions) ?></p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100">
                    <i class="fa-solid fa-comments text-base"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Diskusi Aktif Terbuka</p>
                    <p class="text-2xl font-black text-slate-900 mt-1"><?= number_format($openDiscussions) ?></p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100">
                    <i class="fa-solid fa-lock-open text-base"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Tanggapan &amp; Balasan</p>
                    <p class="text-2xl font-black text-slate-900 mt-1"><?= number_format($totalReplies) ?></p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center border border-purple-100">
                    <i class="fa-solid fa-reply-all text-base"></i>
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
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                        <input type="text" name="q" value="<?= Security::e($search) ?>" 
                               placeholder="Cari topik diskusi atau nama mahasiswa..." 
                               class="w-full pl-9 pr-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    </div>

                    <div class="flex items-center gap-2">
                        <select name="sort" onchange="this.form.submit()" 
                                class="px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-700 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                            <option value="latest" <?= $sort === 'latest' ? 'selected' : '' ?>>Urutkan: Terbaru</option>
                            <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Urutkan: Paling Dilihat</option>
                            <option value="replies" <?= $sort === 'replies' ? 'selected' : '' ?>>Urutkan: Balasan Terbanyak</option>
                        </select>
                        <button type="submit" 
                                class="px-4 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm">
                            Filter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tab Kategori Horisontal Cepat (Gaya Pill Dicoding) -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs">
                <a href="<?= BASE_URL ?>/index.php?page=forum<?= $search !== '' ? '&q=' . urlencode($search) : '' ?>" 
                   class="px-3.5 py-1.5 rounded-full font-semibold transition whitespace-nowrap <?= $category === 'all' ? 'bg-[#2d3e50] text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                    Semua Kategori
                </a>
                <?php 
                $standardCategories = ['Akademik', 'Kompetisi', 'Karir & Magang', 'Teknologi', 'Organisasi'];
                foreach ($standardCategories as $cat): 
                    $isActive = ($category === $cat);
                ?>
                    <a href="<?= BASE_URL ?>/index.php?page=forum&category=<?= urlencode($cat) ?><?= $search !== '' ? '&q=' . urlencode($search) : '' ?>" 
                       class="px-3.5 py-1.5 rounded-full font-semibold transition whitespace-nowrap <?= $isActive ? 'bg-[#2d3e50] text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                        <?= Security::e($cat) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Daftar Topik Diskusi -->
            <div class="space-y-3">
                <?php if (!empty($discussions)): ?>
                    <?php foreach ($discussions as $d): ?>
                        <article class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm hover:border-slate-300 hover:shadow-md transition group">
                            <div class="flex items-start gap-4">
                                
                                <!-- Inisial Avatar Penulis -->
                                <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-sm border border-slate-200 flex-shrink-0 group-hover:border-[#2d3e50] transition">
                                    <?= strtoupper(substr($d['author_name'] ?? 'M', 0, 1)) ?>
                                </div>

                                <!-- Isi Topik -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200 rounded uppercase">
                                            <?= Security::e($d['category']) ?>
                                        </span>
                                        <?php if ($d['status'] === 'closed'): ?>
                                            <span class="px-2 py-0.5 text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 rounded uppercase">
                                                Ditutup
                                            </span>
                                        <?php elseif ($d['status'] === 'locked'): ?>
                                            <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 rounded uppercase">
                                                Terkunci
                                            </span>
                                        <?php endif; ?>
                                        <span class="text-xs text-slate-400">&bull;</span>
                                        <span class="text-xs text-slate-600 font-semibold">
                                            <?= Security::e($d['author_name']) ?>
                                        </span>
                                        <?php if (!empty($d['author_prodi'])): ?>
                                            <span class="text-xs text-slate-400 hidden sm:inline">&bull;</span>
                                            <span class="text-xs text-slate-500 hidden sm:inline truncate max-w-[200px]">
                                                <?= Security::e($d['author_prodi']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <h2 class="text-base font-bold text-slate-900 leading-snug group-hover:text-blue-600 transition">
                                        <a href="<?= BASE_URL ?>/index.php?page=discussion-detail&id=<?= (int)$d['id'] ?>">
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
                                                <span class="font-semibold text-slate-700"><?= (int)$d['reply_count'] ?></span>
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
                                   class="px-4 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition inline-flex items-center gap-2 shadow-sm">
                                    <i class="fa-solid fa-plus text-slate-300"></i>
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
            
            <!-- Banner Direktori Beasiswa Dicoding Dark Slate -->
            <div class="bg-[#2d3e50] rounded-xl p-5 text-white shadow-sm">
                <div class="w-9 h-9 rounded-lg bg-white/10 text-white flex items-center justify-center mb-3">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <h3 class="text-base font-bold text-white tracking-tight">Direktori Beasiswa UTM</h3>
                <p class="text-xs text-slate-300 mt-1.5 leading-relaxed">
                    Informasi lengkap peluang bantuan pendidikan prestasi, riset, dan program kemitraan industri aktif untuk mahasiswa UTM.
                </p>
                <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between">
                    <a href="<?= BASE_URL ?>/index.php?page=scholarships" 
                       class="text-xs font-semibold text-white hover:text-slate-200 transition inline-flex items-center gap-1.5">
                        <span>Jelajahi Beasiswa</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=scholarship-requirements" 
                       class="text-xs text-slate-300 hover:text-white transition">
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
                    <span>Etika Komunitas UTM</span>
                </h3>
                <ul class="mt-3 space-y-2.5 text-xs text-slate-600">
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 mt-0.5 flex-shrink-0 text-[11px]"></i>
                        <span>Gunakan bahasa yang sopan, santun, dan saling menghormati pendapat civitas akademika.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 mt-0.5 flex-shrink-0 text-[11px]"></i>
                        <span>Fokus pada topik diskusi akademik, proyek inovasi, dan kolaborasi positif kampus.</span>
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
