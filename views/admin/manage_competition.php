<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-54: MANAJEMEN DIREKTORI KOMPETISI & LOMBA PRESTASI
 * ============================================================================
 * Modul 6: Moh. Busiri (Admin Dashboard & Control)
 * Standar Desain: Dicoding Dark Slate (#2d3e50).
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=admin-dashboard" class="hover:text-slate-900 transition flex items-center gap-1.5 font-medium">
            <i class="fa-solid fa-gauge-high text-slate-400"></i>
            <span>Dashboard</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
        <span class="text-slate-800 font-semibold">Manajemen Kompetisi</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200/80 pb-6">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 rounded">
                    Prestasi Mahasiswa
                </span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs text-slate-500">Universitas Trunojoyo Madura</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Manajemen Direktori Kompetisi
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                Kurasi informasi ajang lomba prestasi nasional, panduan teknis rulebook, dan batas proposal mahasiswa UTM.
            </p>
        </div>

        <a href="<?= BASE_URL ?>/index.php?page=competitions" 
           class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition shadow-xs inline-flex items-center gap-2 self-start sm:self-auto">
            <i class="fa-solid fa-arrow-up-right-from-square text-slate-400"></i>
            <span>Lihat Tampilan Publik</span>
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm mb-6">
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <input type="hidden" name="page" value="admin-competitions">

            <div class="sm:col-span-8 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                <input type="text" name="q" value="<?= Security::e($search) ?>" 
                       placeholder="Cari judul kompetisi, penyelenggara, atau kata kunci..." 
                       class="w-full pl-9 pr-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
            </div>

            <div class="sm:col-span-3">
                <select name="category" onchange="this.form.submit()" 
                        class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-700 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    <option value="all">Semua Bidang Kompetisi</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= Security::e($cat['category']) ?>" <?= $category === $cat['category'] ? 'selected' : '' ?>>
                            <?= Security::e($cat['category']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="sm:col-span-1">
                <button type="submit" 
                        class="w-full py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Kompetisi -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5 min-w-[280px]">Nama Kompetisi</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[170px]">Bidang &amp; Penyelenggara</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[150px]">Batas Akhir (Deadline)</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[120px]">Tautan Rulebook</th>
                        <th class="px-5 py-3.5 text-right whitespace-nowrap min-w-[110px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <?php if (!empty($competitions)): ?>
                        <?php foreach ($competitions as $c): 
                            $deadlineTime = strtotime($c['deadline']);
                            $daysLeft     = (int)ceil(($deadlineTime - time()) / 86400);
                        ?>
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-4">
                                    <h3 class="font-bold text-slate-900 text-sm">
                                        <a href="<?= BASE_URL ?>/index.php?page=competition-detail&id=<?= (int)$c['id'] ?>" class="hover:text-[#2d3e50] transition">
                                            <?= Security::e($c['title']) ?>
                                        </a>
                                    </h3>
                                    <p class="text-[11px] text-slate-500 mt-0.5 truncate max-w-sm">
                                        <?= Security::e($c['description']) ?>
                                    </p>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 text-[10px] font-bold bg-slate-100 text-slate-700 rounded-lg block w-fit mb-1 uppercase">
                                        <?= Security::e($c['category']) ?>
                                    </span>
                                    <span class="text-slate-600 font-medium"><?= Security::e($c['organizer']) ?></span>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="font-semibold text-slate-800"><?= date('d M Y', $deadlineTime) ?></p>
                                    <span class="text-[10px] font-bold uppercase <?= $daysLeft <= 7 ? 'text-amber-600' : 'text-slate-400' ?>">
                                        <?= $daysLeft >= 0 ? $daysLeft . ' Hari Lagi' : 'Telah Berakhir' ?>
                                    </span>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <?php if (!empty($c['rulebook_url'])): ?>
                                        <a href="<?= Security::e($c['rulebook_url']) ?>" target="_blank" rel="noopener noreferrer" 
                                           class="text-[#2d3e50] hover:underline font-semibold inline-flex items-center gap-1.5">
                                            <span>Rulebook</span>
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-slate-400">Tidak ada</span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <a href="<?= BASE_URL ?>/index.php?page=competition-detail&id=<?= (int)$c['id'] ?>" 
                                       class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg text-xs font-semibold transition shadow-xs whitespace-nowrap inline-flex items-center gap-1.5">
                                        <i class="fa-regular fa-eye text-slate-400"></i>
                                        <span>Rincian</span>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-slate-400">
                                Tidak ada kompetisi yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
