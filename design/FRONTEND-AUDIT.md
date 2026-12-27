# Audit Persiapan Implementasi Frontend — Portal Institusi Politeknik

Dokumen ini merupakan hasil audit teknis persiapan implementasi frontend Laravel 13 (Blade, Tailwind CSS, Alpine.js) berdasarkan pemeriksaan terhadap:
- `AGENTS.md`
- `docs/PRD.md`
- `docs/prompt-desain.md`
- `design/design-system/design.md`, `design/design-system/manifest.json`, dan seluruh file dalam `design/design-system/components/`
- Seluruh 25 file HTML hasil ekspor Google Stitch dalam `design/public/` dan `design/admin/`

Audit dilakukan tanpa mengubah kode aplikasi, konfigurasi, dokumen acuan, maupun desain asli di Stitch.

---

## 1. Daftar Halaman dan File Desain

Total aset desain yang diperiksa: **25 screen HTML** (13 halaman publik, 12 halaman auth & admin) dan **1 Design System** (dengan 4 file komponen HTML).

### A. Halaman Publik (13 File)

| No | Nama Screen di Stitch | Route Target | File Desain Lokal | Perangkat / Ukuran Kanvas | Fitur Interaksi JS di Desain |
|---|---|---|---|---|---|
| 1 | Beranda — Desktop (1366px) | `/` | `design/public/home/beranda-desktop.html` | Desktop (`1366x3716`) | Toggle drawer navigasi mobile (`#mobileMenuBtn` / `#mobileNavDrawer`) |
| 2 | Beranda — Mobile (390px) | `/` (referensi mobile) | `design/public/home/beranda-mobile.html` | Mobile (`390x2183`) | Toggle drawer navigasi mobile (`#mobileMenuBtn` / `#mobileDrawer`) |
| 3 | Visi dan Misi (`/visi-misi`) | `/visi-misi` | `design/public/visi-misi/visi-dan-misi.html` | Desktop (`1366x1435`) | Toggle drawer navigasi mobile |
| 4 | Program Studi (`/program-studi`) | `/program-studi` | `design/public/program-studi/program-studi.html` | Desktop (`1366x1320`) | Toggle drawer navigasi mobile |
| 5 | Fasilitas Kampus (`/fasilitas`) | `/fasilitas` | `design/public/fasilitas/fasilitas-kampus.html` | Desktop (`1366x1258`) | Toggle drawer navigasi mobile |
| 6 | Daftar Berita (`/berita`) | `/berita` | `design/public/berita/daftar-berita.html` | Desktop (`1366x1663`) | Toggle drawer navigasi mobile |
| 7 | Detail Berita (`/berita/{slug}`) | `/berita/{slug}` | `design/public/berita/detail-berita.html` | Desktop (`1366x1336`) | Toggle drawer navigasi mobile |
| 8 | Daftar Pengumuman (`/pengumuman`) | `/pengumuman` | `design/public/pengumuman/daftar-pengumuman.html` | Desktop (`1366x1273`) | Toggle drawer navigasi mobile |
| 9 | Detail Pengumuman (`/pengumuman/{slug}`) | `/pengumuman/{slug}` | `design/public/pengumuman/detail-pengumuman.html` | Desktop (`1366x1024`) | Toggle drawer navigasi mobile |
| 10 | Daftar Mitra Industri (`/mitra`) | `/mitra` | `design/public/mitra/daftar-mitra-industri.html` | Desktop (`1366x1296`) | Toggle drawer navigasi mobile |
| 11 | Detail Mitra Industri (`/mitra/{slug}`) | `/mitra/{slug}` | `design/public/mitra/detail-mitra-industri.html` | Desktop (`1366x1024`) | Toggle drawer navigasi mobile |
| 12 | Daftar Lowongan Magang (`/magang`) | `/magang` | `design/public/magang/daftar-lowongan-magang.html` | Desktop (`1366x1456`) | Tab filter status (`Semua`/`Buka`/`Ditutup`) + drawer navigasi mobile |
| 13 | Detail Lowongan Magang (`/magang/{slug}`) | `/magang/{slug}` | `design/public/magang/detail-lowongan-magang.html` | Desktop (`1366x1084`) | Toggle drawer navigasi mobile |

### B. Halaman Auth & Admin (12 File)

