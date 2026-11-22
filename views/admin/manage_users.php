<?php
declare(strict_types=1);

/**
 * UI-58: Manajemen Akun Pengguna & Status Mahasiswa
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
        <span class="text-slate-800 font-medium">Manajemen Pengguna</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200 rounded-full">
                    Basis Data Pengguna
                </span>
                <span class="text-xs text-slate-400">Modul 6 &bull; UI-58</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Manajemen Akun Pengguna
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola status aksesibilitas, peran pengguna, dan validasi data mahasiswa Universitas Trunojoyo Madura
            </p>
        </div>

        <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-100 text-slate-700 rounded-lg text-xs font-semibold self-start sm:self-auto">
            <span>Total Pengguna:</span>
            <span class="px-1.5 py-0.5 bg-white text-slate-900 rounded font-bold border border-slate-200"><?= count($users) ?></span>
        </div>
    </div>

    <!-- Bilah Filter & Pencarian -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm mb-6">
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <input type="hidden" name="page" value="admin-users">

            <div class="sm:col-span-6 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-sm"></i>
                <input type="text" name="q" value="<?= Security::e($search) ?>" 
                       placeholder="Cari berdasarkan nama, NIM, atau email..." 
                       class="w-full pl-10 pr-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
            </div>

            <div class="sm:col-span-3">
                <select name="role" onchange="this.form.submit()" 
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-700 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    <option value="all" <?= $role === 'all' ? 'selected' : '' ?>>Semua Peran</option>
                    <option value="mahasiswa" <?= $role === 'mahasiswa' ? 'selected' : '' ?>>Mahasiswa Saja</option>
                    <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Administrator Saja</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <select name="status" onchange="this.form.submit()" 
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-700 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>Semua Status</option>
                    <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Aktif</option>
                    <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
                    <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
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

    <!-- Tabel Pengguna -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5 min-w-[240px]">Pengguna</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[180px]">NIM &amp; Program Studi</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[100px]">Peran</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[110px]">Status Akun</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[120px]">Terdaftar</th>
                        <th class="px-5 py-3.5 text-right whitespace-nowrap min-w-[190px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $u): ?>
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xs border border-slate-200 flex-shrink-0">
                                            <?= strtoupper(substr($u['name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <a href="<?= BASE_URL ?>/index.php?page=admin-user-detail&id=<?= (int)$u['id'] ?>" 
                                               class="font-semibold text-slate-900 hover:text-[#2d3e50] transition block">
                                                <?= Security::e($u['name']) ?>
                                            </a>
                                            <span class="text-[11px] text-slate-400"><?= Security::e($u['email']) ?></span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="font-semibold text-slate-800"><?= Security::e($u['nim']) ?></p>
                                    <p class="text-[11px] text-slate-500 mt-0.5 truncate max-w-[200px]">
                                        <?= Security::e($u['prodi'] ?? 'Biro Kemahasiswaan') ?>
                                    </p>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <?php if ($u['role'] === 'admin'): ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-[#2d3e50] text-white rounded-lg uppercase tracking-wider">
                                            Admin
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200 rounded-lg uppercase tracking-wider">
                                            Mahasiswa
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <?php if ($u['status'] === 'active'): ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg inline-flex items-center gap-1">
                                            <i class="fa-solid fa-circle-check"></i>
                                            <span>Aktif</span>
                                        </span>
                                    <?php elseif ($u['status'] === 'inactive'): ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 rounded-lg inline-flex items-center gap-1">
                                            <i class="fa-solid fa-ban"></i>
                                            <span>Nonaktif</span>
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 rounded-lg inline-flex items-center gap-1">
                                            <i class="fa-solid fa-clock"></i>
                                            <span>Pending</span>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap text-slate-500 text-[11px]">
                                    <?= date('d M Y', strtotime($u['created_at'])) ?>
                                </td>

                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="<?= BASE_URL ?>/index.php?page=admin-user-detail&id=<?= (int)$u['id'] ?>" 
                                           class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg text-xs font-semibold transition shadow-xs whitespace-nowrap inline-flex items-center gap-1.5">
                                            <i class="fa-regular fa-eye text-slate-400"></i>
                                            <span>Detail</span>
                                        </a>

                                        <?php if ($u['id'] !== Auth::id()): ?>
                                            <form method="POST" action="<?= BASE_URL ?>/index.php?page=admin-users" class="inline m-0">
                                                <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                                                <input type="hidden" name="action" value="toggle_status">
                                                <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                                                <input type="hidden" name="status" value="<?= $u['status'] === 'active' ? 'inactive' : 'active' ?>">
                                                <button type="submit" 
                                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold transition whitespace-nowrap inline-flex items-center gap-1.5 <?= $u['status'] === 'active' ? 'bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200' ?>">
                                                    <i class="fa-solid <?= $u['status'] === 'active' ? 'fa-user-slash' : 'fa-user-check' ?>"></i>
                                                    <span><?= $u['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?></span>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-400">
                                Tidak ada akun pengguna yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
