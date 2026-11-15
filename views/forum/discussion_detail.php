<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-42: RINCIAN UTAS DISKUSI & BALASAN KOMENTAR
 * ============================================================================
 * Modul 5: Riadi Santoso (Forum Komunitas & Beasiswa)
 * Standar Desain: Dicoding Dark Slate (#2d3e50).
 */

$currentUser = Auth::user();
$isAuthor = Auth::check() && ($discussion['user_id'] === $currentUser['id'] || Auth::isAdmin());
$isLocked = ($discussion['status'] === 'closed' || $discussion['status'] === 'locked');
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs Navigasi -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=forum" class="hover:text-slate-900 transition flex items-center gap-1.5 font-medium">
            <i class="fa-solid fa-comments text-slate-400"></i>
            <span>Forum</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
        <a href="<?= BASE_URL ?>/index.php?page=forum&category=<?= urlencode($discussion['category']) ?>" class="hover:text-slate-900 transition">
            <?= Security::e($discussion['category']) ?>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
        <span class="text-slate-800 font-semibold truncate max-w-xs sm:max-w-md">
            <?= Security::e($discussion['title']) ?>
        </span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- Kolom Utama: Isi Diskusi & Balasan -->
        <div class="lg:col-span-3 space-y-6">
            
            <!-- Kartu Utas Utama -->
            <article class="bg-white rounded-xl border border-slate-200 p-6 sm:p-7 shadow-sm">
                
                <!-- Header Utas -->
                <div class="flex flex-wrap items-center justify-between gap-3 pb-5 mb-5 border-b border-slate-100">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-1 text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 rounded uppercase">
                            <?= Security::e($discussion['category']) ?>
                        </span>
                        <?php if ($discussion['status'] === 'closed'): ?>
                            <span class="px-2.5 py-1 text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 rounded uppercase">
                                Ditutup
                            </span>
                        <?php elseif ($discussion['status'] === 'locked'): ?>
                            <span class="px-2.5 py-1 text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 rounded uppercase">
                                Terkunci
                            </span>
                        <?php else: ?>
                            <span class="px-2.5 py-1 text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded uppercase">
                                Terbuka
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if ($isAuthor): ?>
                        <div class="flex items-center gap-2">
                            <a href="<?= BASE_URL ?>/index.php?page=edit-discussion&id=<?= (int)$discussion['id'] ?>" 
                               class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg text-xs font-semibold transition inline-flex items-center gap-1.5 shadow-xs">
                                <i class="fa-solid fa-pen-to-square text-slate-400"></i>
                                <span>Sunting Topik</span>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Judul Topik -->
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-snug tracking-tight">
                    <?= Security::e($discussion['title']) ?>
                </h1>

                <!-- Info Penulis & Tanggal -->
                <div class="mt-4 flex items-center gap-3.5 pb-6 mb-6 border-b border-slate-100">
                    <div class="w-11 h-11 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-base border border-slate-200 flex-shrink-0">
                        <?= strtoupper(substr($discussion['author_name'] ?? 'M', 0, 1)) ?>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-slate-900">
                                <?= Security::e($discussion['author_name']) ?>
                            </span>
                            <?php if ($discussion['author_role'] === 'admin'): ?>
                                <span class="px-1.5 py-0.5 text-[9px] font-bold bg-[#2d3e50] text-white rounded uppercase tracking-wider">
                                    Admin
                                </span>
                            <?php endif; ?>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">
                            <?= Security::e($discussion['author_prodi'] ?? 'Civitas Akademika') ?> 
                            <?php if (!empty($discussion['author_fakultas'])): ?>
                                &bull; <?= Security::e($discussion['author_fakultas']) ?>
                            <?php endif; ?>
                            &bull; Dipublikasikan <?= date('d M Y, H:i', strtotime($discussion['created_at'])) ?>
                        </p>
                    </div>
                </div>

                <!-- Konten Teks Diskusi -->
                <div class="text-slate-800 text-sm sm:text-base leading-relaxed whitespace-pre-line">
                    <?= Security::e($discussion['content']) ?>
                </div>

                <!-- Footer Metrik Utas -->
                <div class="mt-8 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between text-xs text-slate-500 gap-3">
                    <div class="flex items-center gap-5">
                        <span class="inline-flex items-center gap-1.5">
                            <i class="fa-regular fa-comment text-slate-400"></i>
                            <span class="font-semibold text-slate-700"><?= (int)$discussion['reply_count'] ?></span>
                            <span>Tanggapan</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <i class="fa-regular fa-eye text-slate-400"></i>
                            <span class="font-semibold text-slate-700"><?= (int)$discussion['view_count'] ?></span>
                            <span>Dilihat</span>
                        </span>
                    </div>

                    <?php if (!empty($discussion['updated_at']) && $discussion['updated_at'] !== $discussion['created_at']): ?>
                        <span class="text-slate-400">
                            Disunting terakhir <?= date('d M Y, H:i', strtotime($discussion['updated_at'])) ?>
                        </span>
                    <?php endif; ?>
                </div>
            </article>

            <!-- Bagian Balasan Komentar -->
            <section id="replies" class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-slate-900">
                        Daftar Balasan (<?= count($replies) ?>)
                    </h2>
                    <span class="text-xs text-slate-500">
                        Diskusi Komunitas Mahasiswa UTM
                    </span>
                </div>

                <!-- Daftar Komentar -->
                <div class="space-y-3">
                    <?php if (!empty($replies)): ?>
                        <?php foreach ($replies as $index => $rep): ?>
                            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                                <div class="flex items-start gap-3.5">
                                    <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xs border border-slate-200 flex-shrink-0">
                                        <?= strtoupper(substr($rep['user_name'] ?? 'M', 0, 1)) ?>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs font-bold text-slate-900">
                                                    <?= Security::e($rep['user_name']) ?>
                                                </span>
                                                <?php if ($rep['user_role'] === 'admin'): ?>
                                                    <span class="px-1.5 py-0.5 text-[9px] font-bold bg-[#2d3e50] text-white rounded uppercase tracking-wider">
                                                        Admin
                                                    </span>
                                                <?php endif; ?>
                                                <?php if (!empty($rep['user_prodi'])): ?>
                                                    <span class="text-[11px] text-slate-400 hidden sm:inline">&bull;</span>
                                                    <span class="text-[11px] text-slate-500 hidden sm:inline">
                                                        <?= Security::e($rep['user_prodi']) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <span class="text-[11px] text-slate-400">
                                                #<?= $index + 1 ?> &bull; <?= date('d M Y, H:i', strtotime($rep['created_at'])) ?>
                                            </span>
                                        </div>

                                        <div class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                                            <?= Security::e($rep['reply_text']) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="bg-white rounded-xl border border-slate-200 p-8 text-center shadow-sm">
                            <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 border border-slate-200">
                                <i class="fa-regular fa-comment-dots text-lg"></i>
                            </div>
                            <h3 class="text-xs font-semibold text-slate-800">Belum ada balasan</h3>
                            <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                                Jadilah yang pertama memberikan tanggapan atau informasi solutif pada topik ini.
                            </p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Formulir Tambah Balasan -->
                <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 shadow-sm">
                    <h3 class="text-sm font-bold text-slate-900 mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-reply text-slate-500"></i>
                        <span>Beri Tanggapan</span>
                    </h3>

                    <?php if ($isLocked): ?>
                        <div class="p-4 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-600 flex items-center gap-3">
                            <i class="fa-solid fa-lock text-slate-400"></i>
                            <span>Topik diskusi ini telah ditutup atau dikunci oleh pemilik/administrator sehingga tidak menerima tanggapan baru.</span>
                        </div>
                    <?php elseif (!Auth::check()): ?>
                        <div class="p-4 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-600 flex flex-col sm:flex-row items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-info text-blue-600"></i>
                                <span>Silakan masuk dengan akun mahasiswa Anda untuk dapat memberikan tanggapan pada diskusi ini.</span>
                            </div>
                            <a href="<?= BASE_URL ?>/index.php?page=login" 
                               class="px-4 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition whitespace-nowrap shadow-sm">
                                Masuk Akun
                            </a>
                        </div>
                    <?php else: ?>
                        <form method="POST" action="<?= BASE_URL ?>/index.php?page=discussion-detail&id=<?= (int)$discussion['id'] ?>">
                            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                            <div class="mb-4">
                                <label for="reply_text" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    Tanggapan Anda
                                </label>
                                <textarea id="reply_text" name="reply_text" rows="4" required
                                          placeholder="Tuliskan respon, argumen, atau informasi yang relevan dan solutif..." 
                                          class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition"></textarea>
                            </div>
                            <div class="flex items-center justify-between">
                                <p class="text-[11px] text-slate-400">
                                    Gunakan kalimat yang sopan dan relevan dengan topik bahasan.
                                </p>
                                <button type="submit" 
                                        class="px-5 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
                                    <i class="fa-solid fa-paper-plane text-slate-300"></i>
                                    <span>Kirim Balasan</span>
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <!-- Kolom Sidebar Kanan -->
        <div class="space-y-6">
            
            <!-- Kartu Profil Pembuat Topik -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100">
                    Informasi Penulis
                </h3>
                <div class="mt-4 flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-base border border-slate-200 flex-shrink-0">
                        <?= strtoupper(substr($discussion['author_name'] ?? 'M', 0, 1)) ?>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-900 truncate">
                            <?= Security::e($discussion['author_name']) ?>
                        </p>
                        <p class="text-xs text-slate-500 truncate font-mono">
                            NIM: <?= Security::e($discussion['author_nim'] ?? 'Mahasiswa') ?>
                        </p>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-600 space-y-1.5">
                    <p><span class="text-slate-400">Program Studi:</span> <?= Security::e($discussion['author_prodi'] ?? 'Teknik Informatika') ?></p>
                    <p><span class="text-slate-400">Fakultas:</span> <?= Security::e($discussion['author_fakultas'] ?? 'Fakultas Teknik') ?></p>
                    <p class="text-[11px] text-slate-400 pt-1">Universitas Trunojoyo Madura</p>
                </div>
            </div>

            <!-- Navigasi Pintas -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-2">
                <a href="<?= BASE_URL ?>/index.php?page=forum" 
                   class="w-full px-4 py-2 bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold rounded-lg transition inline-flex items-center gap-2 justify-center">
                    <i class="fa-solid fa-arrow-left text-slate-400"></i>
                    <span>Kembali ke Forum</span>
                </a>
                <?php if (Auth::check()): ?>
                    <a href="<?= BASE_URL ?>/index.php?page=my-discussions" 
                       class="w-full px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-semibold rounded-lg transition inline-flex items-center gap-2 justify-center shadow-xs">
                        <i class="fa-solid fa-list-check text-slate-400"></i>
                        <span>Kelola Diskusi Saya</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