| No | Nama Screen di Stitch | Route Target | File Desain Lokal | Ukuran Kanvas | Fitur Interaksi JS di Desain |
|---|---|---|---|---|---|
| 14 | Login Admin (`/login`) | `/login` | `design/admin/login/login-admin.html` | Desktop (`1366x1024`) | Toggle visibilitas password & simulasi alert error login |
| 15 | Dashboard Admin (`/admin`) | `/admin` | `design/admin/dashboard/dashboard-admin.html` | Desktop (`1366x1024`) | Drawer sidebar mobile (`#sidebarToggle` / `#mobileSidebarDrawer`) |
| 16 | Dashboard Editor (`/admin — Role Editor`) | `/admin` (role Editor) | `design/admin/dashboard/dashboard-editor.html` | Desktop (`1366x1024`) | Drawer sidebar mobile (sidebar menyembunyikan menu Program Studi, Fasilitas, Pengguna) |
| 17 | Manajemen Berita (`/admin/news`) | `/admin/news` | `design/admin/berita/manajemen-berita.html` | Desktop (`1366x1024`) | Toggle panel form tambah/edit inline + drawer sidebar mobile |
| 18 | Manajemen Pengumuman (`/admin/announcements`) | `/admin/announcements` | `design/admin/pengumuman/manajemen-pengumuman.html` | Desktop (`1366x1024`) | Toggle panel form tambah/edit inline + drawer sidebar mobile |
| 19 | Manajemen Program Studi (`/admin/study-programs`) | `/admin/study-programs` | `design/admin/program-studi/manajemen-program-studi.html` | Desktop (`1366x1024`) | Toggle panel form tambah/edit inline + drawer sidebar mobile |
| 20 | Manajemen Fasilitas (`/admin/facilities`) | `/admin/facilities` | `design/admin/fasilitas/manajemen-fasilitas.html` | Desktop (`1366x1024`) | Toggle panel form tambah/edit inline + drawer sidebar mobile |
| 21 | Manajemen Mitra Industri (`/admin/partners`) | `/admin/partners` | `design/admin/mitra/manajemen-mitra-industri.html` | Desktop (`1366x1024`) | Toggle panel form ringkas inline + drawer sidebar mobile |
| 22 | Form Mitra Industri (`/admin/partners/form`) | `/admin/partners/create` & `.../edit` | `design/admin/mitra/form-mitra-industri.html` | Desktop (`1366x1024`) | Switch demo Mode Tambah/Edit + drawer sidebar mobile |
| 23 | Manajemen Lowongan Magang (`/admin/internships`) | `/admin/internships` | `design/admin/magang/manajemen-lowongan-magang.html` | Desktop (`1366x1024`) | Toggle panel form inline + drawer sidebar mobile |
| 24 | Form Lowongan Magang (`/admin/internships/form`) | `/admin/internships/create` & `.../edit` | `design/admin/magang/form-lowongan-magang.html` | Desktop (`1366x1068`) | Switch demo Mode Tambah/Edit + drawer sidebar mobile |
| 25 | Manajemen Pengguna (`/admin/users`) | `/admin/users` | `design/admin/pengguna/manajemen-pengguna.html` | Desktop (`1366x1024`) | Toggle panel form tambah/edit inline + drawer sidebar mobile |

### C. Design System (`design/design-system/`)

- `design/design-system/design.md` — Dokumentasi palet warna, tipografi, layout, spacing, elevation, shapes, motion, voice & content strategy.
- `design/design-system/manifest.json` — Definisi token desain terstruktur (`colors`, `type`, `spacing`, `radius`, `surface`) dan spesifikasi komponen.
- `design/design-system/components/badge.html` — `badge-status-open`, `badge-status-closed`, `badge-role-admin`, `badge-role-editor`, `badge-numeric`, `badge-dot`.
- `design/design-system/components/button.html` — `button-primary`, `button-secondary`, `button-tertiary`, `button-primary-disabled`, `button-icon`, `button-with-icon`, `button-destructive`.
- `design/design-system/components/card.html` — `card-elevated`, `card-action`, `card-interactive`.
- `design/design-system/components/input-field.html` — `input-field-text`, `input-field-error`, `input-field-icon`.

---

## 2. Analisis Layout, Struktur, dan Responsivitas

### A. Layout & Struktur
1. **Portal Publik:**
   - **Navbar sticky (`h-16`)**: Latar `bg-primary` (`#7F1D1D`), teks `text-on-primary` (`#FFFFFF`), logo inisial `PN` + nama institusi di kiri, 5 tautan navigasi desktop (`hidden lg:flex`: *Profil*, *Program Studi*, *Berita*, *Mitra & Magang*, *Fasilitas*), tombol CTA *Login Admin* (`bg-secondary`), dan tombol hamburger (`lg:hidden`).
   - **Container:** `max-w-[1280px] mx-auto px-4 md:px-6` pada seluruh halaman.
   - **Beranda (`beranda-desktop.html`):** Mengikuti urutan 8 section pada `docs/prompt-desain.md`: Navbar → Hero Banner (foto + overlay gradasi maroon + 2 CTA) → Sambutan Direktur (grid 12 kolom: 4 foto + 8 kutipan) → Mitra Industri Unggulan (latar putih, grid logo 2/3/6 kolom) → Lowongan Magang Terbaru (3 kartu grid) → Berita & Pengumuman (grid 12 kolom: 7 kolom berita + 5 kolom daftar pengumuman) → Program Studi & Fasilitas (3 kartu prodi + 2 kartu foto fasilitas) → Footer 4 kolom.
   - **Halaman Sekunder Publik:** Menggunakan breadcrumb, header judul + deskripsi singkat, bar pencarian/filter (untuk daftar berita, pengumuman, mitra, dan magang), konten utama (grid 1–3 kolom atau layout 8+4 kolom pada halaman detail), serta pagination.
2. **Auth (`/login`):**
   - Layout terpusat vertikal/horizontal (`min-h-screen flex flex-col justify-center items-center px-4 py-12`) dengan kartu `max-w-md`, ikon gembok/email, tombol tampilkan/sembunyikan password, dan alert error. Tidak ada pendaftaran publik.
