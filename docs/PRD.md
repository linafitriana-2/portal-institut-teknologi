# PRD — Portal Institut Teknologi (Project 3)

## 1. Informasi Proyek
- **Nama Proyek:** Portal Institut Teknologi (ITN / Institut Teknologi Nusantara)
- **Mahasiswa:** Lina Fitriana Rahmi (NIM: C030325065)
- **Nomor Proyek:** 3
- **Modul Khusus:** Publikasi dan Riset Dosen dengan Pencarian
- **Stack Teknologi:** Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL & Storage (Supabase), Vercel (deployment).

## 2. Tujuan
Membangun portal web resmi untuk sebuah Institut Teknologi yang menyajikan informasi profil kampus, berita, pengumuman, program studi, fasilitas, serta direktori publikasi dan riset dosen yang mudah dicari oleh publik dan mudah dikelola oleh admin maupun editor.

## 3. Fitur Publik (Tanpa Login)
1. **Beranda (Home):**
   - **Hero Section:** Banner utama institut, judul, subjudul, dan tombol aksi cepat menuju Program Studi & Publikasi Riset.
   - **Sambutan Rektor:** Foto, nama rektor, dan ringkasan sambutan.
   - **Berita Terbaru:** Menampilkan daftar berita terkini (dengan thumbnail, tanggal, ringkasan, dan tautan detail berbasis slug unik).
   - **Pengumuman Terbaru:** Daftar pengumuman penting kampus.
   - **Visi & Misi:** Ringkasan visi, misi, dan tujuan institut.
   - **Program Studi:** Daftar program studi unggulan (jenjang, akreditasi, deskripsi singkat).
   - **Fasilitas Kampus:** Daftar fasilitas/laboratorium lengkap dengan foto dan deskripsi.
   - **Sorotan Publikasi & Riset:** Cuplikan riset terbaru dengan tautan ke halaman pencarian penuh.
   - **Footer:** Informasi alamat, kontak, tautan cepat, dan hak cipta.
2. **Halaman Berita & Pengumuman:** Daftar dengan paginasi, filter kategori (`berita` / `pengumuman`), dan halaman detail menggunakan `slug` unik.
3. **Halaman Program Studi & Fasilitas:** Daftar lengkap program studi dan fasilitas kampus.
4. **Halaman Modul Khusus — Publikasi & Riset Dosen (`/publikasi`):**
   - Kolom pencarian berdasarkan judul publikasi, nama dosen/peneliti, atau kata kunci.
   - Filter berdasarkan tahun terbit dan jenis publikasi (Jurnal, Prosiding, Buku, Paten/Riset).
   - Paginasi hasil pencarian.
   - Halaman detail publikasi (`/publikasi/{slug}`) yang menampilkan abstrak, tahun, penerbit/jurnal, tautan DOI/URL, serta profil dosen peneliti terkait.
   - Halaman daftar/profil dosen peneliti (`/peneliti`).

## 4. Fitur Admin & Hak Akses (Role)
Terdapat 2 role pengguna:
- **Admin (`admin`):** Akses penuh ke seluruh modul, termasuk **Manajemen Pengguna (`users`)**.
- **Editor (`editor`):** Hanya boleh mengelola konten publik (**Berita & Pengumuman**, **Dosen/Peneliti**, dan **Publikasi/Riset**). Jika `editor` mencoba mengakses rute Manajemen Pengguna, sistem wajib menolak dengan status HTTP **`403 Forbidden`**.

Fitur panel admin (`/admin`):
- Login & Logout berbasis session Laravel.
- Dashboard ringkasan jumlah berita, pengumuman, prodi, fasilitas, peneliti, dan publikasi.
- CRUD Berita & Pengumuman (dengan validasi server, auto-generate `slug` unik, upload gambar, paginasi).
- CRUD Program Studi (khusus `admin`).
- CRUD Fasilitas (khusus `admin`, dengan upload foto).
- CRUD Dosen/Peneliti (`researchers` — dengan upload foto profil, NIDN, bidang keahlian).
- CRUD Publikasi & Riset (`publications` — relasi ke `researchers`, judul, `slug` unik, tahun, jenis, jurnal/penerbit, abstrak, tautan DOI).
- CRUD Manajemen Pengguna (`users` — khusus `admin`).

## 5. Rancangan Data Utama (Minimal 4 Tabel Selain `users`)
1. `users`: `id`, `name`, `email`, `password`, `role` (`admin` | `editor`), timestamps.
2. `posts`: `id`, `title`, `slug` (unique), `type` (`berita` | `pengumuman`), `excerpt`, `content`, `thumbnail`, `published_at`, `user_id` (FK), timestamps.
3. `study_programs`: `id`, `name`, `slug` (unique), `degree` (S1/S2/D4), `accreditation`, `description`, timestamps.
4. `facilities`: `id`, `name`, `slug` (unique), `description`, `image`, timestamps.
5. `researchers` *(modul khusus)*: `id`, `name`, `nidn` (unique), `study_program_id` (FK nullable), `expertise`, `email`, `photo`, `bio`, timestamps.
6. `publications` *(modul khusus)*: `id`, `researcher_id` (FK ke `researchers`), `title`, `slug` (unique), `type`, `year`, `venue`, `abstract`, `doi_url`, timestamps.

## 6. Kriteria Selesai (Acceptance Criteria)
- Seluruh halaman publik dan modul Publikasi & Riset Dosen tampil rapi pada lebar **360 px** (mobile) dan **1366 px** (desktop).
- Semua form admin memiliki validasi di sisi server; daftar konten mendukung paginasi; konten publik menggunakan `slug` unik.
- Minimal **5 feature test** lulus (`php artisan test`), termasuk 1 test yang membuktikan `editor` mendapat `403` pada manajemen pengguna.
- Database berjalan di PostgreSQL Supabase (Data API nonaktif) dan gambar tersimpan di Supabase Storage.
- Aplikasi berhasil di-deploy ke Vercel, dapat diakses publik, dan tidak ada `.env` atau API key di GitHub.