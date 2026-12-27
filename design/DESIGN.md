---
name: "ITN Academic Portal"
description: "Sistem desain modern, bersih, akademis, dan berwibawa untuk portal resmi Institut Teknologi Nusantara (ITN)."
---

## Overview

Sistem desain **ITN Academic Portal** dirancang untuk mencerminkan identitas **Institut Teknologi Nusantara (ITN)** sebagai institusi pendidikan tinggi teknik dan sains yang modern, terpercaya, dan berorientasi riset. Gaya visualnya memadukan estetika **Corporate / Modern** dengan **Minimalism** akademis: ruang putih yang lega, hierarki tipografi yang tegas, dan struktur grid yang presisi.

Target audiensnya meliputi calon mahasiswa, mahasiswa aktif, dosen peneliti, serta mitra industri dan akademik. Antarmuka harus membangkitkan rasa kredibilitas ilmiah, kejelasan informasi, dan kemudahan navigasi—baik di layar desktop (`1366px`) maupun perangkat seluler (`360px`).

## Colors

Palet warna berakar pada identitas visual ITN: biru tua/navy (`#0F172A` dan `#1E3A8A`) sebagai jangkar otoritas akademis, dipadukan dengan biru aksen teknologi (`#0284C7` / `#006398`) untuk elemen interaktif dan penanda inovasi, di atas latar belakang putih bersih (`#FFFFFF`) dan abu-abu lembut (`#F8FAFC`).

- **Brand & Accent:** `navy-deep` (`#0F172A`) digunakan untuk tipografi utama, hero gelap, dan footer institusi; `tech-blue` (`#0284C7`) digunakan untuk garis aksen, ikon teknologi, dan sorotan tautan.
- **Light Mode Surface & Roles:** `background` putih bersih (`#FFFFFF`) dan `surface-container-low` abu-abu lembut (`#F8FAFC`) memisahkan blok konten secara halus tanpa garis berat. `primary` (`#1E3A8A`) dan `secondary` (`#006398`) menjamin rasio kontras WCAG AA dengan teks putih (`#FFFFFF`).
- **Semantic Status:** Warna status (`success`, `warning`, `error`) hanya digunakan untuk badge akreditasi, status publikasi, dan umpan balik sistem—tidak pernah sebagai dekorasi.

```yaml
colors:
  navy-deep: "#0F172A"
  tech-blue: "#0284C7"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  light:
    primary: "#1E3A8A"
    on-primary: "#FFFFFF"
    primary-container: "#DBEAFE"
    on-primary-container: "#1E3A8A"
    secondary: "#006398"
    on-secondary: "#FFFFFF"
    secondary-container: "#E0F2FE"
    on-secondary-container: "#00476E"
    tertiary: "#0F172A"
    on-tertiary: "#FFFFFF"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FFFFFF"
    on-background: "#0F172A"
    surface: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F8FAFC"
    surface-container: "#F1F5F9"
    surface-container-high: "#E2E8F0"
    surface-container-highest: "#CBD5E1"
    on-surface: "#0F172A"
    on-surface-variant: "#475569"
    outline: "#64748B"
    outline-variant: "#CBD5E1"
    inverse-surface: "#0F172A"
    inverse-on-surface: "#F8FAFC"
  dark:
    primary: "#93C5FD"
    on-primary: "#0F172A"
    primary-container: "#1E3A8A"
    on-primary-container: "#DBEAFE"
    secondary: "#38BDF8"
    on-secondary: "#0F172A"
    secondary-container: "#00476E"
    on-secondary-container: "#E0F2FE"
    tertiary: "#E2E8F0"
    on-tertiary: "#0F172A"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#0F172A"
    on-background: "#F8FAFC"
    surface: "#0F172A"
    surface-container-lowest: "#020617"
    surface-container-low: "#1E293B"
    surface-container: "#1E293B"
    surface-container-high: "#334155"
    surface-container-highest: "#475569"
    on-surface: "#F8FAFC"
    on-surface-variant: "#CBD5E1"
    outline: "#94A3B8"
    outline-variant: "#334155"
    inverse-surface: "#F8FAFC"
    inverse-on-surface: "#0F172A"
```

## Typography

Sistem tipografi memadukan **Plus Jakarta Sans** untuk judul yang berwibawa dan geometris, **Instrument Sans** untuk teks isi yang sangat terbaca pada kepadatan informasi akademis, serta **Red Hat Mono** untuk kode referensi seperti NIDN, DOI, tahun terbit, dan angka statistik (`tabular-nums`).

Setiap level di atas `32px` memiliki padanan `-mobile` untuk menjaga proporsi rapi di viewport `360px`.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: -0.1px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.25px
  mono-sm:
    fontFamily: "Red Hat Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 18px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** (`max-w-7xl` / `1280px` di dalam viewport desktop `1366px`) dengan sistem 12 kolom dan gutter `24px`, serta **Fluid Grid** 1 kolom pada mobile (`360px`) dengan margin halaman `16px`. Skala spasi berbasis kelipatan `4px` / `8px` menjaga ritme vertikal antar-seksi (`64px`–`80px`) agar halaman tetap lega dan mudah dipindai.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layers** (perbedaan antara `light-surface` `#FFFFFF` dan `light-surface-container-low` `#F8FAFC`) serta **Low-contrast Outlines** (`border-light-outline-variant` `#CBD5E1` dengan ketebalan `1px`). Hindari bayangan tebal atau efek glassmorphism; gunakan bayangan halus (`shadow-sm`) hanya pada kartu interaktif saat hover atau dropdown navigasi.

## Shapes

Bahasa bentuk mengedepankan ketegasan struktural dengan sudut membulat yang terkendali: `8px` (`DEFAULT`) untuk tombol dan kolom input, `12px` (`md`) untuk kartu konten dan modul publikasi, serta `9999px` (`full`) khusus untuk badge akreditasi, kategori publikasi, dan avatar.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat fungsional, cepat, dan terukur. Perubahan status tombol dan tautan berlangsung dalam `150ms`, sedangkan transisi panel atau kartu menggunakan kurva perlambatan yang halus tanpa gerakan memantul. Seluruh animasi menghormati `prefers-reduced-motion` dan hanya menganimasikan `transform`, `opacity`, atau warna.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada Suara:** Akademis, profesional, jelas, dan informatif (Bahasa Indonesia baku yang modern). Hindari kata-kata klise pemasaran yang berlebihan.
- **Kapitalisasi:** Title Case untuk judul halaman, nama menu navigasi, dan label tombol utama; Sentence case untuk deskripsi, abstrak, dan metadata.
- **Label Tombol:** Gunakan frasa kata kerja yang spesifik (`Jelajahi Program Studi`, `Cari Publikasi Riset`, `Lihat Detail`, `Buka Tautan DOI`).
- **Format Angka & Tanggal:** Gunakan angka tabular (`tabular-nums`) untuk tahun terbit, NIDN, jumlah publikasi, dan paginasi. Format tanggal mengikuti gaya Indonesia (`24 Desember 2026`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Breadcrumb** → `@components/breadcrumb.html` — `breadcrumb-standard`, `breadcrumb-with-icon`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