3. **Portal Admin (`/admin/*`):**
   - Satu sistem layout konsisten:
     - **Sidebar kiri tetap (`w-64`, `hidden lg:flex bg-primary`)** dengan 4 grup menu: *Utama* (Dashboard), *Konten Kampus* (Berita, Pengumuman, Program Studi, Fasilitas), *Modul Industri* (Mitra Industri, Lowongan Magang), dan *Sistem* (Manajemen Pengguna).
     - **Drawer sidebar mobile (`lg:hidden`)** lengkap dengan backdrop gelap dan tombol tutup.
     - **Topbar sticky (`h-16 bg-surface border-b border-outline`)**: Tombol toggle mobile, judul halaman aktif, nama pengguna + badge role (`Admin` emas / `Editor` maroon lembut), tombol *Logout*.
     - **Pembagian role pada navigasi:** `dashboard-editor.html` hanya menampilkan menu *Dashboard*, *Berita*, *Pengumuman*, *Mitra Industri*, dan *Lowongan Magang*. Menu *Program Studi*, *Fasilitas*, dan *Manajemen Pengguna* disembunyikan untuk Editor.

### B. Evaluasi Responsivitas (Desktop 1366 px & Mobile 360 px)
- Seluruh halaman publik memakai grid responsif (`grid-cols-1`, `md:grid-cols-2`, `lg:grid-cols-3` / `lg:grid-cols-12`) dan container `px-4 md:px-6`.
- Tombol Hero pada mobile bertumpuk vertikal (`flex-col sm:flex-row items-stretch sm:items-center`).
- Seluruh 11 halaman admin yang memuat tabel (2 dashboard + 7 halaman manajemen) membungkus `<table>` dengan `<div class="overflow-x-auto">` serta menggunakan `whitespace-nowrap` pada `<th>` dan wrapper tombol aksi agar halaman tidak melebar pada layar 360 px.
- Input `file` menggunakan `w-full max-w-full` agar tidak meluber pada kontainer kecil.
- **Hal yang perlu diperhatikan saat implementasi untuk 360 px:**
  - `beranda-mobile.html` didesain pada kanvas `390px` (bukan `360px`) dan hanya menampilkan sebagian section (Hero, Sambutan, Mitra, Lowongan, Footer ringkas). Implementasi Blade harus memakai struktur section lengkap dari `beranda-desktop.html` dengan kelas responsif penuh agar berjalan baik di `360px`.
  - Pada `daftar-lowongan-magang.html`, baris tab status (`Semua (6)`, `Buka (4)`, `Ditutup (2)`) belum memiliki `flex-wrap`. Pada lebar `360px`, tambahkan `flex-wrap` agar tombol tab tidak memotong layar bila teks/angka memanjang.

---

## 3. Pemetaan Halaman Desain ke Blade Laravel

### A. Layout Utama (`resources/views/layouts/`)

| File Desain Acuan | Target View Blade | Kegunaan |
|---|---|---|
| Header & Footer dari `beranda-desktop.html` + subhalaman publik | `resources/views/layouts/public.blade.php` | Layout utama seluruh halaman publik (sticky navbar + mobile drawer Alpine.js + slot konten + footer penuh). |
| Sidebar & Topbar dari `dashboard-admin.html` & `dashboard-editor.html` | `resources/views/layouts/admin.blade.php` | Layout tunggal panel admin & editor (sidebar kiri adaptif role, mobile sidebar drawer Alpine.js, topbar user/role/logout). |
| Struktur dasar `login-admin.html` | `resources/views/layouts/auth.blade.php` | Layout halaman autentikasi (`/login`). |

### B. Halaman Publik (`resources/views/public/`)

