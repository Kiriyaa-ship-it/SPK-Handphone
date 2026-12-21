# CHANGELOG - PhoneFit (SPK Handphone)

Dokumentasi perubahan sistem dari development hingga production-ready.

---

## [1.3.0] - 21 Desember 2026

### Changed & Added
- **Revamp Halaman Cari Rekomendasi — Split 2 Kolom (`6922cf0`):**
  - `views/recommendation/index.php` & `public/css/style.css`: memisahkan form menjadi kartu **`Anggaran Maksimal`** dan **`Profil Kebutuhan`** (tanpa penomoran) di kolom kiri, serta sidebar sticky **`Ringkasan Pilihan`** di kolom kanan.
  - Menambahkan auto-format titik ribuan secara *live* (`5000000` → `5.000.000`) pada input anggaran dengan `<input type="hidden">` terpisah agar payload angka bersih tetap aman ke backend PHP.
  - `app/controllers/RecommendationController.php`: mengganti `getAll()` menjadi `getAllWithWeights()` agar bar **Estimasi Bobot SAW** di sidebar membaca bobot nyata dari database MySQL.
- **Modal Cara Kerja & Statistik Home Dinamis (`6922cf0`):**
  - `views/home.php` & `public/css/style.css`: mengubah tombol *Pelajari Cara Kerja* menjadi popup modal 3 langkah metode SAW (mendukung tombol tutup, `Esc`, klik di luar modal, mode terang & gelap).
  - `app/controllers/HomeController.php`: membaca jumlah smartphone, kriteria, dan profil secara langsung dari database (`Handphone::countAll()`, `Criteria::getAll()`, `Profile::getAll()`).
- **Penambahan Data Smartphone & File Seed SQL:**
  - `database/seeds/004_add_4_phones.sql`: backup 4 smartphone yang ditambahkan manual melalui Admin (`Samsung Galaxy A56 5G`, `POCO X7 Pro 5G`, `Xiaomi Redmi Note 14 Pro 5G`, `iQOO Z9 5G`) beserta 5 file foto upload di `public/images/handphones/`.
  - `database/seeds/005_add_budget_phones.sql`: 20 smartphone kelas Rp 1–3 jutaan (harga Indonesia Desember 2026) dengan `WHERE NOT EXISTS` agar aman di-import ulang.
  - `database/seeds/006_add_midrange_phones.sql`: 20 smartphone kelas Rp 3–5,4 jutaan (harga Indonesia Desember 2026) dengan `WHERE NOT EXISTS` agar aman di-import ulang.
  - Total katalog data seed kini mencakup **64 smartphone** (20 awal + 4 manual + 20 budget + 20 mid-range).

### Updated
- `README.md`: memperbarui nama brand ke **PhoneFit**, mendokumentasikan fitur mode gelap, background kaca halus, daftar file seed `004`–`006`, serta struktur folder terbaru.

---

## [1.2.0] - 20 Desember 2026

### Changed & Added
- **Rebrand ke PhoneFit (`26caec4`):**
  - Mengubah seluruh nama tampilan publik dari *SPK Handphone* menjadi **PhoneFit** (`views/layout/header.php`, `views/layout/footer.php`, `app/controllers/HomeController.php`, `public/js/script.js`).
  - Mengubah seluruh nama tampilan panel admin dari *SPK Admin* / *Admin SPK* menjadi **PhoneFit Admin** (`views/admin/partials/navbar.php`, `views/admin/login.php`, `views/admin/dashboard.php`, `views/admin/handphones/*`).
- **Fitur Mode Gelap (Light / Dark Mode):**
  - Menambahkan `public/js/theme.js` untuk toggle tema terang/gelap yang tersimpan di `localStorage` (`phonefit_theme`), lengkap dengan inline anti-flash script di `<head>` pada halaman publik dan seluruh halaman admin.
  - Menambahkan tombol `.theme-toggle` di navbar publik, navbar admin, dan pojok kanan atas halaman login admin.
