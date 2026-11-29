<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-10: ACCOUNT SETTINGS (REVISI DOSEN)
 * ============================================================================
 * Manajemen keamanan akun, preferensi notifikasi peramban, peminatan prodi,
 * dan pengaturan privasi data profil mahasiswa.
 */

$pageTitle = $pageTitle ?? 'Pengaturan Akun & Preferensi';
$user      = $user ?? [];
$activeTab = trim($_GET['tab'] ?? 'security');

require_once ROOT_PATH . '/views/layouts/header.php';
require_once ROOT_PATH . '/views/layouts/navbar.php';
require_once ROOT_PATH . '/views/layouts/alerts.php';
?>

<main class="flex-1 py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto space-y-6">
        
        <!-- Header Identitas Halaman -->
        <div class="space-y-1 pb-4 border-b border-slate-200">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                Pengaturan Akun &amp; Preferensi
            </h1>
            <p class="text-xs text-slate-500 leading-relaxed">
                Kelola kredensial keamanan kata sandi, izin notifikasi real-time, minat keilmuan, dan visibilitas profil Anda di Universitas Trunojoyo Madura.
            </p>
        </div>

        <!-- Tab Navigasi Pengaturan -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs">
            <a href="<?= BASE_URL ?>/index.php?page=settings&tab=security" 
               class="px-4 py-2 rounded-lg font-semibold transition whitespace-nowrap inline-flex items-center gap-2 <?= $activeTab === 'security' ? 'bg-[#2d3e50] text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                <i class="fa-solid fa-shield-halved text-xs"></i>
                <span>Keamanan &amp; Kata Sandi</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=settings&tab=notifications" 
               class="px-4 py-2 rounded-lg font-semibold transition whitespace-nowrap inline-flex items-center gap-2 <?= $activeTab === 'notifications' ? 'bg-[#2d3e50] text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                <i class="fa-solid fa-bell text-xs"></i>
                <span>Preferensi Notifikasi</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=settings&tab=interests" 
               class="px-4 py-2 rounded-lg font-semibold transition whitespace-nowrap inline-flex items-center gap-2 <?= $activeTab === 'interests' ? 'bg-[#2d3e50] text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                <i class="fa-solid fa-graduation-cap text-xs"></i>
                <span>Minat Akademik &amp; Karir</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=settings&tab=privacy" 
               class="px-4 py-2 rounded-lg font-semibold transition whitespace-nowrap inline-flex items-center gap-2 <?= $activeTab === 'privacy' ? 'bg-[#2d3e50] text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' ?>">
                <i class="fa-solid fa-user-lock text-xs"></i>
                <span>Privasi Profil</span>
            </a>
        </div>

        <?php if ($activeTab === 'security'): ?>
            <!-- TAB 1: UBAH KATA SANDI -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-sm font-bold text-slate-900">Perbarui Kata Sandi Akun</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pastikan kata sandi baru Anda menggunakan kombinasi karakter yang kuat.</p>
                </div>

                <form action="<?= BASE_URL ?>/index.php?page=settings" method="POST" class="space-y-4 max-w-lg">
                    <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                    <input type="hidden" name="action" value="change_password">

                    <div>
                        <label for="current_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                            Kata Sandi Saat Ini <span class="text-rose-500">*</span>
                        </label>
                        <input type="password" 
                               id="current_password" 
                               name="current_password" 
                               required 
                               autocomplete="current-password"
                               placeholder="Masukkan kata sandi lama Anda"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    </div>

                    <div>
                        <label for="new_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                            Kata Sandi Baru <span class="text-rose-500">*</span>
                        </label>
                        <input type="password" 
                               id="new_password" 
                               name="new_password" 
                               required 
                               autocomplete="new-password"
                               placeholder="Minimal 8 karakter"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    </div>

                    <div>
                        <label for="new_password_confirm" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                            Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span>
                        </label>
                        <input type="password" 
                               id="new_password_confirm" 
                               name="new_password_confirm" 
                               required 
                               autocomplete="new-password"
                               placeholder="Ketik ulang kata sandi baru"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                    </div>

                    <div class="pt-2">
                        <button type="submit" 
                                class="px-5 py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-xs font-semibold transition shadow-sm inline-flex items-center gap-2">
                            <i class="fa-solid fa-key text-xs"></i>
                            <span>Simpan Kata Sandi Baru</span>
                        </button>
                    </div>
                </form>
            </div>

        <?php elseif ($activeTab === 'notifications'): ?>
            <!-- TAB 2: PREFERENSI NOTIFIKASI -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
                <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Pengaturan Notifikasi Pintar</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Kelola saluran pemberitahuan balasan forum, jadwal kegiatan, dan pengingat evaluasi.</p>
                    </div>
                    <button type="button" 
                            id="btn-request-push"
                            onclick="requestWebPushPermission()"
                            class="px-3.5 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-lg text-xs font-semibold transition inline-flex items-center gap-2 self-start sm:self-auto">
                        <i class="fa-solid fa-bell-concierge"></i>
                        <span>Izinkan Notifikasi Peramban (Desktop)</span>
                    </button>
                </div>

                <form action="<?= BASE_URL ?>/index.php?page=settings" method="POST" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                    <input type="hidden" name="action" value="update_notifications">

                    <div class="space-y-3">
                        <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50/50 cursor-pointer transition select-none">
                            <input type="checkbox" name="notif_forum_replies" value="1" checked class="mt-1 h-4 w-4 text-slate-900 rounded border-slate-300">
                            <div>
                                <p class="text-xs font-bold text-slate-900">Notifikasi Balasan Diskusi Forum</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">Tampilkan pemberitahuan langsung saat teman membalas topik atau pertanyaan Anda di forum kampus.</p>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50/50 cursor-pointer transition select-none">
                            <input type="checkbox" name="notif_schedule_conflict" value="1" checked class="mt-1 h-4 w-4 text-slate-900 rounded border-slate-300">
                            <div>
                                <p class="text-xs font-bold text-slate-900">Peringatan Bentrok Jadwal Pelatihan &amp; Event</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">Kirimkan peringatan otomatis ketika Anda mendaftar kegiatan yang tanggalnya beririsan dengan agenda lain.</p>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50/50 cursor-pointer transition select-none">
                            <input type="checkbox" name="notif_evaluation_reminder" value="1" checked class="mt-1 h-4 w-4 text-slate-900 rounded border-slate-300">
                            <div>
                                <p class="text-xs font-bold text-slate-900">Pengingat Evaluasi Pasca Kegiatan (Klaim E-Sertifikat)</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">Munculkan banner pengingat agar Anda tidak lupa mengisi formulir evaluasi untuk mengunduh piagam kehadiran.</p>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50/50 cursor-pointer transition select-none">
                            <input type="checkbox" name="notif_scholarship_deadline" value="1" checked class="mt-1 h-4 w-4 text-slate-900 rounded border-slate-300">
                            <div>
                                <p class="text-xs font-bold text-slate-900">Peringatan Tenggat Waktu Beasiswa</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">Dapatkan notifikasi 7 hari sebelum penutupan program beasiswa yang Anda simpan di akun.</p>
                            </div>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" 
                                class="px-5 py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-xs font-semibold transition shadow-sm inline-flex items-center gap-2">
                            <i class="fa-solid fa-check text-xs"></i>
                            <span>Simpan Preferensi Notifikasi</span>
                        </button>
                    </div>
                </form>

                <script>
                function requestWebPushPermission() {
                    if (!('Notification' in window)) {
                        alert('Peramban Anda tidak mendukung fitur Web Notification API.');
                        return;
                    }
                    Notification.requestPermission().then(function(permission) {
                        if (permission === 'granted') {
                            alert('Izin notifikasi peramban berhasil diaktifkan! Anda akan menerima notifikasi balasan diskusi secara otomatis.');
                            new Notification('CampusConnect UTM', {
                                body: 'Notifikasi sistem berhasil tersambung ke peramban Anda.',
                                icon: '<?= BASE_URL ?>/assets/img/logo_campus_connect.png'
                            });
                        } else {
                            alert('Izin notifikasi ditolak oleh pengguna atau diblokir peramban.');
                        }
                    });
                }
                </script>
            </div>

        <?php elseif ($activeTab === 'interests'): ?>
            <!-- TAB 3: MINAT AKADEMIK & KARIR -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
                <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Kurasi Minat Keilmuan Program Studi</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Sesuaikan preferensi topik kegiatan agar beranda memprioritaskan agenda yang relevan.</p>
                    </div>
                    <a href="<?= BASE_URL ?>/index.php?page=onboarding" 
                       class="px-3.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-sliders text-slate-500 text-xs"></i>
                        <span>Buka Wizard Orientasi Peminatan</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-blue-600 block mb-1">Rumpun Jurusan Anda</span>
                        <p class="font-bold text-slate-900"><?= Security::e($user['prodi'] ?? 'Teknik Informatika') ?></p>
                        <p class="text-[11px] text-slate-500 mt-1"><?= Security::e($user['fakultas'] ?? 'Fakultas Teknik') ?> &bull; Universitas Trunojoyo Madura</p>
                    </div>
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 block mb-1">Status Keaktifan</span>
                        <p class="font-bold text-slate-900">Mahasiswa Aktif Terverifikasi</p>
                        <p class="text-[11px] text-slate-500 mt-1">NIM: <?= Security::e($user['nim'] ?? '230411100001') ?></p>
                    </div>
                </div>
            </div>

        <?php elseif ($activeTab === 'privacy'): ?>
            <!-- TAB 4: PRIVASI & VISIBILITAS PROFIL -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-sm font-bold text-slate-900">Pengaturan Privasi &amp; Akses Data Mahasiswa</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Tentukan bagaimana informasi profil Anda terlihat oleh rekan mahasiswa dan publik.</p>
                </div>

                <form action="<?= BASE_URL ?>/index.php?page=settings" method="POST" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
                    <input type="hidden" name="action" value="update_privacy">

                    <div class="space-y-3">
                        <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50/50 cursor-pointer transition select-none">
                            <input type="checkbox" name="show_email" value="1" checked class="mt-1 h-4 w-4 text-slate-900 rounded border-slate-300">
                            <div>
                                <p class="text-xs font-bold text-slate-900">Tampilkan Alamat Surel Kampus ke Sesama Mahasiswa</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">Memudahkan kolaborasi tim dalam kompetisi dan pengerjaan proyek akademik.</p>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50/50 cursor-pointer transition select-none">
                            <input type="checkbox" name="open_collaboration" value="1" checked class="mt-1 h-4 w-4 text-slate-900 rounded border-slate-300">
                            <div>
                                <p class="text-xs font-bold text-slate-900">Buka Status Kesiapan Anggota Tim Lomba / PKM</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">Profil Anda akan ditandai siap berkolaborasi dalam ajang kejuaraan mahasiswa nasional.</p>
                            </div>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" 
                                class="px-5 py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white rounded-lg text-xs font-semibold transition shadow-sm inline-flex items-center gap-2">
                            <i class="fa-solid fa-shield text-xs"></i>
                            <span>Simpan Pengaturan Privasi</span>
                        </button>
                    </div>
                </form>
            </div>
        <?php endif; ?>

    </div>
</main>

<?php require_once ROOT_PATH . '/views/layouts/footer.php'; ?>
