<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI REVISI DOSEN: FORM PENGHARGAAN JURUSAN (MAHASISWA)
 * ============================================================================
 * Formulir pengajuan rekognisi prestasi dan penghargaan mahasiswa tingkat
 * Program Studi / Jurusan di Universitas Trunojoyo Madura untuk rekam SKPI resmi.
 */

Auth::requireLogin();

$pageTitle = 'Formulir Pengajuan Penghargaan Jurusan';
require_once ROOT_PATH . '/views/layouts/header.php';
require_once ROOT_PATH . '/views/layouts/navbar.php';

$userId = Auth::id() ?? 3;

// Tangani Pengajuan Penghargaan Baru
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit_award') {
    Security::verifyCsrf();
    $jurusanId = (int)($_POST['jurusan_id'] ?? 1);
    $namaPrestasi = trim($_POST['nama_prestasi'] ?? '');
    $tingkat = trim($_POST['tingkat_kejuaraan'] ?? 'jurusan');
    $kategori = trim($_POST['kategori_juara'] ?? 'Juara 1');
    $sertifikatUrl = trim($_POST['bukti_sertifikat_url'] ?? 'materials/sertifikat-prestasi.pdf');
    $tanggalKlaim = trim($_POST['tanggal_klaim'] ?? date('Y-m-d'));

    if ($namaPrestasi !== '') {
        Database::insert(
            "INSERT INTO department_awards (user_id, jurusan_id, nama_prestasi, tingkat_kejuaraan, kategori_juara, bukti_sertifikat_url, status_validasi, tanggal_klaim, created_at)
             VALUES (?, ?, ?, ?, ?, ?, 'diajukan', ?, NOW())",
            [$userId, $jurusanId, $namaPrestasi, $tingkat, $kategori, $sertifikatUrl, $tanggalKlaim]
        );
        Security::flash('success', 'Usulan penghargaan berhasil dikirimkan ke Admin Program Studi untuk proses validasi SKPI.');
        header('Location: ' . BASE_URL . '/index.php?page=department-awards');
        exit;
    }
}

// Ambil Master Jurusan UTM untuk pilihan dropdown
$departments = Database::fetchAll("SELECT * FROM departments ORDER BY nama_jurusan ASC");

// Ambil riwayat penghargaan mahasiswa login
$myAwards = Database::fetchAll(
    "SELECT a.*, d.nama_jurusan, d.fakultas
     FROM department_awards a
     JOIN departments d ON a.jurusan_id = d.id
     WHERE a.user_id = ?
     ORDER BY a.created_at DESC",
    [$userId]
);
?>

