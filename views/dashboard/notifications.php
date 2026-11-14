<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-14: PUSAT NOTIFIKASI
 * ============================================================================
 * Pusat pemberitahuan kegiatan, tiket, dan pembaruan agenda akademik mahasiswa.
 */
?>
<main class="flex-1 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Notifikasi & Aksi Massal -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-6 mb-6 border-b border-slate-200 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                Pusat Pemberitahuan
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Informasi status registrasi kegiatan, ketersediaan e-tiket, dan pengumuman tenggat waktu.
            </p>
        </div>

        <?php if ($unreadCount > 0): ?>
            <form method="POST" action="<?= BASE_URL ?>/index.php?page=notifications-mark-all">
                <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                <button type="submit" 
                        class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition inline-flex items-center gap-2">
                    <i class="fa-regular fa-envelope-open text-slate-400"></i>
                    <span>Tandai Semua Terbaca</span>
                </button>
            </form>
        <?php endif; ?>
    </div>

    <!-- Filter Tab Notifikasi -->
    <div class="flex items-center gap-2 mb-6 text-xs">
        <a href="<?= BASE_URL ?>/index.php?page=notifications&filter=all" 
           class="px-3.5 py-1.5 rounded-full transition <?= $filter === 'all' ? 'bg-slate-900 text-white font-medium shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
            Semua (<?= count($notifications) ?>)
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=notifications&filter=unread" 
           class="px-3.5 py-1.5 rounded-full transition <?= $filter === 'unread' ? 'bg-slate-900 text-white font-medium shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
            Belum Dibaca (<?= $unreadCount ?>)
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=notifications&filter=read" 
           class="px-3.5 py-1.5 rounded-full transition <?= $filter === 'read' ? 'bg-slate-900 text-white font-medium shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
            Sudah Dibaca
        </a>
    </div>

    <!-- Daftar Notifikasi -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <?php if (!empty($notifications)): ?>
            <div class="divide-y divide-slate-100">
                <?php foreach ($notifications as $n): 
                    $isRead = (int)$n['is_read'] === 1;
                    $createdAt = date('d M Y, H:i', strtotime($n['created_at']));
                ?>
                    <div class="p-4 sm:p-5 flex items-start gap-4 transition <?= $isRead ? 'hover:bg-slate-50/80' : 'bg-blue-50/30 hover:bg-blue-50/60' ?>">
                        <!-- Dot Indikator -->
                        <div class="w-2.5 h-2.5 rounded-full mt-1.5 flex-shrink-0 <?= $isRead ? 'bg-slate-300' : 'bg-blue-600' ?>"></div>

                        <!-- Konten Notifikasi -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-sm font-semibold text-slate-900 truncate">
                                    <a href="<?= BASE_URL ?>/index.php?page=notification_detail&id=<?= $n['id'] ?>" class="hover:text-slate-700 transition">
                                        <?= Security::e($n['title']) ?>
                                    </a>
                                </h3>
                                <span class="text-[11px] text-slate-400 flex-shrink-0"><?= $createdAt ?></span>
                            </div>
                            
                            <p class="text-xs text-slate-600 mt-1 leading-relaxed line-clamp-2">
                                <?= Security::e($n['message']) ?>
                            </p>

                            <div class="mt-3 flex items-center gap-3">
                                <a href="<?= BASE_URL ?>/index.php?page=notification_detail&id=<?= $n['id'] ?>" 
                                   class="text-xs font-semibold text-slate-900 hover:underline">
                                    Baca Lengkap &rarr;
                                </a>
                                <?php if (!empty($n['link_url'])): ?>
                                    <span class="text-slate-300">&bull;</span>
                                    <a href="<?= Security::e($n['link_url']) ?>" class="text-xs font-medium text-blue-600 hover:underline">
                                        Buka Tautan Terkait
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <i class="fa-regular fa-bell-slash text-base"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Tidak ada notifikasi</h3>
                <p class="text-xs text-slate-500 mt-1">Anda telah memeriksa semua pemberitahuan pada filter ini.</p>
            </div>
        <?php endif; ?>
    </div>

</main>