- **Background Samar & Glassmorphism:**
  - Menambahkan aset background halus bernuansa gelombang kaca & siluet lensa smartphone (`public/images/bg-subtle.jpg` untuk mode terang dan `public/images/bg-subtle-dark.jpg` untuk mode gelap).
  - Menerapkan `background-attachment: fixed` dan efek `backdrop-filter: blur(...)` pada kartu utama di `public/css/style.css` dan `public/css/admin.css`.
- **Revamp Halaman Home & Cari Rekomendasi (Gaya Admin Dashboard):**
  - `views/home.php`: mempersempit kartu `.hero` menjadi glass card terpusat (`max-width: 820px`), menambahkan strip 3 metrik (`20+ Model`, `5 Kriteria SAW`, `3 Mode Pilihan`), dan mengubah kartu fitur menjadi kartu horizontal ber-ikon biru lembut.
  - `views/recommendation/index.php`: menambahkan preview format Rupiah otomatis, chip pilih cepat anggaran (`Rp 2 Jt`–`Rp 10 Jt`), serta merombak 3 kartu profil menjadi tata letak rata kiri dengan indikator centang aktif.

### Fixed
- **Tabel Mode Gelap Admin (`public/css/admin.css`):** memperbaiki warna gelap pada `thead th`, `tbody tr:hover`, `.table-container`, `.badge-brand`, `.action-card:hover`, `.dropzone`, `.hp-thumb`, dan tombol outline.
- **Background Halaman Login Mode Terang (`public/css/admin.css`):** menghapus shorthand `background: var(--bg)` pada `.login-page` agar `bg-subtle.jpg` tampil penuh di mode terang.

---

## [1.1.0] - 20 Desember 2026

### Changed & Added
- **Redesign Clean Tech Minimalist (Light Mode):**
  - Menyeragamkan seluruh halaman publik (`public/css/style.css`, `views/layout/*`, `views/home.php`, `views/recommendation/*`) dan panel admin (`public/css/admin.css`, `views/admin/*`) dengan latar `#F7F8FA`, kartu putih `#FFFFFF`, border `1px solid #E5E7EB`, font `Plus Jakarta Sans`, dan aksen biru tenang `#2563EB`.
  - Menambahkan cache-busting `?v=filemtime(...)` pada pemuatan stylesheet `style.css` dan `admin.css`.
- **Fitur Publik:**
  - Menambahkan tombol toggle *Lihat Semua Hasil* pada `views/recommendation/result.php` (default menampilkan Top 5, bisa diperluas ke seluruh alternatif yang lolos filter budget).
- **Fitur Admin:**
  - `views/admin/login.php`: menambahkan tombol *show/hide password* dan checkbox *Ingat username* (`localStorage`, tanpa menyimpan password plaintext).
  - `views/admin/dashboard.php` & `app/controllers/AdminController.php`: menampilkan 4 stat cards dari data asli DB (`Total Handphone`, `Total Kriteria`, `Total Profil`, `Foto Terpasang`) serta tabel `Handphone Terbaru` (5 data terakhir).
  - `views/admin/handphones/index.php` & `app/models/Handphone.php`: menambahkan pencarian server-side (`?q=`) dan pagination (8 data/halaman) menggunakan PDO prepared statements.
  - `views/admin/handphones/create.php` & `edit.php`: menambahkan area upload *dashed-border dropzone* dengan live preview gambar via `FileReader`.

---

## [1.0.2] - 20 Desember 2026

