<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-33: FORMULIR PENDAFTARAN PELATIHAN
 * ============================================================================
 * Formulir konfirmasi kepesertaan kelas pelatihan dan workshop bersertifikat UTM.
 * Standar Desain: Dicoding Dark Slate (#2d3e50), form bersih dan tegas.
 */

$startDate = strtotime($training['start_date']);
$endDate = strtotime($training['end_date']);
?>
<main class="flex-1 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <div class="mb-6">
        <a href="<?= BASE_URL ?>/index.php?page=training-detail&id=<?= $training['id'] ?>" 
           class="text-xs text-slate-500 hover:text-slate-900 transition inline-flex items-center gap-1.5 font-medium">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali ke Detail Pelatihan</span>
        </a>
    </div>

    <!-- Kotak Formulir Registrasi -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        
        <!-- Header Formulir Dark Slate Dicoding -->
        <div class="bg-[#2d3e50] text-white p-6 sm:p-8">
            <div class="flex items-center gap-2 mb-1.5">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-300 bg-white/10 px-2 py-0.5 rounded">
                    Pendaftaran Kelas Bersertifikat
                </span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs text-slate-300">Universitas Trunojoyo Madura</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                <?= Security::e($training['title']) ?>
            </h1>
            <p class="text-xs text-slate-300 mt-2 flex flex-wrap items-center gap-3">
                <span><i class="fa-solid fa-chalkboard-user mr-1.5 text-slate-300"></i><?= Security::e($training['instructor']) ?></span>
                <span>&bull;</span>
                <span><i class="fa-regular fa-calendar mr-1.5 text-slate-300"></i><?= date('d M', $startDate) ?> s/d <?= date('d M Y', $endDate) ?></span>
            </p>
        </div>

        <?php if (!empty($conflicts)): ?>
            <!-- Peringatan Bentrok Jadwal Kegiatan Kampus -->
            <div class="m-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                </div>
                <div class="flex-1 text-xs">
                    <p class="font-bold text-amber-900 mb-1">Peringatan Bentrok Jadwal Kegiatan</p>
                    <p class="text-amber-700 leading-relaxed mb-2">
                        Sistem mendeteksi bahwa rentang tanggal pelatihan ini beririsan dengan agenda lain yang telah Anda ikuti:
                    </p>
                    <ul class="list-disc list-inside space-y-1 font-semibold text-amber-900">
                        <?php foreach ($conflicts as $cf): ?>
                            <li>
                                <?= Security::e($cf['title']) ?> 
                                <span class="font-normal text-amber-700">(<?= date('d M Y', strtotime($cf['start_date'])) ?> s/d <?= date('d M Y', strtotime($cf['end_date'])) ?>)</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="text-[11px] text-amber-600 mt-2">
                        Anda tetap dapat melanjutkan pendaftaran, namun pastikan Anda dapat membagi waktu dengan baik agar presensi kehadiran tetap terpenuhi.
                    </p>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/index.php?page=training-register&id=<?= $training['id'] ?>" class="p-6 sm:p-8 space-y-6">
            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
            <input type="hidden" name="training_id" value="<?= $training['id'] ?>">

            <div class="border-b border-slate-100 pb-4 mb-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900">
                    Konfirmasi Data Peserta Mahasiswa UTM
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Pastikan informasi akademik berikut telah sesuai untuk penerbitan e-sertifikat kelulusan.
                </p>
            </div>

            <!-- Identitas Mahasiswa Read-Only -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Nama Lengkap Mahasiswa
                    </label>
                    <input type="text" 
                           value="<?= Security::e($user['name'] ?? '') ?>" 
                           readonly 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-900 cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Nomor Induk Mahasiswa (NIM)
                    </label>
                    <input type="text" 
                           value="<?= Security::e($user['nim'] ?? '-') ?>" 
                           readonly 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-mono font-medium text-slate-900 cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Email Resmi Kampus
                    </label>
                    <input type="email" 
                           value="<?= Security::e($user['email'] ?? '') ?>" 
                           readonly 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-900 cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Program Studi &amp; Fakultas
                    </label>
                    <input type="text" 
                           value="<?= Security::e(($profile['prodi'] ?? '-') . ' / ' . ($profile['fakultas'] ?? '-')) ?>" 
                           readonly 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-900 cursor-not-allowed">
                </div>
            </div>

            <!-- Komitmen Kehadiran -->
            <div class="pt-2">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" required class="mt-1 w-4 h-4 rounded text-[#2d3e50] border-slate-300 focus:ring-[#2d3e50]/20">
                    <span class="text-xs text-slate-600 leading-relaxed">
                        Saya bersedia mengikuti seluruh sesi pelatihan secara disiplin, mengerjakan penugasan instruktur, dan menjaga standar presensi minimal 80% untuk syarat kelulusan sertifikasi.
                    </span>
                </label>
            </div>

            <!-- Tombol Aksi -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="<?= BASE_URL ?>/index.php?page=training-detail&id=<?= $training['id'] ?>" 
                   class="px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition shadow-xs">
                    Batal
                </a>
                <button type="submit" 
                        class="px-5 py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
                    <i class="fa-solid fa-check text-slate-300"></i>
                    <span>Daftarkan Diri Sekarang</span>
                </button>
            </div>
        </form>

    </div>

</main>
