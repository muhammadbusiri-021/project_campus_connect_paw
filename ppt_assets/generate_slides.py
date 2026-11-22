import os
import subprocess

OUTPUT_DIR = r"c:\xampp\htdocs\belajarphp\projek\projek_campus_connect\ppt_assets"
EDGE_PATH = r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe"

# ==============================================================================
# 1. USE CASE DIAGRAM HTML
# ==============================================================================
html_use_case = """<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif; }
  body { width: 1920px; height: 1080px; background: #ffffff; padding: 50px 70px; position: relative; overflow: hidden; }
  
  /* Top accent bar */
  .accent-bar { display: flex; width: 90px; height: 6px; border-radius: 3px; overflow: hidden; margin-bottom: 20px; }
  .accent-1 { flex: 1; background: #0d9488; }
  .accent-2 { flex: 1; background: #f97316; }
  
  .slide-header { margin-bottom: 25px; }
  .slide-title { font-size: 34px; font-weight: 800; color: #0f172a; letter-spacing: -0.5px; }
  .slide-subtitle { font-size: 16px; color: #64748b; margin-top: 5px; font-weight: 500; }
  
  /* Layout Grid */
  .diagram-container {
    display: grid;
    grid-template-columns: 240px 1fr 260px;
    gap: 30px;
    height: 820px;
    align-items: stretch;
  }
  
  /* Actor Column */
  .actor-column {
    display: flex;
    flex-direction: column;
    justify-content: space-around;
    padding: 20px 0;
  }
  
  .actor-card {
    background: #f8fafc;
    border: 2px solid #e2e8f0;
    border-radius: 16px;
    padding: 20px 15px;
    text-align: center;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
  }
  .actor-card.primary { border-color: #0284c7; background: #f0f9ff; }
  .actor-card.secondary { border-color: #0d9488; background: #f0fdfa; }
  .actor-card.admin { border-color: #2d3e50; background: #f8fafc; }
  
  .actor-icon {
    width: 60px;
    height: 60px;
    margin: 0 auto 10px auto;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
  }
  .actor-title { font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 4px; }
  .actor-desc { font-size: 11px; color: #64748b; line-height: 1.4; }
  
  /* System Boundary Box */
  .system-box {
    background: #ffffff;
    border: 2.5px dashed #94a3b8;
    border-radius: 24px;
    padding: 25px 35px;
    position: relative;
    display: flex;
    flex-direction: column;
  }
  .system-title-badge {
    position: absolute;
    top: -15px;
    left: 40px;
    background: #2d3e50;
    color: #ffffff;
    font-size: 13px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 6px 18px;
    border-radius: 20px;
  }
  
  /* Use Cases Grid inside Boundary */
  .usecases-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    grid-gap: 16px;
    margin-top: 15px;
    flex: 1;
    align-content: center;
  }
  
  .usecase-oval {
    background: #f8fafc;
    border: 2px solid #cbd5e1;
    border-radius: 50px;
    padding: 14px 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    font-size: 13px;
    font-weight: 700;
    color: #1e293b;
    box-shadow: 0 2px 4px rgba(0,0,0,0.03);
    min-height: 60px;
    line-height: 1.3;
  }
  .usecase-oval.mhs { border-color: #38bdf8; background: #f0f9ff; color: #0369a1; }
  .usecase-oval.shared { border-color: #818cf8; background: #eef2ff; color: #4338ca; }
  .usecase-oval.adm { border-color: #94a3b8; background: #f1f5f9; color: #334155; }
  .usecase-oval.utm-special { border-color: #f59e0b; background: #fffbeb; color: #b45309; border-width: 2.5px; }

  /* Footer */
  .slide-footer {
    position: absolute;
    bottom: 25px;
    left: 70px;
    right: 70px;
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #94a3b8;
    font-weight: 600;
  }
</style>
</head>
<body>

  <div class="accent-bar">
    <div class="accent-1"></div>
    <div class="accent-2"></div>
  </div>

  <div class="slide-header">
    <h1 class="slide-title">Diagram Use Case Sistem Campus Connect UTM</h1>
    <p class="slide-subtitle">Pemodelan Kebutuhan Fungsional &amp; Relasi Hak Akses 4 Kategori Aktor di Universitas Trunojoyo Madura</p>
  </div>

  <div class="diagram-container">
    
    <!-- LEFT ACTORS -->
    <div class="actor-column">
      <div class="actor-card">
        <div class="actor-icon" style="background:#e0f2fe; color:#0284c7;">
          <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <div class="actor-title">Tamu / Publik</div>
        <div class="actor-desc">Akses publik, beranda info UTM, dan registrasi akun mahasiswa.</div>
      </div>

      <div class="actor-card primary">
        <div class="actor-icon" style="background:#0284c7; color:#ffffff;">
          <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        </div>
        <div class="actor-title">Mahasiswa UTM</div>
        <div class="actor-desc">Terikat NIM &amp; Jurusan. Reguler, KIP-K, Prestasi, dan Pengurus HIMA.</div>
      </div>
    </div>

    <!-- CENTER SYSTEM BOUNDARY -->
    <div class="system-box">
      <div class="system-title-badge">Sistem Campus Connect UTM (Batas Sistem Web)</div>
      
      <div class="usecases-grid">
        <!-- Row 1 -->
        <div class="usecase-oval shared">Akses Beranda &amp; Agenda Terbuka UTM</div>
        <div class="usecase-oval mhs">Registrasi Akun (Validasi NIM &amp; Jurusan)</div>
        <div class="usecase-oval shared">Login &amp; Keamanan Sesi CSRF</div>

        <!-- Row 2 -->
        <div class="usecase-oval mhs">Jelajahi &amp; Daftar Event Kampus</div>
        <div class="usecase-oval mhs">Unduh E-Ticket Digital &amp; QR Code</div>
        <div class="usecase-oval utm-special">Pengajuan Penghargaan / Prestasi Jurusan</div>

        <!-- Row 3 -->
        <div class="usecase-oval utm-special">Pendaftaran Beasiswa &amp; Pantau Status Tahapan</div>
        <div class="usecase-oval mhs">Akses Silabus &amp; Modul Pelatihan</div>
        <div class="usecase-oval utm-special">Lihat Galeri Foto Dokumentasi Kegiatan</div>

        <!-- Row 4 -->
        <div class="usecase-oval mhs">Partisipasi Forum Diskusi &amp; Ormawa</div>
        <div class="usecase-oval adm">Verifikasi Usulan Penghargaan Prodi</div>
        <div class="usecase-oval adm">Kelola Modul &amp; Peserta Pelatihan</div>

        <!-- Row 5 -->
        <div class="usecase-oval adm">Verifikasi Tiket Presensi Graha Utama</div>
        <div class="usecase-oval utm-special">Upload &amp; Kelola Galeri Dokumentasi</div>
        <div class="usecase-oval adm">Update Status Tahapan Seleksi Beasiswa</div>

        <!-- Row 6 -->
        <div class="usecase-oval adm">Kelola Master Jurusan &amp; Pengguna</div>
        <div class="usecase-oval adm">Approval Publikasi Agenda Kegiatan</div>
        <div class="usecase-oval adm">Ekspor Laporan Resmi &amp; Audit Log</div>
      </div>
    </div>

    <!-- RIGHT ACTORS -->
    <div class="actor-column">
      <div class="actor-card secondary">
        <div class="actor-icon" style="background:#0d9488; color:#ffffff;">
          <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="actor-title">Admin Jurusan / Ormawa</div>
        <div class="actor-desc">Verifikator penghargaan prodi dan pengelola pelatihan himpunan.</div>
      </div>

      <div class="actor-card admin">
        <div class="actor-icon" style="background:#2d3e50; color:#ffffff;">
          <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <div class="actor-title">Admin Kemahasiswaan</div>
        <div class="actor-desc">Super Admin Rektorat. Presensi tiket, master jurusan, beasiswa, dan galeri.</div>
      </div>
    </div>

  </div>

  <div class="slide-footer">
    <span>Campus Connect UTM | Pemrograman Aplikasi Web (PHP &amp; MySQL)</span>
    <span>UML 2.5 Standard Use Case Specification &bull; 4 Kategori Aktor Terintegrasi</span>
  </div>

</body>
</html>
"""

