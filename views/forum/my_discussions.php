<?php
declare(strict_types=1);

/**
 * UI-45: Sentral Daftar Diskusi Milik Mahasiswa
 * Modul 5: Riadi (Forum Komunitas & Beasiswa)
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=forum" class="hover:text-slate-900 transition flex items-center gap-1.5">
            <i class="fa-solid fa-comments"></i>
            <span>Forum</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <span class="text-slate-800 font-medium">Diskusi Saya</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 rounded-full">
                    Aktivitas Saya
                </span>
                <span class="text-xs text-slate-400">Modul 5 &bull; UI-45</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Diskusi Saya
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Pantau seluruh topik bahasan, balasan masuk, dan status keterbukaan topik yang Anda inisiasi
            </p>
        </div>

        <a href="<?= BASE_URL ?>/index.php?page=create-discussion" 
           class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition inline-flex items-center gap-2 shadow-sm self-start sm:self-auto">
            <i class="fa-solid fa-plus"></i>
            <span>Buat Topik Baru</span>
        </a>
    </div>

    <!-- Metrik Statistik Pribadi -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Topik Yang Saya Buat</p>
            <p class="text-2xl font-bold text-slate-900 mt-1"><?= (int)$totalMyTopics ?></p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Tanggapan Masuk</p>
            <p class="text-2xl font-bold text-slate-900 mt-1"><?= (int)$totalMyReplies ?></p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Akumulasi Dilihat</p>
            <p class="text-2xl font-bold text-slate-900 mt-1"><?= (int)$totalMyViews ?></p>
        </div>
    </div>

    <!-- Daftar Topik Diskusi Saya -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">
                Daftar Topik Bahasan (<?= count($discussions) ?>)
            </h2>
            <a href="<?= BASE_URL ?>/index.php?page=forum" class="text-xs font-medium text-blue-600 hover:text-blue-700 transition">
                Jelajahi Forum Publik &rarr;
            </a>
        </div>

        <?php if (!empty($discussions)): ?>
            <div class="divide-y divide-slate-100">
                <?php foreach ($discussions as $d): ?>
                    <div class="p-5 hover:bg-slate-50/70 transition flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-1.5">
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
                                <?php else: ?>
                                    <span class="px-2 py-0.5 text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded">
                                        Aktif
                                    </span>
                                <?php endif; ?>
                                <span class="text-xs text-slate-400">&bull;</span>
                                <span class="text-xs text-slate-400">
                                    Dibuat <?= date('d M Y, H:i', strtotime($d['created_at'])) ?>
                                </span>
                            </div>

                            <h3 class="text-base font-semibold text-slate-900 truncate">
                                <a href="<?= BASE_URL ?>/index.php?page=discussion-detail&id=<?= (int)$d['id'] ?>" class="hover:text-blue-600 transition">
                                    <?= Security::e($d['title']) ?>
                                </a>
                            </h3>

                            <div class="mt-2 flex items-center gap-4 text-xs text-slate-500">
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="fa-regular fa-comment text-slate-400"></i>
                                    <span class="font-medium"><?= (int)$d['reply_count'] ?></span> Balasan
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
                               class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg text-xs font-medium transition inline-flex items-center gap-1.5 shadow-sm">
                                <i class="fa-regular fa-eye text-slate-400"></i>
                                <span>Lihat</span>
                            </a>
                            <a href="<?= BASE_URL ?>/index.php?page=edit-discussion&id=<?= (int)$d['id'] ?>" 
                               class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-lg text-xs font-medium transition inline-flex items-center gap-1.5 shadow-sm">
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
                <h3 class="text-sm font-semibold text-slate-800">Anda belum membuat topik diskusi</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Mulai percakapan pertama Anda dengan mengajukan pertanyaan atau mencari tim untuk kegiatan kampus.
                </p>
                <div class="mt-4">
                    <a href="<?= BASE_URL ?>/index.php?page=create-discussion" 
                       class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition inline-flex items-center gap-2 shadow-sm">
                        <i class="fa-solid fa-plus"></i>
                        <span>Buat Topik Sekarang</span>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>
