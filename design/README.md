# Arsip Desain Google Stitch — Portal Institusi Politeknik

Dokumen ini mencatat hasil ekspor referensi desain dari Google Stitch ke direktori lokal `design/` sebagai acuan implementasi frontend Laravel (Blade, Tailwind CSS, Alpine.js). Seluruh file desain disimpan apa adanya tanpa modifikasi isi.

## Informasi Project

- **Nama Project Stitch:** `portal-politeknik`
- **Project ID:** `projects/1093089820824883741`
- **Tanggal Pengambilan:** 2026-12-23
- **Jumlah Screen Ditemukan:** 25 screen
- **Jumlah Screen Berhasil Diunduh (HTML):** 25 screen
- **Jumlah Screen Gagal Diunduh:** 0 screen
- **Aset Tambahan:**
  - `project-thumbnail.png` (2560x1600, `image/png`, 262.372 byte) — thumbnail project dari resource `projects/1093089820824883741/files/8712621004707757881`
  - Design System lengkap (`design-system/design.md`, `design-system/manifest.json`, dan 4 file komponen HTML di `design-system/components/`)

> **Catatan Keterbatasan Ekspor:** Pada metadata masing-masing dari 25 screen (`get_screen` / `list_screens`), objek `screenshot` bernilai kosong (`{}`), sehingga tidak tersedia file screenshot gambar terpisah per screen di server Stitch. Seluruh desain visual dan gambar ilustrasi tertanam tersedia dalam file HTML masing-masing screen (`htmlCode`).

---

## Informasi Design System

- **Nama Design System:** `Portal Institusi Politeknik — Design System`
- **Resource Name:** `assets/canvas_node_node_6354362643556942724`
- **File Tersimpan:**
  - `design-system/design.md` — Dokumentasi lengkap pedoman desain (warna, tipografi, layout & spacing, elevation, shapes, motion, voice & content strategy, daftar komponen).
  - `design-system/manifest.json` — Token desain terstruktur (warna, tipografi, radius, spacing, surface) dan definisi JSON komponen.
  - `design-system/components/badge.html` — Komponen `badge-status-open`, `badge-status-closed`, `badge-role-admin`, `badge-role-editor`, `badge-numeric`, `badge-dot`.
  - `design-system/components/button.html` — Komponen `button-primary`, `button-secondary`, `button-tertiary`, `button-primary-disabled`, `button-icon`, `button-with-icon`, `button-destructive`.
  - `design-system/components/card.html` — Komponen `card-elevated`, `card-action`, `card-interactive`.
  - `design-system/components/input-field.html` — Komponen `input-field-text`, `input-field-error`, `input-field-icon`.
- **Ringkasan Identitas Visual:**
  - **Warna Primer:** `#7F1D1D` (Deep Maroon)
  - **Warna Sekunder:** `#CA8A04` (Muted Gold)
  - **Background / Surface / Border:** `#FAFAF9` / `#FFFFFF` / `#E7E5E4`
  - **Teks Utama / Sekunder:** `#1C1917` / `#57534E`
  - **Status Semantik:** Buka `#15803D`, Ditutup `#6B7280`, Error & Hapus `#B91C1C`
  - **Font:** `Plus Jakarta Sans`
  - **Layout:** Container max `1280px`, kartu `rounded-xl`, tombol & input `rounded-lg`

---

## Daftar Seluruh Screen (25 Screen)

### A. Halaman Publik (13 Screen)

| No | Nama Screen di Stitch | Screen ID | Kategori | Perangkat & Ukuran | File Hasil Unduhan | Ukuran File | Status |
|---|---|---|---|---|---|---|---|
| 1 | Beranda — Desktop (1366px) | `node_16112275801064634408` | Publik | `DESKTOP` (1366x3716) | `public/home/beranda-desktop.html` | 8.060.411 byte | Berhasil |
| 2 | Beranda — Mobile (390px) | `node_5469852209625383923` | Publik | `MOBILE` (390x2183) | `public/home/beranda-mobile.html` | 2.129.841 byte | Berhasil |
| 3 | Visi dan Misi (/visi-misi) | `node_13872924075476816450` | Publik | `DESKTOP` (1366x1435) | `public/visi-misi/visi-dan-misi.html` | 16.696 byte | Berhasil |
| 4 | Program Studi (/program-studi) | `node_9814166047177777249` | Publik | `DESKTOP` (1366x1320) | `public/program-studi/program-studi.html` | 6.913.130 byte | Berhasil |
| 5 | Fasilitas Kampus (/fasilitas) | `node_14558696943406854228` | Publik | `DESKTOP` (1366x1258) | `public/fasilitas/fasilitas-kampus.html` | 7.299.573 byte | Berhasil |
| 6 | Daftar Berita (/berita) | `node_9128957436597405298` | Publik | `DESKTOP` (1366x1663) | `public/berita/daftar-berita.html` | 6.861.550 byte | Berhasil |
| 7 | Detail Berita (/berita/{slug}) | `node_16958434206449984867` | Publik | `DESKTOP` (1366x1336) | `public/berita/detail-berita.html` | 3.492.404 byte | Berhasil |
| 8 | Daftar Pengumuman (/pengumuman) | `node_11316964938827187972` | Publik | `DESKTOP` (1366x1273) | `public/pengumuman/daftar-pengumuman.html` | 17.456 byte | Berhasil |
| 9 | Detail Pengumuman (/pengumuman/{slug}) | `node_14906103976669088553` | Publik | `DESKTOP` (1366x1024) | `public/pengumuman/detail-pengumuman.html` | 13.692 byte | Berhasil |
| 10 | Daftar Mitra Industri (/mitra) | `node_14993387648277164982` | Publik | `DESKTOP` (1366x1296) | `public/mitra/daftar-mitra-industri.html` | 23.990 byte | Berhasil |
| 11 | Detail Mitra Industri (/mitra/{slug}) | `node_428850400272496264` | Publik | `DESKTOP` (1366x1024) | `public/mitra/detail-mitra-industri.html` | 14.445 byte | Berhasil |
| 12 | Daftar Lowongan Magang (/magang) | `node_2074861973684409373` | Publik | `DESKTOP` (1366x1456) | `public/magang/daftar-lowongan-magang.html` | 26.562 byte | Berhasil |
| 13 | Detail Lowongan Magang (/magang/{slug}) | `node_4097941335706925393` | Publik | `DESKTOP` (1366x1084) | `public/magang/detail-lowongan-magang.html` | 15.570 byte | Berhasil |

