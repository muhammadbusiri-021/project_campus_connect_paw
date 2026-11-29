<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - UI-26: FORMULIR PENDAFTARAN PESERTA ACARA
 * ============================================================================
 * Formulir registrasi terverifikasi dengan konfirmasi data akademik mahasiswa.
 */

$startDate = strtotime($event['start_date']);
$price = (float)$event['price'];
$isFree = ($price <= 0);
?>
<main class="flex-1 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <div class="mb-6">
        <a href="<?= BASE_URL ?>/index.php?page=event-detail&id=<?= $event['id'] ?>" 
           class="text-xs text-slate-500 hover:text-slate-900 transition inline-flex items-center gap-1.5 font-medium">
            <i class="fa-solid fa-arrow-left text-[11px]"></i>
            <span>Kembali ke Detail Kegiatan</span>
        </a>
    </div>

    <!-- Kotak Formulir Registrasi -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        
        <!-- Header Formulir -->
        <div class="bg-[#2d3e50] text-white p-6 sm:p-8">
            <span class="text-xs font-mono uppercase tracking-widest text-slate-400 block mb-1">
                Formulir Pendaftaran Tiket
            </span>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight">
                <?= Security::e($event['title']) ?>
            </h1>
            <p class="text-xs text-slate-400 mt-2 flex items-center gap-3">
                <span><i class="fa-regular fa-calendar mr-1"></i><?= date('d F Y', $startDate) ?></span>
                <span>&bull;</span>
                <span><i class="fa-solid fa-location-dot mr-1"></i><?= Security::e($event['location']) ?></span>
            </p>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/index.php?page=event-register&id=<?= $event['id'] ?>" class="p-6 sm:p-8 space-y-6">
            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
            <input type="hidden" name="event_id" value="<?= $event['id'] ?>">

            <div class="border-b border-slate-100 pb-4 mb-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900">
                    Konfirmasi Identitas Peserta Mahasiswa
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Data berikut ditarik langsung dari profil akademik terverifikasi Anda.
                </p>
            </div>

            <!-- Identitas Terkunci (Read-Only) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Nama Lengkap Mahasiswa
                    </label>
                    <input type="text" 
                           value="<?= Security::e($user['name'] ?? '') ?>" 
                           readonly 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-900 cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Nomor Induk Mahasiswa (NIM)
                    </label>
                    <input type="text" 
                           value="<?= Security::e($user['nim'] ?? '-') ?>" 
                           readonly 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-mono font-medium text-slate-900 cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Email Resmi Kampus
                    </label>
                    <input type="email" 
                           value="<?= Security::e($user['email'] ?? '') ?>" 
                           readonly 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-900 cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Program Studi & Fakultas
                    </label>
                    <input type="text" 
                           value="<?= Security::e(($profile['prodi'] ?? '-') . ' / ' . ($profile['fakultas'] ?? '-')) ?>" 
                           readonly 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-900 cursor-not-allowed">
                </div>
            </div>

            <!-- Ringkasan Ketentuan Tiket & Pembayaran (HTM) -->
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 text-xs text-slate-600 space-y-2">
                <div class="flex items-center justify-between">
                    <span>Biaya Tiket Kegiatan (HTM):</span>
                    <span class="font-bold <?= $isFree ? 'text-emerald-700' : 'text-slate-900 text-sm' ?>"><?= $isFree ? 'Gratis' : ('Rp ' . number_format($price, 0, ',', '.')) ?></span>
                </div>
                <div class="flex items-center justify-between">
                    <span>Sisa Kuota Kursi:</span>
                    <span class="font-medium text-slate-900"><?= (int)$event['quota'] - (int)$event['registered_count'] ?> Kursi Tersedia</span>
                </div>
                <div class="flex items-center justify-between">
                    <span>Lingkup Kegiatan:</span>
                    <span class="px-2 py-0.5 rounded font-bold uppercase text-[10px] <?= ($event['scope'] ?? 'umum') === 'umum' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' ?>">
                        <?= Security::e(strtoupper($event['scope'] ?? 'umum')) ?>
                    </span>
                </div>
            </div>

            <?php if (!$isFree): ?>
                <!-- Panel Instruksi Pembayaran HTM -->
                <div class="p-5 rounded-xl bg-amber-50/70 border border-amber-200 text-xs space-y-3">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-amber-200 text-amber-900 flex items-center justify-center font-bold text-xs">
                            <i class="fa-solid fa-receipt"></i>
                        </div>
                        <div>
                            <p class="font-bold text-slate-900">Petunjuk Pembayaran HTM Resmi</p>
                            <p class="text-[11px] text-slate-500">Silakan lakukan transfer sesuai nominal HTM ke rekening virtual mitra UTM</p>
                        </div>
                    </div>

                    <div class="p-3 bg-white rounded-lg border border-amber-200 font-mono space-y-1">
                        <p class="text-[11px] text-slate-500 font-sans">Bank Mitra: <strong class="text-slate-800">BNI Virtual Account (VA)</strong></p>
                        <p class="text-sm font-bold text-slate-900">988-0023-0411-1001</p>
                        <p class="text-[11px] text-slate-500 font-sans">Atas Nama: <strong class="text-slate-800">Kemahasiswaan Universitas Trunojoyo Madura</strong></p>
                        <p class="text-[11px] text-amber-700 font-sans font-semibold pt-1">Total Tagihan: Rp <?= number_format($price, 0, ',', '.') ?></p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Tautan / URL Bukti Transfer Pembayaran <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               name="payment_proof" 
                               required 
                               placeholder="Contoh: transfers/struk-bni-<?= time() ?>.jpg atau https://..."
                               class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 focus:ring-2 focus:ring-[#2d3e50]/20 focus:border-[#2d3e50] outline-none transition">
                        <p class="text-[10px] text-slate-400 mt-1">Unggah bukti setor/transfer bank untuk validasi e-tiket Anda.</p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Persetujuan Peserta -->
            <div class="pt-2">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" required class="mt-1 w-4 h-4 rounded text-slate-900 border-slate-300 focus:ring-slate-900">
                    <span class="text-xs text-slate-600 leading-relaxed">
                        Saya menyatakan data di atas benar, berkomitmen untuk hadir tepat waktu, dan memahami bahwa e-tiket wajib ditunjukkan saat presensi di lokasi.
                    </span>
                </label>
            </div>

            <!-- Tombol Konfirmasi -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="<?= BASE_URL ?>/index.php?page=event-detail&id=<?= $event['id'] ?>" 
                   class="px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition">
                    Batal
                </a>
                <button type="submit" 
                        class="px-5 py-2.5 bg-[#2d3e50] hover:bg-[#1e2b37] text-white text-xs font-semibold rounded-lg transition shadow-sm inline-flex items-center gap-2">
                    <i class="fa-solid fa-check text-slate-300"></i>
                    <span><?= $isFree ? 'Konfirmasi & Terbitkan Tiket' : 'Konfirmasi Pendaftaran & Bayar' ?></span>
                </button>
            </div>
        </form>

    </div>

</main>