### Changed & Added
- **Seragamkan Tema Dark Cyberpunk:**
  - `views/recommendation/index.php`: mengubah card form rekomendasi, input anggaran, dan `.profile-card` (state `:hover` & `:checked` dengan glow biru neon `#00d4ff`) ke tema gelap `#050b14`/`#0d1b2a` yang senada dengan `views/home.php`.
  - `views/recommendation/result.php`: mengubah `.hp-card`, `.top-recommendation`, `.hp-rank`, `.hp-specs`, `.score-bar-container`, tabel bobot kriteria, serta bagian *collapsible* `<details>/<summary>` (Matriks X, R, Skor Terbobot) ke tema dark cyberpunk dengan scroll horizontal responsif di mobile.
  - `public/css/admin.css`: menyelaraskan navbar admin, `.container`, `.page-header`, `.stat-card`, `.action-card`, `.table-container`/tabel, `.form-card`/input/select/`<option>`/textarea, `.alert-*`, tombol (`.btn-primary`, `.btn-success`, `.btn-danger`, `.logout-btn`), dan tampilan mobile dengan `views/admin/login.php`.
- **Pemetaan 19 Gambar HP & Thumbnail Admin:**
  - Mengaitkan 19 file `.jpg` di `public/images/handphones/` ke baris yang sesuai di database lokal `spk_handphone` (ID `4` — `Samsung Galaxy A54 5G` dibiarkan `NULL` dan fallback ke `placeholder.svg`; ID `19` — `Vivo Y28` memakai `hp_6ae73b931b07d_1793538963.jpg`).
  - Menyinkronkan nilai kolom `gambar` ke `database/seeds/002_test_handphones.sql` dan `database/seeds/003_add_10_phones.sql`.
  - Menambahkan kolom thumbnail kecil (`.hp-thumb`, fallback `placeholder.svg`) pada tabel `views/admin/handphones/index.php`.

---

## [1.0.1] - 20 Desember 2026

### Fixed & Improved
- **Tampilan Hasil Rekomendasi (`views/recommendation/result.php`):** Mengaktifkan kembali tabel catatan bobot kriteria (menghapus komentar HTML yang sebelumnya mengurung `<?php endif; ?>` dan `</div>`), serta menambahkan bagian *collapsible* (`<details>/<summary>`) untuk transparansi perhitungan SAW (Matriks Keputusan X, Matriks Ternormalisasi R, dan Skor Terbobot $w_j \times r_{ij}$).
- **Koneksi Database & Error Logging:** Mengubah `getDbConnection()` menjadi singleton (`static $pdo`) dan menghapus panggilan global `$db = getDbConnection();` di `app/config/database.php`; mengganti `echo $e->getMessage()` dengan `error_log(...)` di `database.php`, `Handphone.php`, `Criteria.php`, dan `Profile.php`.
- **Pembersihan Dead Code:** Menghapus method mati `validateCSRF()` di `app/controllers/BaseController.php`.
- **Keamanan Routing & Autentikasi:**
  - `public/index.php`: mengontrol `display_errors` berbasis environment `APP_ENV` (default `production` aman); mewajibkan `POST` + CSRF pada `/admin/logout` (GET mengembalikan HTTP 405); menghapus route test publik.
  - `views/admin/partials/navbar.php` & `public/css/admin.css`: tombol Logout diubah menjadi form `POST` dengan `csrfField()`.
  - `app/helpers/auth.php`: menambahkan `session_regenerate_id(true)` pada `setLogin()` untuk mencegah session fixation.
  - Memindahkan `test_db.php`, `test_models.php`, `test_saw_service.php`, dan `test_password.php` dari `public/` ke `tests/` serta memperbarui path `require_once`.
