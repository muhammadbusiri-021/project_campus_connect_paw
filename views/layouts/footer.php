<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - MASTER LAYOUT FOOTER (Refactored Minimalist)
 * ============================================================================
 * Footer minimalis, bersih, tanpa badge status visual atau penumpukan ikon.
 */
?>
<footer class="mt-auto bg-white border-t border-[#d0d7de] text-slate-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            
            <!-- Kolom 1: Profil Kampus & Logo Resmi -->
            <div class="md:col-span-2 space-y-3">
                <div class="flex items-center gap-2.5">
                    <img src="<?= BASE_URL ?>/assets/img/logo_campus_connect.png" alt="Campus Connect Logo" class="h-8 w-auto object-contain">
                    <div class="flex flex-col">
                        <span class="text-base font-extrabold text-slate-900 tracking-tight leading-none">
                            CampusConnect
                        </span>
                        <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider mt-0.5">
                            Universitas Trunojoyo Madura
                        </span>
                    </div>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed max-w-sm">
                    Platform ekosistem kemahasiswaan terpadu Universitas Trunojoyo Madura (UTM). Menghubungkan seluruh civitas akademika dari 7 fakultas dalam agenda kegiatan, pelatihan bersertifikat, dan direktori kompetisi kampus.
                </p>
                <div class="pt-1 text-[11px] text-slate-400 space-y-1">
                    <p><i class="fa-solid fa-location-dot mr-1.5 text-slate-400"></i> Jl. Raya Telang, PO. Box 2 Kamal, Bangkalan, Madura, Jawa Timur 69162</p>
                    <p><i class="fa-solid fa-envelope mr-1.5 text-slate-400"></i> kemahasiswaan@trunojoyo.ac.id</p>
                </div>
            </div>

            <!-- Kolom 2: Navigasi Modul (Murni Teks) -->
            <div class="space-y-2.5">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-800">
                    Layanan
                </h4>
                <ul class="space-y-2 text-xs">
                    <li>
                        <a href="<?= BASE_URL ?>/index.php?page=events" class="hover:text-slate-900 transition">
                            Event Kampus
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASE_URL ?>/index.php?page=training" class="hover:text-slate-900 transition">
                            Pelatihan Bersertifikat
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASE_URL ?>/index.php?page=competitions" class="hover:text-slate-900 transition">
                            Kompetisi Prestasi
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASE_URL ?>/index.php?page=forum" class="hover:text-slate-900 transition">
                            Forum Komunitas
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASE_URL ?>/index.php?page=scholarships" class="hover:text-slate-900 transition">
                            Direktori Beasiswa
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Kolom 3: Informasi & Kontak -->
            <div class="space-y-2.5">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-800">
                    Bantuan
                </h4>
                <ul class="space-y-2 text-xs">
                    <li>
                        <a href="<?= BASE_URL ?>/index.php?page=help_center" class="hover:text-slate-900 transition">
                            Pusat Bantuan
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASE_URL ?>/index.php?page=help_center" class="hover:text-slate-900 transition">
                            Syarat & Ketentuan
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASE_URL ?>/index.php?page=help_center" class="hover:text-slate-900 transition">
                            Kebijakan Privasi
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <div class="mt-8 pt-6 border-t border-[#d0d7de] flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
            <p>
                &copy; <?= date('Y') ?> CampusConnect Universitas Trunojoyo Madura. Hak cipta dilindungi.
            </p>
            <p class="text-[11px] text-slate-400">
                Portal Ekosistem Kemahasiswaan &amp; Prestasi UTM
            </p>
        </div>
    </div>
</footer>

</body>
</html>
