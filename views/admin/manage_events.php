<?php
declare(strict_types=1);

/**
 * UI-54: Manajemen Direktori Kegiatan & Verifikasi Publikasi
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
        <span class="text-slate-800 font-medium">Manajemen Event</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 rounded-full">
                    Agenda Kemahasiswaan
                </span>
                <span class="text-xs text-slate-400">Modul 6 &bull; UI-54</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Manajemen Event Kampus
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Verifikasi publikasi agenda seminar, workshop, dan pemantauan kuota pendaftar
            </p>
        </div>

        <div class="flex items-center gap-2.5 self-start sm:self-auto">
            <a href="<?= BASE_URL ?>/index.php?page=admin-event-verification" 
               class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
                <i class="fa-solid fa-qrcode"></i>
                <span>Verifikasi Presensi</span>
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm mb-6">
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <input type="hidden" name="page" value="admin-events">

            <div class="sm:col-span-6 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-sm"></i>
                <input type="text" name="q" value="<?= Security::e($search) ?>" 
                       placeholder="Cari judul event, narasumber, atau lokasi..." 
                       class="w-full pl-10 pr-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition">
            </div>

            <div class="sm:col-span-3">
                <select name="status" onchange="this.form.submit()" 
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition">
                    <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>Semua Status Publikasi</option>
                    <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Published (Tayang)</option>
                    <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <select name="category" onchange="this.form.submit()" 
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition">
                    <option value="all">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['id'] ?>" <?= $category === (string)$cat['id'] ? 'selected' : '' ?>>
                            <?= Security::e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="sm:col-span-1">
                <button type="submit" 
                        class="w-full py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium rounded-lg transition shadow-sm">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Event -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5">Nama Kegiatan</th>
                        <th class="px-5 py-3.5">Jadwal & Lokasi</th>
                        <th class="px-5 py-3.5">Kuota Peserta</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <?php if (!empty($events)): ?>
                        <?php foreach ($events as $evt): 
                            $quota = (int)$evt['quota'];
                            $registered = (int)$evt['total_registered'];
                            $pct = $quota > 0 ? round(($registered / $quota) * 100) : 0;
                        ?>
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2 mb-0.5">
                                        <span class="px-1.5 py-0.5 text-[10px] font-semibold bg-slate-100 text-slate-700 rounded">
                                            <?= Security::e($evt['category_name'] ?? 'Akademik') ?>
                                        </span>
                                    </div>
                                    <h3 class="font-bold text-slate-900 text-sm">
                                        <a href="<?= BASE_URL ?>/index.php?page=event-detail&id=<?= (int)$evt['id'] ?>" class="hover:text-blue-600 transition">
                                            <?= Security::e($evt['title']) ?>
                                        </a>
                                    </h3>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        Narasumber: <?= Security::e($evt['speaker']) ?>
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800"><?= date('d M Y', strtotime($evt['start_date'])) ?></p>
                                    <p class="text-[11px] text-slate-500 mt-0.5 truncate max-w-[200px]">
                                        <?= Security::e($evt['location']) ?>
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="w-36">
                                        <div class="flex items-center justify-between text-[11px] mb-1">
                                            <span class="font-semibold text-slate-800"><?= $registered ?> / <?= $quota ?></span>
                                            <span class="text-slate-400"><?= $pct ?>%</span>
                                        </div>
                                        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full bg-blue-600 rounded-full" style="width: <?= min(100, $pct) ?>%"></div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <?php if ($evt['status'] === 'published'): ?>
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded">
                                            Published
                                        </span>
                                    <?php elseif ($evt['status'] === 'draft'): ?>
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200 rounded">
                                            Draft
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 rounded">
                                            Dibatalkan
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="<?= BASE_URL ?>/index.php?page=admin-event-verification&event_id=<?= (int)$evt['id'] ?>" 
                                           class="px-2.5 py-1 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded text-xs font-medium transition shadow-sm">
                                            Presensi (<?= (int)$evt['total_attended'] ?>)
                                        </a>

                                        <form method="POST" action="<?= BASE_URL ?>/index.php?page=admin-events" class="inline">
                                            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                                            <input type="hidden" name="action" value="update_event_status">
                                            <input type="hidden" name="event_id" value="<?= (int)$evt['id'] ?>">
                                            <input type="hidden" name="status" value="<?= $evt['status'] === 'published' ? 'draft' : 'published' ?>">
                                            <button type="submit" 
                                                    class="px-2.5 py-1 rounded text-xs font-medium transition <?= $evt['status'] === 'published' ? 'bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200' ?>">
                                                <?= $evt['status'] === 'published' ? 'Tarik ke Draft' : 'Publikasikan' ?>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-slate-400">
                                Tidak ada kegiatan yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
