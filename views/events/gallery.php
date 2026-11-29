<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - GALERI DOKUMENTASI KEGIATAN KAMPUS (REVISI DOSEN)
 * ============================================================================
 * Menampilkan album foto dokumentasi resmi pasca-kegiatan di lingkungan
 * Universitas Trunojoyo Madura (Auditorium Graha Utama, Cakra Hall, dan Fakultas).
 */

$pageTitle = 'Galeri Dokumentasi Kegiatan Kampus | Campus Connect';
require_once ROOT_PATH . '/views/layouts/header.php';
require_once ROOT_PATH . '/views/layouts/navbar.php';

$search = trim($_GET['q'] ?? '');
$filterCategory = trim($_GET['category'] ?? 'all');

$sql = "SELECT g.*, u.name AS uploader_name, u.role AS uploader_role
        FROM activity_galleries g
        LEFT JOIN users u ON g.created_by = u.id
        WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND (g.title LIKE ? OR g.description LIKE ?)";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}

if ($filterCategory !== '' && $filterCategory !== 'all') {
    $sql .= " AND g.category = ?";
    $params[] = $filterCategory;
}

$sql .= " ORDER BY g.event_date DESC, g.created_at DESC";
$galleries = Database::fetchAll($sql, $params);

// Ambil daftar kategori unik yang tersedia
$categories = Database::fetchAll("SELECT DISTINCT category FROM activity_galleries ORDER BY category ASC");
?>

<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    <!-- Breadcrumb -->
    <nav class="flex text-xs text-slate-500 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center gap-1.5">
            <li>
                <a href="<?= BASE_URL ?>/index.php?page=landing" class="hover:text-slate-800 transition">Beranda</a>
            </li>
            <li><span class="text-slate-400">/</span></li>
            <li>
                <a href="<?= BASE_URL ?>/index.php?page=events" class="hover:text-slate-800 transition">Event</a>
            </li>
            <li><span class="text-slate-400">/</span></li>
            <li class="font-semibold text-slate-800">Galeri Kegiatan</li>
        </ol>
    </nav>

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 pb-6 border-b border-slate-200/80 gap-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-200 rounded-md">
                    Dokumentasi Resmi UTM
                </span>
                <span class="text-xs text-slate-400">Arsip Foto Pasca Acara</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Galeri Dokumentasi Kegiatan Kampus
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 max-w-2xl">
                Koleksi potret momen penting seminar, lokakarya, kompetisi, dan pengabdian yang diselenggarakan civitas akademika Universitas Trunojoyo Madura.
            </p>
        </div>

        <?php if (Auth::isAdmin()): ?>
            <a href="<?= BASE_URL ?>/index.php?page=admin-gallery" 
               class="px-4 py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition inline-flex items-center gap-2 shadow-sm self-start md:self-auto">
                <i class="fa-solid fa-cloud-arrow-up text-amber-300"></i>
                <span>Kelola &amp; Unggah Galeri</span>
            </a>
        <?php endif; ?>
    </div>

    <!-- Filter & Pencarian Bar -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm mb-8 space-y-3">
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="flex flex-col sm:flex-row gap-3">
            <input type="hidden" name="page" value="gallery">

            <div class="flex-1 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                <input type="text" 
                       name="q" 
                       value="<?= Security::e($search) ?>" 
                       placeholder="Cari dokumentasi kegiatan..." 
                       class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
            </div>

            <div class="sm:w-48">
                <select name="category" onchange="this.form.submit()"
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-700 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    <option value="all">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= Security::e($cat['category']) ?>" <?= $filterCategory === $cat['category'] ? 'selected' : '' ?>>
                            <?= Security::e($cat['category']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" 
                    class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-xs font-semibold transition">
                Terapkan
            </button>
        </form>
    </div>

    <!-- Grid Kartu Galeri Foto -->
    <?php if (!empty($galleries)): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($galleries as $item): ?>
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col group">
                    <div class="aspect-video w-full overflow-hidden bg-slate-100 relative">
                        <img src="<?= Security::e($item['image_url']) ?>" 
                             alt="<?= Security::e($item['title']) ?>" 
                             loading="lazy"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute top-2.5 left-2.5">
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-[#2d3e50]/90 text-white backdrop-blur-xs uppercase tracking-wider">
                                <?= Security::e($item['category']) ?>
                            </span>
                        </div>
                    </div>

                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2 text-[11px] text-slate-400 mb-2">
                                <i class="fa-regular fa-calendar text-slate-400"></i>
                                <span><?= date('d M Y', strtotime($item['event_date'])) ?></span>
                                <span>&bull;</span>
                                <span class="truncate">Oleh: <?= Security::e($item['uploader_name'] ?? 'Admin Kampus') ?></span>
                            </div>
                            <h2 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition line-clamp-2">
                                <?= Security::e($item['title']) ?>
                            </h2>
                            <p class="text-xs text-slate-600 mt-2 line-clamp-3 leading-relaxed">
                                <?= Security::e($item['description']) ?>
                            </p>
                        </div>

                        <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between">
                            <a href="<?= Security::e($item['image_url']) ?>" target="_blank"
                               class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition inline-flex items-center gap-1">
                                <i class="fa-solid fa-up-right-from-square text-[10px]"></i>
                                <span>Buka Resolusi Penuh</span>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center">
            <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-camera text-xl"></i>
            </div>
            <h3 class="text-sm font-bold text-slate-800">Belum Ada Dokumentasi Kegiatan</h3>
            <p class="text-xs text-slate-500 mt-1">Dokumentasi hasil kegiatan akan tampil di sini setelah dipublikasikan oleh administrator program studi atau fakultas.</p>
        </div>
    <?php endif; ?>
</main>

<?php require_once ROOT_PATH . '/views/layouts/footer.php'; ?>
