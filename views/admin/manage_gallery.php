<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - KELOLA & UNGGAH GALERI KEGIATAN KAMPUS (REVISI DOSEN)
 * ============================================================================
 * Antarmuka administrator prodi, fakultas, dan universitas untuk mendokumentasikan
 * arsip foto kegiatan resmi civitas akademika Universitas Trunojoyo Madura.
 */

Auth::requireAdmin();

$currentUser = Auth::user();

// Proses Penambahan Dokumentasi Galeri Baru
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_gallery') {
    Security::verifyCsrf();

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $eventDate = trim($_POST['event_date'] ?? date('Y-m-d'));
    $categoryCustom = trim($_POST['category_custom'] ?? '');
    $categorySelect = trim($_POST['category_select'] ?? 'Seminar');
    $category = $categoryCustom !== '' ? $categoryCustom : $categorySelect;
    $imageUrl = trim($_POST['image_url'] ?? '');

    if ($title !== '' && $description !== '' && $imageUrl !== '') {
        Database::insert(
            "INSERT INTO activity_galleries (title, description, event_date, category, image_url, created_by, created_at)
             VALUES (?, ?, ?, ?, ?, ?, NOW())",
            [$title, $description, $eventDate, $category, $imageUrl, (int)$currentUser['id']]
        );
        Security::flash('success', 'Dokumentasi foto kegiatan berhasil ditambahkan ke galeri publik.');
        header('Location: ' . BASE_URL . '/index.php?page=admin-gallery');
        exit;
    } else {
        Security::flash('error', 'Mohon lengkapi seluruh bidang formulir galeri termasuk tautan foto.');
    }
}

// Proses Hapus Galeri
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_gallery') {
    Security::verifyCsrf();
    $galleryId = (int)($_POST['gallery_id'] ?? 0);

    if ($galleryId > 0) {
        Database::execute("DELETE FROM activity_galleries WHERE id = ?", [$galleryId]);
        Security::flash('success', 'Foto dokumentasi kegiatan berhasil dihapus.');
        header('Location: ' . BASE_URL . '/index.php?page=admin-gallery');
        exit;
    }
}

$pageTitle = 'Kelola Galeri Dokumentasi Kegiatan | Admin Campus Connect';
require_once ROOT_PATH . '/views/layouts/header.php';
require_once ROOT_PATH . '/views/layouts/navbar.php';
require_once ROOT_PATH . '/views/layouts/alerts.php';

// Ambil seluruh galeri
$galleries = Database::fetchAll(
    "SELECT g.*, u.name AS uploader_name, u.role AS uploader_role
     FROM activity_galleries g
     LEFT JOIN users u ON g.created_by = u.id
     ORDER BY g.event_date DESC, g.created_at DESC"
);
?>

