<?php
declare(strict_types=1);

/**
 * UI-57: Manajemen Program Pelatihan & Bootcamp
 * Modul 6: Lead / Aku (Admin Dashboard & Control)
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=admin-dashboard" class="hover:text-slate-900 transition flex items-center gap-1.5">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Dashboard</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <span class="text-slate-800 font-medium">Manajemen Pelatihan</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200 rounded-full">
                    Sertifikasi & Keterampilan
                </span>
                <span class="text-xs text-slate-400">Modul 6 &bull; UI-57</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Manajemen Program Pelatihan
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola kurikulum bootcamp, status pembukaan kelas, dan kapasitas kuota peserta Universitas Trunojoyo Madura
            </p>
        </div>

        <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-100 text-slate-700 rounded-lg text-xs font-semibold self-start sm:self-auto">
            <span>Total Kelas:</span>
            <span class="px-1.5 py-0.5 bg-white text-slate-900 rounded font-bold border border-slate-200"><?= count($trainings) ?></span>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm mb-6">
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <input type="hidden" name="page" value="admin-training">

            <div class="sm:col-span-8 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-sm"></i>
                <input type="text" name="q" value="<?= Security::e($search) ?>" 
                       placeholder="Cari judul pelatihan atau nama instruktur..." 
                       class="w-full pl-10 pr-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
            </div>

            <div class="sm:col-span-3">
                <select name="status" onchange="this.form.submit()" 
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-700 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>Semua Status Pelatihan</option>
                    <option value="open" <?= $status === 'open' ? 'selected' : '' ?>>Pendaftaran Terbuka</option>
                    <option value="ongoing" <?= $status === 'ongoing' ? 'selected' : '' ?>>Sedang Berjalan</option>
                    <option value="completed" <?= $status === 'completed' ? 'selected' : '' ?>>Kelas Selesai</option>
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

    <!-- Tabel Pelatihan -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5 min-w-[240px]">Judul Pelatihan</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Instruktur</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Jadwal Pelaksanaan</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[140px]">Kapasitas Kuota</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Status Kelas</th>
                        <th class="px-5 py-3.5 text-right whitespace-nowrap min-w-[140px]">Ubah Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <?php if (!empty($trainings)): ?>
                        <?php foreach ($trainings as $t): 
                            $quota = (int)$t['quota'];
                            $enrolled = (int)$t['total_enrolled'];
                            $pct = $quota > 0 ? round(($enrolled / $quota) * 100) : 0;
                        ?>
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-4">
                                    <h3 class="font-bold text-slate-900 text-sm">
                                        <a href="<?= BASE_URL ?>/index.php?page=training-detail&id=<?= (int)$t['id'] ?>" class="hover:text-[#2d3e50] transition">
                                            <?= Security::e($t['title']) ?>
                                        </a>
                                    </h3>
                                    <p class="text-[11px] text-slate-400 mt-0.5 truncate max-w-sm">
                                        <?= Security::e($t['description']) ?>
                                    </p>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="font-semibold text-slate-800"><?= Security::e($t['instructor']) ?></span>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap text-slate-600">
                                    <p class="font-semibold text-slate-800"><?= date('d M Y', strtotime($t['start_date'])) ?></p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">s/d <?= date('d M Y', strtotime($t['end_date'])) ?></p>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="w-32">
                                        <div class="flex items-center justify-between text-[11px] mb-1">
                                             <span class="font-semibold text-slate-800"><?= $enrolled ?> / <?= $quota ?></span>
                                            <span class="text-slate-400"><?= $pct ?>%</span>
                                        </div>
                                        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full bg-[#2d3e50] rounded-full" style="width: <?= min(100, $pct) ?>%"></div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <?php if ($t['status'] === 'open'): ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg inline-flex items-center gap-1">
                                            <i class="fa-solid fa-door-open"></i>
                                            <span>Buka</span>
                                        </span>
                                    <?php elseif ($t['status'] === 'ongoing'): ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 rounded-lg inline-flex items-center gap-1">
                                            <i class="fa-solid fa-spinner"></i>
                                            <span>Berjalan</span>
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200 rounded-lg inline-flex items-center gap-1">
                                            <i class="fa-solid fa-check"></i>
                                            <span>Selesai</span>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <form method="POST" action="<?= BASE_URL ?>/index.php?page=admin-training" class="inline-flex items-center justify-end gap-1.5 m-0">
                                        <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                                        <input type="hidden" name="action" value="update_training_status">
                                        <input type="hidden" name="training_id" value="<?= (int)$t['id'] ?>">
                                        
                                        <select name="status" onchange="this.form.submit()" 
                                                class="px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg text-xs text-slate-700 font-semibold focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none cursor-pointer">
                                            <option value="open" <?= $t['status'] === 'open' ? 'selected' : '' ?>>Buka</option>
                                            <option value="ongoing" <?= $t['status'] === 'ongoing' ? 'selected' : '' ?>>Berjalan</option>
                                            <option value="completed" <?= $t['status'] === 'completed' ? 'selected' : '' ?>>Selesai</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-400">
                                Tidak ada program pelatihan yang sesuai dengan kriteria filter.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
