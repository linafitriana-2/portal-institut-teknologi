# Daftar Revisi Desain UI — Google Stitch (Project 3)

- **Proyek:** Portal Institut Teknologi Nusantara (ITN)
- **Mahasiswa:** Lina Fitriana Rahmi (NIM: C030325065)
- **Modul Khusus:** Publikasi dan Riset Dosen dengan Pencarian
- **Acuan Awal:** `docs/prompt-desain.md`

## Versi Awal (Generate Pertama)
Menghasilkan kerangka awal halaman Beranda, halaman Publikasi & Riset Dosen, dan halaman Detail Publikasi menggunakan palet warna biru navy (`#0F172A` / `#1E3A8A`) dan aksen biru teknologi (`#0284C7`).

## Revisi 1 — Penyempurnaan Modul Khusus Publikasi & Riset Dosen
- **Prompt Revisi:**
  > Perjelas halaman Publikasi dan Riset Dosen: buat bilah pencarian lebih menonjol di bagian atas lengkap dengan filter Tahun dan Jenis Publikasi (Jurnal, Prosiding, Buku), serta tampilkan nama dosen peneliti dan tombol Lihat Detail di setiap kartu publikasi.
- **Alasan Revisi:** Pada hasil awal, fitur pencarian dan filter publikasi belum cukup menonjol dan informasi dosen peneliti di kartu publikasi masih terlalu ringkas.
- **Perubahan yang Dihasilkan:**
  - Bilah pencarian kata kunci ditempatkan di bagian atas halaman beserta dropdown filter **Tahun** dan **Jenis Publikasi** (Jurnal, Prosiding, Buku).
  - Setiap kartu publikasi kini menampilkan judul, nama dosen peneliti, tahun terbit, badge jenis publikasi, serta tombol **Lihat Detail** menuju halaman detail publikasi.
  - Paginasi ditambahkan dengan jelas di bagian bawah daftar publikasi.

## Revisi 2 — Kelengkapan Bagian Wajib Beranda & Kerapian Responsif
- **Prompt Revisi:**
  > Pastikan halaman Beranda memuat semua bagian wajib secara berurutan (Hero, Sambutan Rektor, Visi-Misi, Program Studi, Fasilitas, Berita, Pengumuman, cuplikan Publikasi Riset, dan Footer) dengan jarak antar bagian yang lega serta mudah dibaca di layar mobile 360px.
- **Alasan Revisi:** Memastikan seluruh komponen wajib portal pada `docs/PRD.md` tampil lengkap dan tata letak tidak bertumpuk saat dibuka di layar kecil (`360 px`) maupun desktop (`1366 px`).
- **Perubahan yang Dihasilkan:**
  - Urutan bagian Beranda disusun rapi: Hero, Sambutan Rektor, Visi & Misi, Program Studi, Fasilitas, Berita Terbaru, Pengumuman Terbaru, Cuplikan Publikasi & Riset Dosen, dan Footer.
  - Jarak (*spacing*) antar bagian dan ukuran teks diperjelas agar tetap proporsional di tampilan desktop (`1366 px`) maupun mobile (`360 px`).

## Ringkasan Halaman Final
1. **Beranda (Home)** — lengkap dengan seluruh fitur dasar portal dan cuplikan riset.
2. **Publikasi & Riset Dosen** — lengkap dengan kolom pencarian, filter Tahun & Jenis, daftar kartu, dan paginasi.
3. **Detail Publikasi** — memuat judul, metadata, tautan DOI, abstrak, dan kartu profil dosen peneliti.