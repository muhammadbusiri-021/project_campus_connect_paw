<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-55: MANAJEMEN DIREKTORI KEGIATAN & VERIFIKASI PUBLIKASI
 * ============================================================================
 * Modul 6: Moh. Busiri (Admin Dashboard & Control)
 * Standar Desain: Dicoding Dark Slate (#2d3e50).
 */
?>
<main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Breadcrumbs -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="<?= BASE_URL ?>/index.php?page=admin-dashboard" class="hover:text-slate-900 transition flex items-center gap-1.5 font-medium">
            <i class="fa-solid fa-gauge-high text-slate-400"></i>
            <span>Dashboard</span>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
        <span class="text-slate-800 font-semibold">Manajemen Event</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 border-b border-[#d0d7de] pb-6">
        <div class="min-w-0 flex-1">
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-200 rounded">
                    Agenda Kemahasiswaan
                </span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs text-slate-500">Universitas Trunojoyo Madura</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Manajemen Event Kampus
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 max-w-2xl leading-relaxed">
                Verifikasi publikasi agenda seminar, workshop di Graha Utama/aula fakultas, penetapan HTM pembayaran, dan pemantauan kuota pendaftar UTM.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 flex-shrink-0 self-start lg:self-center">
            <button type="button" 
                    onclick="document.getElementById('modalAddEvent').classList.toggle('hidden')"
                    class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-md border border-emerald-700/30 transition shadow-sm inline-flex items-center gap-2 whitespace-nowrap">
                <i class="fa-solid fa-plus text-emerald-100 text-[11px]"></i>
                <span>Tambah Agenda Baru</span>
            </button>
            <a href="<?= BASE_URL ?>/index.php?page=admin-event-verification" 
               class="px-4 py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-md border border-[#1e2b37] transition shadow-sm inline-flex items-center gap-2 whitespace-nowrap">
                <i class="fa-solid fa-qrcode text-slate-300 text-[11px]"></i>
                <span>Verifikasi Presensi</span>
            </a>
        </div>
    </div>

    <!-- Modal Form Tambah Event Baru (Cakupan Umum/Fakultas/Prodi & Pembayaran HTM) -->
    <div id="modalAddEvent" class="hidden mb-8 bg-white border-2 border-[#2d3e50]/20 rounded-2xl shadow-md p-6 sm:p-8 transition-all">
        <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-200">
            <div>
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200 rounded">
                    Formulir Agenda Baru
                </span>
                <h2 class="text-lg font-bold text-slate-900 mt-1">Publikasi Kegiatan / Seminar Kampus</h2>
                <p class="text-xs text-slate-500">Tentukan cakupan peserta (Umum, Fakultas, atau Prodi) dan tarif tiket (Gratis / HTM Berbayar).</p>
            </div>
            <button type="button" 
                    onclick="document.getElementById('modalAddEvent').classList.add('hidden')"
                    class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/index.php?page=admin-events" class="space-y-5">
            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
            <input type="hidden" name="action" value="create_event">

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                <div class="sm:col-span-8">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Judul Kegiatan *
                    </label>
                    <input type="text" name="title" required 
                           placeholder="Contoh: Seminar Nasional Rekayasa Kecerdasan Artifisial 2026"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <div class="sm:col-span-4">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Kategori Kegiatan *
                    </label>
                    <select name="category_id" required 
                            class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int)$cat['id'] ?>"><?= Security::e($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Cakupan Lingkup & Sasaran Peserta -->
                <div class="sm:col-span-4">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Cakupan Peserta (Scope) *
                    </label>
                    <select name="scope" id="eventScopeSelect"
                            class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                        <option value="umum">Umum (Seluruh UTM &amp; Terbuka Luar)</option>
                        <option value="fakultas">Khusus Fakultas</option>
                        <option value="prodi">Khusus Program Studi</option>
                    </select>
                </div>

                <div class="sm:col-span-4">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Target Fakultas
                    </label>
                    <input type="text" name="fakultas_target" placeholder="Contoh: Fakultas Teknik"
                           value="<?= Auth::isAdminFakultas() || Auth::isAdminProdi() ? Security::e(Auth::user()['fakultas'] ?? '') : '' ?>"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <div class="sm:col-span-4">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Target Program Studi
                    </label>
                    <input type="text" name="prodi_target" placeholder="Contoh: Teknik Informatika"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <!-- HTM Pembayaran & Kuota -->
                <div class="sm:col-span-4">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Biaya HTM Tiket (Rp) *
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-2.5 text-xs font-bold text-slate-400">Rp</span>
                        <input type="number" name="price" min="0" step="5000" value="0" required 
                               placeholder="0 = Gratis"
                               class="w-full pl-10 pr-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs font-bold text-slate-900 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    </div>
                    <span class="text-[10px] text-slate-400 mt-1 block">Isi 0 jika acara bebas biaya (Gratis).</span>
                </div>

                <div class="sm:col-span-4">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Kuota Peserta (Kursi) *
                    </label>
                    <input type="number" name="quota" min="1" value="100" required 
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs font-bold text-slate-900 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <div class="sm:col-span-4">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Narasumber / Pemateri Utama *
                    </label>
                    <input type="text" name="speaker" required placeholder="Nama dan Gelar Pemateri"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <!-- Waktu & Lokasi -->
                <div class="sm:col-span-4">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Waktu Mulai *
                    </label>
                    <input type="datetime-local" name="start_date" required 
                           value="<?= date('Y-m-d\TH:i', strtotime('+2 days 08:30')) ?>"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-900 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <div class="sm:col-span-4">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Waktu Selesai *
                    </label>
                    <input type="datetime-local" name="end_date" required 
                           value="<?= date('Y-m-d\TH:i', strtotime('+2 days 12:00')) ?>"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-900 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <div class="sm:col-span-4">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Lokasi Gedung / Ruangan *
                    </label>
                    <input type="text" name="location" required 
                           placeholder="Contoh: Gedung Graha Utama Rektorat UTM Lt. 3"
                           value="Gedung Graha Utama Rektorat UTM"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                </div>

                <div class="sm:col-span-12">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Deskripsi Lengkap Kegiatan *
                    </label>
                    <textarea name="description" rows="3" required 
                              placeholder="Uraikan latar belakang, topik bahasan seminar, fasilitas (snack, e-sertifikat), dan ketentuan pakaian peserta..."
                              class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition"></textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <button type="button" 
                        onclick="document.getElementById('modalAddEvent').classList.add('hidden')"
                        class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold rounded-lg transition">
                    Batal
                </button>
                <button type="submit" 
                        class="px-5 py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-bold uppercase tracking-wider rounded-lg transition shadow-sm inline-flex items-center gap-2">
                    <i class="fa-solid fa-paper-plane text-xs text-slate-300"></i>
                    <span>Terbitkan Agenda Acara</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm mb-6">
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <input type="hidden" name="page" value="admin-events">

            <div class="sm:col-span-6 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                <input type="text" name="q" value="<?= Security::e($search) ?>" 
                       placeholder="Cari judul event, narasumber, atau lokasi..." 
                       class="w-full pl-9 pr-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
            </div>

            <div class="sm:col-span-3">
                <select name="status" onchange="this.form.submit()" 
                        class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-700 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>Semua Status Publikasi</option>
                    <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Published (Tayang)</option>
                    <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <select name="category" onchange="this.form.submit()" 
                        class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-700 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    <option value="all">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['id'] ?>" <?= $category === (string)$cat['id'] ? 'selected' : '' ?>>
                            <?= Security::e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="sm:col-span-1">
                <button type="submit" 
                        class="w-full py-2 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Event -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5 min-w-[280px]">Nama Kegiatan</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[170px]">Jadwal &amp; Lokasi</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[140px]">Kuota Peserta</th>
                        <th class="px-5 py-3.5 whitespace-nowrap min-w-[110px]">Status</th>
                        <th class="px-5 py-3.5 text-right whitespace-nowrap min-w-[240px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <?php if (!empty($events)): ?>
                        <?php foreach ($events as $evt): 
                            $quota = (int)$evt['quota'];
                            $registered = (int)$evt['total_registered'];
                            $pct = $quota > 0 ? round(($registered / $quota) * 100) : 0;
                        ?>
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-1.5 mb-1 flex-wrap">
                                        <span class="px-1.5 py-0.5 text-[10px] font-bold uppercase bg-slate-100 text-slate-700 rounded">
                                            <?= Security::e($evt['category_name'] ?? 'Akademik') ?>
                                        </span>
                                        <?php 
                                            $evtScope = $evt['scope'] ?? 'umum';
                                            $priceVal = (float)($evt['price'] ?? 0);
                                        ?>
                                        <?php if ($evtScope === 'fakultas'): ?>
                                            <span class="px-1.5 py-0.5 text-[10px] font-bold uppercase bg-purple-50 text-purple-700 border border-purple-200 rounded">
                                                Fakultas: <?= Security::e($evt['fakultas_target'] ?? 'Internal') ?>
                                            </span>
                                        <?php elseif ($evtScope === 'prodi'): ?>
                                            <span class="px-1.5 py-0.5 text-[10px] font-bold uppercase bg-blue-50 text-blue-700 border border-blue-200 rounded">
                                                Prodi: <?= Security::e($evt['prodi_target'] ?? 'Jurusan') ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="px-1.5 py-0.5 text-[10px] font-bold uppercase bg-slate-100 text-slate-600 rounded">
                                                Umum
                                            </span>
                                        <?php endif; ?>

                                        <?php if ($priceVal > 0): ?>
                                            <span class="px-1.5 py-0.5 text-[10px] font-bold uppercase bg-amber-50 text-amber-700 border border-amber-200 rounded">
                                                HTM Rp <?= number_format($priceVal, 0, ',', '.') ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="px-1.5 py-0.5 text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 rounded">
                                                Gratis
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <h3 class="font-bold text-slate-900 text-sm">
                                        <a href="<?= BASE_URL ?>/index.php?page=event-detail&id=<?= (int)$evt['id'] ?>" class="hover:text-[#2d3e50] transition">
                                            <?= Security::e($evt['title']) ?>
                                        </a>
                                    </h3>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        Narasumber: <?= Security::e($evt['speaker']) ?>
                                    </p>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="font-semibold text-slate-800"><?= date('d M Y', strtotime($evt['start_date'])) ?></p>
                                    <p class="text-[11px] text-slate-500 mt-0.5 truncate max-w-[200px]">
                                        <?= Security::e($evt['location']) ?>
                                    </p>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="w-36">
                                        <div class="flex items-center justify-between text-[11px] mb-1">
                                            <span class="font-bold text-slate-800"><?= $registered ?> / <?= $quota ?></span>
                                            <span class="text-slate-400 font-semibold"><?= $pct ?>%</span>
                                        </div>
                                        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full bg-[#2d3e50] rounded-full transition-all" style="width: <?= min(100, $pct) ?>%"></div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <?php if ($evt['status'] === 'published'): ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded uppercase">
                                            Published
                                        </span>
                                    <?php elseif ($evt['status'] === 'draft'): ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200 rounded uppercase">
                                            Draft
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 rounded uppercase">
                                            Dibatalkan
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="<?= BASE_URL ?>/index.php?page=admin-event-verification&event_id=<?= (int)$evt['id'] ?>" 
                                           class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg text-xs font-semibold transition shadow-xs whitespace-nowrap inline-flex items-center gap-1.5">
                                            <i class="fa-solid fa-clipboard-check text-slate-400"></i>
                                            <span>Presensi (<?= (int)$evt['total_attended'] ?>)</span>
                                        </a>

                                        <form method="POST" action="<?= BASE_URL ?>/index.php?page=admin-events" class="inline m-0">
                                            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                                            <input type="hidden" name="action" value="update_event_status">
                                            <input type="hidden" name="event_id" value="<?= (int)$evt['id'] ?>">
                                            <input type="hidden" name="status" value="<?= $evt['status'] === 'published' ? 'draft' : 'published' ?>">
                                            <button type="submit" 
                                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition whitespace-nowrap inline-flex items-center gap-1.5 <?= $evt['status'] === 'published' ? 'bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200' ?>">
                                                <i class="fa-solid <?= $evt['status'] === 'published' ? 'fa-box-archive' : 'fa-globe' ?>"></i>
                                                <span><?= $evt['status'] === 'published' ? 'Tarik ke Draft' : 'Publikasikan' ?></span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-slate-400">
                                Tidak ada kegiatan yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
