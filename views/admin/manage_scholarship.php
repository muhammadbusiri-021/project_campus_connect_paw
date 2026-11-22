<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-56: MANAJEMEN DIREKTORI & STATUS PENERIMAAN BEASISWA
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
        <span class="text-slate-800 font-semibold">Manajemen Beasiswa</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200/80 pb-6">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 rounded">
                    Bantuan Finansial
                </span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs text-slate-500">Universitas Trunojoyo Madura</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Manajemen Program Beasiswa
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                Kelola status ketersediaan beasiswa, ketentuan IPK minimal, dan batas waktu pengajuan berkas mahasiswa UTM.
            </p>
        </div>

        <a href="<?= BASE_URL ?>/index.php?page=scholarships" 
           class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition shadow-xs inline-flex items-center gap-2 self-start sm:self-auto">
            <i class="fa-solid fa-arrow-up-right-from-square text-slate-400"></i>
            <span>Buka Direktori Publik</span>
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm mb-6">
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <input type="hidden" name="page" value="admin-scholarships">

            <div class="sm:col-span-8 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                <input type="text" name="q" value="<?= Security::e($search) ?>" 
                       placeholder="Cari program beasiswa atau nama mitra penyelenggara..." 
                       class="w-full pl-9 pr-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
            </div>

            <div class="sm:col-span-3">
                <select name="status" onchange="this.form.submit()" 
                        class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-700 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>Semua Status</option>
                    <option value="open" <?= $status === 'open' ? 'selected' : '' ?>>Pendaftaran Dibuka</option>
                    <option value="closed" <?= $status === 'closed' ? 'selected' : '' ?>>Pendaftaran Ditutup</option>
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

    <!-- Tabel Beasiswa -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5 min-w-[280px]">Nama Program Beasiswa</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[160px]">Mitra / Penyelenggara</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[90px]">IPK Min.</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[150px]">Batas Pendaftaran</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[100px]">Status</th>
                        <th class="px-5 py-3.5 text-right whitespace-nowrap min-w-[160px]">Ubah Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <?php if (!empty($scholarships)): ?>
                        <?php foreach ($scholarships as $s): 
                            $deadlineTime = strtotime($s['deadline']);
                            $daysLeft     = (int)ceil(($deadlineTime - time()) / 86400);
                        ?>
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-4">
                                    <h3 class="font-bold text-slate-900 text-sm">
                                        <a href="<?= BASE_URL ?>/index.php?page=scholarship-detail&id=<?= (int)$s['id'] ?>" class="hover:text-[#2d3e50] transition">
                                            <?= Security::e($s['title']) ?>
                                        </a>
                                    </h3>
                                    <p class="text-[11px] text-slate-500 mt-0.5 truncate max-w-sm">
                                        <?= Security::e($s['description']) ?>
                                    </p>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="font-bold text-slate-800"><?= Security::e($s['provider']) ?></span>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 text-xs font-mono font-bold bg-slate-100 text-slate-700 rounded-lg">
                                        <?= number_format((float)$s['min_gpa'], 2) ?>
                                    </span>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="font-semibold text-slate-800"><?= date('d M Y', $deadlineTime) ?></p>
                                    <span class="text-[10px] font-bold uppercase <?= $daysLeft <= 7 ? 'text-amber-600' : 'text-slate-400' ?>">
                                        <?= $daysLeft >= 0 ? $daysLeft . ' Hari Lagi' : 'Selesai' ?>
                                    </span>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <?php if ($s['status'] === 'open'): ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg uppercase inline-flex items-center gap-1">
                                            <i class="fa-solid fa-door-open"></i>
                                            <span>Buka</span>
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200 rounded-lg uppercase inline-flex items-center gap-1">
                                            <i class="fa-solid fa-lock"></i>
                                            <span>Tutup</span>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <form method="POST" action="<?= BASE_URL ?>/index.php?page=admin-scholarships" class="inline m-0">
                                        <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                                        <input type="hidden" name="action" value="toggle_scholarship_status">
                                        <input type="hidden" name="scholarship_id" value="<?= (int)$s['id'] ?>">
                                        <input type="hidden" name="status" value="<?= $s['status'] === 'open' ? 'closed' : 'open' ?>">
                                        <button type="submit" 
                                                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition whitespace-nowrap inline-flex items-center gap-1.5 <?= $s['status'] === 'open' ? 'bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200' ?>">
                                            <i class="fa-solid <?= $s['status'] === 'open' ? 'fa-lock' : 'fa-door-open' ?>"></i>
                                            <span><?= $s['status'] === 'open' ? 'Tutup Program' : 'Buka Program' ?></span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-400">
                                Tidak ada program beasiswa yang sesuai dengan kriteria filter.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