| No | File Desain Acuan | Target View Blade | Route Laravel | Keterangan Implementasi |
|---|---|---|---|---|
| 1 | `public/home/beranda-desktop.html` & `beranda-mobile.html` | `resources/views/public/home.blade.php` | `GET /` (`home`) | Menggabungkan kelengkapan 8 section desktop dan tata letak responsif mobile. |
| 2 | `public/visi-misi/visi-dan-misi.html` | `resources/views/public/visi-misi.blade.php` | `GET /visi-misi` (`profile.visi-misi`) | Menampilkan profil, visi, misi, dan nilai institusi. |
| 3 | `public/program-studi/program-studi.html` | `resources/views/public/study-programs/index.blade.php` | `GET /program-studi` (`study-programs.index`) | Grid daftar program studi dari tabel `study_programs`. |
| 4 | `public/fasilitas/fasilitas-kampus.html` | `resources/views/public/facilities/index.blade.php` | `GET /fasilitas` (`facilities.index`) | Grid daftar fasilitas dari tabel `facilities`. |
| 5 | `public/berita/daftar-berita.html` | `resources/views/public/news/index.blade.php` | `GET /berita` (`news.index`) | Pencarian + grid kartu berita + pagination dari `news`. |
| 6 | `public/berita/detail-berita.html` | `resources/views/public/news/show.blade.php` | `GET /berita/{slug}` (`news.show`) | Artikel berita + sidebar berita lainnya. |
| 7 | `public/pengumuman/daftar-pengumuman.html` | `resources/views/public/announcements/index.blade.php` | `GET /pengumuman` (`announcements.index`) | Pencarian + daftar pengumuman + pagination dari `announcements`. |
| 8 | `public/pengumuman/detail-pengumuman.html` | `resources/views/public/announcements/show.blade.php` | `GET /pengumuman/{slug}` (`announcements.show`) | Isi pengumuman + sidebar informasi pelaksanaan. |
| 9 | `public/mitra/daftar-mitra-industri.html` | `resources/views/public/partners/index.blade.php` | `GET /mitra` (`partners.index`) | Pencarian nama, filter bidang industri, grid mitra, pagination (`partners`). |
| 10 | `public/mitra/detail-mitra-industri.html` | `resources/views/public/partners/show.blade.php` | `GET /mitra/{slug}` (`partners.show`) | Detail mitra lengkap (logo, nama, deskripsi, alamat, bidang, website, status). |
| 11 | `public/magang/daftar-lowongan-magang.html` | `resources/views/public/internships/index.blade.php` | `GET /magang` (`internships.index`) | Pencarian posisi, filter perusahaan & lokasi, tab status (`Semua`/`Buka`/`Ditutup`), grid lowongan, pagination (`internships`). |
| 12 | `public/magang/detail-lowongan-magang.html` | `resources/views/public/internships/show.blade.php` | `GET /magang/{slug}` (`internships.show`) | Header posisi + deskripsi + persyaratan + ringkasan + info mitra (tanpa form lamaran). |

### C. Halaman Auth & Admin (`resources/views/auth/` & `resources/views/admin/`)

| No | File Desain Acuan | Target View Blade | Route Laravel | Hak Akses |
|---|---|---|---|---|
| 13 | `admin/login/login-admin.html` | `resources/views/auth/login.blade.php` | `GET /login`, `POST /login` | Tamu (Guest) |
| 14 | `admin/dashboard/dashboard-admin.html` & `dashboard-editor.html` | `resources/views/admin/dashboard.blade.php` | `GET /admin` (`admin.dashboard`) | Admin & Editor |
| 15 | `admin/berita/manajemen-berita.html` | `resources/views/admin/news/index.blade.php` (+ `_form.blade.php` / `create.blade.php` / `edit.blade.php`) | `Route::resource('admin/news', ...)` | Admin & Editor |
| 16 | `admin/pengumuman/manajemen-pengumuman.html` | `resources/views/admin/announcements/index.blade.php` (+ form) | `Route::resource('admin/announcements', ...)` | Admin & Editor |
| 17 | `admin/program-studi/manajemen-program-studi.html` | `resources/views/admin/study-programs/index.blade.php` (+ form) | `Route::resource('admin/study-programs', ...)` | **Admin saja** (Editor → 403) |
| 18 | `admin/fasilitas/manajemen-fasilitas.html` | `resources/views/admin/facilities/index.blade.php` (+ form) | `Route::resource('admin/facilities', ...)` | **Admin saja** (Editor → 403) |
| 19 | `admin/mitra/manajemen-mitra-industri.html` | `resources/views/admin/partners/index.blade.php` | `GET /admin/partners` | Admin & Editor |
| 20 | `admin/mitra/form-mitra-industri.html` | `resources/views/admin/partners/create.blade.php`, `edit.blade.php`, `_form.blade.php` | `/admin/partners/create`, `/{partner}/edit` | Admin & Editor |
| 21 | `admin/magang/manajemen-lowongan-magang.html` | `resources/views/admin/internships/index.blade.php` | `GET /admin/internships` | Admin & Editor |
| 22 | `admin/magang/form-lowongan-magang.html` | `resources/views/admin/internships/create.blade.php`, `edit.blade.php`, `_form.blade.php` | `/admin/internships/create`, `/{internship}/edit` | Admin & Editor |
| 23 | `admin/pengguna/manajemen-pengguna.html` | `resources/views/admin/users/index.blade.php` (+ form) | `Route::resource('admin/users', ...)` | **Admin saja** (Editor → 403) |

---

## 4. Komponen & Aset yang Dapat Digunakan Kembali

### A. Komponen Blade Reusable (`resources/views/components/`)

Berdasarkan `design/design-system/components/` dan pola yang berulang di ke-25 HTML:

1. **Navigasi & Struktural:**
   - `x-public.navbar` — Sticky header maroon, active state per route, login CTA, dan mobile drawer (konversi dari vanilla JS ke Alpine.js `x-data="{ open: false }"`).
   - `x-public.footer` — Footer 4 kolom standar (mengacu `beranda-desktop.html` yang paling lengkap).
   - `x-admin.sidebar` — Sidebar maroon (`256px`/`w-64`) dengan pemisahan menu berdasarkan role (`Admin` vs `Editor`) + sinkronisasi ke mobile drawer.
   - `x-admin.topbar` — Header sticky admin berisi tombol drawer mobile, judul halaman, nama user, role badge, dan form `POST /logout`.
   - `x-breadcrumb` — Breadcrumb dengan ikon `chevron_right`.
   - `x-pagination` — View pagination custom Laravel (`vendor/pagination/tailwind.blade.php`) sesuai style tombol halaman Stitch (`tabular-nums`, active `bg-primary text-on-primary`).