# ==============================================================================
# 2. SLIDE 16: DATABASE MODUL USER, PROFIL & MASTER JURUSAN (REVISI TABEL JURUSAN)
# ==============================================================================
html_slide_16 = """<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', -apple-system, sans-serif; }
  body { width: 1920px; height: 1080px; background: #ffffff; padding: 50px 70px; position: relative; overflow: hidden; }
  
  .accent-bar { display: flex; width: 90px; height: 6px; border-radius: 3px; overflow: hidden; margin-bottom: 20px; }
  .accent-1 { flex: 1; background: #0d9488; }
  .accent-2 { flex: 1; background: #f97316; }
  
  .slide-header { margin-bottom: 35px; }
  .slide-title { font-size: 34px; font-weight: 800; color: #0f172a; }
  .slide-subtitle { font-size: 16px; color: #64748b; margin-top: 5px; }
  
  .canvas {
    position: relative;
    width: 100%;
    height: 780px;
    background: #fafafa;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 30px;
  }
  
  /* DB Table Card */
  .db-table {
    position: absolute;
    width: 370px;
    background: #ffffff;
    border: 2px solid #0284c7;
    border-radius: 14px;
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.07);
    overflow: hidden;
  }
  .db-header {
    background: #0284c7;
    color: #ffffff;
    padding: 12px 16px;
    font-size: 14px;
    font-weight: 800;
    letter-spacing: 0.5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .db-table.dept { border-color: #0d9488; }
  .db-table.dept .db-header { background: #0d9488; }
  
  .db-rows { padding: 12px 16px; font-size: 13px; }
  .db-row { display: flex; justify-content: space-between; padding: 4px 0; border-bottom: 1px solid #f1f5f9; }
  .db-row:last-child { border-bottom: none; }
  .col-name { font-weight: 600; color: #1e293b; display: flex; align-items: center; gap: 6px; }
  .col-type { font-family: monospace; font-size: 12px; color: #64748b; font-weight: 600; }
  
  .key-badge {
    font-size: 10px;
    font-weight: 800;
    padding: 1px 5px;
    border-radius: 4px;
    display: inline-block;
  }
  .key-pk { background: #fee2e2; color: #b91c1c; }
  .key-fk { background: #dbeafe; color: #1d4ed8; }
  .key-u  { background: #fef3c7; color: #b45309; }
  
  /* Relation lines & pill */
  .relation-badge {
    position: absolute;
    background: #0284c7;
    color: white;
    font-size: 12px;
    font-weight: 800;
    padding: 4px 10px;
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    z-index: 10;
  }
  .relation-badge.green { background: #0d9488; }

  /* Legend Box */
  .legend-box {
    position: absolute;
    bottom: 30px;
    left: 40px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    padding: 18px 24px;
    width: 480px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
  }
  .legend-title { font-size: 13px; font-weight: 800; color: #0f172a; margin-bottom: 8px; text-transform: uppercase; }
  .legend-item { font-size: 12px; color: #475569; margin-bottom: 6px; line-height: 1.4; }
  
  .slide-footer {
    position: absolute;
    bottom: 25px;
    left: 70px;
    right: 70px;
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #94a3b8;
    font-weight: 600;
  }
</style>
</head>
<body>

  <div class="accent-bar">
    <div class="accent-1"></div>
    <div class="accent-2"></div>
  </div>

  <div class="slide-header">
    <h1 class="slide-title">Desain Database: Modul User, Profil &amp; Master Jurusan UTM</h1>
    <p class="slide-subtitle">Kardinalitas 1:N (Jurusan ke Mahasiswa), 1:1 (Users ke Profiles) &bull; Standar Normalisasi 3NF</p>
  </div>

  <div class="canvas">
    
    <!-- SVG CONNECTORS -->
    <svg style="position:absolute; width:100%; height:100%; top:0; left:0; pointer-events:none;">
      <!-- Jurusan to Profiles (Green) -->
      <path d="M 410 180 L 610 180" stroke="#0d9488" stroke-width="3" fill="none" stroke-dasharray="0" />
      
      <!-- Users to Profiles (Blue) -->
      <path d="M 980 200 L 1180 200" stroke="#0284c7" stroke-width="3" fill="none" />
      
      <!-- Users to Password Resets (Blue) -->
      <path d="M 800 395 L 800 500 L 1180 500" stroke="#0284c7" stroke-width="3" fill="none" />
    </svg>

    <!-- Table 1: DEPARTMENTS (MASTER JURUSAN) -->
    <div class="db-table dept" style="top: 40px; left: 40px;">
      <div class="db-header">
        <span>DEPARTMENTS (Master Jurusan UTM)</span>
      </div>
      <div class="db-rows">
        <div class="db-row"><div class="col-name"><span class="key-badge key-pk">PK</span> id</div><div class="col-type">INT (Auto Inc)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-u">U</span> kode_jurusan</div><div class="col-type">VARCHAR(10)</div></div>
        <div class="db-row"><div class="col-name">nama_jurusan</div><div class="col-type">VARCHAR(100)</div></div>
        <div class="db-row"><div class="col-name">fakultas</div><div class="col-type">VARCHAR(100)</div></div>
        <div class="db-row"><div class="col-name">jenjang</div><div class="col-type">ENUM('S1','D3')</div></div>
      </div>
    </div>

    <!-- Relation Badge 1:N Dept to Profile -->
    <div class="relation-badge green" style="top: 167px; left: 485px;">1 : N</div>

    <!-- Table 2: USERS (MASTER PENGGUNA) -->
    <div class="db-table" style="top: 40px; left: 610px;">
      <div class="db-header">
        <span>USERS (Master Pengguna)</span>
      </div>
      <div class="db-rows">
        <div class="db-row"><div class="col-name"><span class="key-badge key-pk">PK</span> id</div><div class="col-type">INT (Auto Inc)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-u">U</span> email</div><div class="col-type">VARCHAR(120)</div></div>
        <div class="db-row"><div class="col-name">password_hash</div><div class="col-type">VARCHAR(255)</div></div>
        <div class="db-row"><div class="col-name">role</div><div class="col-type">ENUM('admin','mhs')</div></div>
        <div class="db-row"><div class="col-name">status</div><div class="col-type">ENUM('active','...')</div></div>
        <div class="db-row"><div class="col-name">created_at</div><div class="col-type">TIMESTAMP</div></div>
      </div>
    </div>

    <!-- Relation Badge 1:1 Users to Profile -->
    <div class="relation-badge" style="top: 187px; left: 1060px;">1 : 1</div>

    <!-- Table 3: USER_PROFILES (DETAIL MAHASISWA & JURUSAN) -->
    <div class="db-table" style="top: 40px; left: 1180px; width: 420px; border-color: #0284c7;">
      <div class="db-header">
        <span>USER_PROFILES (Detail Mahasiswa)</span>
      </div>
      <div class="db-rows">
        <div class="db-row"><div class="col-name"><span class="key-badge key-pk">PK</span> id</div><div class="col-type">INT (Auto Inc)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-fk">FK,U</span> user_id</div><div class="col-type">INT (Unique)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-fk">FK</span> jurusan_id</div><div class="col-type">INT (FK ke Departments)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-u">U</span> nim</div><div class="col-type">VARCHAR(20)</div></div>
        <div class="db-row"><div class="col-name">kategori_mhs</div><div class="col-type">ENUM('reguler','kip_k','...')</div></div>
        <div class="db-row"><div class="col-name">angkatan</div><div class="col-type">YEAR</div></div>
        <div class="db-row"><div class="col-name">phone, bio</div><div class="col-type">VARCHAR, TEXT</div></div>
        <div class="db-row"><div class="col-name">avatar_url</div><div class="col-type">VARCHAR(255)</div></div>
      </div>
    </div>

    <!-- Relation Badge 1:N Users to Password Resets -->
    <div class="relation-badge" style="top: 487px; left: 960px;">1 : N</div>

    <!-- Table 4: PASSWORD_RESETS -->
    <div class="db-table" style="top: 420px; left: 1180px; width: 420px;">
      <div class="db-header" style="background:#475569;">
        <span>PASSWORD_RESETS (Token Reset)</span>
      </div>
      <div class="db-rows">
        <div class="db-row"><div class="col-name"><span class="key-badge key-pk">PK</span> id</div><div class="col-type">INT (Auto Inc)</div></div>
        <div class="db-row"><div class="col-name">email</div><div class="col-type">VARCHAR(120)</div></div>
        <div class="db-row"><div class="col-name">token</div><div class="col-type">VARCHAR(255)</div></div>
        <div class="db-row"><div class="col-name">expires_at</div><div class="col-type">DATETIME</div></div>
      </div>
    </div>

    <!-- LEGEND BOX -->
    <div class="legend-box">
      <div class="legend-title">Keterangan Relasi &amp; Koreksi Dosen:</div>
      <div class="legend-item">&bull; <strong>1:N (Departments &rarr; User_Profiles):</strong> 1 Jurusan di UTM menaungi banyak mahasiswa terdaftar.</div>
      <div class="legend-item">&bull; <strong>1:1 (Users &rarr; User_Profiles):</strong> 1 Akun Mahasiswa memiliki tepat 1 profil biodata akademik.</div>
      <div class="legend-item">&bull; <strong>Normalisasi 3NF:</strong> Kolom prodi tidak lagi string lepas, melainkan Foreign Key terstruktur berintegritas referensial.</div>
    </div>

  </div>

  <div class="slide-footer">
    <span>Campus Connect UTM | Pemrograman Aplikasi Web (PHP &amp; MySQL)</span>
    <span>Standar Normalisasi 3NF &amp; InnoDB Referential Integrity</span>
  </div>

</body>
</html>
"""

