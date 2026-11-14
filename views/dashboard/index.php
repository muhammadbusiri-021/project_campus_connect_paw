<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-11: DASHBOARD UTAMA MAHASISWA
 * ============================================================================
 * Desain modern, enterprise, bebas dari AI-slop, mengedepankan data aktivitas nyata.
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Header Dashboard Mahasiswa -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-6 mb-8 border-b border-slate-200 gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-0.5 text-[10px] font-bold tracking-wider uppercase rounded bg-emerald-50 text-emerald-700 border border-emerald-200">
                    Mahasiswa Aktif
                </span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs text-slate-500 font-mono">NIM: <?= Security::e($user['nim'] ?? '-') ?></span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Selamat Datang, <?= Security::e($user['name'] ?? 'Mahasiswa') ?>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Pantau seluruh agenda akademik, pelatihan bersertifikat, dan riwayat presensi kegiatan Anda.
            </p>
        </div>

        <!-- Tombol Aksi Cepat Header -->
        <div class="flex items-center gap-2">
            <a href="<?= BASE_URL ?>/index.php?page=search" 
               class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition inline-flex items-center gap-2">
                <i class="fa-solid fa-magnifying-glass text-slate-400"></i>
                <span>Cari Kegiatan</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=calendar" 
               class="px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium rounded-lg transition shadow-sm inline-flex items-center gap-2">
                <i class="fa-solid fa-calendar-days text-slate-300"></i>
                <span>Kalender Saya</span>
            </a>
        </div>
    </div>

    <!-- 4 Kartu Metrik Aktivitas Mahasiswa -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
        
        <!-- Metrik 1: Event Terdaftar -->
        <a href="<?= BASE_URL ?>/index.php?page=my_activities&tab=event" 
           class="bg-white rounded-xl border border-slate-200 p-5 hover:border-slate-300 hover:shadow-sm transition block group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Event Terdaftar</span>
                <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-ticket"></i>
                </span>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-2xl font-bold text-slate-900 tracking-tight"><?= $eventRegCount ?></span>
                <span class="text-xs text-slate-400">tiket aktif</span>
            </div>
        </a>

        <!-- Metrik 2: Pelatihan Diikuti -->
        <a href="<?= BASE_URL ?>/index.php?page=my_activities&tab=training" 
           class="bg-white rounded-xl border border-slate-200 p-5 hover:border-slate-300 hover:shadow-sm transition block group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Pelatihan Aktif</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-graduation-cap"></i>
                </span>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-2xl font-bold text-slate-900 tracking-tight"><?= $trainingRegCount ?></span>
                <span class="text-xs text-slate-400">program</span>
            </div>
        </a>

        <!-- Metrik 3: Disimpan / Bookmarks -->
        <a href="<?= BASE_URL ?>/index.php?page=bookmarks" 
           class="bg-white rounded-xl border border-slate-200 p-5 hover:border-slate-300 hover:shadow-sm transition block group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Item Disimpan</span>
                <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-bookmark"></i>
                </span>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-2xl font-bold text-slate-900 tracking-tight"><?= $bookmarkCount ?></span>
                <span class="text-xs text-slate-400">agenda tersimpan</span>
            </div>
        </a>

        <!-- Metrik 4: Notifikasi Belum Dibaca -->
        <a href="<?= BASE_URL ?>/index.php?page=notifications&filter=unread" 
           class="bg-white rounded-xl border border-slate-200 p-5 hover:border-slate-300 hover:shadow-sm transition block group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Pemberitahuan</span>
                <span class="w-8 h-8 rounded-lg <?= $unreadNotifCount > 0 ? 'bg-rose-50 text-rose-600' : 'bg-slate-100 text-slate-500' ?> flex items-center justify-center text-xs">
                    <i class="fa-solid fa-bell"></i>
                </span>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-2xl font-bold text-slate-900 tracking-tight"><?= $unreadNotifCount ?></span>
                <span class="text-xs text-slate-400"><?= $unreadNotifCount > 0 ? 'perlu ditinjau' : 'sudah terbaca' ?></span>
            </div>
        </a>

    </div>

    <!-- Grid Konten Utama: 2 Kolom -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Kolom Kiri: Agenda Saya & Rekomendasi Terverifikasi (lg:col-span-8) -->
        <div class="lg:col-span-8 space-y-8">
            
            <!-- Seksi 1: Agenda Kegiatan Saya Mendatang -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Agenda Terdaftar Mendatang</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Kegiatan dan kelas pelatihan yang telah Anda konfirmasi</p>
                    </div>
                    <a href="<?= BASE_URL ?>/index.php?page=my_activities" class="text-xs font-medium text-slate-700 hover:text-slate-900 transition">
                        Semua Aktivitas &rarr;
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    <?php if (!empty($upcomingAgendas)): ?>
                        <?php foreach ($upcomingAgendas as $agenda): 
                            $dateTimestamp = strtotime($agenda['start_date']);
                            $day = date('d', $dateTimestamp);
                            $month = date('M', $dateTimestamp);
                            $timeStr = date('H:i', $dateTimestamp) . ' WIB';
                            $isEvent = ($agenda['item_type'] === 'event');
                        ?>
                            <div class="p-4 sm:p-5 flex items-start gap-4 hover:bg-slate-50/70 transition">
                                <!-- Kotak Tanggal Monokromatik -->
                                <div class="w-12 h-12 rounded-lg bg-slate-100 border border-slate-200 flex flex-col items-center justify-center flex-shrink-0 text-center">
                                    <span class="text-[10px] font-bold text-slate-500 uppercase leading-none"><?= $month ?></span>
                                    <span class="text-base font-extrabold text-slate-900 leading-tight mt-0.5"><?= $day ?></span>
                                </div>

                                <!-- Detail Agenda -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider rounded <?= $isEvent ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' ?>">
                                            <?= $isEvent ? 'Event' : 'Pelatihan' ?>
                                        </span>
                                        <span class="text-xs text-slate-400">&bull;</span>
                                        <span class="text-xs text-slate-500"><?= $timeStr ?></span>
                                    </div>

                                    <h3 class="text-sm font-semibold text-slate-900 truncate">
                                        <a href="<?= BASE_URL ?>/index.php?page=activity_detail&type=<?= $agenda['item_type'] ?>&id=<?= $agenda['id'] ?>" class="hover:text-slate-700 transition">
                                            <?= Security::e($agenda['title']) ?>
                                        </a>
                                    </h3>

                                    <p class="text-xs text-slate-500 mt-1 flex items-center gap-2">
                                        <span><i class="fa-solid fa-location-dot text-slate-400 mr-1"></i><?= Security::e($agenda['location'] ?? $agenda['instructor'] ?? 'Kampus') ?></span>
                                        <?php if (!empty($agenda['ticket_code'])): ?>
                                            <span class="text-slate-300">&bull;</span>
                                            <span class="font-mono text-slate-600">Kode: <?= Security::e($agenda['ticket_code']) ?></span>
                                        <?php endif; ?>
                                    </p>
                                </div>

                                <!-- Tombol Aksi Detail -->
                                <div class="flex-shrink-0 self-center">
                                    <a href="<?= BASE_URL ?>/index.php?page=activity_detail&type=<?= $agenda['item_type'] ?>&id=<?= $agenda['id'] ?>" 
                                       class="px-3 py-1.5 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition">
                                        Rincian
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="py-10 text-center px-4">
                            <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                <i class="fa-regular fa-calendar-xmark text-sm"></i>
                            </div>
                            <p class="text-xs text-slate-500 font-medium">Belum ada agenda terdaftar dalam waktu dekat.</p>
                            <a href="<?= BASE_URL ?>/index.php?page=events" class="inline-block mt-3 text-xs font-semibold text-slate-900 hover:underline">
                                Jelajahi Acara Kampus &rarr;
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Seksi 2: Rekomendasi Kegiatan Kampus Terverifikasi -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Rekomendasi Acara Mendatang</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Kegiatan terverifikasi resmi oleh Biro Kemahasiswaan</p>
                    </div>
                    <a href="<?= BASE_URL ?>/index.php?page=events" class="text-xs font-medium text-slate-700 hover:text-slate-900 transition">
                        Katalog Lengkap &rarr;
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    <?php if (!empty($recommendedEvents)): ?>
                        <?php foreach ($recommendedEvents as $rev): 
                            $revDate = date('d M Y, H:i', strtotime($rev['start_date']));
                        ?>
                            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="px-2 py-0.5 text-[10px] font-semibold bg-slate-100 text-slate-700 border border-slate-200 rounded uppercase">
                                            <?= Security::e($rev['category_name'] ?? 'Akademik') ?>
                                        </span>
                                        <span class="text-xs text-slate-400">&bull;</span>
                                        <span class="text-xs text-slate-500"><?= $revDate ?> WIB</span>
                                    </div>
                                    <h3 class="text-sm font-semibold text-slate-900 truncate">
                                        <a href="<?= BASE_URL ?>/index.php?page=events" class="hover:text-slate-700 transition">
                                            <?= Security::e($rev['title']) ?>
                                        </a>
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-1 flex items-center gap-3">
                                        <span><i class="fa-solid fa-user-tie text-slate-400 mr-1"></i><?= Security::e($rev['speaker'] ?? 'Panitia') ?></span>
                                        <span class="text-slate-300">&bull;</span>
                                        <span><i class="fa-solid fa-users text-slate-400 mr-1"></i>Sisa Kuota: <?= (int)$rev['quota'] ?> Kursi</span>
                                    </p>
                                </div>

                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <form method="POST" action="<?= BASE_URL ?>/index.php?page=toggle-bookmark" class="inline">
                                        <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                                        <input type="hidden" name="item_type" value="event">
                                        <input type="hidden" name="item_id" value="<?= (int)$rev['id'] ?>">
                                        <input type="hidden" name="redirect_url" value="<?= BASE_URL ?>/index.php?page=dashboard">
                                        <button type="submit" 
                                                title="Simpan Bookmark" 
                                                class="w-8 h-8 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-500 hover:text-slate-900 flex items-center justify-center transition">
                                            <i class="fa-regular fa-bookmark text-xs"></i>
                                        </button>
                                    </form>

                                    <a href="<?= BASE_URL ?>/index.php?page=events" 
                                       class="px-3.5 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium rounded-lg transition shadow-sm">
                                        Daftar Acara
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="py-8 text-center text-xs text-slate-500">
                            Tidak ada rekomendasi acara aktif saat ini.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- Kolom Kanan: Pintasan Aksi & Notifikasi (lg:col-span-4) -->
        <div class="lg:col-span-4 space-y-8">
            
            <!-- Kotak Pintasan Navigasi Sentral -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-3 mb-3 border-b border-slate-100">
                    Pintasan Layanan
                </h3>
                
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <a href="<?= BASE_URL ?>/index.php?page=calendar" 
                       class="p-3 rounded-lg border border-slate-200 hover:border-slate-300 hover:bg-slate-50 transition flex flex-col items-center justify-center text-center gap-1.5">
                        <i class="fa-solid fa-calendar-days text-slate-600 text-base"></i>
                        <span class="font-medium text-slate-800">Kalender</span>
                    </a>
                    
                    <a href="<?= BASE_URL ?>/index.php?page=my_activities" 
                       class="p-3 rounded-lg border border-slate-200 hover:border-slate-300 hover:bg-slate-50 transition flex flex-col items-center justify-center text-center gap-1.5">
                        <i class="fa-solid fa-clock-rotate-left text-slate-600 text-base"></i>
                        <span class="font-medium text-slate-800">Aktivitas Saya</span>
                    </a>

                    <a href="<?= BASE_URL ?>/index.php?page=bookmarks" 
                       class="p-3 rounded-lg border border-slate-200 hover:border-slate-300 hover:bg-slate-50 transition flex flex-col items-center justify-center text-center gap-1.5">
                        <i class="fa-solid fa-bookmark text-slate-600 text-base"></i>
                        <span class="font-medium text-slate-800">Simpanan</span>
                    </a>

                    <a href="<?= BASE_URL ?>/index.php?page=help_center" 
                       class="p-3 rounded-lg border border-slate-200 hover:border-slate-300 hover:bg-slate-50 transition flex flex-col items-center justify-center text-center gap-1.5">
                        <i class="fa-solid fa-circle-question text-slate-600 text-base"></i>
                        <span class="font-medium text-slate-800">Bantuan</span>
                    </a>
                </div>
            </div>

            <!-- Pemberitahuan Terkini -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">
                        Notifikasi Terkini
                    </h3>
                    <a href="<?= BASE_URL ?>/index.php?page=notifications" class="text-xs text-slate-500 hover:text-slate-900 transition">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="space-y-3">
                    <?php if (!empty($latestNotifs)): ?>
                        <?php foreach ($latestNotifs as $notif): 
                            $isRead = (int)$notif['is_read'] === 1;
                        ?>
                            <a href="<?= BASE_URL ?>/index.php?page=notification_detail&id=<?= $notif['id'] ?>" 
                               class="block p-2.5 rounded-lg border <?= $isRead ? 'border-transparent hover:bg-slate-50' : 'border-blue-100 bg-blue-50/40 hover:bg-blue-50/70' ?> transition">
                                <div class="flex items-start gap-2.5">
                                    <div class="w-2 h-2 rounded-full mt-1.5 flex-shrink-0 <?= $isRead ? 'bg-slate-300' : 'bg-blue-600' ?>"></div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-xs font-semibold text-slate-900 leading-snug truncate">
                                            <?= Security::e($notif['title']) ?>
                                        </h4>
                                        <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-2 leading-relaxed">
                                            <?= Security::e($notif['message']) ?>
                                        </p>
                                        <span class="text-[10px] text-slate-400 mt-1 block">
                                            <?= date('d M, H:i', strtotime($notif['created_at'])) ?>
                                        </span>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-xs text-slate-400 text-center py-4">Belum ada notifikasi.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Kartu Status Profil Ringkas -->
            <div class="bg-slate-900 text-white rounded-xl p-5 shadow-sm">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-white text-sm">
                        <?= strtoupper(substr($user['name'] ?? 'M', 0, 1)) ?>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h4 class="text-sm font-semibold truncate"><?= Security::e($user['name'] ?? '') ?></h4>
                        <p class="text-xs text-slate-400 truncate"><?= Security::e($user['email'] ?? '') ?></p>
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-800 flex items-center justify-between text-xs">
                    <span class="text-slate-400">Verifikasi Akun</span>
                    <span class="text-emerald-400 font-semibold"><i class="fa-solid fa-circle-check mr-1 text-[10px]"></i>Terverifikasi</span>
                </div>
                <a href="<?= BASE_URL ?>/index.php?page=profile" 
                   class="mt-4 w-full py-2 bg-slate-800 hover:bg-slate-700 text-white text-xs font-medium rounded-lg text-center block transition">
                    Kelola Profil Saya
                </a>
            </div>

        </div>

    </div>

</main>