<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=admin-dashboard" class="hover:text-slate-900 transition flex items-center gap-1.5">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Dashboard</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <a href="<?= BASE_URL ?>/index.php?page=gallery" class="hover:text-slate-900 transition">Galeri Publik</a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <span class="text-slate-800 font-medium">Kelola Galeri Foto</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 rounded-full">
                    Dokumentasi Kegiatan UTM
                </span>
                <span class="text-xs text-slate-400">Panel Admin Prodi &amp; Fakultas</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Kelola Galeri &amp; Dokumentasi Foto
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Publikasikan dokumentasi foto hasil kegiatan seminar, lokakarya, atau kejuaraan ke galeri kampus resmi.
            </p>
        </div>

        <a href="<?= BASE_URL ?>/index.php?page=gallery" target="_blank"
           class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition inline-flex items-center gap-2 shadow-xs self-start sm:self-auto">
            <i class="fa-solid fa-eye text-slate-400"></i>
            <span>Lihat Galeri Publik</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Kolom Kiri: Formulir Unggah Dokumentasi Baru -->
        <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 shadow-sm p-6 sticky top-24">
            <div class="flex items-center gap-2 pb-4 mb-5 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Unggah Dokumentasi Kegiatan</h2>
                    <p class="text-[11px] text-slate-400">Tambahkan hasil foto kegiatan resmi</p>
                </div>
            </div>

            <form method="POST" action="<?= BASE_URL ?>/index.php?page=admin-gallery" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                <input type="hidden" name="action" value="add_gallery">

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Kegiatan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="title" 
                           required 
                           placeholder="Contoh: Seminar Nasional AI & Cloud Computing 2026"
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Tanggal Pelaksanaan <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" 
                               name="event_date" 
                               required 
                               value="<?= date('Y-m-d') ?>"
                               class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Kategori Kegiatan
                        </label>
                        <select name="category_select" 
                                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-700 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                            <option value="Seminar">Seminar</option>
                            <option value="Workshop">Workshop</option>
                            <option value="Pameran">Pameran</option>
                            <option value="Kuliah Tamu">Kuliah Tamu</option>
                            <option value="Lomba & Prestasi">Lomba &amp; Prestasi</option>
                            <option value="Pengabdian">Pengabdian</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Atau Tulis Kategori Kustom
                    </label>
                    <input type="text" 
                           name="category_custom" 
                           placeholder="Tulis kategori baru jika tidak ada di pilihan atas"
                           class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Tautan Foto Dokumentasi (URL) <span class="text-rose-500">*</span>
                    </label>
                    <input type="url" 
                           name="image_url" 
                           required 
                           placeholder="https://... atau assets/img/..."
                           class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Deskripsi / Rangkuman Hasil Acara <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="description" 
                              rows="4" 
                              required 
                              placeholder="Tuliskan ringkasan capaian kegiatan, pemateri, jumlah audiens, atau prestasi yang diraih..."
                              class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition"></textarea>
                </div>

                <button type="submit" 
                        class="w-full py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center justify-center gap-2">
                    <i class="fa-solid fa-cloud-arrow-up text-amber-300"></i>
                    <span>Publikasikan ke Galeri</span>
                </button>
            </form>
        </div>

        <!-- Kolom Kanan: Tabel Arsip Galeri yang Sudah Diunggah -->
        <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Daftar Foto Dokumentasi (<?= count($galleries) ?>)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Seluruh arsip galeri yang aktif tampil di antarmuka publik</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 font-semibold text-slate-700 uppercase tracking-wider text-[10px]">
                        <tr>
                            <th class="px-4 py-3 min-w-[70px]">Foto</th>
                            <th class="px-4 py-3 min-w-[200px]">Kegiatan &amp; Tanggal</th>
                            <th class="px-4 py-3 min-w-[100px]">Kategori</th>
                            <th class="px-4 py-3 min-w-[120px]">Pengunggah</th>
                            <th class="px-4 py-3 text-right min-w-[80px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if (!empty($galleries)): ?>
                            <?php foreach ($galleries as $g): ?>
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-4 py-3">
                                        <img src="<?= Security::e($g['image_url']) ?>" 
                                             alt="<?= Security::e($g['title']) ?>" 
                                             class="w-14 h-10 object-cover rounded-md border border-slate-200">
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="font-bold text-slate-900"><?= Security::e($g['title']) ?></p>
                                        <p class="text-[11px] text-slate-400 mt-0.5"><?= date('d M Y', strtotime($g['event_date'])) ?></p>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-slate-100 text-slate-700 border border-slate-200 uppercase">
                                            <?= Security::e($g['category']) ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-[11px] text-slate-500">
                                        <?= Security::e($g['uploader_name'] ?? 'Admin') ?>
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <form method="POST" action="<?= BASE_URL ?>/index.php?page=admin-gallery" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumentasi kegiatan ini?')" class="inline">
                                            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                                            <input type="hidden" name="action" value="delete_gallery">
                                            <input type="hidden" name="gallery_id" value="<?= (int)$g['id'] ?>">
                                            <button type="submit" 
                                                    class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50 border border-rose-200 transition" 
                                                    title="Hapus Galeri">
                                                <i class="fa-solid fa-trash-can text-xs"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-slate-400">
                                    Belum ada foto dokumentasi yang diunggah.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php require_once ROOT_PATH . '/views/layouts/footer.php'; ?>
