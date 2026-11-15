<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-24: PENCARIAN KHUSUS EVENT KAMPUS
 * ============================================================================
 * Antarmuka pencarian agenda kegiatan, narasumber, dan lokasi seminar.
 */
?>
<main class="flex-1 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full">
    
    <div class="text-center max-w-xl mx-auto mb-8">
        <a href="<?= BASE_URL ?>/index.php?page=events" class="text-xs text-slate-500 hover:text-slate-900 transition inline-flex items-center gap-1 mb-2">
            Kembali ke Katalog Kegiatan
        </a>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
            Pencarian Kegiatan Kampus
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-2">
            Temukan seminar, konferensi, atau lokakarya mahasiswa berdasarkan judul, nama narasumber, atau lokasi ruangan.
        </p>
    </div>

    <!-- Kotak Form Pencarian Event -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="space-y-4">
            <input type="hidden" name="page" value="events">

            <div class="relative flex items-center">
                <i class="fa-solid fa-magnifying-glass absolute left-4 text-slate-400 text-base pointer-events-none"></i>
                <input type="text" 
                       name="q" 
                       required 
                       placeholder="Cari judul seminar, narasumber, atau gedung..." 
                       autofocus
                       class="w-full pl-12 pr-28 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-sm sm:text-base text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                <button type="submit" 
                        class="absolute right-2 px-4 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs sm:text-sm font-semibold rounded-lg transition shadow-sm">
                    Cari Event
                </button>
            </div>

            <!-- Filter Rumpun Kategori -->
            <div class="flex flex-wrap items-center gap-2 pt-2 text-xs">
                <span class="text-slate-400 font-medium mr-1">Filter Kategori:</span>
                <select name="category" class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-slate-700 outline-none focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50]">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= Security::e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
    </div>

    <!-- Kata Kunci Populer -->
    <div class="max-w-2xl mx-auto">
        <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3 text-center sm:text-left">
            Pencarian Populer Acara
        </h2>
        <div class="flex flex-wrap gap-2 justify-center sm:justify-start">
            <a href="<?= BASE_URL ?>/index.php?page=events&q=Web+Dev" class="px-3 py-1.5 bg-white border border-slate-200 hover:border-slate-300 rounded-lg text-xs text-slate-700 transition">
                National Web Dev Summit
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=events&q=Inkubasi" class="px-3 py-1.5 bg-white border border-slate-200 hover:border-slate-300 rounded-lg text-xs text-slate-700 transition">
                Inkubasi Bisnis
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=events&q=UI%2FUX" class="px-3 py-1.5 bg-white border border-slate-200 hover:border-slate-300 rounded-lg text-xs text-slate-700 transition">
                Pameran Desain UI/UX
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=events&q=Rektorat" class="px-3 py-1.5 bg-white border border-slate-200 hover:border-slate-300 rounded-lg text-xs text-slate-700 transition">
                Gedung Rektorat
            </a>
        </div>
    </div>

</main>
