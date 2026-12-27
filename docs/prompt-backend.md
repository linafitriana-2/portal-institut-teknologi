# Prompt Backend — Portal Institut Teknologi (Project 3)

Baca `AGENTS.md` dan `docs/PRD.md`.
Bangun seluruh backend, database, autentikasi, hak akses role, CRUD admin, dan feature test untuk **Portal Institut Teknologi Nusantara (ITN)** menggunakan **Laravel 13**, **Blade**, **Tailwind CSS**, dan **Alpine.js**.

## 1. Database, Migration, Model & Seeder
Pastikan terdapat **5 tabel utama selain `users`** (memenuhi syarat minimal 4 tabel selain `users`):
1. `users`: tambahkan kolom `role` (`admin` atau `editor`, default `editor`).
2. `posts`: `id`, `title`, `slug` (unique), `type` (`berita` | `pengumuman`), `excerpt`, `content`, `thumbnail` (nullable), `published_at` (nullable), `user_id` (FK ke `users`), timestamps.
3. `study_programs`: `id`, `name`, `slug` (unique), `degree`, `accreditation`, `description`, timestamps.
4. `facilities`: `id`, `name`, `slug` (unique), `description`, `image` (nullable), timestamps.
5. `researchers` *(modul khusus)*: `id`, `name`, `nidn` (unique), `study_program_id` (FK nullable ke `study_programs`), `expertise`, `email`, `photo` (nullable), `bio` (nullable), timestamps.
6. `publications` *(modul khusus)*: `id`, `researcher_id` (FK ke `researchers` cascadeOnDelete), `title`, `slug` (unique), `type` (`Jurnal` | `Prosiding` | `Buku` | `Riset`), `year`, `venue`, `abstract`, `doi_url` (nullable), timestamps.

Buat `DatabaseSeeder` dengan data awal yang realistis untuk Institut Teknologi, termasuk:
- Akun Admin: `admin@itn.ac.id` / password `password123` (role `admin`).
- Akun Editor: `editor@itn.ac.id` / password `password123` (role `editor`).
- Data awal untuk `posts` (berita & pengumuman), `study_programs`, `facilities`, `researchers`, dan `publications`.

## 2. Sambungkan Halaman Publik ke Database
- Ganti seluruh data dummy pada controller publik Tugas 8 agar mengambil data nyata dari database.
- Pastikan fitur **pencarian & filter Publikasi & Riset Dosen** (`/publikasi`) bekerja nyata di database (cari berdasarkan judul publikasi, nama dosen peneliti, atau kata kunci; filter berdasarkan `year` dan `type`; gunakan paginasi).
- Pastikan semua konten publik memakai `slug` unik.

## 3. Autentikasi, Role & Panel Admin (`/admin`)
- Bangun halaman Login (`/login`) dan Logout (`/logout`) berbasis session Laravel.
- Buat middleware role untuk memisahkan `admin` dan `editor`:
  - **`admin`:** akses penuh ke semua modul CRUD (`posts`, `study_programs`, `facilities`, `researchers`, `publications`, dan `users`).
  - **`editor`:** hanya boleh mengakses dashboard serta CRUD `posts`, `researchers`, dan `publications`. Jika `editor` mengakses rute manajemen pengguna (`/admin/users*`) atau modul khusus admin, sistem **wajib menolak dengan HTTP `403 Forbidden`**.
- Bangun layout admin Blade + Tailwind CSS + Alpine.js yang rapi dan responsif.
- Setiap form CRUD wajib memiliki **validasi di sisi server**, **paginasi** pada daftar tabel, pembuatan **`slug` unik** otomatis, dan **upload gambar** menggunakan disk yang mudah dikonfigurasi via `FILESYSTEM_DISK` (siap dipindahkan ke Supabase Storage di Tugas 11).

## 4. Pengujian (Minimal 5 Feature Test)
Tulis feature test (PHPUnit/Pest) yang mencakup minimal 5 skenario penting, dan **wajib menyertakan**:
1. Halaman publik (Beranda & pencarian `/publikasi`) dapat diakses dan memfilter hasil dengan benar.
2. Login `admin` dan `editor` berhasil, serta tamu (belum login) diarahkan ke `/login` saat membuka `/admin`.
3. `admin` dapat membuat, mengubah, dan menghapus data modul khusus (`researchers` dan `publications`) dengan validasi server.
4. `editor` dapat mengelola konten yang diizinkan (`posts` / `publications`).
5. **`editor` ditolak dengan status `403`** saat mencoba mengakses manajemen pengguna (`/admin/users`).

Setelah selesai, jalankan `php artisan migrate:fresh --seed` dan `php artisan test` hingga seluruh test lulus.