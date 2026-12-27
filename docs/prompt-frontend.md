# Prompt Frontend — Portal Institut Teknologi (Project 3)

Baca `AGENTS.md`, `docs/PRD.md`, dan referensi desain di folder `design/`.
Bangun seluruh tampilan halaman publik menggunakan **Laravel 13 Blade**, **Tailwind CSS**, dan **Alpine.js** (pastikan Alpine.js diimpor dan diinisialisasi di `resources/js/app.js` serta dipakai untuk menu mobile/interaksi).

## Halaman Publik yang Wajib Dibangun
1. **Layout Utama (`resources/views/layouts/app.blade.php`):**
   - Navbar responsif (menu desktop + tombol hamburger Alpine.js untuk mobile) berisi tautan: Beranda, Berita & Pengumuman, Program Studi, Fasilitas, Publikasi & Riset, serta tombol Login Admin.
   - Footer institusi lengkap dengan alamat, kontak, tautan cepat, dan hak cipta Institut Teknologi Nusantara (ITN).
2. **Beranda (`/`):**
   - Hero section modern bertema institut teknologi dengan tombol CTA ke Program Studi dan Publikasi & Riset.
   - Sambutan Rektor, Visi & Misi, Program Studi, Fasilitas Kampus, Berita Terbaru, Pengumuman Terbaru, dan Cuplikan Publikasi & Riset Dosen terbaru.
3. **Berita & Pengumuman (`/berita`, `/pengumuman`, dan detail `/berita/{slug}`):**
   - Daftar artikel dengan kartu rapi, badge kategori (`Berita` / `Pengumuman`), gambar placeholder yang rapi, dan tampilan paginasi.
4. **Program Studi (`/program-studi`) dan Fasilitas (`/fasilitas`).**
5. **Modul Khusus — Publikasi & Riset Dosen (`/publikasi`, `/publikasi/{slug}`, dan `/peneliti`):**
   - Bilah pencarian kata kunci (judul publikasi / nama dosen), dropdown filter Tahun, dropdown filter Jenis Publikasi (Jurnal, Prosiding, Buku), daftar kartu publikasi, dan paginasi.
   - Halaman detail publikasi yang memuat judul, tahun, jenis, nama jurnal/penerbit, tautan DOI, abstrak, dan kartu profil singkat dosen peneliti.

## Syarat Tampilan & Teknis
- Gunakan data dummy sementara di controller agar seluruh halaman langsung bisa dibuka dan diuji sebelum backend database selesai di Tugas 9.
- Tampilan wajib rapi, proporsional, dan **tidak ada horizontal scroll** pada lebar **1366 px** (desktop) maupun **360 px** (mobile).
- Jalankan `npm run build` di akhir untuk memastikan aset Tailwind CSS dan Alpine.js ter-compile tanpa error.