<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-22: RINCIAN ACARA & INFORMASI KUOTA
 * ============================================================================
 * Menampilkan detail lengkap agenda kegiatan, profil pembicara, dan ulasan peserta.
 */

$startDate = strtotime($event['start_date']);
$endDate = $event['end_date'] ? strtotime($event['end_date']) : null;
$quota = (int)$event['quota'];
$registered = (int)$event['registered_count'];
$remaining = max(0, $quota - $registered);
$isFull = ($remaining === 0);
$percentage = $quota > 0 ? min(100, round(($registered / $quota) * 100)) : 0;

$price = (float)$event['price'];
$isFree = ($price <= 0);
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Navigasi Breadcrumbs -->
    <div class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=events" class="hover:text-slate-900 transition">
            Katalog Kegiatan
        </a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
        <span class="text-slate-900 font-medium truncate max-w-md"><?= Security::e($event['title']) ?></span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Kolom Kiri: Detail Informasi Acara (lg:col-span-8) -->
        <div class="lg:col-span-8 space-y-8">
            
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <!-- Header Acara -->
                <div class="flex flex-wrap items-center gap-2 pb-4 mb-4 border-b border-slate-100">
                    <span class="px-2.5 py-1 text-xs font-semibold rounded uppercase bg-blue-50 text-blue-700 border border-blue-200">
                        <?= Security::e($event['category_name'] ?? 'Akademik') ?>
                    </span>
                    <span class="text-slate-300">&bull;</span>
                    <span class="text-xs font-medium text-slate-600">
                        <?= (int)$event['is_online'] === 1 ? '<i class="fa-solid fa-video text-slate-400 mr-1"></i>Format Daring' : '<i class="fa-solid fa-location-dot text-slate-400 mr-1"></i>Format Luring' ?>
                    </span>
                    <span class="text-slate-300">&bull;</span>
                    <span class="text-xs font-bold text-slate-900">
                        <?= $isFree ? 'Gratis' : ('Rp ' . number_format($price, 0, ',', '.')) ?>
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 leading-tight">
                    <?= Security::e($event['title']) ?>
                </h1>

                <!-- Narasumber & Jadwal Ringkas -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6 p-4 rounded-xl bg-slate-50 border border-slate-100 text-xs text-slate-700">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-600 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-user-tie text-sm"></i>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase font-semibold">Narasumber Utama</span>
                            <span class="font-bold text-slate-900 text-sm"><?= Security::e($event['speaker']) ?></span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-600 flex items-center justify-center flex-shrink-0">
                            <i class="fa-regular fa-calendar-days text-sm"></i>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase font-semibold">Waktu Pelaksanaan</span>
                            <span class="font-bold text-slate-900 text-sm"><?= date('l, d F Y', $startDate) ?></span>
                            <span class="text-slate-500 block"><?= date('H:i', $startDate) ?> WIB s/d selesai</span>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi Lengkap -->
                <div class="mt-8 space-y-4">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">
                        Deskripsi & Silabus Acara
                    </h2>
                    <div class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                        <?= Security::e($event['description']) ?>
                    </div>
                </div>

                <!-- Lokasi / Ruangan -->
                <div class="mt-8 pt-6 border-t border-slate-100">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-2">
                        Lokasi Kegiatan
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-700 flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-slate-400"></i>
                        <span><?= Security::e($event['location']) ?></span>
                    </p>
                </div>

            </div>

            <!-- Seksi Ulasan & Rating Peserta -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 mb-6 border-b border-slate-100 gap-3">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Ulasan & Evaluasi Peserta</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Penilaian langsung dari mahasiswa yang telah mengikuti acara</p>
                    </div>

                    <?php if ($isRegistered): ?>
                        <a href="<?= BASE_URL ?>/index.php?page=event-review&id=<?= $event['id'] ?>" 
                           class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition inline-flex items-center gap-1.5 self-start">
                            <i class="fa-regular fa-star text-amber-500"></i>
                            <span>Beri Ulasan</span>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Ringkasan Skor Rating -->
                <div class="flex items-center gap-4 mb-6 p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="text-center sm:text-left">
                        <span class="text-3xl font-black text-slate-900 tracking-tight"><?= $avgRating > 0 ? $avgRating : '0.0' ?></span>
                        <span class="text-xs text-slate-400">/ 5.0</span>
                    </div>

                    <div class="h-8 w-px bg-slate-200 mx-2"></div>

                    <div class="text-xs text-slate-600">
                        <div class="flex items-center gap-1 text-amber-500 mb-0.5">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fa-<?= $i <= round($avgRating) ? 'solid' : 'regular' ?> fa-star text-xs"></i>
                            <?php endfor; ?>
                        </div>
                        <span class="text-slate-500"><?= $totalReviews ?> ulasan terverifikasi</span>
                    </div>
                </div>

                <!-- Daftar Komentar Ulasan -->
                <?php if (!empty($reviews)): ?>
                    <div class="divide-y divide-slate-100">
                        <?php foreach ($reviews as $rev): ?>
                            <div class="py-4 space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-xs text-slate-900"><?= Security::e($rev['user_name']) ?></span>
                                        <?php if (!empty($rev['prodi'])): ?>
                                            <span class="text-slate-300">&bull;</span>
                                            <span class="text-[11px] text-slate-500"><?= Security::e($rev['prodi']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="text-[10px] text-slate-400"><?= date('d M Y', strtotime($rev['created_at'])) ?></span>
                                </div>

                                <div class="flex items-center gap-1 text-amber-500 text-[10px]">
                                    <?php for ($s = 1; $s <= 5; $s++): ?>
                                        <i class="fa-<?= $s <= (int)$rev['rating'] ? 'solid' : 'regular' ?> fa-star"></i>
                                    <?php endfor; ?>
                                </div>

                                <p class="text-xs text-slate-600 leading-relaxed">
                                    <?= Security::e($rev['review_text']) ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-xs text-slate-400 text-center py-6">
                        Belum ada ulasan untuk kegiatan ini. Ulasan akan dibuka setelah kegiatan dimulai.
                    </p>
                <?php endif; ?>
            </div>

        </div>

        <!-- Kolom Kanan: Kotak Registrasi & Kuota Kursi (lg:col-span-4) -->
        <div class="lg:col-span-4 space-y-6">
            
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm sticky top-24">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-3 mb-4 border-b border-slate-100">
                    Ketersediaan Tempat
                </h3>

                <!-- Indikator Kuota Kursi -->
                <div class="space-y-2 mb-6">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 font-medium">Terisi <?= $registered ?> dari <?= $quota ?> Kursi</span>
                        <span class="font-bold <?= $isFull ? 'text-rose-600' : 'text-slate-900' ?>">
                            <?= $isFull ? 'Penuh' : ($remaining . ' Tersisa') ?>
                        </span>
                    </div>

                    <!-- Progress Bar Minimalis -->
                    <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all <?= $isFull ? 'bg-rose-500' : 'bg-[#2d3e50]' ?>" style="width: <?= $percentage ?>%"></div>
                    </div>
                </div>

                <!-- Tombol Aksi Registrasi Sesuai Status -->
                <?php if ($isRegistered): ?>
                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-center mb-4">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-xl mb-1"></i>
                        <h4 class="text-xs font-bold text-emerald-900">Anda Sudah Terdaftar</h4>
                        <p class="text-[11px] text-emerald-700 mt-0.5">Kode Tiket: <?= Security::e($userRegistration['ticket_code'] ?? '') ?></p>
                        <a href="<?= BASE_URL ?>/index.php?page=event-ticket&id=<?= $userRegistration['id'] ?>" 
                           class="mt-3 w-full py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-lg block transition shadow-sm">
                            Lihat E-Tiket Saya
                        </a>
                    </div>
                <?php elseif ($isFull): ?>
                    <button disabled 
                            class="w-full py-3 bg-slate-100 text-slate-400 border border-slate-200 rounded-xl text-xs font-bold uppercase tracking-wider cursor-not-allowed">
                        Kuota Kursi Penuh
                    </button>
                    <p class="text-[11px] text-slate-400 text-center mt-2">
                        Pendaftaran ditutup karena seluruh kursi telah terisi.
                    </p>
                <?php elseif (Auth::isAdmin()): ?>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 text-center mb-2">
                        <i class="fa-solid fa-shield-halved text-lg text-slate-600 mb-1"></i>
                        <p class="text-xs font-bold text-slate-900">Mode Administrator</p>
                        <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">
                            Anda masuk sebagai Administrator. Akun admin tidak dapat mendaftar sebagai peserta kegiatan.
                        </p>
                    </div>
                    <a href="<?= BASE_URL ?>/index.php?page=admin-manage-events" 
                       class="w-full py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl text-center block transition shadow-sm">
                        <i class="fa-solid fa-gear mr-1.5"></i> Kelola di Admin Panel
                    </a>
                <?php elseif (($event['scope'] ?? 'umum') !== 'umum' && !Auth::isMahasiswa()): ?>
                    <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-center mb-2">
                        <i class="fa-solid fa-graduation-cap text-lg text-amber-600 mb-1"></i>
                        <p class="text-xs font-bold text-amber-900">Akses Khusus Mahasiswa UTM</p>
                        <p class="text-[11px] text-amber-700 mt-0.5 leading-relaxed">
                            <?php if (!Auth::check()): ?>
                                Pendaftaran kegiatan internal ini khusus untuk mahasiswa aktif UTM. Silakan masuk terlebih dahulu.
                            <?php else: ?>
                                Pendaftaran kegiatan ini khusus diperuntukkan bagi akun mahasiswa aktif UTM.
                            <?php endif; ?>
                        </p>
                    </div>
                    <?php if (!Auth::check()): ?>
                        <a href="<?= BASE_URL ?>/index.php?page=login" 
                           class="w-full py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-bold rounded-xl text-center block transition shadow-sm">
                            Masuk Sebagai Mahasiswa
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/index.php?page=event-register&id=<?= $event['id'] ?>" 
                       class="w-full py-3 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-bold uppercase tracking-wider rounded-xl text-center block transition shadow-sm">
                        <?= $isFree ? 'Daftar Sekarang (Gratis)' : 'Daftar & Bayar Tiket' ?>
                    </a>
                    <p class="text-[11px] text-slate-400 text-center mt-2">
                        <?= $isFree ? 'Konfirmasi instan dengan penerbitan e-tiket otomatis.' : 'Pendaftaran berbayar (HTM) dengan verifikasi transfer.' ?>
                    </p>
                <?php endif; ?>

                <!-- Rincian Biaya -->
                <div class="mt-6 pt-4 border-t border-slate-100 text-xs text-slate-500 space-y-2">
                    <div class="flex items-center justify-between">
                        <span>Biaya Registrasi:</span>
                        <span class="font-bold text-slate-900"><?= $isFree ? 'Gratis' : ('Rp ' . number_format($price, 0, ',', '.')) ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Sertifikat Digital:</span>
                        <span class="font-semibold text-emerald-700">Tersedia</span>
                    </div>
                </div>

                <!-- Tombol Simpan Bookmark -->
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <form method="POST" action="<?= BASE_URL ?>/index.php?page=toggle-bookmark">
                        <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                        <input type="hidden" name="item_type" value="event">
                        <input type="hidden" name="item_id" value="<?= (int)$event['id'] ?>">
                        <input type="hidden" name="redirect_url" value="<?= BASE_URL ?>/index.php?page=event-detail&id=<?= (int)$event['id'] ?>">
                        <button type="submit" 
                                class="w-full py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition inline-flex items-center justify-center gap-2">
                            <i class="fa-regular fa-bookmark"></i>
                            <span>Simpan ke Bookmark</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>

    </div>

</main>
