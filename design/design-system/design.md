---
name: "Portal Institusi Politeknik — Design System"
description: "Sistem desain institusi pendidikan tinggi vokasi yang modern, profesional, dan terstruktur dengan identitas Deep Maroon dan Muted Gold."
---

## Overview

Design system ini dirancang untuk **Portal Institusi Politeknik** yang mencakup halaman publik bagi calon mahasiswa, mahasiswa, dan mitra industri, serta portal admin untuk pengelolaan konten dan modul magang. Gaya visualnya mengusung pendekatan **Corporate / Modern** yang bersih, terpercaya, dan informatif—mengutamakan keterbacaan tinggi, hierarki informasi yang jelas, serta ruang putih yang lega tanpa elemen dekoratif berlebihan.

- **Target Pengguna:** Pengunjung publik (calon mahasiswa, orang tua, mitra industri, masyarakat umum) serta pengelola internal (Admin dan Editor).
- **Bahasa Visual:** Formal namun ramah, terstruktur dengan grid rapi, permukaan putih bersih di atas latar hangat `#FAFAF9`, serta identitas institusi Deep Maroon yang dipertegas oleh aksen Muted Gold.

## Colors

Palet warna berpusat pada **Deep Maroon** (`#7F1D1D`) sebagai identitas utama institusi untuk header, footer, dan navigasi aktif, dipadukan dengan **Muted Gold** (`#CA8A04`) untuk tombol CTA utama, highlight, dan penanda aktif. Seluruh permukaan menggunakan putih bersih (`#FFFFFF`) di atas latar hangat (`#FAFAF9`) dengan border halus (`#E7E5E4`) dan teks kontras tinggi (`#1C1917`).

- **Primary (`#7F1D1D`):** Identitas institusi pada navbar, footer, header admin, dan tombol sekunder berpenekanan tinggi.
- **Secondary (`#CA8A04`):** Aksen Muted Gold untuk CTA utama (seperti "Lihat Lowongan Magang"), badge unggulan, dan indikator aktif sidebar admin. Menggunakan teks gelap (`#1C1917`) di atas gold agar memenuhi standar kontras WCAG AA.
- **Status Semantik:** Hijau (`#15803D`) khusus untuk status lowongan **Buka**, abu-abu (`#6B7280`) untuk status **Ditutup**, dan merah (`#B91C1C`) khusus untuk validasi error dan aksi hapus.

```yaml
colors:
  primary: "#7F1D1D"
  on-primary: "#FFFFFF"
  primary-hover: "#65080D"
  primary-container: "#FFEDEB"
  on-primary-container: "#65080D"
  secondary: "#CA8A04"
  on-secondary: "#1C1917"
  secondary-hover: "#A16D00"
  secondary-container: "#FFEEDB"
  on-secondary-container: "#442C00"
  background: "#FAFAF9"
  on-background: "#1C1917"
  surface: "#FFFFFF"
  on-surface: "#1C1917"
  surface-container-low: "#FAFAF9"
  surface-container: "#F5F5F4"
  on-surface-variant: "#57534E"
  outline: "#E7E5E4"
  outline-variant: "#D6D3D1"
  status-open: "#15803D"
  on-status-open: "#FFFFFF"
  status-open-container: "#DCFCE7"
  on-status-open-container: "#003916"
  status-closed: "#6B7280"
  on-status-closed: "#FFFFFF"
  status-closed-container: "#F3F4F6"
  on-status-closed-container: "#2A313D"
  error: "#B91C1C"
  on-error: "#FFFFFF"
  error-container: "#FFEDEA"
  on-error-container: "#690005"
```

## Typography

Seluruh antarmuka menggunakan **Plus Jakarta Sans** untuk menjaga kesatuan karakter yang modern, geometris, dan sangat mudah dibaca pada desktop maupun mobile. Angka pada kuota, tanggal, dan statistik menggunakan `tabular-nums` agar sejajar rapi dalam kartu maupun tabel admin.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 54px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 26px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 30px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
  title-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
```

## Layout & Spacing

Tata letak publik menggunakan container terpusat dengan lebar maksimal **1280px** dan padding horizontal responsif (`16px` pada mobile, `24px` pada tablet/desktop). Grid kartu menggunakan 3–4 kolom pada desktop (1366px), 2 kolom pada tablet, dan 1 kolom pada mobile (360px). Portal admin menggunakan satu layout konsisten dengan sidebar kiri tetap (`260px` pada desktop, drawer geser pada mobile) dan area konten utama yang responsif.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  section-mobile: 40px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui kontras permukaan (`#FFFFFF` di atas `#FAFAF9`), garis tepi tipis `1px` (`#E7E5E4`), dan bayangan halus (`shadow-sm`). Tidak menggunakan efek kaca buram (*glassmorphism*) atau bayangan tebal agar antarmuka terasa ringan, cepat dipindai, dan cocok diimplementasikan langsung dengan Tailwind CSS standar.

## Shapes

Sudut membulat diterapkan secara konsisten untuk membedakan hierarki wadah dan elemen interaktif:
- **Kartu & Panel (`xl`: `12px` / `rounded-xl`):** Kartu berita, kartu mitra, kartu lowongan magang, kartu statistik admin, dan panel form.
- **Tombol & Input (`lg`: `8px` / `rounded-lg`):** Seluruh tombol aksi, kolom pencarian, dropdown filter, dan input form.
- **Badge Status (`full`: `9999px` / `rounded-full`):** Penanda status Buka/Ditutup dan role pengguna.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  lg: 8px
  xl: 12px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat fungsional dan cepat untuk umpan balik interaksi (hover tombol, fokus input, buka/tutup drawer mobile) tanpa animasi dekoratif yang mengganggu pembacaan konten akademik.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada Bahasa:** Bahasa Indonesia baku yang profesional, informatif, dan lugas. Menghindari kata-kata promosi berlebihan.
- **Kapitalisasi:** Title Case untuk judul halaman, nama menu navigasi, dan tombol aksi utama; Sentence case untuk deskripsi, paragraf, dan pesan status.
- **Label Aksi:** Menggunakan frasa kerja yang jelas (*"Lihat Lowongan Magang"*, *"Lihat Detail Mitra"*, *"Simpan Perubahan"*).
- **Format Data:** Tanggal menggunakan format Indonesia yang konsisten (misal `15 Jan 2027`), kuota menggunakan format `N Kuota` atau `N Peserta`, dan data mitra menggunakan nama perusahaan ilustratif tanpa klaim kerja sama resmi.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
