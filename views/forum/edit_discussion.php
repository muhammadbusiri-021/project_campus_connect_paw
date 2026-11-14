<?php
declare(strict_types=1);

/**
 * UI-44: Perubahan Konten & Penutupan Topik Diskusi
 * Modul 5: Riadi (Forum Komunitas & Beasiswa)
 */
?>
<main class="flex-1 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=forum" class="hover:text-slate-900 transition flex items-center gap-1.5">
            <i class="fa-solid fa-comments"></i>
            <span>Forum</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <a href="<?= BASE_URL ?>/index.php?page=discussion-detail&id=<?= (int)$discussion['id'] ?>" class="hover:text-slate-900 transition truncate max-w-xs">
            <?= Security::e($discussion['title']) ?>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <span class="text-slate-800 font-medium">Sunting Diskusi</span>
    </nav>

    <div class="mb-6">
        <div class="flex items-center gap-2 mb-1">
            <span class="px-2.5 py-0.5 text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200 rounded-full">
                Mode Sunting
            </span>
            <span class="text-xs text-slate-400">Modul 5 &bull; UI-44</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
            Sunting Topik Diskusi
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Perbarui informasi isi bahasan atau ubah status keterbukaan topik diskusi
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Formulir Sunting -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-7 shadow-sm">
                <form method="POST" action="<?= BASE_URL ?>/index.php?page=edit-discussion&id=<?= (int)$discussion['id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">

                    <!-- Kategori Diskusi -->
                    <div class="mb-5">
                        <label for="category" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Kategori Diskusi <span class="text-rose-500">*</span>
                        </label>
                        <select id="category" name="category" required 
                                class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <?php 
                            $cats = ['Akademik', 'Kompetisi', 'Karir & Magang', 'Teknologi', 'Organisasi', 'Lainnya'];
                            foreach ($cats as $c): 
                            ?>
                                <option value="<?= $c ?>" <?= $discussion['category'] === $c ? 'selected' : '' ?>>
                                    <?= $c ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Judul Topik -->
                    <div class="mb-5">
                        <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Judul Topik Diskusi <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="title" name="title" required minlength="5" maxlength="200"
                               value="<?= Security::e($discussion['title']) ?>"
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>

                    <!-- Status Keterbukaan Diskusi -->
                    <div class="mb-5">
                        <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Status Diskusi <span class="text-rose-500">*</span>
                        </label>
                        <select id="status" name="status" required 
                                class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <option value="open" <?= $discussion['status'] === 'open' ? 'selected' : '' ?>>
                                Terbuka (Menerima balasan dari mahasiswa lain)
                            </option>
                            <option value="closed" <?= $discussion['status'] === 'closed' ? 'selected' : '' ?>>
                                Ditutup (Diskusi selesai, tidak menerima balasan baru)
                            </option>
                            <option value="locked" <?= $discussion['status'] === 'locked' ? 'selected' : '' ?>>
                                Terkunci (Diarsipkan)
                            </option>
                        </select>
                        <p class="text-[11px] text-slate-400 mt-1">
                            Pilih "Ditutup" jika tim kompetisi sudah lengkap atau pertanyaan sudah terjawab.
                        </p>
                    </div>

                    <!-- Konten Diskusi -->
                    <div class="mb-6">
                        <label for="content" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Isi Penjelasan Diskusi <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="content" name="content" rows="8" required minlength="15"
                                  class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition leading-relaxed"><?= Security::e($discussion['content']) ?></textarea>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="pt-5 border-t border-slate-100 flex items-center justify-between">
                        <a href="<?= BASE_URL ?>/index.php?page=discussion-detail&id=<?= (int)$discussion['id'] ?>" 
                           class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition">
                            Batal
                        </a>
                        <button type="submit" 
                                class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition shadow-sm inline-flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar Informasi -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm text-xs text-slate-600 space-y-3">
                <h3 class="font-bold text-slate-900 uppercase tracking-wider pb-2 border-b border-slate-100">
                    Informasi Topik
                </h3>
                <p><span class="text-slate-400">ID Topik:</span> #<?= (int)$discussion['id'] ?></p>
                <p><span class="text-slate-400">Waktu Buat:</span> <?= date('d M Y, H:i', strtotime($discussion['created_at'])) ?></p>
                <p><span class="text-slate-400">Dilihat:</span> <?= (int)$discussion['view_count'] ?> kali</p>
            </div>

            <div class="bg-amber-50 rounded-xl border border-amber-200 p-5 text-xs text-amber-800">
                <p class="font-semibold mb-1 flex items-center gap-1.5">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>Ketentuan Penyuntingan</span>
                </p>
                <p class="text-[11px] text-amber-700 leading-relaxed">
                    Perubahan isi topik akan mencatat stempel waktu pembaruan terakhir. Pastikan tidak mengubah konteks inti jika sudah terdapat balasan dari mahasiswa lain.
                </p>
            </div>
        </div>
    </div>
</main>
