<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - MASTER STICKY NAVBAR (Symmetrical Pill Navigation)
 * ============================================================================
 * Tata letak 3 zona simetris berbasis Flexbox ala Dicoding Indonesia:
 * 1. Zona Kiri  : Brand Logo & Emblem Resmi UTM (flex-shrink-0)
 * 2. Zona Tengah: Pill Navigation modern terpusat, ringkas & bebas tabrakan
 * 3. Zona Kanan : Aksi Pencarian, Notifikasi & Dropdown Profil
 */

$isAuth      = Auth::check();
$isAdmin     = Auth::isAdmin();
$user        = Auth::user();
$currentPage = $_GET['page'] ?? ($isAuth ? ($isAdmin ? 'admin-dashboard' : 'dashboard') : 'landing');
?>
<header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-3 lg:gap-6">
            
            <!-- 1. ZONA KIRI: Brand Logo & Emblem Resmi Campus Connect UTM -->
            <div class="flex items-center flex-shrink-0">
                <a href="<?= BASE_URL ?>/index.php?page=<?= $isAuth ? ($isAdmin ? 'admin-dashboard' : 'dashboard') : 'landing' ?>" 
                   class="flex items-center gap-2.5 focus:outline-none group">
                    <img src="<?= BASE_URL ?>/assets/img/logo_campus_connect.png" 
                         alt="Campus Connect Logo" 
                         class="h-8 sm:h-9 w-auto object-contain transition group-hover:scale-105">
                    <div class="flex flex-col">
                        <span class="text-sm sm:text-base font-extrabold tracking-tight text-slate-900 leading-none group-hover:text-[#2d3e50] transition">
                            CampusConnect
                        </span>
                        <span class="text-[8px] sm:text-[9px] font-semibold text-slate-500 tracking-wider uppercase mt-0.5">
                            Universitas Trunojoyo Madura
                        </span>
                    </div>
                    <?php if ($isAdmin): ?>
                        <span class="px-1.5 py-0.5 text-[9px] font-bold bg-[#2d3e50] text-white rounded uppercase tracking-wider ml-1">
                            Admin
                        </span>
                    <?php endif; ?>
                </a>
            </div>

            <!-- 2. ZONA TENGAH: Pill Navigation Ringkas & Elegan (Layar >= lg) -->
            <nav class="hidden lg:flex flex-1 justify-center min-w-0">
                <div class="inline-flex items-center gap-0.5 xl:gap-1 bg-slate-100 p-1 rounded-full border border-slate-200/80">
                    <?php if (!$isAuth): ?>
                        <!-- Menu Tamu / Publik -->
                        <a href="<?= BASE_URL ?>/index.php?page=landing" 
                           class="px-3 xl:px-3.5 py-1.5 text-xs rounded-full transition whitespace-nowrap <?= $currentPage === 'landing' ? 'font-bold text-slate-900 bg-white shadow-xs' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Beranda
                        </a>
                        <?php $isEventActive = ($currentPage === 'events' || str_starts_with($currentPage, 'event-') || $currentPage === 'my-events' || $currentPage === 'gallery'); ?>
                        <div class="relative group">
                            <a href="<?= BASE_URL ?>/index.php?page=events" 
                               class="px-3 xl:px-3.5 py-1.5 text-xs rounded-full transition whitespace-nowrap inline-flex items-center gap-1 <?= $isEventActive ? 'font-bold text-slate-900 bg-white shadow-xs' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                                <span>Event</span>
                                <i class="fa-solid fa-chevron-down text-[8px] opacity-60"></i>
                            </a>
                            <div class="absolute left-0 mt-1 w-44 bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-150 z-50">
                                <a href="<?= BASE_URL ?>/index.php?page=events" class="flex items-center gap-2 px-3 py-1.5 text-xs text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-calendar-days text-blue-500 w-4"></i>
                                    <span>Agenda Event</span>
                                </a>
                                <a href="<?= BASE_URL ?>/index.php?page=gallery" class="flex items-center gap-2 px-3 py-1.5 text-xs text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-images text-indigo-500 w-4"></i>
                                    <span>Galeri Kegiatan</span>
                                </a>
                            </div>
                        </div>
                        <?php $isTrainingActive = ($currentPage === 'training' || str_starts_with($currentPage, 'training-') || str_starts_with($currentPage, 'competition') || $currentPage === 'competitions' || $currentPage === 'favorites'); ?>
                        <a href="<?= BASE_URL ?>/index.php?page=training" 
                           class="px-3 xl:px-3.5 py-1.5 text-xs rounded-full transition whitespace-nowrap <?= $isTrainingActive ? 'font-bold text-slate-900 bg-white shadow-xs' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Pelatihan
                        </a>
                        <?php $isScholarshipActive = ($currentPage === 'scholarships' || str_starts_with($currentPage, 'scholarship')); ?>
                        <a href="<?= BASE_URL ?>/index.php?page=scholarships" 
                           class="px-3 xl:px-3.5 py-1.5 text-xs rounded-full transition whitespace-nowrap <?= $isScholarshipActive ? 'font-bold text-slate-900 bg-white shadow-xs' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Beasiswa
                        </a>
                        <?php $isForumActive = ($currentPage === 'forum' || str_starts_with($currentPage, 'forum') || str_starts_with($currentPage, 'discussion') || str_starts_with($currentPage, 'my-discussion') || str_starts_with($currentPage, 'create-discussion') || str_starts_with($currentPage, 'edit-discussion')); ?>
                        <a href="<?= BASE_URL ?>/index.php?page=forum" 
                           class="px-3 xl:px-3.5 py-1.5 text-xs rounded-full transition whitespace-nowrap <?= $isForumActive ? 'font-bold text-slate-900 bg-white shadow-xs' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Forum
                        </a>

                    <?php elseif ($isAdmin): ?>
                        <!-- Menu Panel Administrator (Ringkas, Proporsional & Bebas Tabrakan) -->
                        <a href="<?= BASE_URL ?>/index.php?page=admin-dashboard" 
                           class="px-2.5 xl:px-3.5 py-1.5 text-xs rounded-full transition whitespace-nowrap <?= $currentPage === 'admin-dashboard' ? 'font-bold text-slate-900 bg-white shadow-xs' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Ringkasan
                        </a>
                        <a href="<?= BASE_URL ?>/index.php?page=admin-users" 
                           class="px-2.5 xl:px-3.5 py-1.5 text-xs rounded-full transition whitespace-nowrap <?= ($currentPage === 'admin-users' || $currentPage === 'admin-user-detail') ? 'font-bold text-slate-900 bg-white shadow-xs' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Pengguna
                        </a>
                        <?php $isAdminEventActive = ($currentPage === 'admin-events' || $currentPage === 'admin-event-verification' || $currentPage === 'admin-gallery'); ?>
                        <div class="relative group">
                            <a href="<?= BASE_URL ?>/index.php?page=admin-events" 
                               class="px-2.5 xl:px-3.5 py-1.5 text-xs rounded-full transition whitespace-nowrap inline-flex items-center gap-1 <?= $isAdminEventActive ? 'font-bold text-slate-900 bg-white shadow-xs' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                                <span>Event</span>
                                <i class="fa-solid fa-chevron-down text-[8px] opacity-60"></i>
                            </a>
                            <div class="absolute left-0 mt-1 w-44 bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-150 z-50">
                                <a href="<?= BASE_URL ?>/index.php?page=admin-events" class="flex items-center gap-2 px-3 py-1.5 text-xs text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-calendar-check text-blue-500 w-4"></i>
                                    <span>Kelola Event</span>
                                </a>
                                <a href="<?= BASE_URL ?>/index.php?page=admin-gallery" class="flex items-center gap-2 px-3 py-1.5 text-xs text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-images text-indigo-500 w-4"></i>
                                    <span>Kelola Galeri</span>
                                </a>
                            </div>
                        </div>
                        <a href="<?= BASE_URL ?>/index.php?page=admin-training" 
                           class="px-2.5 xl:px-3.5 py-1.5 text-xs rounded-full transition whitespace-nowrap <?= ($currentPage === 'admin-training' || $currentPage === 'admin-competitions') ? 'font-bold text-slate-900 bg-white shadow-xs' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Pelatihan
                        </a>
                        <a href="<?= BASE_URL ?>/index.php?page=admin-scholarships" 
                           class="px-2.5 xl:px-3.5 py-1.5 text-xs rounded-full transition whitespace-nowrap <?= $currentPage === 'admin-scholarships' ? 'font-bold text-slate-900 bg-white shadow-xs' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Beasiswa
                        </a>
                        <a href="<?= BASE_URL ?>/index.php?page=admin-analytics" 
                           class="px-2.5 xl:px-3.5 py-1.5 text-xs rounded-full transition whitespace-nowrap <?= ($currentPage === 'admin-analytics' || $currentPage === 'admin-reports') ? 'font-bold text-slate-900 bg-white shadow-xs' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Laporan
                        </a>

                    <?php else: ?>
                        <!-- Menu Mahasiswa Aktif -->
                        <a href="<?= BASE_URL ?>/index.php?page=dashboard" 
                           class="px-3 xl:px-3.5 py-1.5 text-xs rounded-full transition whitespace-nowrap <?= $currentPage === 'dashboard' ? 'font-bold text-slate-900 bg-white shadow-xs' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Dashboard
                        </a>
                        <?php $isEventActiveMhs = ($currentPage === 'events' || str_starts_with($currentPage, 'event-') || $currentPage === 'my-events' || $currentPage === 'gallery'); ?>
                        <div class="relative group">
                            <a href="<?= BASE_URL ?>/index.php?page=events" 
                               class="px-3 xl:px-3.5 py-1.5 text-xs rounded-full transition whitespace-nowrap inline-flex items-center gap-1 <?= $isEventActiveMhs ? 'font-bold text-slate-900 bg-white shadow-xs' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                                <span>Event</span>
                                <i class="fa-solid fa-chevron-down text-[8px] opacity-60"></i>
                            </a>
                            <div class="absolute left-0 mt-1 w-44 bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-150 z-50">
                                <a href="<?= BASE_URL ?>/index.php?page=events" class="flex items-center gap-2 px-3 py-1.5 text-xs text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-calendar-days text-blue-500 w-4"></i>
                                    <span>Agenda Event</span>
                                </a>
                                <a href="<?= BASE_URL ?>/index.php?page=gallery" class="flex items-center gap-2 px-3 py-1.5 text-xs text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-images text-indigo-500 w-4"></i>
                                    <span>Galeri Kegiatan</span>
                                </a>
                            </div>
                        </div>
                        <?php $isTrainingActive = ($currentPage === 'training' || str_starts_with($currentPage, 'training-') || str_starts_with($currentPage, 'competition') || $currentPage === 'competitions' || $currentPage === 'favorites'); ?>
                        <a href="<?= BASE_URL ?>/index.php?page=training" 
                           class="px-3 xl:px-3.5 py-1.5 text-xs rounded-full transition whitespace-nowrap <?= $isTrainingActive ? 'font-bold text-slate-900 bg-white shadow-xs' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Pelatihan
                        </a>
                        <?php $isScholarshipActive = ($currentPage === 'scholarships' || str_starts_with($currentPage, 'scholarship')); ?>
                        <a href="<?= BASE_URL ?>/index.php?page=scholarships" 
                           class="px-3 xl:px-3.5 py-1.5 text-xs rounded-full transition whitespace-nowrap <?= $isScholarshipActive ? 'font-bold text-slate-900 bg-white shadow-xs' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Beasiswa
                        </a>
                        <?php $isForumActive = ($currentPage === 'forum' || str_starts_with($currentPage, 'forum') || str_starts_with($currentPage, 'discussion') || str_starts_with($currentPage, 'my-discussion') || str_starts_with($currentPage, 'create-discussion') || str_starts_with($currentPage, 'edit-discussion')); ?>
                        <a href="<?= BASE_URL ?>/index.php?page=forum" 
                           class="px-3 xl:px-3.5 py-1.5 text-xs rounded-full transition whitespace-nowrap <?= $isForumActive ? 'font-bold text-slate-900 bg-white shadow-xs' : 'font-medium text-slate-600 hover:text-slate-900' ?>">
                            Forum
                        </a>
                    <?php endif; ?>
                </div>
            </nav>

            <!-- 3. ZONA KANAN: Aksi & Auth (Gaya Dicoding Modern & Responsif) -->
            <div class="hidden lg:flex items-center gap-2.5 flex-shrink-0">
                <!-- Tombol Cari Cepat ala Dicoding -->
                <a href="<?= BASE_URL ?>/index.php?page=search" 
                   class="h-8 px-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-500 hover:text-slate-800 transition flex items-center gap-1.5 text-xs" 
                   title="Pencarian Global">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    <span class="text-[11px] text-slate-400 hidden xl:inline">Cari...</span>
                </a>

                <?php if (!$isAuth): ?>
                    <!-- Tombol Masuk Teks Sederhana -->
                    <a href="<?= BASE_URL ?>/index.php?page=login" 
                       class="text-xs font-semibold text-slate-700 hover:text-slate-900 transition px-2.5 py-1.5">
                        Masuk
                    </a>
                    <!-- Tombol Daftar Dark Slate Dicoding -->
                    <a href="<?= BASE_URL ?>/index.php?page=register" 
                       class="bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg px-3.5 py-1.5 text-xs font-semibold transition shadow-sm">
                        Daftar Akun
                    </a>
                <?php else: ?>
                    <!-- Lonceng Notifikasi ala Dicoding -->
                    <a href="<?= BASE_URL ?>/index.php?page=notifications" 
                       class="w-8 h-8 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 flex items-center justify-center transition" 
                       title="Notifikasi">
                        <i class="fa-regular fa-bell text-xs"></i>
                    </a>

                    <!-- Dropdown Profil Pengguna Bergaya Dicoding -->
                    <div class="relative group">
                        <button type="button" 
                                class="flex items-center gap-2 px-2.5 py-1 h-8 rounded-lg border border-slate-200 hover:border-slate-300 hover:bg-slate-50 transition focus:outline-none">
                            <div class="w-5 h-5 rounded-full bg-[#2d3e50] text-white flex items-center justify-center font-bold text-[10px] flex-shrink-0">
                                <?= strtoupper(substr($user['name'] ?? 'A', 0, 1)) ?>
                            </div>
                            <span class="text-xs font-semibold text-slate-800 max-w-[100px] xl:max-w-[140px] truncate">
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
                                <a href="<?= BASE_URL ?>/index.php?page=department-awards" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-award text-amber-500 w-4"></i> Penghargaan Prodi
                                </a>
                                <a href="<?= BASE_URL ?>/index.php?page=gallery" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-images text-indigo-500 w-4"></i> Galeri Kegiatan
                                </a>
                                <a href="<?= BASE_URL ?>/index.php?page=showcase" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-blue-600 hover:bg-blue-50 transition">
                                    <i class="fa-solid fa-map text-blue-500 w-4"></i> Peta 60 Antarmuka
                                </a>
                                <a href="<?= BASE_URL ?>/index.php?page=settings" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-gear text-slate-400 w-4"></i> Pengaturan
                                </a>
                            <?php else: ?>
                                <a href="<?= BASE_URL ?>/index.php?page=admin-dashboard" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-chart-line text-slate-400 w-4"></i> Ringkasan Sistem
                                </a>
                                <a href="<?= BASE_URL ?>/index.php?page=admin-gallery" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-images text-indigo-500 w-4"></i> Kelola Galeri Foto
                                </a>
                                <a href="<?= BASE_URL ?>/index.php?page=admin-department-awards" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-award text-amber-500 w-4"></i> Validasi Usulan Prodi
                                </a>
                                <a href="<?= BASE_URL ?>/index.php?page=showcase" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-blue-600 hover:bg-blue-50 transition">
                                    <i class="fa-solid fa-map text-blue-500 w-4"></i> Peta 60 Antarmuka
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

            <!-- 4. Tombol Mobile/Tablet Hamburger (Aktif pada layar < lg) -->
            <div class="flex lg:hidden items-center gap-2">
                <a href="<?= BASE_URL ?>/index.php?page=search" 
                   class="w-8 h-8 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 flex items-center justify-center transition"
                   title="Cari">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </a>
                <button type="button" 
                        onclick="document.getElementById('mobile-nav-menu').classList.toggle('hidden')"
                        class="p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition focus:outline-none"
                        aria-label="Toggle menu">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
            </div>

        </div>
    </div>

    <!-- 5. Drawer Navigasi Mobile & Tablet (< lg) -->
    <div id="mobile-nav-menu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-6 space-y-3 max-h-[calc(100vh-4.5rem)] overflow-y-auto">
        <?php if ($isAuth): ?>
            <!-- Header Profil Pengguna di Drawer Mobile -->
            <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-[#2d3e50] text-white flex items-center justify-center font-bold text-xs flex-shrink-0">
                        <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)) ?>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-slate-800 truncate"><?= Security::e($user['name'] ?? '') ?></p>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <span class="px-1.5 py-0.2 text-[9px] font-bold rounded uppercase tracking-wider <?= $isAdmin ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' ?>">
                                <?= $isAdmin ? 'Admin' : 'Mahasiswa' ?>
                            </span>
                            <span class="text-[10px] text-slate-400 font-mono truncate"><?= Security::e($isAdmin ? ($user['email'] ?? '') : ($user['nim'] ?? '')) ?></span>
                        </div>
                    </div>
                </div>
                <a href="<?= BASE_URL ?>/index.php?page=logout" 
                   class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg text-xs transition" 
                   title="Keluar">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </a>
            </div>
        <?php endif; ?>

        <?php if (!$isAuth): ?>
            <!-- Navigasi Publik / Tamu -->
            <div class="space-y-1">
                <a href="<?= BASE_URL ?>/index.php?page=landing" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold <?= $currentPage === 'landing' ? 'bg-[#2d3e50] text-white' : 'text-slate-700 hover:bg-slate-50' ?>">
                    <i class="fa-solid fa-house w-4 text-center"></i>
                    <span>Beranda</span>
                </a>

                <!-- Dropdown Event Mobile -->
                <div class="rounded-lg border border-slate-100 bg-slate-50/50 p-1.5 space-y-1">
                    <span class="px-2 py-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Menu Event</span>
                    <a href="<?= BASE_URL ?>/index.php?page=events" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-md text-xs font-medium <?= $currentPage === 'events' ? 'bg-white shadow-xs font-bold text-blue-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-calendar-days text-blue-500 w-4 text-center"></i>
                        <span>Agenda Kegiatan</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=gallery" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-md text-xs font-medium <?= $currentPage === 'gallery' ? 'bg-white shadow-xs font-bold text-indigo-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-images text-indigo-500 w-4 text-center"></i>
                        <span>Galeri Dokumentasi Foto</span>
                    </a>
                </div>

                <a href="<?= BASE_URL ?>/index.php?page=training" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold <?= $currentPage === 'training' ? 'bg-[#2d3e50] text-white' : 'text-slate-700 hover:bg-slate-50' ?>">
                    <i class="fa-solid fa-chalkboard-user w-4 text-center"></i>
                    <span>Pelatihan &amp; Workshop</span>
                </a>
                <a href="<?= BASE_URL ?>/index.php?page=competitions" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold <?= $currentPage === 'competitions' ? 'bg-[#2d3e50] text-white' : 'text-slate-700 hover:bg-slate-50' ?>">
                    <i class="fa-solid fa-trophy w-4 text-center text-amber-500"></i>
                    <span>Direktori Kompetisi</span>
                </a>
                <a href="<?= BASE_URL ?>/index.php?page=scholarships" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold <?= $currentPage === 'scholarships' ? 'bg-[#2d3e50] text-white' : 'text-slate-700 hover:bg-slate-50' ?>">
                    <i class="fa-solid fa-graduation-cap w-4 text-center"></i>
                    <span>Info Beasiswa</span>
                </a>
                <a href="<?= BASE_URL ?>/index.php?page=forum" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold <?= $currentPage === 'forum' ? 'bg-[#2d3e50] text-white' : 'text-slate-700 hover:bg-slate-50' ?>">
                    <i class="fa-solid fa-comments w-4 text-center"></i>
                    <span>Forum Mahasiswa</span>
                </a>
            </div>

            <!-- Tombol Aksi Autentikasi Tamu -->
            <div class="pt-3 border-t border-slate-200 flex flex-col gap-2">
                <a href="<?= BASE_URL ?>/index.php?page=login" 
                   class="w-full text-center px-4 py-2.5 border border-slate-300 text-slate-700 text-xs font-bold rounded-lg hover:bg-slate-50 transition">
                    Masuk ke Akun
                </a>
                <a href="<?= BASE_URL ?>/index.php?page=register" 
                   class="w-full text-center px-4 py-2.5 bg-[#2d3e50] text-white text-xs font-bold rounded-lg hover:bg-[#1e2b37] transition shadow-sm">
                    Daftar Akun Baru
                </a>
            </div>

        <?php elseif ($isAdmin): ?>
            <!-- Navigasi Administrator Mobile -->
            <div class="space-y-1">
                <span class="px-2 py-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Panel Kendali Admin</span>
                
                <a href="<?= BASE_URL ?>/index.php?page=admin-dashboard" 
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold <?= $currentPage === 'admin-dashboard' ? 'bg-[#2d3e50] text-white' : 'text-slate-700 hover:bg-slate-50' ?>">
                    <i class="fa-solid fa-chart-line w-4 text-center"></i>
                    <span>Ringkasan Sistem</span>
                </a>
                <a href="<?= BASE_URL ?>/index.php?page=admin-users" 
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold <?= ($currentPage === 'admin-users' || $currentPage === 'admin-user-detail') ? 'bg-[#2d3e50] text-white' : 'text-slate-700 hover:bg-slate-50' ?>">
                    <i class="fa-solid fa-users w-4 text-center"></i>
                    <span>Kelola Pengguna</span>
                </a>

                <!-- Submenu Event Admin -->
                <div class="rounded-lg border border-slate-100 bg-slate-50/60 p-2 space-y-1">
                    <span class="px-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Event &amp; Presensi</span>
                    <a href="<?= BASE_URL ?>/index.php?page=admin-events" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'admin-events' ? 'bg-white shadow-xs font-bold text-blue-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-calendar-check text-blue-500 w-4 text-center"></i>
                        <span>Kelola Event</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=admin-gallery" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'admin-gallery' ? 'bg-white shadow-xs font-bold text-indigo-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-images text-indigo-500 w-4 text-center"></i>
                        <span>Kelola Galeri Foto</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=admin-event-verification" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'admin-event-verification' ? 'bg-white shadow-xs font-bold text-emerald-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-qrcode text-emerald-600 w-4 text-center"></i>
                        <span>Verifikasi Presensi QR</span>
                    </a>
                </div>

                <!-- Submenu Akademik & Beasiswa Admin -->
                <div class="rounded-lg border border-slate-100 bg-slate-50/60 p-2 space-y-1">
                    <span class="px-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Pelatihan &amp; Prestasi</span>
                    <a href="<?= BASE_URL ?>/index.php?page=admin-training" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'admin-training' ? 'bg-white shadow-xs font-bold text-blue-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-chalkboard-user text-blue-500 w-4 text-center"></i>
                        <span>Kelola Pelatihan</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=admin-competitions" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'admin-competitions' ? 'bg-white shadow-xs font-bold text-amber-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-trophy text-amber-500 w-4 text-center"></i>
                        <span>Kelola Kompetisi</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=admin-department-awards" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'admin-department-awards' ? 'bg-white shadow-xs font-bold text-amber-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-award text-amber-600 w-4 text-center"></i>
                        <span>Validasi Penghargaan Prodi</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=admin-scholarships" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'admin-scholarships' ? 'bg-white shadow-xs font-bold text-emerald-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-graduation-cap text-emerald-600 w-4 text-center"></i>
                        <span>Kelola Beasiswa</span>
                    </a>
                </div>

                <!-- Laporan & Tools -->
                <div class="rounded-lg border border-slate-100 bg-slate-50/60 p-2 space-y-1">
                    <span class="px-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Laporan &amp; Ringkasan</span>
                    <a href="<?= BASE_URL ?>/index.php?page=admin-analytics" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'admin-analytics' ? 'bg-white shadow-xs font-bold text-blue-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-chart-pie text-blue-500 w-4 text-center"></i>
                        <span>Analitik Partisipasi</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=admin-reports" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'admin-reports' ? 'bg-white shadow-xs font-bold text-slate-900' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-file-invoice text-slate-500 w-4 text-center"></i>
                        <span>Rekap Laporan &amp; Ekspor</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=showcase" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-semibold text-blue-600 hover:bg-white">
                        <i class="fa-solid fa-map text-blue-500 w-4 text-center"></i>
                        <span>Peta 60 Antarmuka</span>
                    </a>
                </div>
            </div>

        <?php else: ?>
            <!-- Navigasi Mahasiswa Aktif Mobile -->
            <div class="space-y-1">
                <a href="<?= BASE_URL ?>/index.php?page=dashboard" 
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold <?= $currentPage === 'dashboard' ? 'bg-[#2d3e50] text-white' : 'text-slate-700 hover:bg-slate-50' ?>">
                    <i class="fa-solid fa-gauge-high w-4 text-center"></i>
                    <span>Dashboard Utama</span>
                </a>

                <!-- Submenu Event Mahasiswa -->
                <div class="rounded-lg border border-slate-100 bg-slate-50/60 p-2 space-y-1">
                    <span class="px-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Agenda &amp; Dokumentasi</span>
                    <a href="<?= BASE_URL ?>/index.php?page=events" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'events' ? 'bg-white shadow-xs font-bold text-blue-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-calendar-days text-blue-500 w-4 text-center"></i>
                        <span>Agenda Kegiatan Kampus</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=gallery" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'gallery' ? 'bg-white shadow-xs font-bold text-indigo-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-images text-indigo-500 w-4 text-center"></i>
                        <span>Galeri Dokumentasi Foto</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=my_activities&tab=event" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= ($currentPage === 'my_activities' && ($_GET['tab'] ?? '') === 'event') ? 'bg-white shadow-xs font-bold text-emerald-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-ticket text-emerald-600 w-4 text-center"></i>
                        <span>Tiket Acara Saya</span>
                    </a>
                </div>

                <!-- Submenu Pelatihan & Prestasi Mahasiswa -->
                <div class="rounded-lg border border-slate-100 bg-slate-50/60 p-2 space-y-1">
                    <span class="px-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Pelatihan &amp; Prestasi</span>
                    <a href="<?= BASE_URL ?>/index.php?page=training" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'training' ? 'bg-white shadow-xs font-bold text-blue-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-chalkboard-user text-blue-500 w-4 text-center"></i>
                        <span>Katalog Pelatihan</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=my_activities&tab=training" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= ($currentPage === 'my_activities' && ($_GET['tab'] ?? '') === 'training') ? 'bg-white shadow-xs font-bold text-blue-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-book-open-reader text-blue-600 w-4 text-center"></i>
                        <span>Kelas Pelatihan Saya</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=competitions" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'competitions' ? 'bg-white shadow-xs font-bold text-amber-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-trophy text-amber-500 w-4 text-center"></i>
                        <span>Direktori Kompetisi</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=department-awards" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'department-awards' ? 'bg-white shadow-xs font-bold text-amber-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-award text-amber-600 w-4 text-center"></i>
                        <span>Penghargaan Prestasi Prodi</span>
                    </a>
                </div>

                <!-- Submenu Beasiswa Mahasiswa -->
                <div class="rounded-lg border border-slate-100 bg-slate-50/60 p-2 space-y-1">
                    <span class="px-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Beasiswa &amp; Seleksi</span>
                    <a href="<?= BASE_URL ?>/index.php?page=scholarships" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'scholarships' ? 'bg-white shadow-xs font-bold text-emerald-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-graduation-cap text-emerald-600 w-4 text-center"></i>
                        <span>Direktori Beasiswa</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=scholarship-status" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'scholarship-status' ? 'bg-white shadow-xs font-bold text-emerald-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-list-check text-emerald-600 w-4 text-center"></i>
                        <span>Pelacak Seleksi Bertahap</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=scholarship-bookmarks" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'scholarship-bookmarks' ? 'bg-white shadow-xs font-bold text-slate-800' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-regular fa-bookmark text-slate-500 w-4 text-center"></i>
                        <span>Beasiswa Tersimpan</span>
                    </a>
                </div>

                <!-- Forum Diskusi & Fitur Personal -->
                <div class="rounded-lg border border-slate-100 bg-slate-50/60 p-2 space-y-1">
                    <span class="px-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Komunitas &amp; Utilitas</span>
                    <a href="<?= BASE_URL ?>/index.php?page=forum" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'forum' ? 'bg-white shadow-xs font-bold text-blue-700' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-comments text-blue-500 w-4 text-center"></i>
                        <span>Forum Diskusi Kampus</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=calendar" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'calendar' ? 'bg-white shadow-xs font-bold text-slate-800' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-calendar-days text-slate-500 w-4 text-center"></i>
                        <span>Kalender Saya</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=bookmarks" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-medium <?= $currentPage === 'bookmarks' ? 'bg-white shadow-xs font-bold text-slate-800' : 'text-slate-700 hover:bg-white' ?>">
                        <i class="fa-solid fa-bookmark text-slate-500 w-4 text-center"></i>
                        <span>Daftar Simpanan</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=showcase" 
                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-xs font-semibold text-blue-600 hover:bg-white">
                        <i class="fa-solid fa-map text-blue-500 w-4 text-center"></i>
                        <span>Peta 60 Antarmuka</span>
                    </a>
                </div>

                <!-- Profil & Akun -->
                <div class="pt-2 border-t border-slate-200 flex items-center justify-between">
                    <a href="<?= BASE_URL ?>/index.php?page=profile" 
                       class="text-xs font-semibold text-slate-700 hover:text-slate-900 inline-flex items-center gap-1.5">
                        <i class="fa-regular fa-id-card text-slate-500"></i>
                        <span>Profil Saya</span>
                    </a>
                    <a href="<?= BASE_URL ?>/index.php?page=settings" 
                       class="text-xs font-semibold text-slate-700 hover:text-slate-900 inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-gear text-slate-500"></i>
                        <span>Pengaturan</span>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</header>