# ==============================================================================
# 3. SLIDE 18: DATABASE MODUL EVENT, TIKET & GALERI DOKUMENTASI (REVISI GALERI)
# ==============================================================================
html_slide_18 = """<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', -apple-system, sans-serif; }
  body { width: 1920px; height: 1080px; background: #ffffff; padding: 50px 70px; position: relative; overflow: hidden; }
  
  .accent-bar { display: flex; width: 90px; height: 6px; border-radius: 3px; overflow: hidden; margin-bottom: 20px; }
  .accent-1 { flex: 1; background: #0d9488; }
  .accent-2 { flex: 1; background: #f97316; }
  
  .slide-header { margin-bottom: 35px; }
  .slide-title { font-size: 34px; font-weight: 800; color: #0f172a; }
  .slide-subtitle { font-size: 16px; color: #64748b; margin-top: 5px; }
  
  .canvas {
    position: relative;
    width: 100%;
    height: 780px;
    background: #fafafa;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 30px;
  }
  
  .db-table {
    position: absolute;
    width: 360px;
    background: #ffffff;
    border: 2px solid #0284c7;
    border-radius: 14px;
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.07);
    overflow: hidden;
  }
  .db-header {
    background: #0284c7;
    color: #ffffff;
    padding: 12px 16px;
    font-size: 13px;
    font-weight: 800;
  }
  .db-table.galeri { border-color: #d97706; }
  .db-table.galeri .db-header { background: #d97706; }

  .db-rows { padding: 10px 16px; font-size: 12.5px; }
  .db-row { display: flex; justify-content: space-between; padding: 3.5px 0; border-bottom: 1px solid #f1f5f9; }
  .db-row:last-child { border-bottom: none; }
  .col-name { font-weight: 600; color: #1e293b; display: flex; align-items: center; gap: 6px; }
  .col-type { font-family: monospace; font-size: 11.5px; color: #64748b; font-weight: 600; }
  
  .key-badge { font-size: 9px; font-weight: 800; padding: 1px 4px; border-radius: 4px; }
  .key-pk { background: #fee2e2; color: #b91c1c; }
  .key-fk { background: #dbeafe; color: #1d4ed8; }
  .key-u  { background: #fef3c7; color: #b45309; }

  .relation-badge {
    position: absolute;
    background: #0284c7;
    color: white;
    font-size: 12px;
    font-weight: 800;
    padding: 4px 10px;
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    z-index: 10;
  }
  .relation-badge.amber { background: #d97706; }

  .legend-box {
    position: absolute;
    bottom: 30px;
    left: 40px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    padding: 16px 20px;
    width: 480px;
  }
  .legend-title { font-size: 13px; font-weight: 800; color: #0f172a; margin-bottom: 6px; }
  .legend-item { font-size: 11.5px; color: #475569; margin-bottom: 4px; }

  .slide-footer {
    position: absolute;
    bottom: 25px;
    left: 70px;
    right: 70px;
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #94a3b8;
    font-weight: 600;
  }
</style>
</head>
<body>

  <div class="accent-bar">
    <div class="accent-1"></div>
    <div class="accent-2"></div>
  </div>

  <div class="slide-header">
    <h1 class="slide-title">Desain Database: Modul Event, Tiket Digital &amp; Galeri Dokumentasi</h1>
    <p class="slide-subtitle">Relasi 1:N (Kategori ke Event, Event ke Tiket, Review &amp; Galeri Dokumentasi Kegiatan)</p>
  </div>

  <div class="canvas">
    
    <svg style="position:absolute; width:100%; height:100%; top:0; left:0; pointer-events:none;">
      <!-- Categories to Events -->
      <path d="M 380 160 L 520 160" stroke="#0284c7" stroke-width="3" fill="none" />
      
      <!-- Events to Registrations -->
      <path d="M 910 140 L 1080 140" stroke="#0284c7" stroke-width="3" fill="none" />

      <!-- Events to Reviews -->
      <path d="M 910 240 L 1000 240 L 1000 380 L 1080 380" stroke="#0284c7" stroke-width="3" fill="none" />

      <!-- Events to Galleries (NEW) -->
      <path d="M 715 375 L 715 500 L 1080 500" stroke="#d97706" stroke-width="3" fill="none" />
    </svg>

    <!-- Table 1: EVENT_CATEGORIES -->
    <div class="db-table" style="top: 60px; left: 40px; width: 340px;">
      <div class="db-header"><span>EVENT_CATEGORIES (Kategori Acara)</span></div>
      <div class="db-rows">
        <div class="db-row"><div class="col-name"><span class="key-badge key-pk">PK</span> id</div><div class="col-type">INT (Auto Inc)</div></div>
        <div class="db-row"><div class="col-name">name</div><div class="col-type">VARCHAR(60)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-u">U</span> slug, icon</div><div class="col-type">VARCHAR(60)</div></div>
      </div>
    </div>

    <div class="relation-badge" style="top: 147px; left: 430px;">1 : N</div>

    <!-- Table 2: EVENTS -->
    <div class="db-table" style="top: 40px; left: 520px; width: 390px;">
      <div class="db-header"><span>EVENTS (Katalog Kegiatan Kampus)</span></div>
      <div class="db-rows">
        <div class="db-row"><div class="col-name"><span class="key-badge key-pk">PK</span> id</div><div class="col-type">INT (Auto Inc)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-fk">FK</span> category_id</div><div class="col-type">INT</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-fk">FK</span> created_by</div><div class="col-type">INT (FK Users)</div></div>
        <div class="db-row"><div class="col-name">title, description</div><div class="col-type">VARCHAR, TEXT</div></div>
        <div class="db-row"><div class="col-name">quota, price</div><div class="col-type">INT, DECIMAL</div></div>
        <div class="db-row"><div class="col-name">status</div><div class="col-type">ENUM('draft','pub')</div></div>
        <div class="db-row"><div class="col-name">start_date, end_date</div><div class="col-type">DATETIME</div></div>
        <div class="db-row"><div class="col-name">banner, location</div><div class="col-type">VARCHAR(255)</div></div>
      </div>
    </div>

    <!-- Table 3: EVENT_REGISTRATIONS -->
    <div class="db-table" style="top: 40px; left: 1080px; width: 440px;">
      <div class="db-header"><span>EVENT_REGISTRATIONS (Tiket Digital)</span></div>
      <div class="db-rows">
        <div class="db-row"><div class="col-name"><span class="key-badge key-pk">PK</span> id</div><div class="col-type">INT (Auto Inc)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-fk">FK</span> event_id, user_id</div><div class="col-type">INT, INT (FK Users)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-u">U</span> ticket_code</div><div class="col-type">VARCHAR(50)</div></div>
        <div class="db-row"><div class="col-name">qr_code, status</div><div class="col-type">VARCHAR, ENUM</div></div>
        <div class="db-row"><div class="col-name">registered_at</div><div class="col-type">TIMESTAMP</div></div>
      </div>
    </div>

    <div class="relation-badge" style="top: 127px; left: 975px;">1 : N</div>

    <!-- Table 4: EVENT_REVIEWS -->
    <div class="db-table" style="top: 260px; left: 1080px; width: 440px;">
      <div class="db-header" style="background:#0284c7;"><span>EVENT_REVIEWS (Rating &amp; Ulasan Peserta)</span></div>
      <div class="db-rows">
        <div class="db-row"><div class="col-name"><span class="key-badge key-pk">PK</span> id</div><div class="col-type">INT (Auto Inc)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-fk">FK</span> event_id, user_id</div><div class="col-type">INT, INT (FK Users)</div></div>
        <div class="db-row"><div class="col-name">rating (1-5), review_text</div><div class="col-type">TINYINT, TEXT</div></div>
      </div>
    </div>

    <!-- Table 5: EVENT_GALLERIES (NEW REVISION) -->
    <div class="db-table galeri" style="top: 440px; left: 1080px; width: 440px;">
      <div class="db-header"><span>EVENT_GALLERIES (Galeri Dokumentasi Kegiatan)</span></div>
      <div class="db-rows">
        <div class="db-row"><div class="col-name"><span class="key-badge key-pk">PK</span> id</div><div class="col-type">INT (Auto Inc)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-fk">FK</span> event_id</div><div class="col-type">INT (FK Events)</div></div>
        <div class="db-row"><div class="col-name">photo_url, caption</div><div class="col-type">VARCHAR(255), TEXT</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-fk">FK</span> uploaded_by</div><div class="col-type">INT (FK Users - Admin)</div></div>
        <div class="db-row"><div class="col-name">created_at</div><div class="col-type">TIMESTAMP</div></div>
      </div>
    </div>

    <div class="relation-badge amber" style="top: 487px; left: 880px;">1 : N</div>

    <!-- LEGEND BOX -->
    <div class="legend-box">
      <div class="legend-title">Perbaikan Sesuai Catatan Dosen:</div>
      <div class="legend-item">&bull; <strong>1:N (Events &rarr; Event_Galleries):</strong> Menampung multi-foto dokumentasi pasca acara yang diunggah oleh panitia/admin.</div>
      <div class="legend-item">&bull; <strong>Relasi Terhubung:</strong> user_id pada Registrasi dan uploaded_by pada Galeri terikat ke master Users.</div>
    </div>

  </div>

  <div class="slide-footer">
    <span>Campus Connect UTM | Pemrograman Aplikasi Web (PHP &amp; MySQL)</span>
    <span>Modul Event &amp; Galeri Dokumentasi Terpadu</span>
  </div>

</body>
</html>
"""

