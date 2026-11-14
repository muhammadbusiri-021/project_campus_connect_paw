<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-33: FORMULIR PENDAFTARAN PELATIHAN
 * ============================================================================
 * Formulir konfirmasi kepesertaan kelas pelatihan dan workshop bersertifikat.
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
        
        <!-- Header Formulir -->
        <div class="bg-slate-900 text-white p-6 sm:p-8">
            <span class="text-xs font-mono uppercase tracking-widest text-slate-400 block mb-1">
                Pendaftaran Kelas Bersertifikat
            </span>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight">
                <?= Security::e($training['title']) ?>
            </h1>
            <p class="text-xs text-slate-400 mt-2 flex items-center gap-3">
                <span><i class="fa-solid fa-chalkboard-user mr-1"></i><?= Security::e($training['instructor']) ?></span>
                <span>&bull;</span>
                <span><i class="fa-regular fa-calendar mr-1"></i><?= date('d M', $startDate) ?> &ndash; <?= date('d M Y', $endDate) ?></span>
            </p>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/index.php?page=training-register&id=<?= $training['id'] ?>" class="p-6 sm:p-8 space-y-6">
            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
            <input type="hidden" name="training_id" value="<?= $training['id'] ?>">

            <div class="border-b border-slate-100 pb-4 mb-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900">
                    Konfirmasi Data Peserta Mahasiswa
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Pastikan informasi akademik berikut telah sesuai untuk penerbitan sertifikat kelulusan.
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
                        Program Studi & Fakultas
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
                    <input type="checkbox" required class="mt-1 w-4 h-4 rounded text-slate-900 border-slate-300 focus:ring-slate-900">
                    <span class="text-xs text-slate-600 leading-relaxed">
                        Saya bersedia mengikuti seluruh sesi pelatihan secara disiplin, mengerjakan penugasan instruktur, dan menjaga standar presensi minimal 80% untuk syarat kelulusan sertifikasi.
                    </span>
                </label>
            </div>

            <!-- Tombol Aksi -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="<?= BASE_URL ?>/index.php?page=training-detail&id=<?= $training['id'] ?>" 
                   class="px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition">
                    Batal
                </a>
                <button type="submit" 
                        class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
                    <i class="fa-solid fa-check text-slate-300"></i>
                    <span>Daftarkan Diri Sekarang</span>
                </button>
            </div>
        </form>

    </div>

</main>
