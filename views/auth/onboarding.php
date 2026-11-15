<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-07: STUDENT ONBOARDING (CANDRA)
 * ============================================================================
 * Antarmuka orientasi mahasiswa baru untuk personalisasi topik kegiatan kampus.
 * Desain minimalis, bersih, tanpa elemen AI template.
 */

$pageTitle = $pageTitle ?? 'Orientasi Mahasiswa';
$user      = Auth::user();

require_once ROOT_PATH . '/views/layouts/header.php';
require_once ROOT_PATH . '/views/layouts/navbar.php';
require_once ROOT_PATH . '/views/layouts/alerts.php';
?>

<main class="flex-1 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto space-y-8">
        
        <!-- Header Sambutan Minimalis -->
        <div class="space-y-2 text-center sm:text-left">
            <a href="<?= BASE_URL ?>/index.php" class="inline-block mb-2 focus:outline-none group">
                <img src="<?= BASE_URL ?>/assets/img/logo_campus_connect.png" alt="Campus Connect Logo" class="h-12 w-auto object-contain transition group-hover:scale-105">
            </a>
            <span class="text-xs font-mono font-semibold uppercase tracking-wider text-slate-400 block">
                Langkah Awal Mahasiswa
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                Selamat Datang, <?= Security::e($user['name'] ?? 'Mahasiswa') ?>
            </h1>
            <p class="text-sm text-slate-600 leading-relaxed">
                Pilih topik kegiatan yang sesuai dengan minat akademik dan pengembangan diri Anda untuk menyusun kurasi agenda kegiatan yang relevan.
            </p>
        </div>

        <!-- Formulir Preferensi Minat -->
        <form action="<?= BASE_URL ?>/index.php?page=onboarding" method="POST" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">

            <!-- Pilihan Kategori Minat -->
            <div class="space-y-3">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                    Pilihan Bidang &amp; Minat
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <?php
                    $interests = [
                        ['id' => 'tech', 'title' => 'Teknologi & Rekayasa Perangkat Lunak', 'desc' => 'Seminar web, kecerdasan buatan, dan arsitektur cloud.'],
                        ['id' => 'business', 'title' => 'Kewirausahaan & Rintisan Usaha', 'desc' => 'Inkubasi startup, pitching investor, dan bisnis digital.'],
                        ['id' => 'design', 'title' => 'Desain Antarmuka & Seni Digital', 'desc' => 'UI/UX design, visual communication, dan media kreatif.'],
                        ['id' => 'research', 'title' => 'Riset Akademik & Karya Ilmiah', 'desc' => 'Program penelitian, hibah dosen, dan publikasi jurnal.'],
                        ['id' => 'competition', 'title' => 'Kompetisi Prestasi Nasional', 'desc' => 'Lomba hackathon, olimpiade sains, dan kejuaraan debat.'],
                        ['id' => 'scholarship', 'title' => 'Direktori Beasiswa & Pertukaran', 'desc' => 'Informasi beasiswa prestasi, pertukaran pelajar, dan magang.'],
                    ];
                    foreach ($interests as $item):
                    ?>
                        <label class="relative flex items-start gap-3 p-4 rounded-xl border border-slate-200 hover:border-slate-300 bg-white cursor-pointer transition select-none group">
                            <input type="checkbox" 
                                   name="interests[]" 
                                   value="<?= $item['id'] ?>" 
                                   checked 
                                   class="mt-1 h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900 transition">
                            <div class="space-y-0.5">
                                <span class="text-xs font-semibold text-slate-900 block group-hover:text-blue-600 transition">
                                    <?= $item['title'] ?>
                                </span>
                                <span class="text-[11px] text-slate-500 block leading-relaxed">
                                    <?= $item['desc'] ?>
                                </span>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Tombol Konfirmasi -->
            <div class="pt-4 flex items-center justify-between border-t border-slate-100">
                <a href="<?= BASE_URL ?>/index.php?page=dashboard" class="text-xs font-medium text-slate-500 hover:text-[#2d3e50] transition">
                    Lewati Tahap Ini
                </a>
                <button type="submit" 
                        class="px-5 py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-sm font-semibold transition shadow-sm">
                    Simpan &amp; Lanjutkan ke Dashboard
                </button>
            </div>
        </form>

    </div>
</main>

<?php require_once ROOT_PATH . '/views/layouts/footer.php'; ?>
