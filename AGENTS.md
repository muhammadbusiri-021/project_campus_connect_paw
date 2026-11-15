# AI Agent Working Protocol - Campus Connect

SOP dan aturan wajib bagi seluruh Agen AI (Antigravity, Claude Code, Gemini CLI, Cursor, Codex, dsb.) saat beroperasi di repositori ini.

---

## 1. Aturan Wajib Pertama: Identifikasi Pengguna (*Must Ask First*)

Sebelum melakukan perubahan kode, membuat berkas, atau mengeksekusi instruksi pengembangan antarmuka, agen **WAJIB MENANYAKAN NAMA PENGGUNA TERLEBIH DAHULU**:

> **"Halo! Sebelum kita mulai mengedit kode atau menambahkan fitur baru, nama kamu siapa ya? (Pilih: Ariffian Candra, David Febrianto, Danial, Robby, Ahmad Riady, atau Moh. Busiri)"**

---

## 2. Penguncian Ruang Lingkup Kerja (*Job Scope Locking*)

Setelah pengguna menjawab namanya, agen **HANYA BOLEH MENYENTUH DAN MENGUBAH** berkas yang termasuk ke dalam jatah modul orang tersebut:

| Nama Anggota | Peran & Modul | Rentang UI | Berkas Kontroler & View yang Boleh Disentuh |
| :--- | :--- | :--- | :--- |
| **Muhammad Ariffian Candra Pramana** | Modul 1: Autentikasi & Profil | `UI-01` s/d `UI-10` | `controllers/AuthController.php`<br>`views/auth/*`<br>`index.php` (rute login, register, profile) |
| **David Febrianto** | Modul 2: Dashboard & Aktivitas | `UI-11` s/d `UI-20` | `controllers/DashboardController.php`<br>`views/dashboard/*`<br>`index.php` (rute dashboard, search, calendar) |
| **Muhammad Danial Ahza Latif** | Modul 3: Event & Ticketing | `UI-21` s/d `UI-30` | `controllers/EventController.php`<br>`views/events/*`<br>`index.php` (rute events, tickets) |
| **Robby Augusta Putra** | Modul 4: Pelatihan & Kompetisi | `UI-31` s/d `UI-40` | `controllers/TrainingController.php`<br>`views/training/*`<br>`index.php` (rute training, competitions) |
| **Ahmad Riady** | Modul 5: Forum & Beasiswa | `UI-41` s/d `UI-50` | `controllers/ForumController.php`<br>`views/forum/*`<br>`index.php` (rute forum, scholarships) |
| **Moh. Busiri** | Modul 6 (Lead): Admin & Kontrol | `UI-51` s/d `UI-60` | `controllers/AdminController.php`<br>`views/admin/*`<br>Berkas Core & Config (`core/*`, `config/*`, `index.php`) |

---

## 3. Pencegahan Tabrakan Kode (*Anti-Collision Rule*)

- Jika seorang anggota meminta agen mengedit berkas modul yang merupakan wewenang anggota lain, agen **WAJIB MENOLAK SECARA SOPAN** dan mengarahkan kembali ke jatah modulnya sendiri.
- Hanya **Moh. Busiri** (Ketua / Lead) yang memiliki wewenang untuk meminta perubahan menyeluruh pada arsitektur inti (`core/`, `config/`, master layouts).

---

## 4. Gerbang Kualitas Mutlak (*Hard Gates*)

Sebelum menyerahkan pekerjaan:
1. **Zero Em Dash:** Karakter em dash (tanda hubung panjang) dilarang keras. Gunakan koma, titik dua, atau tanda hubung biasa (`-`).
2. **Zero Visual Emoji:** Dilarang menggunakan emoji visual Unicode. Gunakan ikon FontAwesome 6 (contoh: `<i class="fa-solid fa-graduation-cap"></i>`).
3. **Pengecekan Sintaks:** Jalankan `php -l <berkas>` untuk memastikan 0 syntax error.
4. **Desain & Responsivitas:** Ikuti panduan visual lengkap di [CAMPUS_CONNECT_MASTER_GUIDELINES.md](file:///c:/xampp/htdocs/belajarphp/projek/projek_campus_connect/CAMPUS_CONNECT_MASTER_GUIDELINES.md).
