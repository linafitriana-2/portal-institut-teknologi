# AGENTS.md — Panduan Kerja Agen Proyek Portal Institut Teknologi

## Identitas & Acuan Utama
- Semua fitur, hak akses, dan struktur data wajib mengacu pada `docs/PRD.md`.
- Modul khusus proyek ini adalah **Publikasi dan Riset Dosen dengan Pencarian** (`researchers` dan `publications`).

## Stack Wajib
- Backend: Laravel 13 (PHP)
- Frontend: Blade Template, Tailwind CSS, Alpine.js (via Vite)
- Database: MySQL untuk pengembangan lokal, PostgreSQL (Supabase) untuk produksi
- Storage: Local disk saat lokal, Supabase Storage (S3) saat produksi

## Aturan Kode & Keamanan
1. **Dilarang keras** memasukkan file `.env`, API key, atau password ke dalam Git/commit.
2. Selalu gunakan validasi di sisi server (FormRequest atau `$request->validate()`).
3. Gunakan `slug` unik pada konten publik (`posts`, `study_programs`, `facilities`, `publications`).
4. Terapkan paginasi pada daftar berita, pengumuman, publikasi, dan tabel admin.
5. Pisahkan hak akses menggunakan middleware role (`admin` dan `editor`). Pastikan rute manajemen pengguna menolak `editor` dengan HTTP `403`.
6. Pastikan semua tampilan Blade responsif dan rapi pada viewport `360 px` dan `1366 px`.
7. Setiap perubahan fitur backend wajib disertai pengujian yang lulus dengan `php artisan test`.