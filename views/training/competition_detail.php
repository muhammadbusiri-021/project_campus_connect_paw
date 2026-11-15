<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-37: RINCIAN KOMPETISI & RULEBOOK
 * ============================================================================
 * Panduan lengkap teknis perlombaan, syarat proposal, dan tautan registrasi resmi.
 * Standar Desain: Dicoding Dark Slate (#2d3e50).
 */

$deadlineTime = strtotime($competition['deadline']);
$now = time();
$diffDays = ceil(($deadlineTime - $now) / 86400);
$isClosed = ($diffDays < 0);
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <div class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=competitions" class="hover:text-slate-900 transition">
            Direktori Kompetisi
        </a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
        <span class="text-slate-900 font-semibold truncate max-w-md"><?= Security::e($competition['title']) ?></span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Kolom Kiri: Detail Informasi Lomba (lg:col-span-8) -->
        <div class="lg:col-span-8 space-y-8">
            
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <div class="flex items-center gap-2 pb-4 mb-4 border-b border-slate-100">
                    <span class="px-2.5 py-0.5 text-xs font-bold rounded uppercase bg-amber-50 text-amber-700 border border-amber-200">
                        Divisi: <?= Security::e($competition['category']) ?>
                    </span>
                    <span class="text-slate-300">&bull;</span>
                    <span class="text-xs text-slate-500">
                        Ajang Prestasi Mahasiswa UTM
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                    <?= Security::e($competition['title']) ?>
                </h1>

                <!-- Kotak Penyelenggara & Tenggat Waktu -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6 p-4 rounded-xl bg-slate-50 border border-slate-100 text-xs text-slate-700">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-700 flex items-center justify-center flex-shrink-0 shadow-xs">
                            <i class="fa-solid fa-building-columns text-sm"></i>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Institusi Penyelenggara</span>
                            <span class="font-bold text-slate-900 text-sm"><?= Security::e($competition['organizer']) ?></span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-700 flex items-center justify-center flex-shrink-0 shadow-xs">
                            <i class="fa-regular fa-clock text-sm"></i>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Batas Akhir Proposal</span>
                            <span class="font-bold <?= $isClosed ? 'text-rose-600' : 'text-slate-900' ?> text-sm">
                                <?= date('l, d F Y', $deadlineTime) ?>
                            </span>
                            <span class="text-slate-500 block">Pukul 23:59 WIB</span>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi & Petunjuk Teknis -->
                <div class="mt-8 space-y-4">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">
                        Informasi Teknis &amp; Ketentuan Proposal
                    </h2>
                    <div class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                        <?= Security::e($competition['description']) ?>
                    </div>
                </div>

                <!-- Buku Panduan / Rulebook -->
                <div class="mt-8 pt-6 border-t border-slate-100">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-3">
                        Buku Panduan Resmi (Rulebook)
                    </h2>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-book-bookmark text-amber-600 text-xl"></i>
                            <div>
                                <span class="text-xs font-bold text-slate-900 block">Panduan Lengkap Format Proposal</span>
                                <span class="text-[11px] text-slate-500">Pedoman umum penilaian, struktur bab, dan format berkas pendukung</span>
                            </div>
                        </div>
                        <a href="<?= Security::e($competition['rulebook_url']) ?>" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="px-3.5 py-1.5 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition inline-flex items-center gap-1.5 flex-shrink-0 shadow-xs">
                            <span>Unduh Panduan</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                        </a>
                    </div>
                </div>

            </div>

        </div>

        <!-- Kolom Kanan: Kotak Pendaftaran Delegasi (lg:col-span-4) -->
        <div class="lg:col-span-4 space-y-6">
            
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm sticky top-24">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-3 mb-4 border-b border-slate-100">
                    Pendaftaran Delegasi Mahasiswa
                </h3>

                <!-- Indikator Waktu Mundur -->
                <div class="p-4 rounded-xl <?= $isClosed ? 'bg-rose-50 border border-rose-200' : 'bg-slate-50 border border-slate-100' ?> mb-6 text-center">
                    <span class="text-[10px] font-bold uppercase tracking-widest <?= $isClosed ? 'text-rose-600' : 'text-slate-400' ?> block mb-1">
                        Status Pendaftaran
                    </span>
                    <span class="text-lg font-black <?= $isClosed ? 'text-rose-700' : 'text-slate-900' ?>">
                        <?= $isClosed ? 'Pendaftaran Telah Ditutup' : ($diffDays . ' Hari Tersisa') ?>
                    </span>
                </div>

                <!-- Tombol Portal Registrasi -->
                <?php if (!$isClosed): ?>
                    <a href="<?= Security::e($competition['registration_url']) ?>" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="w-full py-3 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-bold uppercase tracking-wider rounded-xl text-center block transition shadow-sm inline-flex items-center justify-center gap-2">
                        <span>Buka Portal Pendaftaran</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>
                    <p class="text-[11px] text-slate-400 text-center mt-2 leading-relaxed">
                        Tautan resmi menuju sistem registrasi panitia penyelenggara lomba.
                    </p>
                <?php else: ?>
                    <button disabled 
                            class="w-full py-3 bg-slate-100 text-slate-400 border border-slate-200 rounded-xl text-xs font-bold uppercase tracking-wider cursor-not-allowed">
                        Pendaftaran Ditutup
                    </button>
                <?php endif; ?>

                <!-- Tombol Simpan Bookmark -->
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <form method="POST" action="<?= BASE_URL ?>/index.php?page=toggle-bookmark">
                        <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                        <input type="hidden" name="item_type" value="competition">
                        <input type="hidden" name="item_id" value="<?= (int)$competition['id'] ?>">
                        <input type="hidden" name="redirect_url" value="<?= BASE_URL ?>/index.php?page=competition-detail&id=<?= (int)$competition['id'] ?>">
                        <button type="submit" 
                                class="w-full py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition inline-flex items-center justify-center gap-2 shadow-xs">
                            <i class="<?= $isBookmarked ? 'fa-solid text-amber-500' : 'fa-regular' ?> fa-bookmark"></i>
                            <span><?= $isBookmarked ? 'Hapus dari Simpanan' : 'Simpan ke Favorit' ?></span>
                        </button>
                    </form>
                </div>
            </div>

        </div>

    </div>

</main>
