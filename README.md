# SPK Handphone (Simple Additive Weighting)

Aplikasi web Sistem Pendukung Keputusan (SPK) pemilihan handphone menggunakan metode **Simple Additive Weighting (SAW)**, dibangun dengan PHP Native MVC, MySQL PDO, dan Bootstrap/Clean Tech Minimalist UI.

## Fitur Utama
1. **Clean Tech Minimalist Light Mode**: Tampilan UI modern, bersih, profesional, dan responsif.
2. **Pencarian Rekomendasi Pintar**: Filter berdasarkan anggaran dan profil kebutuhan (Gaming, Fotografi, Daily).
3. **Toggle Lihat Semua Hasil SAW**: Menampilkan Top 5 rekomendasi secara default dengan opsi melihat seluruh alternatif lolos filter.
4. **Transparansi Perhitungan**: Matriks Keputusan (X), Matriks Ternormalisasi (R), dan Skor Terbobot (V) lengkap dengan collapsible `<details>`.
5. **Admin Panel Lengkap**: 
   - 4 Stat Cards & 5 HP Terbaru di Dashboard.
   - Manajemen Data Handphone dengan Search & Pagination.
   - Upload gambar dengan Live Preview (FileReader).
   - Keamanan tingkat lanjut: CSRF protection, POST-only logout, session regeneration, escaped outputs, dan prepared statements.
