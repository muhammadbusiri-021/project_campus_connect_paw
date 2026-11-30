<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-32: RINCIAN PELATIHAN & SILABUS
 * ============================================================================
 * Tampilan detail kurikulum, kualifikasi instruktur, dan kuota kelas.
 * Standar Desain: Dicoding Dark Slate (#2d3e50), 2-kolom dengan sticky sidebar.
 */

$startDate = strtotime($training['start_date']);
$endDate = strtotime($training['end_date']);
$quota = (int)$training['quota'];
$enrolled = (int)$training['enrolled_count'];
$remaining = max(0, $quota - $enrolled);
$isFull = ($remaining === 0);
$percentage = $quota > 0 ? min(100, round(($enrolled / $quota) * 100)) : 0;
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <div class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=training" class="hover:text-slate-900 transition">
            Katalog Pelatihan
        </a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
        <span class="text-slate-900 font-semibold truncate max-w-md"><?= Security::e($training['title']) ?></span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Kolom Kiri: Detail Kurikulum & Instruktur (lg:col-span-8) -->
        <div class="lg:col-span-8 space-y-8">
            
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <div class="flex items-center gap-2 pb-4 mb-4 border-b border-slate-100">
                    <span class="px-2.5 py-0.5 text-xs font-bold rounded uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Status: <?= Security::e(ucfirst($training['status'])) ?>
                    </span>
                    <span class="text-slate-300">&bull;</span>
                    <span class="text-xs text-slate-500">
                        Program Bersertifikat Resmi UTM
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                    <?= Security::e($training['title']) ?>
                </h1>

                <!-- Kotak Instruktur & Jadwal -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6 p-4 rounded-xl bg-slate-50 border border-slate-100 text-xs text-slate-700">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-700 flex items-center justify-center flex-shrink-0 shadow-xs">
                            <i class="fa-solid fa-chalkboard-user text-sm"></i>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Instruktur Kelas</span>
                            <span class="font-bold text-slate-900 text-sm"><?= Security::e($training['instructor']) ?></span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-700 flex items-center justify-center flex-shrink-0 shadow-xs">
                            <i class="fa-regular fa-calendar-days text-sm"></i>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Rentang Waktu Pelatihan</span>
                            <span class="font-bold text-slate-900 text-sm"><?= date('d M', $startDate) ?> s/d <?= date('d M Y', $endDate) ?></span>
                            <span class="text-slate-500 block">Sesi intensif terjadwal</span>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi & Silabus -->
                <div class="mt-8 space-y-4">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">
                        Gambaran &amp; Silabus Program
                    </h2>
                    <div class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                        <?= Security::e($training['description']) ?>
                    </div>
                </div>

                <!-- Akses Materi & Silabus -->
                <div class="mt-8 pt-6 border-t border-slate-100">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-3">
                        Berkas Materi &amp; Silabus
                    </h2>
                    <?php if ($isEnrolled): ?>
                        <div class="p-4 rounded-xl bg-emerald-50/60 border border-emerald-200 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-file-pdf text-emerald-600 text-xl"></i>
                                <div>
                                    <span class="text-xs font-bold text-emerald-900 block">Silabus &amp; Bahan Praktikum</span>
                                    <span class="text-[11px] text-emerald-700">Tersedia untuk peserta terdaftar</span>
                                </div>
                            </div>
                            <a href="<?= BASE_URL ?>/index.php?page=training-material&id=<?= $training['id'] ?>" 
                               class="px-3.5 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-lg transition shadow-sm">
                                Buka Modul
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-500 flex items-center justify-between">
                            <span>Modul silabus dan repositori kode akan terbuka otomatis setelah Anda mendaftar kelas ini.</span>
                            <span class="font-semibold text-slate-700"><i class="fa-solid fa-lock text-slate-400 mr-1.5"></i>Terkunci</span>
                        </div>
                    <?php endif; ?>
                </div>

            </div>

        </div>

        <!-- Kolom Kanan: Kotak Pendaftaran & Kuota (lg:col-span-4) -->
        <div class="lg:col-span-4 space-y-6">
            
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm sticky top-24">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-3 mb-4 border-b border-slate-100">
                    Status Kuota Kelas
                </h3>

                <!-- Indikator Kuota Dicoding -->
                <div class="space-y-2 mb-6">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 font-medium">Terisi <?= $enrolled ?> dari <?= $quota ?> Kursi</span>
                        <span class="font-bold <?= $isFull ? 'text-rose-600' : 'text-slate-900' ?>">
                            <?= $isFull ? 'Penuh' : ($remaining . ' Kursi Tersisa') ?>
                        </span>
                    </div>

                    <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all <?= $isFull ? 'bg-rose-500' : 'bg-[#2d3e50]' ?>" style="width: <?= $percentage ?>%"></div>
                    </div>
                </div>

                <!-- Tombol Aksi Sesuai Status -->
                <?php if ($isEnrolled): ?>
                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-center mb-4">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-xl mb-1"></i>
                        <h4 class="text-xs font-bold text-emerald-900">Anda Terdaftar di Kelas Ini</h4>
                        <p class="text-[11px] text-emerald-700 mt-0.5">Status: <?= ucfirst($userRegistration['status']) ?></p>
                        <a href="<?= BASE_URL ?>/index.php?page=training-schedule" 
                           class="mt-3 w-full py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-lg block transition shadow-sm">
                            Lihat Jadwal Saya
                        </a>
                    </div>
                <?php elseif ($training['status'] !== 'open'): ?>
                    <button disabled 
                            class="w-full py-3 bg-slate-100 text-slate-400 border border-slate-200 rounded-xl text-xs font-bold uppercase tracking-wider cursor-not-allowed">
                        Pendaftaran Ditutup
                    </button>
                <?php elseif ($isFull): ?>
                    <button disabled 
                            class="w-full py-3 bg-slate-100 text-slate-400 border border-slate-200 rounded-xl text-xs font-bold uppercase tracking-wider cursor-not-allowed">
                        Kuota Kursi Penuh
                    </button>
                <?php elseif (Auth::isAdmin()): ?>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 text-center mb-2">
                        <i class="fa-solid fa-shield-halved text-lg text-slate-600 mb-1"></i>
                        <p class="text-xs font-bold text-slate-900">Mode Administrator</p>
                        <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">
                            Anda masuk sebagai Administrator. Akun admin tidak dapat mendaftar kelas pelatihan mahasiswa.
                        </p>
                    </div>
                    <a href="<?= BASE_URL ?>/index.php?page=admin-manage-training" 
                       class="w-full py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl text-center block transition shadow-sm">
                        <i class="fa-solid fa-gear mr-1.5"></i> Kelola di Admin Panel
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/index.php?page=training-register&id=<?= $training['id'] ?>" 
                       class="w-full py-3 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-bold uppercase tracking-wider rounded-xl text-center block transition shadow-sm">
                        Daftar Pelatihan Sekarang
                    </a>
                <?php endif; ?>

                <!-- Tombol Bookmark -->
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <form method="POST" action="<?= BASE_URL ?>/index.php?page=toggle-bookmark">
                        <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                        <input type="hidden" name="item_type" value="training">
                        <input type="hidden" name="item_id" value="<?= (int)$training['id'] ?>">
                        <input type="hidden" name="redirect_url" value="<?= BASE_URL ?>/index.php?page=training-detail&id=<?= (int)$training['id'] ?>">
                        <button type="submit" 
                                class="w-full py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition inline-flex items-center justify-center gap-2 shadow-xs">
                            <i class="fa-regular fa-bookmark"></i>
                            <span>Simpan ke Favorit</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>

    </div>

</main>
