<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-17: KEGIATAN & BEASISWA DISIMPAN (BOOKMARKS)
 * ============================================================================
 * Daftar simpanan pribadi mahasiswa untuk ditinjau dan didaftarkan kemudian.
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Bookmarks -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-6 mb-8 border-b border-slate-200 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                Simpanan Saya (Bookmarks)
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Koleksi agenda kegiatan, silabus pelatihan, dan program beasiswa yang Anda simpan.
            </p>
        </div>

        <a href="<?= BASE_URL ?>/index.php?page=search" 
           class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition inline-flex items-center gap-2">
            <i class="fa-solid fa-magnifying-glass text-slate-400"></i>
            <span>Eksplorasi Agenda Baru</span>
        </a>
    </div>

    <!-- Daftar Item Disimpan -->
    <?php if (!empty($bookmarkedItems)): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
            <?php foreach ($bookmarkedItems as $item): 
                $type = $item['item_type'];
                $d = $item['data'];
                $bookmarkId = $item['bookmark_id'];

                $badgeLabel = ucfirst($type);
                $badgeColor = 'bg-slate-100 text-slate-700 border-slate-200';
                $actionLink = '#';

                if ($type === 'event') {
                    $badgeLabel = 'Event Kampus';
                    $badgeColor = 'bg-blue-50 text-blue-700 border-blue-200';
                    $actionLink = BASE_URL . '/index.php?page=events';
                } elseif ($type === 'training') {
                    $badgeLabel = 'Pelatihan';
                    $badgeColor = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                    $actionLink = BASE_URL . '/index.php?page=training';
                } elseif ($type === 'competition') {
                    $badgeLabel = 'Kompetisi';
                    $badgeColor = 'bg-amber-50 text-amber-700 border-amber-200';
                    $actionLink = BASE_URL . '/index.php?page=training';
                } elseif ($type === 'scholarship') {
                    $badgeLabel = 'Beasiswa';
                    $badgeColor = 'bg-purple-50 text-purple-700 border-purple-200';
                    $actionLink = BASE_URL . '/index.php?page=forum';
                }
            ?>
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between hover:border-slate-300 transition">
                    <div>
                        <!-- Header Kartu: Kategori & Tombol Hapus Bookmark -->
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="px-2 py-0.5 text-[10px] font-semibold rounded uppercase border <?= $badgeColor ?>">
                                <?= $badgeLabel ?>
                            </span>

                            <!-- Form Hapus Bookmark -->
                            <form method="POST" action="<?= BASE_URL ?>/index.php?page=toggle-bookmark" class="inline">
                                <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                                <input type="hidden" name="item_type" value="<?= Security::e($type) ?>">
                                <input type="hidden" name="item_id" value="<?= (int)$item['item_id'] ?>">
                                <input type="hidden" name="redirect_url" value="<?= BASE_URL ?>/index.php?page=bookmarks">
                                <button type="submit" 
                                        title="Hapus dari simpanan" 
                                        class="text-slate-400 hover:text-rose-600 p-1 text-xs transition">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>

                        <h3 class="text-sm sm:text-base font-semibold text-slate-900 leading-snug">
                            <?= Security::e($d['title']) ?>
                        </h3>

                        <!-- Info Spesifik Sesuai Tipe -->
                        <div class="mt-3 text-xs text-slate-500 space-y-1">
                            <?php if ($type === 'event'): ?>
                                <p><i class="fa-regular fa-calendar text-slate-400 mr-1.5"></i>Pelaksanaan: <?= date('d M Y, H:i', strtotime($d['start_date'])) ?> WIB</p>
                                <p><i class="fa-solid fa-location-dot text-slate-400 mr-1.5"></i>Lokasi: <?= Security::e($d['location']) ?></p>
                            <?php elseif ($type === 'training'): ?>
                                <p><i class="fa-solid fa-chalkboard-user text-slate-400 mr-1.5"></i>Instruktur: <?= Security::e($d['instructor']) ?></p>
                                <p><i class="fa-regular fa-calendar text-slate-400 mr-1.5"></i>Mulai: <?= date('d M Y', strtotime($d['start_date'])) ?></p>
                            <?php elseif ($type === 'competition'): ?>
                                <p><i class="fa-solid fa-building-columns text-slate-400 mr-1.5"></i>Penyelenggara: <?= Security::e($d['organizer']) ?></p>
                                <p><i class="fa-regular fa-clock text-slate-400 mr-1.5"></i>Deadline: <?= date('d M Y', strtotime($d['deadline'])) ?></p>
                            <?php elseif ($type === 'scholarship'): ?>
                                <p><i class="fa-solid fa-award text-slate-400 mr-1.5"></i>Penyedia: <?= Security::e($d['provider']) ?></p>
                                <p><i class="fa-solid fa-graduation-cap text-slate-400 mr-1.5"></i>Syarat IPK: &ge; <?= Security::e((string)$d['min_gpa']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Footer Kartu: Tanggal Disimpan & Aksi -->
                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-400 text-[11px]">
                            Disimpan <?= date('d M Y', strtotime($item['saved_at'])) ?>
                        </span>
                        <a href="<?= $actionLink ?>" 
                           class="px-3 py-1.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white font-semibold rounded-lg transition shadow-sm">
                            Lihat Rincian
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center max-w-xl mx-auto">
            <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                <i class="fa-regular fa-bookmark text-base"></i>
            </div>
            <h3 class="text-sm font-bold text-slate-900">Belum Ada Agenda Disimpan</h3>
            <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto leading-relaxed">
                Anda dapat menandai kegiatan, pelatihan bersertifikat, atau informasi beasiswa menarik saat menjelajahi katalog untuk ditinjau nanti.
            </p>
            <div class="mt-5">
                <a href="<?= BASE_URL ?>/index.php?page=search" class="px-4 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition inline-block shadow-sm">
                    Mulai Jelajah
                </a>
            </div>
        </div>
    <?php endif; ?>

</main>
