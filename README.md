# PhoneFit — Sistem Pendukung Keputusan Pemilihan Handphone

Aplikasi web berbasis PHP Native (MVC) untuk membantu pengguna memilih smartphone terbaik sesuai kebutuhan dan anggaran menggunakan metode **Simple Additive Weighting (SAW)**.

## Tech Stack

- **Backend:** PHP Native (8.x+)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3 (Clean Tech Minimalist Light & Dark Mode), JavaScript (Vanilla)
- **Database Access:** PDO (PHP Data Objects)
- **Server:** Apache (XAMPP)
- **Architecture:** MVC (Model-View-Controller)

## Fitur

### Fitur Pengguna (Publik)
- **Home modern & dinamis:** hero frosted-glass, statistik otomatis dari database (jumlah smartphone, kriteria, dan profil), serta modal popup **Cara Kerja PhoneFit** (3 langkah SAW).
- **Cari Rekomendasi Split 2 Kolom:** kartu terpisah **Anggaran Maksimal** (auto-format titik ribuan `Rp 5.000.000` + chip cepat) dan **Profil Kebutuhan**, dengan sidebar sticky **Ringkasan Pilihan** dan bar **Estimasi Bobot SAW** asli dari database.
- **Hasil Ranking SAW Transparan:** tombol *Lihat Semua Hasil* (default Top 5), skor akhir, dan tabel matriks keputusan/normalisasi *collapsible* (`<details>/<summary>`).
- **Mode Terang & Mode Gelap (Dark Mode):** toggle tema di navbar publik, navbar admin, dan halaman login dengan penyimpanan otomatis di `localStorage` dan background samar bernuansa gelombang kaca.
- **Responsif & Placeholder Otomatis:** rapi di desktop maupun mobile, foto smartphone otomatis fallback ke `placeholder.svg` bila belum di-upload.

### Fitur Admin (PhoneFit Admin)
- Login aman dengan password hashing (`bcrypt`), tombol *show/hide password*, dan opsi *Ingat username* (`localStorage`).
- Dashboard statistik *real-time* dari database + 5 data handphone terbaru.
- Tabel handphone lengkap dengan pencarian server-side (`?q=`), pagination (8 data/halaman), dan thumbnail foto.
- Form tambah/edit dengan area upload *dropzone* dan *live preview* gambar.
- CSRF protection, prepared statements PDO, dan logout berbasis `POST`.

## Instalasi

### 1. Persyaratan Sistem
- XAMPP (PHP 8.x, MySQL, Apache)
- Browser modern (Chrome, Firefox, Edge)

### 2. Setup Database

**A. Buat Database**

Buka phpMyAdmin (`http://localhost/phpmyadmin`):

```sql
CREATE DATABASE spk_handphone CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**B. Import Migration**

Pilih database `spk_handphone`, lalu import berurutan:
1. `database/migrations/001_create_tables.sql`
2. `database/migrations/002_create_admins_table.sql`

**C. Import Data Seed (Opsional — total hingga 64 smartphone)**
1. `database/seeds/001_initial_data.sql` *(kriteria, profil, dan bobot SAW)*
2. `database/seeds/002_test_handphones.sql` *(10 smartphone awal)*
3. `database/seeds/003_add_10_phones.sql` *(10 smartphone tambahan)*
4. `database/seeds/004_add_4_phones.sql` *(4 smartphone mid-range populer, `WHERE NOT EXISTS`)*
5. `database/seeds/005_add_budget_phones.sql` *(20 smartphone kelas Rp 1–3 jutaan, `WHERE NOT EXISTS`)*
6. `database/seeds/006_add_midrange_phones.sql` *(20 smartphone kelas Rp 3–5,4 jutaan, `WHERE NOT EXISTS`)*

> Semua file seed `004`–`006` aman di-import ulang karena memakai pengecekan `WHERE NOT EXISTS`.

### 3. Konfigurasi

Cek `app/config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'spk_handphone');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 4. Jalankan Aplikasi
1. Start **Apache** dan **MySQL** di XAMPP.
2. Buka `http://localhost/SPK-Handphone/public/`.

## Kredensial Default Admin

- **URL:** `http://localhost/SPK-Handphone/public/admin/login`
- **Username:** `admin`
- **Password:** `admin123` *(hash bcrypt pada `database/migrations/002_create_admins_table.sql` telah diverifikasi)*

> **PENTING:** Ganti password default setelah login pertama jika aplikasi dipublikasikan.

## Struktur Project

```text
SPK-Handphone/
├── app/
│   ├── config/          # Konfigurasi database (singleton PDO)
│   ├── controllers/     # Controller (Home, Recommendation, Admin, Base)
│   ├── models/          # Model (Handphone, Criteria, Profile)
│   ├── services/        # Business logic (SawService)
│   └── helpers/         # Helper functions & CSRF
├── database/
│   ├── migrations/      # Schema database & tabel admin
│   └── seeds/           # Data awal & seed katalog (001–006)
├── docs/                # Dokumentasi teknis & CHANGELOG.md
├── public/              # Web root
│   ├── css/             # style.css & admin.css (Light/Dark + Glass)
│   ├── images/          # Background samar, favicon, placeholder, upload HP
│   ├── js/              # script.js & theme.js
│   └── index.php        # Entry point & routing
├── tests/               # Skrip pengujian (CLI & non-publik)
└── views/               # Template MVC (publik & admin)
```

## Dokumentasi Lengkap

- `docs/CHANGELOG.md`
- `docs/SAW_METHODOLOGY.md`
- `docs/DATABASE_DESIGN.md`
- `docs/PANDUAN_PENGGUNA.md`

**PhoneFit — Dibuat dengan PHP Native & Metode SAW**
