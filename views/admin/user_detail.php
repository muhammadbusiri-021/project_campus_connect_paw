<?php
declare(strict_types=1);

/**
 * UI-60: Rincian Profil Mahasiswa & Riwayat Aktivitas
 * Modul 6: Lead / Aku (Admin Dashboard & Control)
 */

$targetUser = $targetUser ?? $user;
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=admin-dashboard" class="hover:text-slate-900 transition flex items-center gap-1.5">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Dashboard</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <a href="<?= BASE_URL ?>/index.php?page=admin-users" class="hover:text-slate-900 transition">
            <span>Manajemen Pengguna</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <span class="text-slate-800 font-medium truncate max-w-xs">
            <?= Security::e($targetUser['name']) ?>
        </span>
    </nav>

    <!-- Header Profil -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-[#2d3e50] text-white flex items-center justify-center font-bold text-xl flex-shrink-0 shadow-sm">
                <?= strtoupper(substr($targetUser['name'], 0, 1)) ?>
            </div>
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2.5 py-0.5 text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200 rounded-full">
                        Rincian Akun
                    </span>
                    <span class="text-xs text-slate-400">Modul 6 &bull; UI-60</span>
                </div>
                <div class="flex items-center gap-2">
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                        <?= Security::e($targetUser['name']) ?>
                    </h1>
                    <?php if ($targetUser['role'] === 'admin'): ?>
                        <span class="px-2 py-0.5 text-[10px] font-bold bg-[#2d3e50] text-white rounded uppercase tracking-wider">
                            Admin
                        </span>
                    <?php endif; ?>
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    NIM: <?= Security::e($targetUser['nim']) ?> &bull; <?= Security::e($targetUser['email']) ?>
                </p>
            </div>
        </div>

        <a href="<?= BASE_URL ?>/index.php?page=admin-users" 
           class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition shadow-xs inline-flex items-center gap-2 self-start sm:self-auto">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Pengguna</span>
        </a>
    </div>

    <!-- Layout Grid: Biodata Kiri + Riwayat Kanan -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Kolom Kiri: Biodata & Kontrol Status Akun -->
        <div class="space-y-6">
            
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100">
                    Biodata Akademik Mahasiswa
                </h2>
                
                <div class="mt-4 space-y-3.5 text-xs">
                    <div>
                        <span class="text-slate-400 block mb-0.5">Program Studi</span>
                        <span class="font-semibold text-slate-800"><?= Security::e($targetUser['prodi'] ?? 'Biro Kemahasiswaan') ?></span>
                    </div>

                    <div>
                        <span class="text-slate-400 block mb-0.5">Fakultas</span>
                        <span class="font-semibold text-slate-800"><?= Security::e($targetUser['fakultas'] ?? 'Universitas Trunojoyo Madura') ?></span>
                    </div>

                    <div>
                        <span class="text-slate-400 block mb-0.5">Nomor Telepon</span>
                        <span class="font-semibold text-slate-800"><?= Security::e($targetUser['phone'] ?? 'Belum diisi') ?></span>
                    </div>

                    <div>
                        <span class="text-slate-400 block mb-0.5">Status Akun Saat Ini</span>
                        <?php if ($targetUser['status'] === 'active'): ?>
                            <span class="px-2 py-0.5 text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded">
                                Aktif
                            </span>
                        <?php elseif ($targetUser['status'] === 'inactive'): ?>
                            <span class="px-2 py-0.5 text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 rounded">
                                Nonaktif
                            </span>
                        <?php else: ?>
                            <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 rounded">
                                Pending
                            </span>
                        <?php endif; ?>
                    </div>

                    <div>
                        <span class="text-slate-400 block mb-0.5">Bio Mahasiswa</span>
                        <p class="text-slate-600 leading-relaxed bg-slate-50 p-2.5 rounded border border-slate-200/80">
                            <?= Security::e($targetUser['bio'] ?? 'Tidak ada bio yang dicantumkan.') ?>
                        </p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-400">
                        <p>Terdaftar sejak: <?= date('d M Y, H:i', strtotime($targetUser['created_at'])) ?></p>
                    </div>
                </div>
            </div>

            <!-- Kontrol Status Akun Pengguna -->
            <?php if ($targetUser['id'] !== Auth::id()): ?>
                <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-3">
                        Ubah Status Akses Akun
                    </h3>
                    <form method="POST" action="<?= BASE_URL ?>/index.php?page=admin-user-detail&id=<?= (int)$targetUser['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                        <input type="hidden" name="action" value="update_user_status">

                        <div class="mb-4">
                            <label for="status" class="block text-xs font-medium text-slate-700 mb-1.5">
                                Status Baru
                            </label>
                            <select id="status" name="status" 
                                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-700 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                                <option value="active" <?= $targetUser['status'] === 'active' ? 'selected' : '' ?>>Aktif (Dapat mengakses seluruh portal)</option>
                                <option value="inactive" <?= $targetUser['status'] === 'inactive' ? 'selected' : '' ?>>Nonaktif (Blokir akses sementara)</option>
                                <option value="pending" <?= $targetUser['status'] === 'pending' ? 'selected' : '' ?>>Pending (Menunggu verifikasi)</option>
                            </select>
                        </div>

                        <button type="submit" 
                                class="w-full py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm">
                            Simpan Perubahan Status
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <!-- Kolom Kanan: 3 Riwayat Aktivitas Mahasiswa -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- 1. Riwayat Registrasi Event -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-ticket text-slate-400"></i>
                        <span>Riwayat Pendaftaran Event (<?= count($eventHistory) ?>)</span>
                    </h2>
                </div>

                <?php if (!empty($eventHistory)): ?>
                    <div class="divide-y divide-slate-100">
                        <?php foreach ($eventHistory as $eh): ?>
                            <div class="p-4 hover:bg-slate-50 transition flex items-center justify-between gap-3 text-xs">
                                <div>
                                    <h3 class="font-bold text-slate-900"><?= Security::e($eh['event_title']) ?></h3>
                                    <p class="text-slate-500 mt-0.5">
                                        Tiket: <code><?= Security::e($eh['ticket_code']) ?></code> &bull; Jadwal: <?= date('d M Y', strtotime($eh['start_date'])) ?>
                                    </p>
                                </div>
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded <?= $eh['status'] === 'attended' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-700 border border-slate-200' ?>">
                                    <?= $eh['status'] === 'attended' ? 'Hadir' : 'Terdaftar' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-xs text-slate-400 p-6 text-center">Belum ada riwayat pendaftaran event.</p>
                <?php endif; ?>
            </div>

            <!-- 2. Riwayat Pelatihan -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-chalkboard-user text-slate-400"></i>
                        <span>Riwayat Kelas Pelatihan (<?= count($trainingHistory) ?>)</span>
                    </h2>
                </div>

                <?php if (!empty($trainingHistory)): ?>
                    <div class="divide-y divide-slate-100">
                        <?php foreach ($trainingHistory as $th): ?>
                            <div class="p-4 hover:bg-slate-50 transition flex items-center justify-between gap-3 text-xs">
                                <div>
                                    <h3 class="font-bold text-slate-900"><?= Security::e($th['training_title']) ?></h3>
                                    <p class="text-slate-500 mt-0.5">
                                        Instruktur: <?= Security::e($th['instructor']) ?> &bull; Tanggal: <?= date('d M Y', strtotime($th['start_date'])) ?>
                                    </p>
                                </div>
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200 rounded">
                                    <?= Security::e($th['status']) ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-xs text-slate-400 p-6 text-center">Belum mengikuti kelas pelatihan bersertifikat.</p>
                <?php endif; ?>
            </div>

            <!-- 3. Riwayat Diskusi Forum -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-comments text-slate-400"></i>
                        <span>Topik Diskusi Forum (<?= count($forumHistory) ?>)</span>
                    </h2>
                </div>

                <?php if (!empty($forumHistory)): ?>
                    <div class="divide-y divide-slate-100">
                        <?php foreach ($forumHistory as $fh): ?>
                            <div class="p-4 hover:bg-slate-50 transition flex items-center justify-between gap-3 text-xs">
                                <div>
                                    <h3 class="font-bold text-slate-900">
                                        <a href="<?= BASE_URL ?>/index.php?page=discussion-detail&id=<?= (int)$fh['id'] ?>" class="hover:text-[#2d3e50] transition">
                                            <?= Security::e($fh['title']) ?>
                                        </a>
                                    </h3>
                                    <p class="text-slate-500 mt-0.5">
                                        Kategori: <?= Security::e($fh['category']) ?> &bull; Tanggapan: <?= (int)$fh['reply_count'] ?>
                                    </p>
                                </div>
                                <span class="text-slate-400 text-[11px]">
                                    <?= date('d M Y', strtotime($fh['created_at'])) ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-xs text-slate-400 p-6 text-center">Belum pernah membuat topik di forum komunitas.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