# ==============================================================================
# 4. SLIDE 20: DATABASE MODUL PELATIHAN & FORM PENGHARGAAN JURUSAN
# ==============================================================================
html_slide_20 = """<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', -apple-system, sans-serif; }
  body { width: 1920px; height: 1080px; background: #ffffff; padding: 50px 70px; position: relative; overflow: hidden; }
  
  .accent-bar { display: flex; width: 90px; height: 6px; border-radius: 3px; overflow: hidden; margin-bottom: 20px; }
  .accent-1 { flex: 1; background: #0d9488; }
  .accent-2 { flex: 1; background: #f97316; }
  
  .slide-header { margin-bottom: 35px; }
  .slide-title { font-size: 34px; font-weight: 800; color: #0f172a; }
  .slide-subtitle { font-size: 16px; color: #64748b; margin-top: 5px; }
  
  .canvas {
    position: relative;
    width: 100%;
    height: 780px;
    background: #fafafa;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 30px;
  }
  
  .db-table {
    position: absolute;
    width: 440px;
    background: #ffffff;
    border: 2px solid #059669;
    border-radius: 14px;
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.07);
    overflow: hidden;
  }
  .db-header {
    background: #059669;
    color: #ffffff;
    padding: 12px 16px;
    font-size: 13.5px;
    font-weight: 800;
  }
  .db-table.award { border-color: #d97706; }
  .db-table.award .db-header { background: #d97706; }

  .db-rows { padding: 10px 16px; font-size: 12.5px; }
  .db-row { display: flex; justify-content: space-between; padding: 3.5px 0; border-bottom: 1px solid #f1f5f9; }
  .db-row:last-child { border-bottom: none; }
  .col-name { font-weight: 600; color: #1e293b; display: flex; align-items: center; gap: 6px; }
  .col-type { font-family: monospace; font-size: 11.5px; color: #64748b; font-weight: 600; }
  
  .key-badge { font-size: 9px; font-weight: 800; padding: 1px 4px; border-radius: 4px; }
  .key-pk { background: #fee2e2; color: #b91c1c; }
  .key-fk { background: #dbeafe; color: #1d4ed8; }

  .relation-badge {
    position: absolute;
    background: #059669;
    color: white;
    font-size: 12px;
    font-weight: 800;
    padding: 4px 10px;
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    z-index: 10;
  }

  .slide-footer {
    position: absolute;
    bottom: 25px;
    left: 70px;
    right: 70px;
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #94a3b8;
    font-weight: 600;
  }
</style>
</head>
<body>

  <div class="accent-bar">
    <div class="accent-1"></div>
    <div class="accent-2"></div>
  </div>

  <div class="slide-header">
    <h1 class="slide-title">Desain Database: Modul Pelatihan &amp; Penghargaan Jurusan</h1>
    <p class="slide-subtitle">Relasi Pelatihan ke Peserta &bull; Entitas Penghargaan Prestasi Mahasiswa Tingkat Program Studi</p>
  </div>

  <div class="canvas">
    
    <svg style="position:absolute; width:100%; height:100%; top:0; left:0; pointer-events:none;">
      <!-- Trainings to Registrations -->
      <path d="M 490 180 L 700 180" stroke="#059669" stroke-width="3" fill="none" />
    </svg>

    <!-- Table 1: TRAININGS -->
    <div class="db-table" style="top: 40px; left: 50px;">
      <div class="db-header"><span>TRAININGS (Kelas Pelatihan &amp; Bootcamp)</span></div>
      <div class="db-rows">
        <div class="db-row"><div class="col-name"><span class="key-badge key-pk">PK</span> id</div><div class="col-type">INT (Auto Inc)</div></div>
        <div class="db-row"><div class="col-name">title</div><div class="col-type">VARCHAR(200)</div></div>
        <div class="db-row"><div class="col-name">instructor</div><div class="col-type">VARCHAR(100)</div></div>
        <div class="db-row"><div class="col-name">description, quota</div><div class="col-type">TEXT, INT</div></div>
        <div class="db-row"><div class="col-name">start_date, end_date</div><div class="col-type">DATETIME</div></div>
        <div class="db-row"><div class="col-name">status, material_url</div><div class="col-type">ENUM, VARCHAR</div></div>
      </div>
    </div>

    <div class="relation-badge" style="top: 167px; left: 575px;">1 : N</div>

    <!-- Table 2: TRAINING_REGISTRATIONS -->
    <div class="db-table" style="top: 40px; left: 700px; width: 440px;">
      <div class="db-header"><span>TRAINING_REGISTRATIONS (Peserta)</span></div>
      <div class="db-rows">
        <div class="db-row"><div class="col-name"><span class="key-badge key-pk">PK</span> id</div><div class="col-type">INT (Auto Inc)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-fk">FK</span> training_id</div><div class="col-type">INT</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-fk">FK</span> user_id</div><div class="col-type">INT (FK Users)</div></div>
        <div class="db-row"><div class="col-name">status</div><div class="col-type">ENUM('enrolled','completed')</div></div>
        <div class="db-row"><div class="col-name">enrolled_at</div><div class="col-type">TIMESTAMP</div></div>
      </div>
    </div>

    <!-- Table 3: COMPETITIONS (DIREKTORI LOMBA) -->
    <div class="db-table" style="top: 400px; left: 50px; border-color:#0284c7;">
      <div class="db-header" style="background:#0284c7;"><span>COMPETITIONS (Direktori Lomba Mahasiswa)</span></div>
      <div class="db-rows">
        <div class="db-row"><div class="col-name"><span class="key-badge key-pk">PK</span> id</div><div class="col-type">INT (Auto Inc)</div></div>
        <div class="db-row"><div class="col-name">title, organizer</div><div class="col-type">VARCHAR(200), VARCHAR</div></div>
        <div class="db-row"><div class="col-name">category</div><div class="col-type">VARCHAR(80)</div></div>
        <div class="db-row"><div class="col-name">deadline</div><div class="col-type">DATETIME</div></div>
        <div class="db-row"><div class="col-name">rulebook_url</div><div class="col-type">VARCHAR(255)</div></div>
      </div>
    </div>

    <!-- Table 4: DEPARTMENT_AWARDS (FORM PENGHARGAAN PRODI - REVISI DOSEN) -->
    <div class="db-table award" style="top: 400px; left: 700px; width: 440px;">
      <div class="db-header"><span>DEPARTMENT_AWARDS (Form Penghargaan Jurusan)</span></div>
      <div class="db-rows">
        <div class="db-row"><div class="col-name"><span class="key-badge key-pk">PK</span> id</div><div class="col-type">INT (Auto Inc)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-fk">FK</span> user_id</div><div class="col-type">INT (FK Users - Mahasiswa)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-fk">FK</span> jurusan_id</div><div class="col-type">INT (FK Departments)</div></div>
        <div class="db-row"><div class="col-name">nama_prestasi</div><div class="col-type">VARCHAR(200)</div></div>
        <div class="db-row"><div class="col-name">tingkat_kejuaraan</div><div class="col-type">ENUM('jurusan','fakultas','nasional')</div></div>
        <div class="db-row"><div class="col-name">bukti_sertifikat_url</div><div class="col-type">VARCHAR(255)</div></div>
        <div class="db-row"><div class="col-name">status_validasi</div><div class="col-type">ENUM('diajukan','disetujui','ditolak')</div></div>
      </div>
    </div>

    <!-- Explanatory note -->
    <div style="position:absolute; top: 120px; right: 50px; width: 480px; background:#ffffff; border:1px solid #cbd5e1; border-radius:12px; padding:20px;">
      <h3 style="font-size:14px; font-weight:800; color:#0f172a; margin-bottom:8px;">Menjawab Revisi Dosen: Form Penghargaan Jurusan</h3>
      <p style="font-size:12px; color:#475569; line-height:1.5;">
        Tabel <strong>DEPARTMENT_AWARDS</strong> mencatat klaim rekognisi prestasi mahasiswa per program studi di UTM. Data diajukan mahasiswa dan divalidasi langsung oleh Admin/Koorprodi untuk dimasukkan ke dalam SKPI resmi.
      </p>
    </div>

  </div>

  <div class="slide-footer">
    <span>Campus Connect UTM | Pemrograman Aplikasi Web (PHP &amp; MySQL)</span>
    <span>Modul Pelatihan &amp; Integrasi Rekognisi Prestasi Jurusan</span>
  </div>

</body>
</html>
"""

