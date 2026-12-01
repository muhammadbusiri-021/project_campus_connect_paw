<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-50: PELACAK TAHAPAN SELEKSI & LINIMASA BERKAS
 * ============================================================================
 * Modul 5: Riadi Santoso (Forum Komunitas & Beasiswa)
 * Standar Desain: Dicoding Dark Slate (#2d3e50).
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=scholarships" class="hover:text-slate-900 transition flex items-center gap-1.5 font-medium">
            <i class="fa-solid fa-graduation-cap text-slate-400"></i>
            <span>Direktori Beasiswa</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
        <span class="text-slate-800 font-semibold">Pelacak Status &amp; Linimasa</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200/80 pb-6">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 rounded">
                    Monitoring Seleksi Bertahap
                </span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs text-slate-500">Universitas Trunojoyo Madura</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Pelacak Status &amp; Linimasa Beasiswa
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                Pantau progres tahapan seleksi beasiswa bertahap mahasiswa UTM: Pemberkasan, Administrasi, Wawancara, hingga Penetapan SK Rektorat.
            </p>
        </div>

        <div class="flex items-center gap-2.5 self-start sm:self-auto flex-wrap">
            <?php if (!Auth::isAdmin()): ?>
                <button type="button" 
                        onclick="document.getElementById('modalApplyScholarship').classList.toggle('hidden')"
                        class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
                    <i class="fa-solid fa-plus text-emerald-200"></i>
                    <span>Ajukan Pendaftaran Beasiswa</span>
                </button>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/index.php?page=admin-scholarships" 
                   class="px-3.5 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
                    <i class="fa-solid fa-gear text-slate-300"></i>
                    <span>Kelola Beasiswa (Admin)</span>
                </a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/index.php?page=scholarship-requirements" 
               class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition shadow-xs inline-flex items-center gap-2">
                <i class="fa-solid fa-file-circle-check text-slate-400"></i>
                <span>Panduan Berkas</span>
            </a>
        </div>
    </div>

    <?php if (!Auth::isAdmin()): ?>
    <!-- Modal Form Pendaftaran Beasiswa Bertahap -->
    <div id="modalApplyScholarship" class="hidden mb-8 bg-white border-2 border-[#2d3e50]/20 rounded-2xl shadow-md p-6 sm:p-8 transition-all">
        <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-200">
            <div>
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase bg-blue-50 text-blue-700 border border-blue-200 rounded">
                    Formulir Pendaftaran Seleksi Bertahap
                </span>
                <h2 class="text-lg font-bold text-slate-900 mt-1">Pengajuan Seleksi Beasiswa Internal UTM</h2>
                <p class="text-xs text-slate-500">Data akademik dan berkas legalisir akan diteruskan ke tim verifikator Rektorat Graha Utama.</p>
            </div>
            <button type="button" 
                    onclick="document.getElementById('modalApplyScholarship').classList.add('hidden')"
                    class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/index.php?page=scholarship-status" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
            <input type="hidden" name="action" value="apply_scholarship">

            <!-- Tahap 1: Pilihan Program & Identitas Mahasiswa -->
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-[#2d3e50] text-white flex items-center justify-center text-[10px]">1</span>
                    <span>Pilihan Program &amp; Data Akademik</span>
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                    <div class="sm:col-span-12">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Pilih Program Beasiswa Aktif *
                        </label>
                        <select name="scholarship_id" required 
                                class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                            <?php foreach ($availableScholarships as $as): ?>
                                <option value="<?= (int)$as['id'] ?>">
                                    <?= Security::e($as['title']) ?> (Mitra: <?= Security::e($as['provider']) ?> &bull; Min IPK: <?= number_format((float)$as['min_gpa'], 2) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="sm:col-span-6">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Mahasiswa</label>
                        <input type="text" name="full_name" value="<?= Security::e($user['name'] ?? '') ?>" required 
                               class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-800 outline-none">
                    </div>

                    <div class="sm:col-span-6">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nomor Induk Mahasiswa (NIM)</label>
                        <input type="text" name="nim" value="<?= Security::e($user['nim'] ?? '') ?>" required 
                               class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs font-mono font-medium text-slate-800 outline-none">
                    </div>

                    <div class="sm:col-span-4">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Program Studi</label>
                        <input type="text" name="prodi" value="<?= Security::e($user['prodi'] ?? 'Teknik Informatika') ?>" required 
                               class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-800 outline-none">
                    </div>

                    <div class="sm:col-span-4">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">IPK Terakhir *</label>
                        <input type="number" step="0.01" min="0" max="4.00" name="ipk" value="3.85" required 
                               class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs font-bold text-slate-900 outline-none">
                    </div>

                    <div class="sm:col-span-4">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Semester Aktif *</label>
                        <input type="number" min="1" max="14" name="semester" value="5" required 
                               class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs font-bold text-slate-900 outline-none">
                    </div>
                </div>
            </div>

            <!-- Tahap 2: Tautan Berkas Dokumen Persyaratan -->
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-[#2d3e50] text-white flex items-center justify-center text-[10px]">2</span>
                    <span>Tautan Dokumen Persyaratan (PDF Berstandar UTM)</span>
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Berkas Kartu Tanda Mahasiswa (KTM)</label>
                        <input type="text" name="document_ktm" value="documents/ktm-<?= Security::e($user['nim'] ?? '230411100001') ?>.pdf" required 
                               class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Transkrip Nilai Legalisir BKA</label>
                        <input type="text" name="document_khs" value="documents/transkrip-resmi-bka.pdf" required 
                               class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Surat Rekomendasi Fakultas</label>
                        <input type="text" name="document_rekomendasi" value="documents/surat-rekomendasi-dekan.pdf" required 
                               class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Surat Pernyataan Bebas Beasiswa Lain</label>
                        <input type="text" name="document_surat_pernyataan" value="documents/pernyataan-bebas-beasiswa.pdf" required 
                               class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 outline-none">
                    </div>
                </div>
            </div>

            <!-- Catatan Pengantar Mahasiswa -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Catatan Pengantar / Motivasi Pengajuan
                </label>
                <textarea name="notes" rows="2" 
                          placeholder="Jelaskan secara ringkas motivasi Anda mendaftar program beasiswa ini..."
                          class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 outline-none">Pengajuan berkas beasiswa online oleh mahasiswa aktif Universitas Trunojoyo Madura.</textarea>
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <button type="button" 
                        onclick="document.getElementById('modalApplyScholarship').classList.add('hidden')"
                        class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition">
                    Batal
                </button>
                <button type="submit" 
                        class="px-5 py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-bold uppercase tracking-wider rounded-lg transition shadow-sm inline-flex items-center gap-2">
                    <i class="fa-solid fa-paper-plane text-xs text-slate-300"></i>
                    <span>Kirim Pengajuan Bertahap</span>
                </button>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- SEKSI UTAMA REVISI: KARTU STATUS PENDAFTARAN BERTAHAP MAHASISWA -->
    <div class="mb-10">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900 tracking-tight flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-[#2d3e50]"></i>
                    <span>Status &amp; Stepper Tahapan Seleksi Beasiswa Anda</span>
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Pelacakan riil tahapan seleksi beasiswa mahasiswa UTM dengan transparansi catatan verifikator.
                </p>
            </div>
            <span class="px-2.5 py-1 text-xs font-semibold bg-slate-100 text-slate-700 rounded-full">
                <?= count($myApplications) ?> Pengajuan Aktif
            </span>
        </div>

        <?php if (!empty($myApplications)): ?>
            <div class="space-y-6">
                <?php foreach ($myApplications as $app): 
                    $currStage = $app['current_stage']; // pemberkasan, seleksi_administrasi, wawancara, lolos, ditolak
                    $appStatus = $app['status']; // under_review, approved, rejected, draft, submitted

                    $statusBadge = 'bg-blue-50 text-blue-700 border-blue-200';
                    $statusLabel = 'Dalam Peninjauan';

                    if ($currStage === 'lolos' || $appStatus === 'approved') {
                        $statusBadge = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                        $statusLabel = 'Lolos Seleksi & SK Terbit';
                    } elseif ($currStage === 'ditolak' || $appStatus === 'rejected') {
                        $statusBadge = 'bg-rose-50 text-rose-700 border-rose-200';
                        $statusLabel = 'Tidak Lolos Seleksi';
                    } elseif ($currStage === 'wawancara') {
                        $statusBadge = 'bg-purple-50 text-purple-700 border-purple-200';
                        $statusLabel = 'Tahap Wawancara';
                    } elseif ($currStage === 'seleksi_administrasi') {
                        $statusBadge = 'bg-amber-50 text-amber-700 border-amber-200';
                        $statusLabel = 'Seleksi Administrasi';
                    }

                    // Urutan tahapan: 1: pemberkasan, 2: seleksi_administrasi, 3: wawancara, 4: penetapan SK (lolos)
                    $stageIndex = 1;
                    if ($currStage === 'seleksi_administrasi') {
                        $stageIndex = 2;
                    } elseif ($currStage === 'wawancara') {
                        $stageIndex = 3;
                    } elseif ($currStage === 'lolos' || $currStage === 'ditolak') {
                        $stageIndex = 4;
                    }
                ?>
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6 sm:p-7">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-5 mb-6 border-b border-slate-100 gap-3">
                            <div>
                                <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                                    <span class="px-2.5 py-0.5 text-[10px] font-bold uppercase rounded border <?= $statusBadge ?>">
                                        <?= $statusLabel ?>
                                    </span>
                                    <span class="text-xs text-slate-400">&bull;</span>
                                    <span class="text-xs font-semibold text-slate-500">
                                        Diajukan: <?= date('d M Y, H:i', strtotime($app['created_at'])) ?> WIB
                                    </span>
                                    <span class="text-xs text-slate-400">&bull;</span>
                                    <span class="text-xs text-slate-500 font-mono">
                                        IPK: <?= number_format((float)$app['ipk'], 2) ?> (Sem <?= (int)$app['semester'] ?>)
                                    </span>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-slate-900">
                                    <?= Security::e($app['scholarship_title']) ?>
                                </h3>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Mitra Penyelenggara: <?= Security::e($app['scholarship_provider']) ?>
                                </p>
                            </div>

                            <a href="<?= BASE_URL ?>/index.php?page=scholarship-detail&id=<?= (int)$app['scholarship_id'] ?>" 
                               class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition inline-flex items-center gap-1.5 self-start sm:self-auto">
                                <span>Rincian Program</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                            </a>
                        </div>

                        <!-- STEPPER PROGRESS BAR 4 TAHAP -->
                        <div class="mb-6">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-4">
                                Progres Tahapan Seleksi
                            </span>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                                
                                <!-- Tahap 1: Pemberkasan -->
                                <div class="p-3.5 rounded-xl border <?= $stageIndex >= 1 ? 'border-emerald-300 bg-emerald-50/50' : 'border-slate-200 bg-slate-50' ?>">
                                    <div class="flex items-center gap-2 mb-1">
                                        <?php if ($stageIndex > 1): ?>
                                            <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                                        <?php elseif ($stageIndex === 1): ?>
                                            <i class="fa-solid fa-circle-dot text-blue-600 text-sm"></i>
                                        <?php else: ?>
                                            <i class="fa-regular fa-circle text-slate-300 text-sm"></i>
                                        <?php endif; ?>
                                        <span class="text-xs font-bold <?= $stageIndex >= 1 ? 'text-slate-900' : 'text-slate-400' ?>">
                                            1. Pemberkasan
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-500">Unggah berkas lengkap &amp; transkrip resmi.</p>
                                </div>

                                <!-- Tahap 2: Seleksi Administrasi -->
                                <div class="p-3.5 rounded-xl border <?= $stageIndex >= 2 ? ($stageIndex > 2 ? 'border-emerald-300 bg-emerald-50/50' : 'border-blue-300 bg-blue-50/50 ring-1 ring-blue-300') : 'border-slate-200 bg-slate-50' ?>">
                                    <div class="flex items-center gap-2 mb-1">
                                        <?php if ($stageIndex > 2): ?>
                                            <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                                        <?php elseif ($stageIndex === 2): ?>
                                            <i class="fa-solid fa-spinner fa-spin text-blue-600 text-sm"></i>
                                        <?php else: ?>
                                            <i class="fa-regular fa-circle text-slate-300 text-sm"></i>
                                        <?php endif; ?>
                                        <span class="text-xs font-bold <?= $stageIndex >= 2 ? 'text-slate-900' : 'text-slate-400' ?>">
                                            2. Administrasi
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-500">Verifikasi berkas BKA Rektorat Graha Utama.</p>
                                </div>

                                <!-- Tahap 3: Wawancara & Asesmen -->
                                <div class="p-3.5 rounded-xl border <?= $stageIndex >= 3 ? ($stageIndex > 3 ? 'border-emerald-300 bg-emerald-50/50' : 'border-purple-300 bg-purple-50/50 ring-1 ring-purple-300') : 'border-slate-200 bg-slate-50' ?>">
                                    <div class="flex items-center gap-2 mb-1">
                                        <?php if ($stageIndex > 3): ?>
                                            <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                                        <?php elseif ($stageIndex === 3): ?>
                                            <i class="fa-solid fa-comments text-purple-600 text-sm"></i>
                                        <?php else: ?>
                                            <i class="fa-regular fa-circle text-slate-300 text-sm"></i>
                                        <?php endif; ?>
                                        <span class="text-xs font-bold <?= $stageIndex >= 3 ? 'text-slate-900' : 'text-slate-400' ?>">
                                            3. Wawancara
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-500">Uji komitmen &amp; asesmen tim mitra.</p>
                                </div>

                                <!-- Tahap 4: Penetapan SK Rektorat -->
                                <div class="p-3.5 rounded-xl border <?= $stageIndex === 4 ? ($currStage === 'lolos' ? 'border-emerald-400 bg-emerald-50 ring-2 ring-emerald-400' : 'border-rose-300 bg-rose-50') : 'border-slate-200 bg-slate-50' ?>">
                                    <div class="flex items-center gap-2 mb-1">
                                        <?php if ($currStage === 'lolos'): ?>
                                            <i class="fa-solid fa-award text-emerald-600 text-sm"></i>
                                        <?php elseif ($currStage === 'ditolak'): ?>
                                            <i class="fa-solid fa-circle-xmark text-rose-600 text-sm"></i>
                                        <?php else: ?>
                                            <i class="fa-regular fa-circle text-slate-300 text-sm"></i>
                                        <?php endif; ?>
                                        <span class="text-xs font-bold <?= $stageIndex === 4 ? 'text-slate-900' : 'text-slate-400' ?>">
                                            4. Penetapan SK
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-500">Penerbitan SK Rektorat &amp; pencairan.</p>
                                </div>

                            </div>
                        </div>

                        <!-- Catatan Verifikator Kemahasiswaan & Lampiran Berkas -->
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 pt-4 border-t border-slate-100">
                            <div class="md:col-span-8 bg-slate-50 rounded-xl p-4 border border-slate-100">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block mb-1">
                                    Catatan Tim Verifikator BKA Rektorat:
                                </span>
                                <p class="text-xs text-slate-700 leading-relaxed font-medium">
                                    <?= !empty($app['notes']) ? Security::e($app['notes']) : 'Berkas pengajuan pendaftaran telah masuk ke antrean verifikasi petugas loket Graha Utama.' ?>
                                </p>
                            </div>

                            <div class="md:col-span-4 flex flex-col justify-center space-y-1.5 text-xs text-slate-600">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Berkas Terverifikasi:</span>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="px-2 py-0.5 bg-white border border-slate-200 rounded text-[11px] text-slate-700 inline-flex items-center gap-1">
                                        <i class="fa-solid fa-file-pdf text-rose-500"></i> KTM
                                    </span>
                                    <span class="px-2 py-0.5 bg-white border border-slate-200 rounded text-[11px] text-slate-700 inline-flex items-center gap-1">
                                        <i class="fa-solid fa-file-pdf text-rose-500"></i> Transkrip
                                    </span>
                                    <span class="px-2 py-0.5 bg-white border border-slate-200 rounded text-[11px] text-slate-700 inline-flex items-center gap-1">
                                        <i class="fa-solid fa-file-pdf text-rose-500"></i> Rekomendasi
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-xl border border-slate-200 p-8 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid fa-folder-open text-base"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Belum Ada Pengajuan Beasiswa Bertahap</h3>
                <p class="text-xs text-slate-500 mt-1">Anda belum mengajukan pendaftaran seleksi beasiswa. Klik tombol di atas untuk mendaftar.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Metrik Ringkas -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Program Dipantau</p>
            <p class="text-2xl font-black text-slate-900 mt-1"><?= count($trackedScholarships) ?></p>
            <p class="text-[11px] text-slate-400 mt-1">Tersimpan di akun Anda</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Mendekati Batas Akhir</p>
            <p class="text-2xl font-black text-amber-600 mt-1"><?= count($urgentDeadlines) ?></p>
            <p class="text-[11px] text-slate-400 mt-1">Dalam 30 hari ke depan</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Status Validasi Biro</p>
            <p class="text-2xl font-black text-emerald-600 mt-1">Siap</p>
            <p class="text-[11px] text-slate-400 mt-1">Layanan legalisasi Graha Utama aktif</p>
        </div>
    </div>

    <!-- Grid: Linimasa & Tahapan Seleksi -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        
        <!-- Kolom Kiri & Tengah: Program Dipantau & Deadline -->
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <h2 class="text-base font-bold text-slate-900 mb-1 flex items-center gap-2">
                    <i class="fa-regular fa-calendar-check text-[#2d3e50]"></i>
                    <span>Jadwal Penutupan Beasiswa Terdekat</span>
                </h2>
                <p class="text-xs text-slate-500 mb-5">
                    Pastikan seluruh dokumen rekomendasi dan transkrip selesai sebelum batas waktu.
                </p>

                <?php if (!empty($urgentDeadlines)): ?>
                    <div class="space-y-3">
                        <?php foreach ($urgentDeadlines as $ud): 
                            $udTime = strtotime($ud['deadline']);
                            $daysLeft = (int)ceil(($udTime - time()) / 86400);
                        ?>
                            <div class="p-4 rounded-lg border border-slate-200 hover:border-slate-300 transition flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div>
                                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                                        <?= Security::e($ud['provider']) ?>
                                    </span>
                                    <h3 class="text-sm font-bold text-slate-900 mt-0.5">
                                        <a href="<?= BASE_URL ?>/index.php?page=scholarship-detail&id=<?= (int)$ud['id'] ?>" class="hover:text-blue-600 transition">
                                            <?= Security::e($ud['title']) ?>
                                        </a>
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Batas Akhir: <strong class="text-slate-700"><?= date('d M Y', $udTime) ?></strong> &bull; IPK Min: <?= number_format((float)$ud['min_gpa'], 2) ?>
                                    </p>
                                </div>

                                <div class="flex items-center gap-3 self-start sm:self-center">
                                    <span class="px-2.5 py-1 text-xs font-bold rounded uppercase <?= $daysLeft <= 7 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200' ?>">
                                        <?= $daysLeft === 0 ? 'Hari Ini' : $daysLeft . ' Hari Lagi' ?>
                                    </span>
                                    <a href="<?= BASE_URL ?>/index.php?page=scholarship-detail&id=<?= (int)$ud['id'] ?>" 
                                       class="px-3.5 py-1.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-xs text-slate-400 py-4 text-center">
                        Tidak ada program beasiswa yang mendekati batas waktu dalam 30 hari ke depan.
                    </p>
                <?php endif; ?>
            </div>

            <!-- Program Tersimpan Mahasiswa -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <i class="fa-regular fa-bookmark text-slate-500"></i>
                        <span>Program Yang Anda Pantau (<?= count($trackedScholarships) ?>)</span>
                    </h2>
                    <a href="<?= BASE_URL ?>/index.php?page=scholarship-bookmarks" class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                        Kelola Arsip
                    </a>
                </div>

                <?php if (!empty($trackedScholarships)): ?>
                    <div class="divide-y divide-slate-100">
                        <?php foreach ($trackedScholarships as $ts): 
                            $tsDeadline = strtotime($ts['deadline']);
                            $tsDays = (int)ceil(($tsDeadline - time()) / 86400);
                        ?>
                            <div class="py-3.5 flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-bold text-slate-900">
                                        <?= Security::e($ts['title']) ?>
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        <?= Security::e($ts['provider']) ?> &bull; Ditutup: <?= date('d M Y', $tsDeadline) ?>
                                    </p>
                                </div>
                                <span class="px-2 py-0.5 text-xs font-semibold rounded uppercase <?= $tsDays >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                    <?= $tsDays >= 0 ? 'Aktif' : 'Selesai' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-xs text-slate-400 py-3">
                        Anda belum menandai beasiswa apapun. Kunjungi direktori untuk menyimpan program impian Anda.
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Kolom Kanan: 4 Tahapan Seleksi Beasiswa -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100">
                    Alur Seleksi Kemahasiswaan UTM
                </h3>
                
                <div class="mt-5 space-y-5 text-xs">
                    <!-- Tahap 1 -->
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full bg-[#2d3e50] text-white flex items-center justify-center font-bold text-xs flex-shrink-0">
                            1
                        </div>
                        <div>
                            <p class="font-bold text-slate-900">Pemberkasan Online</p>
                            <p class="text-slate-500 text-[11px] mt-0.5 leading-relaxed">
                                Mahasiswa mengisi formulir mitra dan mengunggah berkas syarat (KTM, KHS, Transkrip resmi UTM).
                            </p>
                        </div>
                    </div>

                    <!-- Tahap 2 -->
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xs border border-slate-200 flex-shrink-0">
                            2
                        </div>
                        <div>
                            <p class="font-bold text-slate-900">Validasi Administrasi</p>
                            <p class="text-slate-500 text-[11px] mt-0.5 leading-relaxed">
                                Verifikasi keabsahan data nilai IPK dan surat bebas beasiswa ganda oleh Biro Kemahasiswaan Rektorat Graha Utama.
                            </p>
                        </div>
                    </div>

                    <!-- Tahap 3 -->
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xs border border-slate-200 flex-shrink-0">
                            3
                        </div>
                        <div>
                            <p class="font-bold text-slate-900">Wawancara &amp; Asesmen</p>
                            <p class="text-slate-500 text-[11px] mt-0.5 leading-relaxed">
                                Seleksi kepribadian, kepemimpinan, dan komitmen kontribusi oleh tim penyeleksi mitra.
                            </p>
                        </div>
                    </div>

                    <!-- Tahap 4 -->
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xs border border-slate-200 flex-shrink-0">
                            4
                        </div>
                        <div>
                            <p class="font-bold text-slate-900">Penetapan SK &amp; Pencairan</p>
                            <p class="text-slate-500 text-[11px] mt-0.5 leading-relaxed">
                                Penerbitan Surat Keputusan penerima beasiswa dan penyaluran dana bantuan pendidikan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jam Kerja Pelayanan Kemahasiswaan Graha Utama -->
            <div class="bg-slate-50 rounded-xl border border-slate-200 p-5 text-xs text-slate-600">
                <p class="font-bold text-slate-900 mb-1 flex items-center gap-1.5">
                    <i class="fa-regular fa-clock text-slate-500"></i>
                    <span>Jadwal Loket Kemahasiswaan UTM</span>
                </p>
                <p class="text-slate-500 text-[11px] leading-relaxed">
                    Pelayanan tanda tangan pengantar dan pengesahan transkrip dibuka setiap hari kerja pukul 08.00 s/d 15.30 WIB di Gedung Graha Utama Rektorat UTM Lt. 2.
                </p>
            </div>
        </div>
    </div>
</main>