2. **Komponen UI Inti (dari `design/design-system/components/`):**
   - `x-badge` (`badge.html`) — Varian: `status-open` (*Buka* / *Aktif* / *Terbit*), `status-closed` (*Ditutup* / *Nonaktif* / *Draf*), `role-admin`, `role-editor`, `program-level` (`D3`/`D4`), `numeric`, `dot`.
   - `x-button` (`button.html`) — Varian: `primary` (Gold `#CA8A04`), `secondary` (Maroon `#7F1D1D`), `tertiary` (Outline), `icon`, `with-icon`, `destructive` (`#B91C1C`), dan state `disabled`.
   - `x-card.stat` (`card-elevated`) — 4 kartu statistik dashboard admin.
   - `x-card.internship` (`card-action`) — Kartu lowongan magang pada Beranda & `/magang`.
   - `x-card.partner` (`card-action` varian mitra) — Kartu mitra industri pada `/mitra` dengan dukungan `<img>` logo dan fallback inisial.
   - `x-card.news` (`card-interactive`) — Kartu berita pada Beranda & `/berita`.
   - `x-input`, `x-select`, `x-textarea`, `x-file-input` (`input-field.html`) — Mendukung label, ikon kiri opsional, `aria-describedby`, hint, serta error state otomatis menggunakan `@error($name)` (`border-error text-error`).
   - `x-alert` — Kotak notifikasi validasi error (seperti `#loginError` pada `login-admin.html`) dan flash message sukses (`status-open-container`).
   - `x-admin.table` — Wrapper `bg-surface border border-outline rounded-xl shadow-sm overflow-hidden` + `<div class="overflow-x-auto">` + slot pagination.
   - `x-confirm-delete` — Dialog konfirmasi hapus berbasis Alpine.js sebelum submit form `DELETE` (direkomendasikan untuk melengkapi tombol `Hapus` statis pada tabel admin).

### B. Aset Gambar yang Dapat Digunakan Kembali

Terdapat **10 gambar JPEG** yang tertanam sebagai base64 di file HTML (diidentifikasi lewat atribut `data-stitch-original-src`) dan **1 PNG thumbnail project**:

| Nama Asli di Stitch | Ukuran Perkiraan | Digunakan di Screen | Saran Penggunaan di Proyek |
|---|---|---|---|
| `hero_campus_lab.jpg` | ~892 KB | `beranda-desktop.html`, `beranda-mobile.html`, `daftar-berita.html` | Gambar Hero Banner & seeder berita |
| `director_portrait.jpg` | ~695 KB | `beranda-desktop.html`, `beranda-mobile.html` | Foto Sambutan Direktur di Beranda |
| `news_workshop.jpg` | ~894 KB | `beranda-desktop.html`, `daftar-berita.html`, `detail-berita.html`, `program-studi.html`, `fasilitas-kampus.html`, `manajemen-berita.html` | Seeder gambar Berita / Fasilitas IoT |
| `news_industry.jpg` | ~755 KB | `beranda-desktop.html`, `daftar-berita.html`, `detail-berita.html`, `program-studi.html`, `manajemen-berita.html` | Seeder gambar Berita / Prodi Logistik |
| `news_lab_cnc.jpg` | ~959 KB | `beranda-desktop.html`, `daftar-berita.html`, `detail-berita.html`, `program-studi.html`, `fasilitas-kampus.html`, `manajemen-berita.html`, `manajemen-program-studi.html` | Seeder gambar Berita / Lab CNC |
| `facility_lab_ti.jpg` | ~887 KB | `beranda-desktop.html`, `program-studi.html`, `fasilitas-kampus.html`, `manajemen-program-studi.html`, `manajemen-fasilitas.html` | Seeder gambar Prodi TI & Lab Komputasi |
| `facility_workshop.jpg` | ~934 KB | `beranda-desktop.html`, `program-studi.html`, `fasilitas-kampus.html`, `manajemen-fasilitas.html` | Seeder gambar Prodi Elektro & Bengkel Otomasi |
| `prodi_akuntansi.jpg` | ~743 KB | `program-studi.html`, `daftar-berita.html` | Seeder gambar Prodi Akuntansi |
| `facility_library.jpg` | ~887 KB | `fasilitas-kampus.html`, `daftar-berita.html`, `manajemen-fasilitas.html` | Seeder gambar Perpustakaan Digital |
| `facility_auditorium.jpg` | ~902 KB | `fasilitas-kampus.html` | Seeder gambar Auditorium Utama |
| `project-thumbnail.png` | 262 KB (`2560x1600`) | `design/project-thumbnail.png` | Arsip dokumentasi saja |

---

## 5. Design Token yang Harus Diterapkan

Seluruh 25 screen HTML dan `design/design-system/manifest.json` menggunakan definisi token Tailwind yang identik. Berikut token yang wajib didaftarkan ke konfigurasi Tailwind proyek Laravel (`tailwind.config.js` / `@theme`):

