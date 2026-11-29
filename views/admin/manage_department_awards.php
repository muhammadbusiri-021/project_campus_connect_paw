<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI REVISI DOSEN: ADMIN VALIDASI PENGHARGAAN JURUSAN
 * ============================================================================
 * Antarmuka verifikator program studi / biro kemahasiswaan untuk menyetujui
 * atau menolak pengajuan prestasi lomba mahasiswa demi pencatatan SKPI resmi.
 */

Auth::requireAdmin();

$pageTitle = 'Validasi Penghargaan Prestasi Mahasiswa Jurusan';
require_once ROOT_PATH . '/views/layouts/header.php';
require_once ROOT_PATH . '/views/layouts/navbar.php';

// Proses Aksi Validasi (Setujui / Tolak)
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'validate_award') {
    Security::verifyCsrf();
    $awardId = (int)($_POST['award_id'] ?? 0);
    $status = trim($_POST['status'] ?? 'disetujui');

    if ($awardId > 0 && in_array($status, ['disetujui', 'ditolak'], true)) {
        Database::execute(
            "UPDATE department_awards SET status_validasi = ? WHERE id = ?",
            [$status, $awardId]
        );
        Security::flash('success', 'Status validasi penghargaan mahasiswa berhasil diperbarui menjadi: ' . ucfirst($status));
        header('Location: ' . BASE_URL . '/index.php?page=admin-department-awards');
        exit;
    }
}

// Ambil data seluruh usulan penghargaan
$awards = Database::fetchAll(
    "SELECT a.*, u.name AS student_name, u.nim AS student_nim, d.nama_jurusan, d.fakultas
     FROM department_awards a
     JOIN users u ON a.user_id = u.id
     JOIN departments d ON a.jurusan_id = d.id
     ORDER BY a.created_at DESC"
);
?>

<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 pb-6 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-slate-900 text-white rounded">
                    Admin &amp; Koorprodi
                </span>
                <span class="text-xs text-slate-400">Verifikasi SKPI &bull; Modul 6</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Validasi Penghargaan Prestasi Jurusan
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Tinjau bukti piagam dan keabsahan sertifikat kejuaraan mahasiswa lintas Program Studi di Universitas Trunojoyo Madura.
            </p>
        </div>

        <a href="<?= BASE_URL ?>/index.php?page=department-awards" target="_blank"
           class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg text-xs font-semibold transition shadow-xs inline-flex items-center gap-2">
            <i class="fa-solid fa-arrow-up-right-from-square text-slate-400"></i>
            <span>Form Pengajuan Mahasiswa</span>
        </a>
    </div>

    <?php require_once ROOT_PATH . '/views/layouts/alerts.php'; ?>

    <!-- Tabel Daftar Pengajuan Penghargaan -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">
                Daftar Usulan Prestasi Mahasiswa (<?= count($awards) ?>)
            </h2>
            <span class="text-xs text-slate-400">Sinkronisasi Otomatis Buku Portofolio Ijazah</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5 min-w-[200px]">Mahasiswa &amp; NIM</th>
                        <th class="px-5 py-3.5 min-w-[180px]">Program Studi UTM</th>
                        <th class="px-5 py-3.5 min-w-[240px]">Prestasi / Kompetisi</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[120px]">Tingkat &amp; Juara</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[110px]">Status</th>
                        <th class="px-5 py-3.5 text-right whitespace-nowrap min-w-[220px]">Aksi Validasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <?php if (!empty($awards)): ?>
                        <?php foreach ($awards as $a): ?>
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-4">
                                    <p class="font-bold text-slate-900"><?= Security::e($a['student_name']) ?></p>
                                    <span class="font-mono text-[11px] text-slate-500 block">NIM: <?= Security::e($a['student_nim'] ?? '-') ?></span>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="font-semibold text-slate-800"><?= Security::e($a['nama_jurusan']) ?></span>
                                    <span class="text-[11px] text-slate-400 block"><?= Security::e($a['fakultas']) ?></span>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-bold text-slate-900 leading-snug"><?= Security::e($a['nama_prestasi']) ?></p>
                                    <span class="text-[11px] text-slate-400 block mt-0.5">Tanggal Perolehan: <?= date('d M Y', strtotime($a['tanggal_klaim'])) ?></span>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200 rounded block w-fit mb-1">
                                        <?= Security::e($a['kategori_juara']) ?>
                                    </span>
                                    <span class="text-slate-600 font-medium capitalize"><?= Security::e($a['tingkat_kejuaraan']) ?></span>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <?php if ($a['status_validasi'] === 'disetujui'): ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg uppercase inline-flex items-center gap-1">
                                            <i class="fa-solid fa-circle-check"></i>
                                            <span>Disetujui</span>
                                        </span>
                                    <?php elseif ($a['status_validasi'] === 'ditolak'): ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 rounded-lg uppercase inline-flex items-center gap-1">
                                            <i class="fa-solid fa-circle-xmark"></i>
                                            <span>Ditolak</span>
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 rounded-lg uppercase inline-flex items-center gap-1">
                                            <i class="fa-solid fa-clock"></i>
                                            <span>Menunggu</span>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="<?= BASE_URL ?>/<?= Security::e($a['bukti_sertifikat_url']) ?>" target="_blank"
                                           class="px-2.5 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg text-xs font-semibold transition inline-flex items-center gap-1 shadow-xs">
                                            <i class="fa-regular fa-file-pdf text-rose-500"></i>
                                            <span>Sertifikat</span>
                                        </a>

                                        <?php if ($a['status_validasi'] !== 'disetujui'): ?>
                                            <form method="POST" action="<?= BASE_URL ?>/index.php?page=admin-department-awards" class="inline m-0">
                                                <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                                                <input type="hidden" name="action" value="validate_award">
                                                <input type="hidden" name="award_id" value="<?= (int)$a['id'] ?>">
                                                <input type="hidden" name="status" value="disetujui">
                                                <button type="submit" 
                                                        class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold transition shadow-xs inline-flex items-center gap-1">
                                                    <i class="fa-solid fa-check"></i>
                                                    <span>Setujui SKPI</span>
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if ($a['status_validasi'] !== 'ditolak'): ?>
                                            <form method="POST" action="<?= BASE_URL ?>/index.php?page=admin-department-awards" class="inline m-0">
                                                <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                                                <input type="hidden" name="action" value="validate_award">
                                                <input type="hidden" name="award_id" value="<?= (int)$a['id'] ?>">
                                                <input type="hidden" name="status" value="ditolak">
                                                <button type="submit" 
                                                        class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-lg text-xs font-semibold transition inline-flex items-center gap-1">
                                                    <i class="fa-solid fa-xmark"></i>
                                                    <span>Tolak</span>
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
                                Belum ada usulan penghargaan mahasiswa yang perlu divalidasi.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require_once ROOT_PATH . '/views/layouts/footer.php'; ?>