# ==============================================================================
# 5. SLIDE 21: DATABASE MODUL FORUM & PENDAFTARAN BEASISWA BERTAHAP
# ==============================================================================
html_slide_21 = """<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', -apple-system, sans-serif; }
  body { width: 1920px; height: 1080px; background: #ffffff; padding: 50px 70px; position: relative; overflow: hidden; }
  
  .accent-bar { display: flex; width: 90px; height: 6px; border-radius: 3px; overflow: hidden; margin-bottom: 20px; }
  .accent-1 { flex: 1; background: #0d9488; }
  .accent-2 { flex: 1; background: #f97316; }
  
  .slide-header { margin-bottom: 35px; }
  .slide-title { font-size: 34px; font-weight: 800; color: #0f172a; }
  .slide-subtitle { font-size: 16px; color: #64748b; margin-top: 5px; }
  
  .canvas {
    position: relative;
    width: 100%;
    height: 780px;
    background: #fafafa;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 30px;
  }
  
  .db-table {
    position: absolute;
    width: 440px;
    background: #ffffff;
    border: 2px solid #7c3aed;
    border-radius: 14px;
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.07);
    overflow: hidden;
  }
  .db-header {
    background: #7c3aed;
    color: #ffffff;
    padding: 12px 16px;
    font-size: 13.5px;
    font-weight: 800;
  }
  .db-table.beasiswa { border-color: #d97706; }
  .db-table.beasiswa .db-header { background: #d97706; }

  .db-rows { padding: 10px 16px; font-size: 12.5px; }
  .db-row { display: flex; justify-content: space-between; padding: 3.5px 0; border-bottom: 1px solid #f1f5f9; }
  .db-row:last-child { border-bottom: none; }
  .col-name { font-weight: 600; color: #1e293b; display: flex; align-items: center; gap: 6px; }
  .col-type { font-family: monospace; font-size: 11.5px; color: #64748b; font-weight: 600; }
  
  .key-badge { font-size: 9px; font-weight: 800; padding: 1px 4px; border-radius: 4px; }
  .key-pk { background: #fee2e2; color: #b91c1c; }
  .key-fk { background: #dbeafe; color: #1d4ed8; }

  .relation-badge {
    position: absolute;
    background: #7c3aed;
    color: white;
    font-size: 12px;
    font-weight: 800;
    padding: 4px 10px;
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    z-index: 10;
  }
  .relation-badge.amber { background: #d97706; }

  /* Stepper Info Box */
  .stepper-box {
    position: absolute;
    bottom: 25px;
    left: 40px;
    right: 40px;
    background: #ffffff;
    border: 1.5px solid #cbd5e1;
    border-radius: 14px;
    padding: 20px 30px;
  }
  .stepper-title { font-size: 13px; font-weight: 800; color: #0f172a; margin-bottom: 12px; text-transform: uppercase; }
  .stepper-steps { display: flex; justify-content: space-between; }
  .step-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px 16px;
    width: 23%;
  }
  .step-num { font-size: 11px; font-weight: 800; color: #d97706; }
  .step-name { font-size: 13px; font-weight: 700; color: #1e293b; margin-top: 2px; }
  .step-desc { font-size: 11px; color: #64748b; margin-top: 2px; }

  .slide-footer {
    position: absolute;
    bottom: 25px;
    left: 70px;
    right: 70px;
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #94a3b8;
    font-weight: 600;
  }
</style>
</head>
<body>

  <div class="accent-bar">
    <div class="accent-1"></div>
    <div class="accent-2"></div>
  </div>

  <div class="slide-header">
    <h1 class="slide-title">Desain Database: Modul Forum &amp; Beasiswa Bertahap</h1>
    <p class="slide-subtitle">Relasi Diskusi ke Balasan &bull; Skema Transaksi Pendaftaran Beasiswa Mahasiswa dengan Status Bertahap</p>
  </div>

  <div class="canvas">
    
    <svg style="position:absolute; width:100%; height:100%; top:0; left:0; pointer-events:none;">
      <!-- Forum to Replies -->
      <path d="M 480 140 L 640 140" stroke="#7c3aed" stroke-width="3" fill="none" />
      
      <!-- Scholarships to Applications -->
      <path d="M 480 340 L 640 340" stroke="#d97706" stroke-width="3" fill="none" />
    </svg>

    <!-- Table 1: FORUM_DISCUSSIONS -->
    <div class="db-table" style="top: 30px; left: 40px;">
      <div class="db-header"><span>FORUM_DISCUSSIONS (Thread Forum)</span></div>
      <div class="db-rows">
        <div class="db-row"><div class="col-name"><span class="key-badge key-pk">PK</span> id</div><div class="col-type">INT (Auto Inc)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-fk">FK</span> user_id</div><div class="col-type">INT (FK Users)</div></div>
        <div class="db-row"><div class="col-name">category, title</div><div class="col-type">VARCHAR(255)</div></div>
        <div class="db-row"><div class="col-name">content</div><div class="col-type">TEXT</div></div>
        <div class="db-row"><div class="col-name">view_count, status</div><div class="col-type">INT, ENUM</div></div>
      </div>
    </div>

    <div class="relation-badge" style="top: 127px; left: 535px;">1 : N</div>

    <!-- Table 2: FORUM_REPLIES -->
    <div class="db-table" style="top: 30px; left: 640px; width: 440px;">
      <div class="db-header"><span>FORUM_REPLIES (Komentar Balasan)</span></div>
      <div class="db-rows">
        <div class="db-row"><div class="col-name"><span class="key-badge key-pk">PK</span> id</div><div class="col-type">INT (Auto Inc)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-fk">FK</span> discussion_id, user_id</div><div class="col-type">INT, INT (FK Users)</div></div>
        <div class="db-row"><div class="col-name">reply_text</div><div class="col-type">TEXT</div></div>
        <div class="db-row"><div class="col-name">created_at</div><div class="col-type">TIMESTAMP</div></div>
      </div>
    </div>

    <!-- Table 3: SCHOLARSHIPS -->
    <div class="db-table beasiswa" style="top: 240px; left: 40px;">
      <div class="db-header"><span>SCHOLARSHIPS (Direktori Program Beasiswa)</span></div>
      <div class="db-rows">
        <div class="db-row"><div class="col-name"><span class="key-badge key-pk">PK</span> id</div><div class="col-type">INT (Auto Inc)</div></div>
        <div class="db-row"><div class="col-name">title, provider</div><div class="col-type">VARCHAR(200), VARCHAR</div></div>
        <div class="db-row"><div class="col-name">min_gpa</div><div class="col-type">DECIMAL(3,2) (IPK Minimal)</div></div>
        <div class="db-row"><div class="col-name">deadline, status</div><div class="col-type">DATE, ENUM('open','closed')</div></div>
      </div>
    </div>

    <div class="relation-badge amber" style="top: 327px; left: 535px;">1 : N</div>

    <!-- Table 4: SCHOLARSHIP_APPLICATIONS (REVISI STATUS BERTAHAP) -->
    <div class="db-table beasiswa" style="top: 240px; left: 640px; width: 480px;">
      <div class="db-header"><span>SCHOLARSHIP_APPLICATIONS (Pendaftaran Bertahap)</span></div>
      <div class="db-rows">
        <div class="db-row"><div class="col-name"><span class="key-badge key-pk">PK</span> id</div><div class="col-type">INT (Auto Inc)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-fk">FK</span> scholarship_id</div><div class="col-type">INT (FK Scholarships)</div></div>
        <div class="db-row"><div class="col-name"><span class="key-badge key-fk">FK</span> user_id</div><div class="col-type">INT (FK Users - Mahasiswa)</div></div>
        <div class="db-row"><div class="col-name">tahapan_seleksi</div><div class="col-type">ENUM('berkas','adm','interview','lolos')</div></div>
        <div class="db-row"><div class="col-name">status_hasil</div><div class="col-type">ENUM('proses','diterima','ditolak')</div></div>
        <div class="db-row"><div class="col-name">berkas_syarat_url</div><div class="col-type">VARCHAR(255)</div></div>
      </div>
    </div>

    <!-- STEPPER EXPLANATION (REVISI DOSEN) -->
    <div class="stepper-box">
      <div class="stepper-title">Menjawab Revisi Dosen: Form Status Bertahap Pendaftaran Beasiswa</div>
      <div class="stepper-steps">
        <div class="step-card">
          <div class="step-num">TAHAP 01</div>
          <div class="step-name">Pengajuan Berkas</div>
          <div class="step-desc">Mahasiswa mengunggah berkas KHS, KTM, dan Surat Rekomendasi Jurusan.</div>
        </div>
        <div class="step-card">
          <div class="step-num">TAHAP 02</div>
          <div class="step-name">Seleksi Administrasi</div>
          <div class="step-desc">Verifikasi kelayakan IPK minimal dan keabsahan berkas oleh Tim Kemahasiswaan.</div>
        </div>
        <div class="step-card">
          <div class="step-num">TAHAP 03</div>
          <div class="step-name">Sesi Wawancara</div>
          <div class="step-desc">Uji kelayakan komitmen dan wawancara daring / tatap muka bersama mitra beasiswa.</div>
        </div>
        <div class="step-card" style="border-color:#10b981; background:#ecfdf5;">
          <div class="step-num" style="color:#059669;">TAHAP 04</div>
          <div class="step-name" style="color:#065f46;">Pengumuman &amp; SK</div>
          <div class="step-desc">Penerbitan Surat Keputusan Rektorat dan pencairan dana tunjangan beasiswa.</div>
        </div>
      </div>
    </div>

  </div>

  <div class="slide-footer">
    <span>Campus Connect UTM | Pemrograman Aplikasi Web (PHP &amp; MySQL)</span>
    <span>Status Form Bertahap &bull; Tracing Siklus Beasiswa Mahasiswa</span>
  </div>

</body>
</html>
"""

files = {
    "use_case_diagram.html": html_use_case,
    "slide_16_erd_user_jurusan.html": html_slide_16,
    "slide_18_erd_event_galeri.html": html_slide_18,
    "slide_20_erd_pelatihan_penghargaan.html": html_slide_20,
    "slide_21_erd_beasiswa_bertahap.html": html_slide_21
}

for filename, content in files.items():
    filepath = os.path.join(OUTPUT_DIR, filename)
    with open(filepath, "w", encoding="utf-8") as f:
        f.write(content)
    print(f"Written: {filename}")

# Render each to PNG with Edge
for filename in files.keys():
    html_path = os.path.join(OUTPUT_DIR, filename)
    png_filename = filename.replace(".html", ".png")
    png_path = os.path.join(OUTPUT_DIR, png_filename)
    
    cmd = [
        EDGE_PATH,
        "--headless",
        "--window-size=1920,1080",
        f"--screenshot={png_path}",
        f"file:///{html_path.replace(os.sep, '/')}"
    ]
    print(f"Rendering: {png_filename} ...")
    subprocess.run(cmd, check=True)
    print(f"Generated PNG: {png_filename}")

print("All diagrams generated successfully!")
