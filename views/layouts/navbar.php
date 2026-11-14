<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - MASTER STICKY NAVBAR (Symmetrical Pill Navigation)
 * ============================================================================
 * Tata letak 3 zona simetris berbasis Flexbox:
 * 1. Zona Kiri  : w-48 (Logo CampusConnect tegas & minimalis)
 * 2. Zona Tengah: flex-1 flex justify-center (Pill Navigation modern di tengah)
 * 3. Zona Kanan : w-48 flex justify-end (Aksi Masuk / Daftar Akun / Profil)
 */

$isAuth      = Auth::check();
$isAdmin     = Auth::isAdmin();
$user        = Auth::user();
$currentPage = $_GET['page'] ?? ($isAuth ? ($isAdmin ? 'admin-dashboard' : 'dashboard') : 'landing');
?>
<header class="sticky top-0 z-40 bg-white/80 backdrop-blur-md border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            
            <!-- 1. ZONA KIRI: Brand Logo (Lebar tetap w-48 untuk simetri visual) -->
            <div class="w-48 flex items-center">
                <a href="<?= BASE_URL ?>/index.php?page=<?= $isAuth ? ($isAdmin ? 'admin-dashboard' : 'dashboard') : 'landing' ?>" 
                   class="flex items-center gap-2 focus:outline-none">
                    <span class="text-base font-bold tracking-tight text-slate-900">CampusConnect</span>
                    <?php if ($isAdmin): ?>
                        <span class="px-1.5 py-0.5 text-[9px] font-semibold bg-slate-100 text-slate-700 border border-slate-200 rounded uppercase tracking-wider">
                            Admin
                        </span>
                    <?php endif; ?>
                </a>
            </div>

            <!-- 2. ZONA TENGAH: Pill Navigation Modern (Tepat di tengah layar, Murni Teks) -->
            <nav class="hidden md:flex flex-1 justify-center">
                <div class="flex items-center gap-1 bg-slate-100/80 p-1.5 rounded-full border border-slate-200/60">
                    <?php if (!$isAuth): ?>
                        <!-- Menu Tamu / Publik -->
                        <a href="<?= BASE_URL ?>/index.php?page=landing" 
                           class="px-3.5 py-1.5 text-xs rounded-full transition <?= $currentPage === 'landing' ? 'font-semibold text-slate-900 bg-white shadow-sm' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Beranda
                        </a>
                        <?php $isEventActive = ($currentPage === 'events' || str_starts_with($currentPage, 'event-') || $currentPage === 'my-events'); ?>
                        <a href="<?= BASE_URL ?>/index.php?page=events" 
                           class="px-3.5 py-1.5 text-xs rounded-full transition <?= $isEventActive ? 'font-semibold text-slate-900 bg-white shadow-sm' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Event
                        </a>
                        <?php $isTrainingActive = ($currentPage === 'training' || str_starts_with($currentPage, 'training-') || str_starts_with($currentPage, 'competition') || $currentPage === 'competitions' || $currentPage === 'favorites'); ?>
                        <a href="<?= BASE_URL ?>/index.php?page=training" 
                           class="px-3.5 py-1.5 text-xs rounded-full transition <?= $isTrainingActive ? 'font-semibold text-slate-900 bg-white shadow-sm' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Pelatihan & Lomba
                        </a>
                        <?php $isForumActive = ($currentPage === 'forum' || str_starts_with($currentPage, 'forum') || str_starts_with($currentPage, 'discussion') || str_starts_with($currentPage, 'my-discussion') || str_starts_with($currentPage, 'create-discussion') || str_starts_with($currentPage, 'edit-discussion') || str_starts_with($currentPage, 'scholarship')); ?>
                        <a href="<?= BASE_URL ?>/index.php?page=forum" 
                           class="px-3.5 py-1.5 text-xs rounded-full transition <?= $isForumActive ? 'font-semibold text-slate-900 bg-white shadow-sm' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Forum & Beasiswa
                        </a>

                    <?php elseif ($isAdmin): ?>
                        <!-- Menu Panel Administrator -->
                        <a href="<?= BASE_URL ?>/index.php?page=admin-dashboard" 
                           class="px-3.5 py-1.5 text-xs rounded-full transition <?= $currentPage === 'admin-dashboard' ? 'font-semibold text-slate-900 bg-white shadow-sm' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Ringkasan
                        </a>
                        <a href="<?= BASE_URL ?>/index.php?page=admin-users" 
                           class="px-3.5 py-1.5 text-xs rounded-full transition <?= ($currentPage === 'admin-users' || $currentPage === 'admin-user-detail') ? 'font-semibold text-slate-900 bg-white shadow-sm' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Pengguna
                        </a>
                        <a href="<?= BASE_URL ?>/index.php?page=admin-events" 
                           class="px-3.5 py-1.5 text-xs rounded-full transition <?= ($currentPage === 'admin-events' || $currentPage === 'admin-event-verification') ? 'font-semibold text-slate-900 bg-white shadow-sm' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Event & Presensi
                        </a>
                        <a href="<?= BASE_URL ?>/index.php?page=admin-training" 
                           class="px-3.5 py-1.5 text-xs rounded-full transition <?= ($currentPage === 'admin-training' || $currentPage === 'admin-competitions') ? 'font-semibold text-slate-900 bg-white shadow-sm' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Pelatihan & Lomba
                        </a>
                        <a href="<?= BASE_URL ?>/index.php?page=admin-scholarships" 
                           class="px-3.5 py-1.5 text-xs rounded-full transition <?= $currentPage === 'admin-scholarships' ? 'font-semibold text-slate-900 bg-white shadow-sm' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Beasiswa
                        </a>
                        <a href="<?= BASE_URL ?>/index.php?page=admin-analytics" 
                           class="px-3.5 py-1.5 text-xs rounded-full transition <?= ($currentPage === 'admin-analytics' || $currentPage === 'admin-reports') ? 'font-semibold text-slate-900 bg-white shadow-sm' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Analitik & Laporan
                        </a>

                    <?php else: ?>
                        <!-- Menu Mahasiswa Aktif -->
                        <a href="<?= BASE_URL ?>/index.php?page=dashboard" 
                           class="px-3.5 py-1.5 text-xs rounded-full transition <?= $currentPage === 'dashboard' ? 'font-semibold text-slate-900 bg-white shadow-sm' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Dashboard
                        </a>
                        <?php $isEventActiveMhs = ($currentPage === 'events' || str_starts_with($currentPage, 'event-') || $currentPage === 'my-events'); ?>
                        <a href="<?= BASE_URL ?>/index.php?page=events" 
                           class="px-3.5 py-1.5 text-xs rounded-full transition <?= $isEventActiveMhs ? 'font-semibold text-slate-900 bg-white shadow-sm' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Event & Tiket
                        </a>
                        <?php $isTrainingActive = ($currentPage === 'training' || str_starts_with($currentPage, 'training-') || str_starts_with($currentPage, 'competition') || $currentPage === 'competitions' || $currentPage === 'favorites'); ?>
                        <a href="<?= BASE_URL ?>/index.php?page=training" 
                           class="px-3.5 py-1.5 text-xs rounded-full transition <?= $isTrainingActive ? 'font-semibold text-slate-900 bg-white shadow-sm' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Pelatihan & Lomba
                        </a>
                        <?php $isForumActive = ($currentPage === 'forum' || str_starts_with($currentPage, 'forum') || str_starts_with($currentPage, 'discussion') || str_starts_with($currentPage, 'my-discussion') || str_starts_with($currentPage, 'create-discussion') || str_starts_with($currentPage, 'edit-discussion') || str_starts_with($currentPage, 'scholarship')); ?>
                        <a href="<?= BASE_URL ?>/index.php?page=forum" 
                           class="px-3.5 py-1.5 text-xs rounded-full transition <?= $isForumActive ? 'font-semibold text-slate-900 bg-white shadow-sm' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Forum & Beasiswa
                        </a>
                    <?php endif; ?>
                </div>
            </nav>

            <!-- 3. ZONA KANAN: Aksi & Auth (Lebar seimbang w-48 flex justify-end) -->
            <div class="w-48 hidden md:flex justify-end items-center gap-3">
                <?php if (!$isAuth): ?>
                    <!-- Tombol Masuk Teks Sederhana -->
                    <a href="<?= BASE_URL ?>/index.php?page=login" 
                       class="text-xs font-medium text-slate-700 hover:text-slate-900 transition">
                        Masuk
                    </a>
                    <!-- Tombol Daftar Dark Slate Rounded-full -->
                    <a href="<?= BASE_URL ?>/index.php?page=register" 
                       class="bg-slate-900 hover:bg-slate-800 text-white rounded-full px-3.5 py-1.5 text-xs font-medium transition shadow-sm">
                        Daftar Akun
                    </a>
                <?php else: ?>
                    <!-- Dropdown Profil Pengguna -->
                    <div class="relative group">
                        <button type="button" 
                                class="flex items-center gap-2 px-3 py-1.5 rounded-full border border-slate-200/80 hover:border-slate-300 hover:bg-slate-50 transition focus:outline-none">
                            <span class="text-xs font-semibold text-slate-800 max-w-[110px] truncate">
                                <?= Security::e($user['name'] ?? 'Akun') ?>
                            </span>
                            <i class="fa-solid fa-chevron-down text-[9px] text-slate-400"></i>
                        </button>

                        <div class="absolute right-0 mt-2 w-52 bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-150 z-50">
                            <div class="px-4 py-2 border-b border-slate-100">
                                <p class="text-xs font-semibold text-slate-800 truncate"><?= Security::e($user['name'] ?? '') ?></p>
                                <p class="text-[11px] text-slate-500 truncate"><?= Security::e($user['email'] ?? '') ?></p>
                            </div>
                            <?php if (!$isAdmin): ?>
                                <a href="<?= BASE_URL ?>/index.php?page=profile" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-regular fa-id-card text-slate-400 w-4"></i> Profil Saya
                                </a>
                                <a href="<?= BASE_URL ?>/index.php?page=my_activities" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-list-check text-slate-400 w-4"></i> Aktivitas Saya
                                </a>
                                <a href="<?= BASE_URL ?>/index.php?page=settings" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-gear text-slate-400 w-4"></i> Pengaturan
                                </a>
                            <?php else: ?>
                                <a href="<?= BASE_URL ?>/index.php?page=admin-dashboard" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-chart-line text-slate-400 w-4"></i> Statistik Sistem
                                </a>
                                <a href="<?= BASE_URL ?>/index.php?page=admin-reports" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-file-invoice text-slate-400 w-4"></i> Laporan Aktivitas
                                </a>
                            <?php endif; ?>
                            <div class="border-t border-slate-100 my-1"></div>
                            <a href="<?= BASE_URL ?>/index.php?page=logout" class="flex items-center gap-2.5 px-4 py-2 text-xs text-rose-600 hover:bg-rose-50 transition">
                                <i class="fa-solid fa-arrow-right-from-bracket text-rose-500 w-4"></i> Keluar
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- 4. Tombol Mobile Hamburger (Aktif pada layar kecil) -->
            <div class="flex md:hidden items-center">
                <button type="button" 
                        onclick="document.getElementById('mobile-nav-menu').classList.toggle('hidden')"
                        class="p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition focus:outline-none"
                        aria-label="Toggle menu">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
            </div>

        </div>
    </div>

    <!-- 5. Drawer Navigasi Mobile -->
    <div id="mobile-nav-menu" class="hidden md:hidden border-t border-slate-100 bg-white px-4 pt-3 pb-4 space-y-2">
        <?php if (!$isAuth): ?>
            <a href="<?= BASE_URL ?>/index.php?page=landing" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">
                Beranda
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=events" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">
                Event
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=training" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">
                Pelatihan & Lomba
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=forum" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">
                Forum & Beasiswa
            </a>
            <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                <a href="<?= BASE_URL ?>/index.php?page=login" class="w-full text-center px-4 py-2 border border-slate-300 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-50">
                    Masuk
                </a>
                <a href="<?= BASE_URL ?>/index.php?page=register" class="w-full text-center px-4 py-2 bg-slate-900 text-white text-sm font-medium rounded-lg hover:bg-slate-800">
                    Daftar Akun
                </a>
            </div>
        <?php elseif ($isAdmin): ?>
            <a href="<?= BASE_URL ?>/index.php?page=admin-dashboard" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">
                Ringkasan
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=admin-users" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">
                Kelola User
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=admin-events" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">
                Verifikasi Event
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=admin-training" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">
                Kelola Pelatihan
            </a>
            <div class="pt-2 border-t border-slate-100">
                <a href="<?= BASE_URL ?>/index.php?page=logout" class="block px-3 py-2 rounded-lg text-sm font-medium text-rose-600 hover:bg-rose-50">
                    Keluar
                </a>
            </div>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/index.php?page=dashboard" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">
                Dashboard
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=events" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">
                Event & Tiket
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=training" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">
                Pelatihan & Lomba
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=forum" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">
                Forum & Beasiswa
            </a>
            <div class="pt-2 border-t border-slate-100">
                <a href="<?= BASE_URL ?>/index.php?page=logout" class="block px-3 py-2 rounded-lg text-sm font-medium text-rose-600 hover:bg-rose-50">
                    Keluar
                </a>
            </div>
        <?php endif; ?>
    </div>
</header>