### A. Palet Warna
- **Brand & Aksi:**
  - `primary`: `#7F1D1D`, `on-primary`: `#FFFFFF`, `primary-hover`: `#65080D`, `primary-container`: `#FFEDEB`, `on-primary-container`: `#65080D`
  - `secondary`: `#CA8A04`, `on-secondary`: `#1C1917`, `secondary-hover`: `#A16D00`, `secondary-container`: `#FFEEDB`, `on-secondary-container`: `#442C00`
- **Permukaan & Teks:**
  - `background`: `#FAFAF9`, `on-background`: `#1C1917`
  - `surface`: `#FFFFFF`, `on-surface`: `#1C1917`, `surface-container-low`: `#FAFAF9`, `surface-container`: `#F5F5F4`, `on-surface-variant`: `#57534E`
  - `outline`: `#E7E5E4`, `outline-variant`: `#D6D3D1`
- **Status Semantik:**
  - `status-open`: `#15803D`, `on-status-open`: `#FFFFFF`, `status-open-container`: `#DCFCE7`, `on-status-open-container`: `#003916`
  - `status-closed`: `#6B7280`, `on-status-closed`: `#FFFFFF`, `status-closed-container`: `#F3F4F6`, `on-status-closed-container`: `#2A313D`
  - `error`: `#B91C1C`, `on-error`: `#FFFFFF`, `error-container`: `#FFEDEA`, `on-error-container`: `#690005`

### B. Tipografi & Ikon
- **Font Family:** `Plus Jakarta Sans` (weights `400`, `500`, `600`, `700`) untuk seluruh kelompok `display`, `headline`, `title`, `body`, `label`.
- **Font Size Tokens:**
  - `display-lg`: `44px` (`line-height: 54px`, `letter-spacing: -0.5px`, `font-weight: 700`)
  - `display-lg-mobile`: `28px` (`line-height: 36px`, `letter-spacing: -0.25px`, `font-weight: 700`)
  - `headline-lg`: `26px` (`line-height: 34px`, `letter-spacing: -0.25px`, `font-weight: 600`)
  - `headline-md`: `22px` (`line-height: 30px`, `font-weight: 600`)
  - `title-md`: `18px` (`line-height: 26px`, `font-weight: 600`)
  - `title-sm`: `16px` (`line-height: 24px`, `font-weight: 600`)
  - `body-lg`: `16px` (`line-height: 26px`, `font-weight: 400`)
  - `body-md`: `14px` (`line-height: 22px`, `font-weight: 400`)
  - `label-lg`: `14px` (`line-height: 20px`, `font-weight: 600`)
  - `label-md`: `13px` (`line-height: 18px`, `font-weight: 500`)
  - `label-sm`: `12px` (`line-height: 16px`, `font-weight: 600`)
- **Angka:** Terapkan `tabular-nums` pada kuota, tanggal, statistik dashboard, dan nomor halaman.
- **Ikon:** `Material Symbols Outlined` (atau ikon SVG setara bila di-bundle lokal agar tidak bergantung CDN saat offline).

### C. Radius, Spacing & Motion
- **Border Radius:** `sm: 4px`, `DEFAULT: 8px`, `lg: 8px`, `xl: 12px` (kartu & panel), `full: 9999px` (badge).
- **Spacing:** `gutter-xs: 4px`, `gutter-sm: 8px`, `gutter-md: 16px`, `gutter-lg: 24px`, `gutter-xl: 32px`, `section: 64px`, `section-mobile: 40px`, `page-margin: 24px`.
- **Container:** `max-w-[1280px] mx-auto px-4 md:px-6`.
- **Transition:** `state-change: 150ms ease-out`, `surface-enter: 220ms cubic-bezier(0.2, 0, 0, 1)`, `surface-exit: 150ms cubic-bezier(0.3, 0, 1, 1)`.

---

## 6. Fitur PRD yang Belum Memiliki Desain

Hasil pencocokan seluruh kewajiban pada `docs/PRD.md` terhadap 25 screen Stitch:

1. **Pengelolaan Informasi Profil Institusi di Admin (`PRD §2 item 10` & `§3.A`):**
   - PRD mewajibkan Admin dapat mengelola informasi profil institusi yang ditampilkan pada halaman publik (dan Editor dilarang mengaksesnya → HTTP 403).
   - **Belum tersedia screen desain** untuk halaman/form `/admin/profile` (atau sejenisnya) untuk mengedit Hero, Sambutan Direktur, Visi, Misi, alamat, kontak, dan media sosial.
   - **Catatan klarifikasi:** Pada daftar 7 tabel utama `PRD §4` dan `AGENTS.md §5` (`users`, `partners`, `internships`, `news`, `announcements`, `study_programs`, `facilities`), belum tercantum tabel khusus untuk profil institusi. Perlu konfirmasi pengguna sebelum menambahkan tabel baru atau halaman admin baru.
2. **Halaman Error HTTP 403 Forbidden & 404 Not Found (`PRD §3.B` & `AGENTS.md §4`):**
   - PRD & AGENTS.md mewajibkan respons HTTP 403 saat Editor mengakses fitur terlarang (manajemen pengguna, program studi, fasilitas, profil institusi). Belum ada screen desain khusus untuk `errors/403.blade.php` dan `errors/404.blade.php`.
