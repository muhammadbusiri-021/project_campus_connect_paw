<?php
declare(strict_types=1);

/**
 * UI-43: Formulir Pembuatan Topik Diskusi Baru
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
        <span class="text-slate-800 font-medium">Buat Topik Baru</span>
    </nav>

    <div class="mb-6">
        <div class="flex items-center gap-2 mb-1">
            <span class="px-2.5 py-0.5 text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 rounded-full">
                Formulir Diskusi
            </span>
            <span class="text-xs text-slate-400">Modul 5 &bull; UI-43</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
            Buat Topik Diskusi Baru
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Mulai percakapan akademik, bentuk tim kompetisi, atau bagikan pertanyaan seputar perkuliahan
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Formulir Input -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-7 shadow-sm">
                <form method="POST" action="<?= BASE_URL ?>/index.php?page=create-discussion">
                    <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">

                    <!-- Kategori Diskusi -->
                    <div class="mb-5">
                        <label for="category" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Kategori Diskusi <span class="text-rose-500">*</span>
                        </label>
                        <select id="category" name="category" required 
                                class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <option value="">Pilih Kategori Bahasan...</option>
                            <option value="Akademik">Akademik (Tugas Kuliah, Silabus, Dosen)</option>
                            <option value="Kompetisi">Kompetisi (Pencarian Tim, Hackathon, Lomba)</option>
                            <option value="Karir & Magang">Karir & Magang (MSIB, BUMN, Lowongan Kerja)</option>
                            <option value="Teknologi">Teknologi (Programming, Desain, Riset Sains)</option>
                            <option value="Organisasi">Organisasi (BEM, Himpunan, Unit Kegiatan)</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <!-- Judul Topik -->
                    <div class="mb-5">
                        <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Judul Topik Diskusi <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="title" name="title" required minlength="5" maxlength="200"
                               placeholder="Contoh: Mencari Anggota Tim UI/UX untuk Gemastik 2026" 
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        <p class="text-[11px] text-slate-400 mt-1">
                            Minimal 5 karakter, ringkas dan menggambarkan inti pembicaraan.
                        </p>
                    </div>

                    <!-- Konten Diskusi -->
                    <div class="mb-6">
                        <label for="content" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Isi Penjelasan Diskusi <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="content" name="content" rows="8" required minlength="15"
                                  placeholder="Jelaskan rincian latar belakang masalah, kriteria rekan yang dicari, atau pertanyaan spesifik yang ingin dibahas..." 
                                  class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition leading-relaxed"></textarea>
                        <p class="text-[11px] text-slate-400 mt-1">
                            Minimal 15 karakter. Anda dapat menyertakan tautan repository atau dokumen pendukung.
                        </p>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="pt-5 border-t border-slate-100 flex items-center justify-between">
                        <a href="<?= BASE_URL ?>/index.php?page=forum" 
                           class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-medium rounded-lg transition">
                            Batal
                        </a>
                        <button type="submit" 
                                class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition shadow-sm inline-flex items-center gap-2">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Terbitkan Topik</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar Panduan -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100 flex items-center gap-2">
                    <i class="fa-solid fa-lightbulb text-amber-500"></i>
                    <span>Panduan Menulis Topik</span>
                </h3>
                <ul class="mt-3 space-y-3 text-xs text-slate-600">
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-blue-600 mt-0.5 flex-shrink-0 text-[11px]"></i>
                        <span><strong>Spesifik pada Judul:</strong> Cantumkan nama kegiatan, mata kuliah, atau teknologi terkait.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-blue-600 mt-0.5 flex-shrink-0 text-[11px]"></i>
                        <span><strong>Sertakan Konteks:</strong> Jelaskan apa yang telah Anda coba atau hasil yang diharapkan.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-blue-600 mt-0.5 flex-shrink-0 text-[11px]"></i>
                        <span><strong>Pilih Kategori Tepat:</strong> Kategori yang sesuai membantu rekan mahasiswa lain menemukan topik Anda lebih cepat.</span>
                    </li>
                </ul>
            </div>

            <div class="bg-slate-50 rounded-xl border border-slate-200 p-5 text-xs text-slate-600">
                <p class="font-semibold text-slate-800 mb-1">Catatan Keamanan Kampus</p>
                <p class="leading-relaxed text-slate-500">
                    Dilarang mencantumkan nomor telepon pribadi terbuka, kata sandi, atau data sensitif akademik pada teks publik forum.
                </p>
            </div>
        </div>
    </div>
</main>
