<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-30: ULASAN & PENILAIAN ACARA
 * ============================================================================
 * Formulir pemberian feedback dan rating kepuasan peserta pasca kegiatan.
 */

$currentRating = $existingReview['rating'] ?? 5;
$currentText = $existingReview['review_text'] ?? '';
?>
<main class="flex-1 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <div class="mb-6">
        <a href="<?= BASE_URL ?>/index.php?page=event-detail&id=<?= $event['id'] ?>" 
           class="text-xs text-slate-500 hover:text-slate-900 transition inline-flex items-center gap-1.5 font-medium">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali ke Detail Kegiatan</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        
        <div class="pb-5 mb-6 border-b border-slate-100">
            <span class="px-2.5 py-0.5 text-[10px] font-bold uppercase rounded bg-amber-50 text-amber-700 border border-amber-200">
                Evaluasi & Ulasan Kegiatan
            </span>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight mt-2">
                <?= Security::e($event['title']) ?>
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Narasumber: <?= Security::e($event['speaker']) ?> &bull; Tanggal: <?= date('d M Y', strtotime($event['start_date'])) ?>
            </p>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/index.php?page=event-review&id=<?= $event['id'] ?>" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
            <input type="hidden" name="event_id" value="<?= $event['id'] ?>">

            <!-- Pilihan Rating Bintang (1 - 5) -->
            <div>
                <label class="block text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">
                    Penilaian Kepuasan Materi & Narasumber
                </label>
                <div class="flex items-center gap-4 text-xs">
                    <?php for ($s = 1; $s <= 5; $s++): ?>
                        <label class="cursor-pointer flex flex-col items-center gap-1 p-2 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                            <input type="radio" name="rating" value="<?= $s ?>" <?= $currentRating === $s ? 'checked' : '' ?> class="sr-only peer">
                            <span class="text-base text-amber-500">
                                <i class="fa-solid fa-star"></i>
                            </span>
                            <span class="text-xs font-bold text-slate-700 peer-checked:text-slate-900">
                                <?= $s ?>
                            </span>
                        </label>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Teks Ulasan -->
            <div>
                <label for="review_text" class="block text-xs font-bold text-slate-900 uppercase tracking-wider mb-1.5">
                    Ulasan & Masukan Pengembangan
                </label>
                <textarea id="review_text" 
                          name="review_text" 
                          rows="4" 
                          required 
                          placeholder="Bagikan pengalaman Anda mengenai kualitas materi, kejelasan narasumber, dan fasilitas kegiatan..."
                          class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs sm:text-sm text-slate-900 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none leading-relaxed transition"><?= Security::e($currentText) ?></textarea>
                <p class="text-[11px] text-slate-400 mt-1">
                    Ulasan Anda akan dipublikasikan secara transparan untuk membantu mahasiswa lain mengevaluasi kegiatan serupa.
                </p>
            </div>

            <!-- Tombol Kirim Ulasan -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="<?= BASE_URL ?>/index.php?page=event-detail&id=<?= $event['id'] ?>" 
                   class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition">
                    Batal
                </a>
                <button type="submit" 
                        class="px-5 py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
                    <i class="fa-solid fa-paper-plane text-slate-300 text-xs"></i>
                    <span>Kirim Ulasan</span>
                </button>
            </div>
        </form>

    </div>

</main>
