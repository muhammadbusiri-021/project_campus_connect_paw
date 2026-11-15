<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-12: PENCARIAN GLOBAL TERPADU
 * ============================================================================
 * Antarmuka pencarian cepat bergaya Spotlight / Command Bar terpusat.
 */
?>
<main class="flex-1 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full">
    
    <div class="text-center max-w-xl mx-auto mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
            Pencarian Ekosistem Kampus
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-2">
            Temukan agenda event, workshop bersertifikat, kompetisi mahasiswa, dan informasi beasiswa aktif dalam satu pintu.
        </p>
    </div>

    <!-- Kotak Input Pencarian Utama -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-6 mb-8">
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="space-y-4">
            <input type="hidden" name="page" value="search_results">

            <div class="relative flex items-center">
                <i class="fa-solid fa-magnifying-glass absolute left-4 text-slate-400 text-base pointer-events-none"></i>
                <input type="text" 
                       name="q" 
                       required 
                       placeholder="Ketik kata kunci kegiatan, pemateri, topik teknologi, beasiswa..." 
                       autofocus
                       class="w-full pl-12 pr-28 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-sm sm:text-base text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                <button type="submit" 
                        class="absolute right-2 px-4 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs sm:text-sm font-semibold rounded-lg transition shadow-sm">
                    Cari
                </button>
            </div>

            <!-- Filter Kategori Segmen -->
            <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                <div class="flex flex-wrap items-center gap-1.5 text-xs">
                    <span class="text-slate-400 mr-1 font-medium">Kategori:</span>
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="all" checked class="peer sr-only">
                        <span class="px-3 py-1 rounded-full border border-slate-200 peer-checked:bg-[#2d3e50] peer-checked:text-white peer-checked:border-[#2d3e50] text-slate-600 transition inline-block">
                            Semua
                        </span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="event" class="peer sr-only">
                        <span class="px-3 py-1 rounded-full border border-slate-200 peer-checked:bg-[#2d3e50] peer-checked:text-white peer-checked:border-[#2d3e50] text-slate-600 transition inline-block">
                            Event Kampus
                        </span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="training" class="peer sr-only">
                        <span class="px-3 py-1 rounded-full border border-slate-200 peer-checked:bg-[#2d3e50] peer-checked:text-white peer-checked:border-[#2d3e50] text-slate-600 transition inline-block">
                            Pelatihan
                        </span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="competition" class="peer sr-only">
                        <span class="px-3 py-1 rounded-full border border-slate-200 peer-checked:bg-[#2d3e50] peer-checked:text-white peer-checked:border-[#2d3e50] text-slate-600 transition inline-block">
                            Kompetisi
                        </span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="scholarship" class="peer sr-only">
                        <span class="px-3 py-1 rounded-full border border-slate-200 peer-checked:bg-[#2d3e50] peer-checked:text-white peer-checked:border-[#2d3e50] text-slate-600 transition inline-block">
                            Beasiswa
                        </span>
                    </label>
                </div>
            </div>
        </form>
    </div>

    <!-- Pintasan Kata Kunci Populer -->
    <div class="max-w-2xl mx-auto space-y-6">
        <div>
            <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3 text-center sm:text-left">
                Pencarian Populer Mahasiswa
            </h2>
            <div class="flex flex-wrap gap-2 justify-center sm:justify-start">
                <a href="<?= BASE_URL ?>/index.php?page=search_results&q=Web+Dev&type=all" 
                   class="px-3 py-1.5 bg-white border border-slate-200 hover:border-slate-300 rounded-lg text-xs text-slate-700 transition">
                    Web Development
                </a>
                <a href="<?= BASE_URL ?>/index.php?page=search_results&q=Gemastik&type=all" 
                   class="px-3 py-1.5 bg-white border border-slate-200 hover:border-slate-300 rounded-lg text-xs text-slate-700 transition">
                    Gemastik 2026
                </a>
                <a href="<?= BASE_URL ?>/index.php?page=search_results&q=Python&type=all" 
                   class="px-3 py-1.5 bg-white border border-slate-200 hover:border-slate-300 rounded-lg text-xs text-slate-700 transition">
                    Python & Data
                </a>
                <a href="<?= BASE_URL ?>/index.php?page=search_results&q=Beasiswa&type=all" 
                   class="px-3 py-1.5 bg-white border border-slate-200 hover:border-slate-300 rounded-lg text-xs text-slate-700 transition">
                    Beasiswa Bank Indonesia
                </a>
                <a href="<?= BASE_URL ?>/index.php?page=search_results&q=UI%2FUX&type=all" 
                   class="px-3 py-1.5 bg-white border border-slate-200 hover:border-slate-300 rounded-lg text-xs text-slate-700 transition">
                    UI/UX Design
                </a>
            </div>
        </div>

        <!-- Panduan Singkat -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-xs text-slate-600 flex items-start gap-3">
            <i class="fa-solid fa-circle-info text-slate-400 mt-0.5"></i>
            <div>
                <span class="font-semibold text-slate-900">Tips Pencarian:</span> Masukkan nama pemateri, organisasi penyelenggara, atau topik keilmuan spesifik untuk mempersempit hasil pencarian secara akurat.
            </div>
        </div>
    </div>

</main>