### B. Halaman Auth & Admin (12 Screen)

| No | Nama Screen di Stitch | Screen ID | Kategori | Perangkat & Ukuran | File Hasil Unduhan | Ukuran File | Status |
|---|---|---|---|---|---|---|---|
| 14 | Login Admin (/login) | `node_14438071804446607073` | Admin (Auth) | `DESKTOP` (1366x1024) | `admin/login/login-admin.html` | 9.530 byte | Berhasil |
| 15 | Dashboard Admin (/admin) | `node_3345819845875785675` | Admin | `DESKTOP` (1366x1024) | `admin/dashboard/dashboard-admin.html` | 19.699 byte | Berhasil |
| 16 | Dashboard Editor (/admin — Role Editor) | `node_3919998668459674473` | Admin | `DESKTOP` (1366x1024) | `admin/dashboard/dashboard-editor.html` | 17.382 byte | Berhasil |
| 17 | Manajemen Berita (/admin/news) | `node_7374697780226494270` | Admin | `DESKTOP` (1366x1024) | `admin/berita/manajemen-berita.html` | 3.502.874 byte | Berhasil |
| 18 | Manajemen Pengumuman (/admin/announcements) | `node_8244613293035340393` | Admin | `DESKTOP` (1366x1024) | `admin/pengumuman/manajemen-pengumuman.html` | 22.609 byte | Berhasil |
| 19 | Manajemen Program Studi (/admin/study-programs) | `node_9460830180345356621` | Admin | `DESKTOP` (1366x1024) | `admin/program-studi/manajemen-program-studi.html` | 2.482.066 byte | Berhasil |
| 20 | Manajemen Fasilitas (/admin/facilities) | `node_14009282313386335072` | Admin | `DESKTOP` (1366x1024) | `admin/fasilitas/manajemen-fasilitas.html` | 3.633.571 byte | Berhasil |
| 21 | Manajemen Mitra Industri (/admin/partners) | `node_6594960637600708807` | Admin | `DESKTOP` (1366x1024) | `admin/mitra/manajemen-mitra-industri.html` | 26.471 byte | Berhasil |
| 22 | Form Mitra Industri (/admin/partners/form) | `node_11923411077771516852` | Admin | `DESKTOP` (1366x1024) | `admin/mitra/form-mitra-industri.html` | 20.590 byte | Berhasil |
| 23 | Manajemen Lowongan Magang (/admin/internships) | `node_10048407723824043480` | Admin | `DESKTOP` (1366x1024) | `admin/magang/manajemen-lowongan-magang.html` | 28.087 byte | Berhasil |
| 24 | Form Lowongan Magang (/admin/internships/form) | `node_12073070296481914317` | Admin | `DESKTOP` (1366x1068) | `admin/magang/form-lowongan-magang.html` | 21.463 byte | Berhasil |
| 25 | Manajemen Pengguna (/admin/users) | `node_11957097078758846259` | Admin | `DESKTOP` (1366x1024) | `admin/pengguna/manajemen-pengguna.html` | 22.382 byte | Berhasil |

---

## Struktur Folder `design/`

```text
design/
├── README.md
├── project-thumbnail.png
├── design-system/
│   ├── design.md
│   ├── manifest.json
│   └── components/
│       ├── badge.html
│       ├── button.html
│       ├── card.html
│       └── input-field.html
├── public/
│   ├── home/
│   │   ├── beranda-desktop.html
│   │   └── beranda-mobile.html
│   ├── visi-misi/
│   │   └── visi-dan-misi.html
│   ├── program-studi/
│   │   └── program-studi.html
│   ├── fasilitas/
│   │   └── fasilitas-kampus.html
│   ├── berita/
│   │   ├── daftar-berita.html
│   │   └── detail-berita.html
│   ├── pengumuman/
│   │   ├── daftar-pengumuman.html
│   │   └── detail-pengumuman.html
│   ├── mitra/
│   │   ├── daftar-mitra-industri.html
│   │   └── detail-mitra-industri.html
│   └── magang/
│       ├── daftar-lowongan-magang.html
│       └── detail-lowongan-magang.html
└── admin/
    ├── login/
    │   └── login-admin.html
    ├── dashboard/
    │   ├── dashboard-admin.html
    │   └── dashboard-editor.html
    ├── berita/
    │   └── manajemen-berita.html
    ├── pengumuman/
    │   └── manajemen-pengumuman.html
    ├── program-studi/
    │   └── manajemen-program-studi.html
    ├── fasilitas/
    │   └── manajemen-fasilitas.html
    ├── mitra/
    │   ├── manajemen-mitra-industri.html
    │   └── form-mitra-industri.html
    ├── magang/
    │   ├── manajemen-lowongan-magang.html
    │   └── form-lowongan-magang.html
    └── pengguna/
        └── manajemen-pengguna.html
```