3. **Navigasi Langsung ke `/pengumuman` & Pemisahan Sub-tautan `Mitra & Magang`:**
   - Pada navbar seluruh halaman publik hanya terdapat 5 tautan (`Profil`, `Program Studi`, `Berita`, `Mitra & Magang`, `Fasilitas`). Belum ada desain dropdown/sub-tautan pada `Mitra & Magang` untuk memilih langsung ke `/mitra` vs `/magang`, maupun akses langsung ke `/pengumuman` dari header.

---

## 7. Ketidaksesuaian Desain dengan PRD, AGENTS.md, dan Antar-Screen

### A. Ketidaksesuaian Teknis dengan `AGENTS.md` & `PRD.md`
1. **Vanilla JS vs Alpine.js (`AGENTS.md §2`):** Seluruh interaksi UI pada 25 HTML Stitch (drawer mobile, tab status, toggle password, toggle form inline) memakai vanilla JS (`addEventListener`). Pada implementasi Laravel wajib diganti menjadi **Alpine.js** (`x-data`, `x-show`, `x-cloak`, `@click`).
2. **Lebar Mobile Kanvas 390 px vs Target 360 px (`AGENTS.md §6 & §11`):** `beranda-mobile.html` dibuat pada lebar `390px` dan tidak menyertakan section *Berita & Pengumuman* serta *Program Studi & Fasilitas*. Implementasi Blade harus menggunakan seluruh section dari `beranda-desktop.html` dengan pengujian ulang di lebar `360px`.
3. **Tailwind CDN vs Build Vite Lokal (`AGENTS.md §2`):** HTML Stitch memakai `https://cdn.tailwindcss.com` dan config inline; pada Laravel 13 harus dikompilasi melalui Vite + Tailwind CSS dengan seluruh custom tokens dari `manifest.json`.
4. **Filter/Tab Client-Side vs Server-Side Pagination (`PRD §1` & `§5`):** Pada `daftar-lowongan-magang.html`, tombol tab status (`Semua`, `Buka`, `Ditutup`) menyaring kartu secara client-side pada DOM. Dalam Laravel dengan pagination server-side (`paginate()`), filter pencarian, perusahaan, lokasi, dan status harus dikirim sebagai query parameter GET agar pagination akurat.

### B. Ketidaksesuaian Data & Field Form antara Desain dan PRD/Database
1. **Program Studi (`manajemen-program-studi.html` vs `program-studi.html`):**
   - Halaman publik menampilkan badge jenjang (`Sarjana Terapan (D4)` / `Ahli Madya (D3)`), tetapi form di `manajemen-program-studi.html` **tidak memiliki field Jenjang** (hanya `Nama Program Studi`, `Slug`, `Gambar`, `Deskripsi`).
2. **Berita & Pengumuman (`manajemen-berita.html`, `manajemen-pengumuman.html`, `detail-pengumuman.html`):**
   - Form admin menyertakan field `Ringkasan` dan `Status Publikasi (Terbit/Draf)`.
   - `detail-pengumuman.html` menampilkan blok sidebar `Informasi Pelaksanaan` (*Hari & Tanggal*, *Waktu*, *Lokasi*, *Unit Penerbit*). Perlu diputuskan apakah field-field tersebut masuk skema tabel `news`/`announcements` atau bersifat opsional/bagian dari isi konten.
3. **Mitra Industri (`daftar-mitra-industri.html`, `detail-mitra-industri.html`, `manajemen-mitra-industri.html`, `form-mitra-industri.html`):**
   - Desain menggunakan **kotak inisial monogram** (`NT`, `KM`, dll.) alih-alih tag `<img>` untuk logo perusahaan, padahal PRD & AGENTS.md mewajibkan upload dan tampilan logo perusahaan (disimpan di Supabase Storage). Implementasi Blade harus menampilkan `<img>` logo mitra dengan fallback monogram bila logo belum ada.
   - `detail-mitra-industri.html` menampilkan periode tahun pada status (`Aktif (2025–2028)`), sedangkan `form-mitra-industri.html` hanya menyediakan dropdown `Aktif` / `Nonaktif`.
4. **Pengelolaan Pengguna (`manajemen-pengguna.html`):**
   - Form tidak menyertakan input `Konfirmasi Password` maupun keterangan bahwa password opsional saat mode Edit.
5. **Pola CRUD Admin Duplikat (Form Inline vs Halaman Form Terpisah):**
   - `manajemen-mitra-industri.html` dan `manajemen-lowongan-magang.html` masing-masing memiliki form inline tersembunyi (`hidden`), **sekaligus** ada file terpisah `form-mitra-industri.html` dan `form-lowongan-magang.html`. Saat implementasi Laravel, gunakan satu pola konsisten (disarankan halaman form terpisah `create`/`edit` untuk Mitra & Lowongan yang memiliki banyak field, atau seragam untuk semua modul).
6. **Ketidakkonsistenan Kecil Antar-Halaman Publik:**
   - **Footer subhalaman:** `beranda-desktop.html` memiliki footer lengkap (4 kolom, 4 link navigasi, media sosial Instagram/LinkedIn/YouTube, dan baris copyright `© 2026`), sedangkan 11 subhalaman publik lain memiliki footer yang lebih ringkas (tanpa tautan media sosial dan tanpa baris copyright). Implementasi Blade harus menggunakan satu partial footer lengkap dari `beranda-desktop.html`.
   - **Navbar aktif pada `/pengumuman`:** `daftar-pengumuman.html` dan `detail-pengumuman.html` menandai menu `Berita` sebagai menu aktif.

