# Panduan Impor Basis Data Campus Connect

Berkas SQL: `campus_connect.sql`
Sistem Basis Data: MySQL / MariaDB (InnoDB, Charset: `utf8mb4`, Collation: `utf8mb4_unicode_ci`)
Target Kampus: Universitas Trunojoyo Madura (UTM)

---

## Cara Impor Cepat (Pilih Salah Satu Cara)

### Cara 1: Menggunakan phpMyAdmin (Paling Mudah)
1. Buka XAMPP Control Panel, pastikan modul **Apache** dan **MySQL** berstatus **Running**.
2. Buka peramban dan kunjungi: `http://localhost/phpmyadmin`.
3. Klik tab **Import** (atau buat database baru bernama `campus_connect` terlebih dahulu).
4. Klik tombol **Choose File** / **Pilih Berkas**, lalu arahkan ke:
   `database/campus_connect.sql`
5. Gulir ke bawah dan klik tombol **Import** / **Kirim**.
6. Selesai. Seluruh 15 tabel dan data seeder resmi 7 fakultas UTM siap digunakan.

---

### Cara 2: Menggunakan Terminal / Command Prompt
Jalankan perintah berikut di PowerShell atau Command Prompt:
```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS campus_connect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root campus_connect < database/campus_connect.sql
```

---

## Akun Percobaan (Demo Credentials)

| Peran | Nama | Identitas (NIM / Email) | Kata Sandi | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | Administrator Kemahasiswaan | `admin@kampus.ac.id` | `admin123` | Akses penuh dashboard admin & verifikasi tiket |
| **Admin** | Moh. Busiri | `busiri@student.trunojoyo.ac.id` | `admin123` | Lead developer & admin sistem |
| **Mahasiswa** | Muhammad Ariffian Candra Pramana | `candra@mhs.kampus.ac.id` (NIM: `230411100002`) | `password123` | Modul 1 (Teknik Informatika - FT) |
| **Mahasiswa** | David Febrianto | `david@mhs.kampus.ac.id` (NIM: `230411100003`) | `password123` | Modul 2 (Sistem Informasi - FT) |
| **Mahasiswa** | Muhammad Danial Ahza Latif | `danil@mhs.kampus.ac.id` (NIM: `230411100004`) | `password123` | Modul 3 (Teknik Industri - FT) |
| **Mahasiswa** | Robby Augusta Putra | `robi@mhs.kampus.ac.id` (NIM: `230411100005`) | `password123` | Modul 4 (Teknik Mekatronika - FT) |
| **Mahasiswa** | Ahmad Riady | `riadi@mhs.kampus.ac.id` (NIM: `230211100006`) | `password123` | Modul 5 (Manajemen - FEB) |
| **Mahasiswa** | Siti Nurhaliza | `siti@mhs.kampus.ac.id` (NIM: `230111100007`) | `password123` | Fakultas Hukum (FH) |
| **Mahasiswa** | Ahmad Baihaqi | `baihaqi@mhs.kampus.ac.id` (NIM: `230311100008`) | `password123` | Fakultas Pertanian (Faperta) |
| **Mahasiswa** | Dewi Sartika | `dewi@mhs.kampus.ac.id` (NIM: `230511100009`) | `password123` | FISIB |
| **Mahasiswa** | Fajar Pratama | `fajar@mhs.kampus.ac.id` (NIM: `230611100010`) | `password123` | FKIP |
| **Mahasiswa** | Nurul Aini | `nurul@mhs.kampus.ac.id` (NIM: `230711100011`) | `password123` | Fakultas Keislaman (FIK) |