- **Validasi Input & Sanitasi Output:**
  - `app/helpers/functions.php`: menghapus `htmlspecialchars()` dari `sanitize()` agar tidak terjadi double-encoding saat disimpan ke database.
  - `app/controllers/AdminController.php`: cast `(int)` dan validasi ketat rentang 1–5 untuk chipset/kamera serta > 0 untuk harga/RAM/storage; `mkdir` diubah dari `0777` ke `0755`; `deleteImage()` memakai `basename()`; pesan error validasi dikirim sebagai array agar dapat di-escape per baris.
  - Menambahkan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` untuk nama admin dan flash message di semua view admin.
- **Layanan SAW (`app/services/SawService.php`):** Menambahkan validasi total bobot profil = 1.00 (`abs($totalWeight - 1.0) > 0.001`), menambahkan tie-breaker harga termurah jika skor akhir sama (selisih `< 1e-9`), dan menghapus daftar kode kriteria hardcoded pada penjumlahan skor terbobot.
- **Database & Seed:** Memperbarui hash bcrypt `admin123` pada `database/migrations/002_create_admins_table.sql` dan menyinkronkan password admin pada database lokal `spk_handphone` (sebelumnya plaintext sehingga gagal `password_verify`).
- **Perapian File:** Memperbaiki format JSON pada `handphones_data.json`.
- **Dokumentasi:** Menyelaraskan `README.md`, `docs/STRUKTUR_PROJECT.md`, `docs/PANDUAN_PENGGUNA.md`, `docs/FINALISASI_REPORT.md`, `docs/SAW_METHODOLOGY.md`, `docs/DATABASE_DESIGN.md`, dan konsistensi tahun pada `docs/CHANGELOG.md` (menyeragamkan rujukan `2024` yang tidak konsisten menjadi `2026`).

---

## [1.0.0] - 10 November 2026

### ✅ Status Akhir
**Production Ready (95%)** - Semua fitur core selesai dan tested.

### 📊 Statistik Project
- **Total Files:** 73 files
- **Database Tables:** 5 tables (handphones, criterias, profiles, profile_weights, admins)
- **Data HP:** 20+ handphones dengan gambar
- **Gambar Uploaded:** 19 files di `public/images/handphones/`
- **Documentation:** 14 files lengkap
- **Test Coverage:** Manual testing selesai

---

## Testing & Validation (10 November 2026)

### ✅ Upload Gambar Tested
- Test upload: 19 files berhasil
- Replace gambar: Old deleted, new saved
- MIME validation: Working
- File size limit: Enforced (2MB)
- Placeholder fallback: Berfungsi
- Cascade delete: Image deleted with data

### ✅ Admin Panel Tested
- Login/Logout: Working
- CRUD Handphone: All operations functional
- CSRF Protection: Active
- Session management: Secure
- Flash messages: Displayed correctly

### ✅ SAW Algorithm Tested
- Pre-filtering budget: Correct
- Normalization: Cost/Benefit accurate
- Weighted scoring: Validated manual
- Ranking: Correct order
- Edge cases: Handled properly

---

## Fase 4A - Core Finalisasi (1 November 2026)

### Added
- Upload gambar handphone dengan validasi lengkap
  - Extension whitelist: JPG, JPEG, PNG
  - MIME type validation (finfo)
  - Size limit: 2MB
  - Unique filename generation
  - .htaccess protection
- Placeholder image (placeholder.svg)
- Favicon website (favicon.svg)
- README.md lengkap (163 lines)
- PANDUAN_PENGGUNA.md (300+ lines)
- tests/test_password.php

### Modified
- AdminController.php: handleImageUpload(), deleteImage()
- views/admin/handphones/create.php: file input + enctype
- views/admin/handphones/edit.php: file input + preview
- views/recommendation/result.php: gambar HP display
- public/css/admin.css: file upload styling

### Security
- .htaccess block PHP execution di upload folder
- Rollback image on DB insert fail
- Auto-delete old image on replace
- Delete image on data delete

---

## Redesign UI - Blue Enhanced v2.0 (1 November 2026)

### Changed
- Dominasi warna: Blue 55% / Red 45% (dari 40/60)
- Login page: Complete redesign dark gaming theme
- Background: Blue gradient opacity 0.12 (dari 0.05)
- Hero section: Blue-dominant gradient
- Cards: Alternating blue-navy-red borders
- Navbar: Blue accents dan glow effects
- Stats cards: Blue values pada odd cards
- Buttons: Blue-navy-red gradient

### Visual Enhancements
- Blue glow effects lebih kuat (opacity 0.3-0.5)
- Gradient text: Blue → Navy → Red
- Focus states: Strong blue glow
- Hover effects: Blue-dominant transitions

### Files Modified
- views/admin/login.php: Inline CSS redesign
- public/css/style.css: +90 lines blue enhancement
- public/css/admin.css: +80 lines blue enhancement

---

## Fase 3 - Admin Panel (1 November 2026)

### Added
- database/migrations/002_create_admins_table.sql
- app/models/Admin.php
- app/controllers/AdminController.php
- views/admin/ (6 files: login, dashboard, navbar, 3 handphone views)
- public/css/admin.css (Dark Gaming theme)
- app/helpers/auth.php (requireLogin, isLoggedIn)

### Features
- Login dengan bcrypt password hashing
- Session management
- Dashboard dengan statistik
- CRUD Handphone lengkap
- Validasi input server-side
- CSRF protection semua form
- Flash messages (success/error)
- Logout dengan session destroy

### Security
- Password bcrypt cost=10
- Prepared statements semua query
- Input sanitization (sanitize helper)
- requireLogin() protection
- CSRF token validation

### Default Credentials
- Username: admin
- Password: admin123

---

## Fase 2 - SAW Implementation & UI Public (Oktober 2026)

### Added
- app/services/SawService.php (metode SAW lengkap)
- app/controllers/RecommendationController.php
- views/recommendation/ (index.php, result.php)
- views/home.php (hero section + features)
- views/layout/ (header.php, footer.php)
- public/css/style.css (Dark Gaming/Cyberpunk theme)
- public/js/script.js

### Features
- Pre-filtering berdasarkan budget
- Normalisasi Cost/Benefit
- Weighted scoring (3 profil)
- Ranking Top 5 handphone
- Badge "Rekomendasi Terbaik"
- Progress bar skor SAW
- Transparansi bobot kriteria
- Responsive mobile/tablet/desktop

### Algorithm
- Kriteria: C1 (Harga-Cost), C2-C5 (Benefit)
- Profil: Gaming, Fotografi, Harian
- Rumus normalisasi sesuai SAW methodology
- Division by zero protection
- Error handling lengkap

---

## Fase 1 - Database & Backend Core (Oktober 2026)

### Added
- database/migrations/001_create_tables.sql
  - handphones (alternatif)
  - criterias (5 kriteria)
  - profiles (3 profil)
  - profile_weights (bobot kriteria per profil)
- database/seeds/001_initial_data.sql
- database/seeds/002_test_handphones.sql
- database/seeds/003_add_10_phones.sql
- app/config/database.php (PDO connection)
- app/models/ (Handphone.php, Criteria.php, Profile.php)
- app/controllers/BaseController.php
- app/helpers/ (functions.php, security.php)

### Database Design
- 4 tabel normalized (many-to-many profile_weights)
- RAM/Storage skala otomatis (tidak disimpan redundant)
- Chipset/Kamera skala manual admin
- Total bobot per profil = 1.00

### Data Seeds
- 5 kriteria SAW
- 3 profil dengan bobot berbeda
- 20+ handphone test data dari GSMArena
- Rentang harga: Rp 2.3jt - Rp 5.5jt

---

## Testing & Documentation

### Test Files
- tests/test_db.php - Koneksi database
- tests/test_models.php - CRUD models
- tests/test_password.php - Bcrypt verification
- tests/test_saw_service.php - SAW calculation (9 scenarios)
- tests/test_saw_cli.php - CLI version

### Documentation Files
1. AGENTS.md - Development rules
2. DATABASE_DESIGN.md - Schema & ERD
3. SAW_METHODOLOGY.md - Rumus & contoh perhitungan
4. PANDUAN_PENGGUNA.md - User guide (pengguna & admin)
5. README.md - Instalasi & troubleshooting
6. STRUKTUR_PROJECT.md - Folder structure
7. TESTING_REPORT.md - Testing guide
8. LAPORAN_HASIL_PERSIAPAN_PENGUJIAN.md - Test prep report
9. FASE3_TESTING.md - Admin panel testing
10. FASE4A_REPORT.md - Upload implementation
11. FINALISASI_REPORT.md - Production readiness
12. REDESIGN_DARK_GAMING.md - Dark theme v1.0
13. REDESIGN_BLUE_ENHANCED.md - Blue theme v2.0
14. jobdesk_kelompok.md - Team & timeline
15. CHANGELOG.md - This file

---

## Known Issues & Limitations

### Non-Critical
1. Tidak ada pagination list HP admin (OK untuk ~20 HP)
2. Tidak ada search/filter di admin
3. Single admin account (no multi-user)
4. Bobot SAW fixed (tidak bisa diubah via UI)
5. Top 5 only (by design)
6. Single image per HP (no gallery)

### By Design
- Kriteria & profil tidak editable via UI (konsistensi)
- Chipset & Kamera dinilai manual (subjektif)
- RAM & Storage skala otomatis (objective)

---

## Tech Stack

### Backend
- PHP 8.x Native (no framework)
- PDO (prepared statements)
- MVC architecture
- Bcrypt password hashing
- Session-based auth

### Frontend
- HTML5 semantic
- CSS3 (variables, grid, flexbox)
- JavaScript ES6+
- Responsive design

### Database
- MySQL/MariaDB
- 5 tables normalized
- PDO connections

### Server
- Apache 2.4+
- XAMPP (development)
- .htaccess routing

---

## Security Features

✅ Password Hashing (bcrypt cost=10)  
✅ CSRF Protection (all forms)  
✅ SQL Injection Prevention (prepared statements)  
✅ XSS Prevention (htmlspecialchars output)  
✅ File Upload Validation (MIME + extension + size)  
✅ Session Security (requireLogin protection)  
✅ Input Sanitization (sanitize helper)  
✅ .htaccess Upload Protection (block script execution)

---

## File Structure Summary

```
SPK-Handphone/
├── app/ (13 files PHP)
│   ├── config/ (database.php)
│   ├── controllers/ (4 controllers)
│   ├── models/ (4 models)
│   ├── services/ (SawService.php)
│   └── helpers/ (3 helpers)
├── database/ (5 SQL files)
│   ├── migrations/ (2 files)
│   └── seeds/ (3 files)
├── docs/ (15 files markdown)
├── public/ (CSS, JS, images, tests)
│   ├── images/handphones/ (19 uploaded)
│   ├── css/ (style.css, admin.css + backups)
│   └── js/ (script.js)
├── tests/ (5 test files: test_db, test_models, test_password, test_saw_cli, test_saw_service)
├── views/ (11 files PHP)
│   ├── admin/ (6 files)
│   ├── layout/ (3 files)
│   └── recommendation/ (2 files)
├── .gitignore
├── README.md
└── handphones_data.json (draft, unused)
```

---

## Credits

**Development Team:**
- Yosi: Backend & Database Lead
- Moklas: System Analyst & UI/UX Designer
- Getar: Frontend Developer
- Vito: QA Tester & Documentation

**AI Assistant:**
- Kiro / Liv: Development assistance & code review

**Metodologi:** Simple Additive Weighting (SAW)  
**Mata Kuliah:** Teamwork Building  
**Semester:** 1 (16 minggu)

---

## Timeline

- **Minggu 1-4:** Inisiasi, analisis, perancangan
- **Minggu 5-8:** Development core & desain visual
- **Minggu 9-12:** Implementasi SAW & integrasi frontend
- **Minggu 13-16:** Testing, evaluasi, dokumentasi
- **1 November 2026:** Finalisasi fitur
- **10 November 2026:** Production ready - tested
- **20 Desember 2026:** Audit keamanan, perbaikan bug result view, sinkronisasi DB & dokumentasi (v1.0.1)

---

## License

Educational project untuk mata kuliah Teamwork Building.  
Tidak untuk distribusi komersial.

---

**Status:** Production Ready (95%)  
**Last Updated:** 20 Desember 2026  
**Version:** 1.0.2