<?php if ($isAuth): ?>
<!-- Toast Container Notifikasi Real-Time (Diskusi & Sistem) -->
<div id="live-toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-sm pointer-events-none"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let seenNotifIds = new Set();

    function pollNotifications() {
        fetch('<?= BASE_URL ?>/index.php?page=api-check-notifications')
            .then(res => res.json())
            .then(data => {
                if (data && data.success && Array.isArray(data.notifications)) {
                    data.notifications.forEach(n => {
                        if (!seenNotifIds.has(n.id)) {
                            seenNotifIds.add(n.id);
                            renderToast(n);
                        }
                    });
                }
            })
            .catch(() => {});
    }

    function renderToast(n) {
        const container = document.getElementById('live-toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = 'pointer-events-auto bg-slate-900 text-white p-4 rounded-xl shadow-2xl border border-slate-700 flex items-start gap-3 transform transition-all duration-300 translate-y-3 opacity-0';
        
        const titleSafe = escapeText(n.title || 'Pemberitahuan');
        const msgSafe = escapeText(n.message || '');
        const linkHtml = n.link_url ? `<a href="${n.link_url}" class="text-[11px] font-semibold text-blue-400 hover:text-blue-300 mt-1 inline-flex items-center gap-1"><span>Buka Informasi</span> <i class="fa-solid fa-arrow-right text-[10px]"></i></a>` : '';

        toast.innerHTML = `
            <div class="w-8 h-8 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center flex-shrink-0 mt-0.5">
                <i class="fa-solid fa-bell text-xs"></i>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-bold text-white truncate">${titleSafe}</p>
                <p class="text-xs text-slate-300 mt-0.5 leading-relaxed line-clamp-2">${msgSafe}</p>
                ${linkHtml}
            </div>
            <button type="button" onclick="this.closest('.pointer-events-auto').remove()" class="text-slate-400 hover:text-white transition text-xs p-1">
                <i class="fa-solid fa-xmark"></i>
            </button>
        `;

        container.appendChild(toast);

        setTimeout(() => {
            toast.classList.remove('translate-y-3', 'opacity-0');
        }, 20);

        // Web Notification API jika telah diizinkan oleh peramban
        if ('Notification' in window && Notification.permission === 'granted') {
            try {
                new Notification(n.title, {
                    body: n.message,
                    icon: '<?= BASE_URL ?>/assets/img/logo_campus_connect.png'
                });
            } catch(e) {}
        }

        // Hilang otomatis setelah 8 detik
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 400);
        }, 8000);
    }

    function escapeText(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    // Polling pertama setelah 3 detik, lalu interval tiap 15 detik
    setTimeout(pollNotifications, 3000);
    setInterval(pollNotifications, 15000);
});
</script>
<?php endif; ?>
