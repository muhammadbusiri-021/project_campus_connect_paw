<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-45: SENTRAL DAFTAR DISKUSI MILIK MAHASISWA
 * ============================================================================
 * Modul 5: Riadi Santoso (Forum Komunitas & Beasiswa)
 * Standar Desain: Dicoding Dark Slate (#2d3e50).
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=forum" class="hover:text-slate-900 transition flex items-center gap-1.5 font-medium">
            <i class="fa-solid fa-comments text-slate-400"></i>
            <span>Forum</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
        <span class="text-slate-800 font-semibold">Diskusi Saya</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200/80 pb-6">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 rounded">
                    Aktivitas Saya
                </span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs text-slate-500">Universitas Trunojoyo Madura</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Diskusi Saya
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                Pantau seluruh topik bahasan, balasan masuk, dan status keterbukaan topik yang Anda inisiasi di ekosistem UTM.
            </p>
        </div>

        <a href="<?= BASE_URL ?>/index.php?page=create-discussion" 
           class="px-3.5 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition inline-flex items-center gap-2 shadow-sm self-start sm:self-auto">
            <i class="fa-solid fa-plus text-slate-300"></i>
            <span>Buat Topik Baru</span>
        </a>
    </div>

    <!-- Metrik Statistik Pribadi -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Topik Yang Saya Buat</p>
            <p class="text-2xl font-black text-slate-900 mt-1"><?= (int)$totalMyTopics ?></p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Tanggapan Masuk</p>
            <p class="text-2xl font-black text-slate-900 mt-1"><?= (int)$totalMyReplies ?></p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Akumulasi Dilihat</p>
            <p class="text-2xl font-black text-slate-900 mt-1"><?= (int)$totalMyViews ?></p>
        </div>
    </div>

    <!-- Daftar Topik Diskusi Saya -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">
                Daftar Topik Bahasan (<?= count($discussions) ?>)
            </h2>
            <a href="<?= BASE_URL ?>/index.php?page=forum" class="text-xs font-semibold text-blue-600 hover:text-blue-700 transition">
                Jelajahi Forum Publik
            </a>
        </div>

        <?php if (!empty($discussions)): ?>
            <div class="divide-y divide-slate-100">
                <?php foreach ($discussions as $d): ?>
                    <div class="p-5 hover:bg-slate-50/70 transition flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-1.5">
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
                                <?php else: ?>
                                    <span class="px-2 py-0.5 text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded uppercase">
                                        Aktif
                                    </span>
                                <?php endif; ?>
                                <span class="text-xs text-slate-400">&bull;</span>
                                <span class="text-xs text-slate-400 font-mono">
                                    Dibuat <?= date('d M Y, H:i', strtotime($d['created_at'])) ?>
                                </span>
                            </div>

                            <h3 class="text-base font-bold text-slate-900 truncate">
                                <a href="<?= BASE_URL ?>/index.php?page=discussion-detail&id=<?= (int)$d['id'] ?>" class="hover:text-blue-600 transition">
                                    <?= Security::e($d['title']) ?>
                                </a>
                            </h3>

                            <div class="mt-2 flex items-center gap-4 text-xs text-slate-500">
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="fa-regular fa-comment text-slate-400"></i>
                                    <span class="font-semibold text-slate-700"><?= (int)$d['reply_count'] ?></span> Balasan
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="fa-regular fa-eye text-slate-400"></i>
                                    <span><?= (int)$d['view_count'] ?></span> Dilihat
                                </span>
                            </div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex items-center gap-2 self-start sm:self-center flex-shrink-0">
                            <a href="<?= BASE_URL ?>/index.php?page=discussion-detail&id=<?= (int)$d['id'] ?>" 
                               class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg text-xs font-semibold transition inline-flex items-center gap-1.5 shadow-xs">
                                <i class="fa-regular fa-eye text-slate-400"></i>
                                <span>Lihat</span>
                            </a>
                            <a href="<?= BASE_URL ?>/index.php?page=edit-discussion&id=<?= (int)$d['id'] ?>" 
                               class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-lg text-xs font-semibold transition inline-flex items-center gap-1.5 shadow-xs">
                                <i class="fa-solid fa-pen-to-square"></i>
                                <span>Sunting</span>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 border border-slate-200">
                    <i class="fa-regular fa-comments text-xl"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800">Anda belum membuat topik diskusi</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Mulai percakapan pertama Anda dengan mengajukan pertanyaan atau mencari tim untuk kegiatan kampus UTM.
                </p>
                <div class="mt-4">
                    <a href="<?= BASE_URL ?>/index.php?page=create-discussion" 
                       class="px-4 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition inline-flex items-center gap-2 shadow-sm">
                        <i class="fa-solid fa-plus text-slate-300"></i>
                        <span>Buat Topik Sekarang</span>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>