<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    <!-- Breadcrumb -->
    <nav class="flex text-xs text-slate-500 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center gap-1.5">
            <li>
                <a href="<?= BASE_URL ?>/index.php?page=dashboard" class="hover:text-slate-800 transition">Dashboard</a>
            </li>
            <li><span class="text-slate-400">/</span></li>
            <li>
                <a href="<?= BASE_URL ?>/index.php?page=competitions" class="hover:text-slate-800 transition">Kompetisi</a>
            </li>
            <li><span class="text-slate-400">/</span></li>
            <li class="font-semibold text-slate-800">Form Penghargaan Jurusan</li>
        </ol>
    </nav>

    <!-- Header Page -->
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 pb-6 border-b border-slate-200/80 gap-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200 rounded-md">
                    Rekognisi Prestasi Jurusan
                </span>
                <span class="text-xs text-slate-400">Verifikasi SKPI &bull; Universitas Trunojoyo Madura</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Pengajuan Penghargaan &amp; Prestasi Jurusan
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 max-w-2xl">
                Klaim pencapaian kejuaraan akademik, lomba sains, dan inovasi teknologi untuk divalidasi oleh Koordinator Program Studi Anda di UTM.
            </p>
        </div>

        <?php if (Auth::isAdmin()): ?>
            <a href="<?= BASE_URL ?>/index.php?page=admin-department-awards" 
               class="px-4 py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-xs font-semibold transition shadow-sm inline-flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-stamp text-xs"></i>
                <span>Panel Validasi Prodi (Admin)</span>
            </a>
        <?php endif; ?>
    </div>

    <?php require_once ROOT_PATH . '/views/layouts/alerts.php'; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Kolom Kiri: Form Pengajuan -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center gap-2 mb-4 pb-3 border-b border-slate-100">
                <i class="fa-solid fa-trophy text-amber-500"></i>
                <h2 class="text-sm font-bold text-slate-900">Formulir Klaim Prestasi</h2>
            </div>

            <form method="POST" action="<?= BASE_URL ?>/index.php?page=department-awards" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                <input type="hidden" name="action" value="submit_award">

                <div>
                    <label for="jurusan_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Program Studi / Jurusan UTM *
                    </label>
                    <select id="jurusan_id" name="jurusan_id" required 
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= (int)$dept['id'] ?>">
                                <?= Security::e($dept['nama_jurusan']) ?> (<?= Security::e($dept['fakultas']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="nama_prestasi" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Nama Kegiatan / Kompetisi *
                    </label>
                    <input type="text" id="nama_prestasi" name="nama_prestasi" required 
                           placeholder="Contoh: Juara 1 Hackathon Smart Campus 2026"
                           class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="tingkat_kejuaraan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Tingkat *
                        </label>
                        <select id="tingkat_kejuaraan" name="tingkat_kejuaraan" required
                                class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none">
                            <option value="jurusan">Tingkat Jurusan</option>
                            <option value="fakultas">Tingkat Fakultas</option>
                            <option value="universitas">Universitas</option>
                            <option value="provinsi">Provinsi / Wilayah</option>
                            <option value="nasional" selected>Tingkat Nasional</option>
                            <option value="internasional">Internasional</option>
                        </select>
                    </div>

                    <div>
                        <label for="kategori_juara" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Peringkat Juara *
                        </label>
                        <input type="text" id="kategori_juara" name="kategori_juara" required value="Juara 1"
                               placeholder="Juara 1 / 2 / Best Paper"
                               class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none">
                    </div>
                </div>

                <div>
                    <label for="tanggal_klaim" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Tanggal Perolehan Piagam *
                    </label>
                    <input type="date" id="tanggal_klaim" name="tanggal_klaim" value="<?= date('Y-m-d') ?>" required
                           class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none">
                </div>

                <div>
                    <label for="bukti_sertifikat_url" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Tautan Berkas Sertifikat / Piagam *
                    </label>
                    <input type="text" id="bukti_sertifikat_url" name="bukti_sertifikat_url" value="materials/sertifikat-prestasi.pdf" required
                           class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none font-mono">
                    <span class="text-[10px] text-slate-400 mt-0.5 block">Format PDF / Google Drive / berkas lokal</span>
                </div>

                <button type="submit" 
                        class="w-full py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-xs font-semibold transition shadow-sm inline-flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-paper-plane text-xs"></i>
                    <span>Ajukan ke Koorprodi</span>
                </button>
            </form>
        </div>

        <!-- Kolom Kanan: Tabel Riwayat Usulan Prestasi -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">
                    Riwayat Penghargaan Mahasiswa (<?= count($myAwards) ?>)
                </h2>
                <span class="text-xs text-slate-400">Verifikasi Resmi Program Studi</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5 min-w-[220px]">Nama Prestasi</th>
                            <th class="px-5 py-3.5 whitespace-nowrap min-w-[150px]">Program Studi</th>
                            <th class="px-5 py-3.5 whitespace-nowrap min-w-[130px]">Tingkat &amp; Juara</th>
                            <th class="px-5 py-3.5 whitespace-nowrap min-w-[120px]">Status Validasi</th>
                            <th class="px-5 py-3.5 text-right whitespace-nowrap min-w-[100px]">Bukti Piagam</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <?php if (!empty($myAwards)): ?>
                            <?php foreach ($myAwards as $aw): ?>
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-5 py-4">
                                        <p class="font-bold text-slate-900"><?= Security::e($aw['nama_prestasi']) ?></p>
                                        <span class="text-[11px] text-slate-400 block mt-0.5">Diajukan: <?= date('d M Y', strtotime($aw['created_at'])) ?></span>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="font-semibold text-slate-800"><?= Security::e($aw['nama_jurusan']) ?></span>
                                        <span class="text-[11px] text-slate-400 block"><?= Security::e($aw['fakultas']) ?></span>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200 rounded block w-fit mb-1">
                                            <?= Security::e($aw['kategori_juara']) ?>
                                        </span>
                                        <span class="text-slate-600 font-medium capitalize"><?= Security::e($aw['tingkat_kejuaraan']) ?></span>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <?php if ($aw['status_validasi'] === 'disetujui'): ?>
                                            <span class="px-2.5 py-1 text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg uppercase inline-flex items-center gap-1">
                                                <i class="fa-solid fa-circle-check"></i>
                                                <span>Disetujui Prodi</span>
                                            </span>
                                        <?php elseif ($aw['status_validasi'] === 'ditolak'): ?>
                                            <span class="px-2.5 py-1 text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 rounded-lg uppercase inline-flex items-center gap-1">
                                                <i class="fa-solid fa-circle-xmark"></i>
                                                <span>Ditolak</span>
                                            </span>
                                        <?php else: ?>
                                            <span class="px-2.5 py-1 text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 rounded-lg uppercase inline-flex items-center gap-1">
                                                <i class="fa-solid fa-clock"></i>
                                                <span>Menunggu Review</span>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        <a href="<?= BASE_URL ?>/<?= Security::e($aw['bukti_sertifikat_url']) ?>" target="_blank"
                                           class="px-2.5 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg text-xs font-semibold transition inline-flex items-center gap-1.5 shadow-xs">
                                            <i class="fa-regular fa-file-pdf text-rose-500"></i>
                                            <span>Lihat Piagam</span>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-slate-400">
                                    Belum ada usulan penghargaan prestasi yang diajukan.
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
