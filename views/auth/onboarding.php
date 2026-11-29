<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-07: STUDENT ONBOARDING (REVISI DOSEN)
 * ============================================================================
 * Antarmuka orientasi mahasiswa baru untuk personalisasi topik kegiatan kampus
 * berbasis Program Studi spesifik dan peminatan umum lintas fakultas UTM.
 */

$pageTitle = $pageTitle ?? 'Orientasi Peminatan Mahasiswa UTM';
$user      = Auth::user();
$currentProdi = $profile['prodi'] ?? 'Teknik Informatika';

require_once ROOT_PATH . '/views/layouts/header.php';
require_once ROOT_PATH . '/views/layouts/navbar.php';
require_once ROOT_PATH . '/views/layouts/alerts.php';
?>

<main class="flex-1 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto space-y-8">
        
        <!-- Header Sambutan Minimalis -->
        <div class="space-y-2 text-center sm:text-left">
            <a href="<?= BASE_URL ?>/index.php" class="inline-block mb-2 focus:outline-none group">
                <img src="<?= BASE_URL ?>/assets/img/logo_campus_connect.png" alt="Campus Connect Logo" class="h-12 w-auto object-contain transition group-hover:scale-105">
            </a>
            <span class="text-xs font-mono font-semibold uppercase tracking-wider text-slate-400 block">
                Langkah Awal Civitas Akademika UTM
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                Personalisasi Minat &amp; Program Studi Anda
            </h1>
            <p class="text-sm text-slate-600 leading-relaxed">
                Sesuaikan minat akademik dengan bidang keahlian Program Studi Anda serta pilih kegiatan umum lintas fakultas untuk menyusun rekomendasi kegiatan terbaik.
            </p>
        </div>

        <!-- Formulir Preferensi Minat -->
        <form action="<?= BASE_URL ?>/index.php?page=onboarding" method="POST" class="space-y-8">
            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">

            <!-- 1. Pilihan Program Studi Mahasiswa -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">
                        1
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Program Studi Mahasiswa</h2>
                        <p class="text-[11px] text-slate-400">Pilih program studi Anda di Universitas Trunojoyo Madura</p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Program Studi Terdaftar
                    </label>
                    <select name="prodi" id="prodi-selector" 
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-800 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= Security::e($dept['nama_jurusan']) ?>" <?= (stripos($currentProdi, $dept['nama_jurusan']) !== false) ? 'selected' : '' ?>>
                                <?= Security::e($dept['nama_jurusan']) ?> (<?= Security::e($dept['fakultas']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- 2. Peminatan Spesifik Program Studi (Contoh: Rumpun Informatika / Teknologi) -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <div class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs">
                        2
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Fokus Minat Program Studi</h2>
                        <p class="text-[11px] text-slate-400">Topik keahlian teknis yang menjurus ke bidang keilmuan prodi Anda</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <?php
                    $prodiTracks = [
                        ['id' => 'se_web', 'title' => 'Rekayasa Perangkat Lunak & Web', 'desc' => 'Arsitektur MVC, RESTful API, dan pengembangan sistem modern.'],
                        ['id' => 'ai_data', 'title' => 'Kecerdasan Buatan & Sains Data', 'desc' => 'Machine learning, visualisasi data, dan pemrosesan bahasa alami.'],
                        ['id' => 'cyber_network', 'title' => 'Keamanan Jaringan & Cloud', 'desc' => 'Infrastruktur cloud, cyber security, dan otomasi DevOps.'],
                        ['id' => 'mobile_iot', 'title' => 'Aplikasi Mobile & Perangkat IoT', 'desc' => 'Pengembangan aplikasi multiplatform dan sistem tertanam sensor.'],
                    ];
                    foreach ($prodiTracks as $track):
                    ?>
                        <label class="relative flex items-start gap-3 p-4 rounded-xl border border-slate-200 hover:border-slate-300 bg-white cursor-pointer transition select-none group">
                            <input type="checkbox" 
                                   name="prodi_interests[]" 
                                   value="<?= $track['id'] ?>" 
                                   checked 
                                   class="mt-1 h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900 transition">
                            <div class="space-y-0.5">
                                <span class="text-xs font-semibold text-slate-900 block group-hover:text-blue-600 transition">
                                    <?= $track['title'] ?>
                                </span>
                                <span class="text-[11px] text-slate-500 block leading-relaxed">
                                    <?= $track['desc'] ?>
                                </span>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 3. Peminatan Umum Lintas Program Studi UTM -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs">
                        3
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Peminatan Umum Lintas Program Studi</h2>
                        <p class="text-[11px] text-slate-400">Pengembangan soft skills, karir, beasiswa, dan prestasi nasional UTM</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <?php
                    $generalTracks = [
                        ['id' => 'scholarship', 'title' => 'Beasiswa & Pertukaran Pelajar', 'desc' => 'Pantauan beasiswa prestasi, KIP-K, dan beasiswa industri.'],
                        ['id' => 'competition', 'title' => 'Kompetisi & Prestasi Nasional', 'desc' => 'Hackathon, debat hukum, olimpiade, dan PKM nasional.'],
                        ['id' => 'business', 'title' => 'Kewirausahaan & Inkubasi Startup', 'desc' => 'Model bisnis kanvas, pitching, dan inkubasi usaha mahasiswa.'],
                        ['id' => 'leadership', 'title' => 'Kepemimpinan & Organisasi Kampus', 'desc' => 'Manajemen kepemimpinan, komunikasi publik, dan etika profesi.'],
                    ];
                    foreach ($generalTracks as $item):
                    ?>
                        <label class="relative flex items-start gap-3 p-4 rounded-xl border border-slate-200 hover:border-slate-300 bg-white cursor-pointer transition select-none group">
                            <input type="checkbox" 
                                   name="general_interests[]" 
                                   value="<?= $item['id'] ?>" 
                                   checked 
                                   class="mt-1 h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900 transition">
                            <div class="space-y-0.5">
                                <span class="text-xs font-semibold text-slate-900 block group-hover:text-emerald-600 transition">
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
                        class="px-5 py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-xs font-semibold transition shadow-sm inline-flex items-center gap-2">
                    <i class="fa-solid fa-check text-xs"></i>
                    <span>Simpan &amp; Lanjutkan ke Dashboard</span>
                </button>
            </div>
        </form>

    </div>
</main>

<?php require_once ROOT_PATH . '/views/layouts/footer.php'; ?>