### C. Fitur pada Desain yang Tidak Disebut Secara Eksplisit di PRD (Tambahan UI Aman / Sesuai `prompt-desain.md`)
Tidak ditemukan fitur terlarang (tidak ada lamaran online, tidak ada registrasi publik, tidak ada pembayaran atau chat). Penambahan elemen UI yang ada di desain namun tidak dirinci di PRD:
- Blok **Nilai-Nilai Institusi** (*Integritas*, *Kompetensi*, *Kolaborasi*) pada `visi-dan-misi.html`.
- Sidebar **Berita Lainnya** pada `detail-berita.html` dan **Informasi Pelaksanaan** pada `detail-pengumuman.html`.
- Kolom pencarian pada `daftar-berita.html`, `daftar-pengumuman.html`, dan 6 halaman tabel admin (sesuai `prompt-desain.md §5.D`).
- Tab counter jumlah (`Semua (6)`, `Buka (4)`, `Ditutup (2)`) pada `daftar-lowongan-magang.html`.
- Tombol demo `Mode Tambah / Mode Edit` pada `form-mitra-industri.html` dan `form-lowongan-magang.html` (artefak pratinjau desain statis, tidak perlu dibawa ke aplikasi produksi Laravel).

---

## 8. Rekomendasi Urutan Implementasi

Berdasarkan urutan modul UAS dan aturan pada `AGENTS.md`:

1. **Tahap 1 — Setup Proyek Laravel 13, Tailwind Tokens & Alpine.js:**
   - Konfigurasi Tailwind CSS dengan seluruh color, font (`Plus Jakarta Sans`), radius, dan spacing tokens dari `design/design-system/manifest.json`.
   - Pasang Alpine.js untuk interaksi frontend dan siapkan aset ikon serta 10 gambar contoh dari arsip Stitch ke penyimpanan/seeder.
2. **Tahap 2 — Skema Database, Relasi & Konfirmasi Gap Skema:**
   - Konfirmasi kepada pengguna terkait keputusan: (a) penyimpanan data *Profil Institusi* (`PRD §2 item 10`), (b) field tambahan hasil temuan desain (*jenjang* prodi, *ringkasan/status publikasi* berita & pengumuman, *informasi pelaksanaan* pengumuman).
   - Buat migrasi dan model untuk 7 tabel wajib (`users`, `partners`, `internships`, `news`, `announcements`, `study_programs`, `facilities`) dengan relasi `Partner` → `Internship` (`belongsTo`/`hasMany`), kolom `slug` unik, serta konfigurasi disk Supabase Storage.
3. **Tahap 3 — Autentikasi, Middleware Role & Proteksi 403:**
   - Implementasi `/login` (`auth/login.blade.php`) dan `POST /logout`.
   - Terapkan middleware/Gate/Policy untuk role `admin` dan `editor` agar akses Editor ke `/admin/users`, `/admin/study-programs`, `/admin/facilities` (dan profil institusi) mengembalikan **HTTP 403**.
   - Siapkan layout `layouts/admin.blade.php` dengan sidebar kondisional sesuai role dan `layouts/public.blade.php` dengan navbar/footer tunggal.
4. **Tahap 4 — Pembuatan Komponen Blade Reusable:**
   - Bangun komponen `x-badge`, `x-button`, `x-card.*`, `x-input`/`x-select`/`x-textarea`, `x-alert`, `x-breadcrumb`, `x-pagination`, dan modal konfirmasi hapus Alpine.js.
5. **Tahap 5 — Implementasi Halaman Publik Dasar:**
   - Beranda (`/`), Visi & Misi (`/visi-misi`), Program Studi (`/program-studi`), Fasilitas (`/fasilitas`), Berita (`/berita`, `/berita/{slug}`), dan Pengumuman (`/pengumuman`, `/pengumuman/{slug}`).
6. **Tahap 6 — Implementasi Modul Khusus Publik (Mitra Industri & Lowongan Magang):**
   - `/mitra` (pencarian, filter bidang industri, pagination), `/mitra/{slug}`, `/magang` (pencarian, filter mitra, filter lokasi, tab status server-side, pagination), dan `/magang/{slug}`.
7. **Tahap 7 — Implementasi Dashboard & CRUD Admin/Editor:**
   - `/admin` (statistik + lowongan mendekati tutup).
   - CRUD Berita, Pengumuman, Mitra Industri (upload logo ke Supabase Storage), Lowongan Magang (relasi ke Mitra), Program Studi (Admin), Fasilitas (Admin), dan Manajemen Pengguna (Admin).
8. **Tahap 8 — Pengujian & Audit Responsivitas Akhir:**
   - Tulis dan jalankan minimal 5 Feature Tests (termasuk pembuktian Editor mendapat HTTP 403 pada pengelolaan pengguna dan halaman khusus Admin).
   - Verifikasi tampilan responsif pada viewport `360px` (termasuk horizontal scroll tabel admin) dan `1366px`.
