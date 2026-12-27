# PROMPT DESAIN GOOGLE STITCH
# PORTAL INSTITUSI POLITEKNIK

## 1. PERAN DAN TUJUAN

Bertindak sebagai UI/UX Designer profesional yang bertugas merancang antarmuka website Portal Institusi Politeknik untuk Project 02 UAS mata kuliah WEB.

Buat rancangan website institusi pendidikan yang modern, profesional, informatif, mudah digunakan, dan responsif.

Website memiliki dua bagian utama:
1. Halaman publik untuk pengunjung.
2. Halaman admin untuk pengelolaan konten.

Fokus khusus proyek adalah modul Mitra Industri dan Lowongan Magang.

Gunakan dokumen PRD sebagai acuan kebutuhan fitur. Jangan menambahkan fitur di luar kebutuhan yang telah ditentukan.

## 2. DESIGN SYSTEM

### A. Palet Warna

Gunakan warna berikut secara konsisten:

- Primer: #7F1D1D (Deep Maroon), digunakan untuk header, footer, navigasi aktif, dan elemen identitas utama.
- Sekunder: #CA8A04 (Muted Gold), digunakan untuk tombol utama, highlight, dan badge aktif.
- Background: #FAFAF9 (Warm Off-White).
- Surface: #FFFFFF.
- Border: #E7E5E4.
- Teks utama: #1C1917.
- Teks sekunder: #57534E.
- Status Buka: #15803D.
- Status Ditutup: #6B7280.
- Error dan Hapus: #B91C1C.

Pastikan warna teks dan latar memiliki kontras yang baik agar mudah dibaca.

### B. Tipografi

Gunakan font Plus Jakarta Sans.

Panduan ukuran:
- H1 Hero desktop: 36–48 px, Bold.
- H1 Hero mobile: 26–30 px, Bold.
- H2 Section: 24–28 px, SemiBold.
- H3 Card Title: 16–18 px, SemiBold.
- Body: 14–16 px, Regular.
- Line height body: 1.6.

### C. Bentuk dan Spacing

- Kartu menggunakan rounded-xl.
- Tombol dan input menggunakan rounded-lg.
- Gunakan shadow-sm secara halus.
- Lebar maksimal container 1280 px.
- Padding container: px-4 md:px-6.
- Gunakan jarak antar elemen secara konsisten.
- Hindari tampilan terlalu ramai dan elemen dekoratif berlebihan.

## 3. SITEMAP DAN STRUKTUR HALAMAN

### A. Halaman Publik

Buat rancangan untuk halaman berikut:

1. `/` — Beranda.
2. `/visi-misi` — Profil, visi, dan misi.
3. `/program-studi` — Daftar program studi.
4. `/fasilitas` — Daftar fasilitas dan laboratorium.
5. `/berita` — Daftar berita.
6. `/berita/{slug}` — Detail berita.
7. `/pengumuman` — Daftar pengumuman.
8. `/pengumuman/{slug}` — Detail pengumuman.
9. `/mitra` — Daftar mitra industri.
10. `/mitra/{slug}` — Detail mitra industri.
11. `/magang` — Daftar lowongan magang.
12. `/magang/{slug}` — Detail lowongan magang.

Halaman daftar berita, pengumuman, dan lowongan menggunakan pagination sesuai kebutuhan.

Slug konten publik harus unik.

### B. Halaman Auth dan Admin

Buat rancangan untuk:

1. `/login` — Login Admin dan Editor.
2. `/admin` — Dashboard.
3. `/admin/news` — Pengelolaan berita.
4. `/admin/announcements` — Pengelolaan pengumuman.
5. `/admin/study-programs` — Pengelolaan program studi.
6. `/admin/facilities` — Pengelolaan fasilitas.
7. `/admin/partners` — Pengelolaan mitra industri.
8. `/admin/internships` — Pengelolaan lowongan magang.
9. `/admin/users` — Pengelolaan pengguna.

Jangan membuat halaman admin duplikat. Gunakan satu sistem layout admin yang konsisten untuk seluruh halaman pengelolaan.

## 4. RANCANGAN HALAMAN PUBLIK

### A. Beranda (`/`)

Susun halaman dengan urutan section berikut:

**1. Navbar**
- Logo dan nama Politeknik di sebelah kiri.
- Menu Profil.
- Menu Program Studi.
- Menu Berita.
- Menu Mitra dan Magang.
- Menu Fasilitas.
- Tombol Login Admin di sebelah kanan.
- Navbar menggunakan posisi sticky.
- Pada mobile, navigasi berubah menjadi tombol hamburger.

**2. Hero Banner**
- Gunakan foto laboratorium, kegiatan praktik, atau lingkungan pendidikan.
- Gunakan overlay gradasi Deep Maroon.
- Tampilkan judul utama yang kuat.
- Tampilkan deskripsi singkat.
- Tombol CTA pertama: Lihat Lowongan Magang, menggunakan warna gold.
- Tombol CTA kedua: Jelajahi Program Studi, menggunakan outline putih.

**3. Sambutan Direktur**
- Gunakan layout dua kolom.
- Foto potret di sebelah kiri.
- Kutipan sambutan di sebelah kanan.
- Tampilkan nama dan jabatan.
- Gunakan data ilustratif apabila informasi resmi belum tersedia.

**4. Mitra Industri Unggulan**
- Gunakan section berlatar putih.
- Tampilkan grid logo mitra.
- Tampilkan nama perusahaan.
- Sediakan tombol Lihat Semua Mitra.
- Gunakan data contoh ilustratif, bukan klaim kerja sama resmi.

**5. Lowongan Magang Terbaru**
- Tampilkan grid kartu lowongan.
- Setiap kartu menampilkan judul posisi, nama mitra, lokasi, kuota, batas pendaftaran, dan status.
- Gunakan badge hijau untuk status Buka.
- Gunakan badge abu-abu untuk status Ditutup.
- Sediakan tombol Lihat Semua Lowongan.

**6. Berita dan Pengumuman**
- Gunakan layout dua kolom.
- Bagian kiri menampilkan tiga kartu berita.
- Setiap kartu berita memiliki thumbnail, tanggal, dan judul.
- Bagian kanan menampilkan empat pengumuman terbaru dalam daftar ringkas.
- Sediakan tautan untuk melihat seluruh berita dan pengumuman.

**7. Program Studi dan Fasilitas**
- Tampilkan program studi dalam bentuk kartu.
- Tampilkan foto fasilitas, bengkel, atau laboratorium.
- Gunakan tata letak yang rapi dan mudah dibaca.

**8. Footer**
- Gunakan latar Deep Maroon.
- Tampilkan informasi alamat institusi.
- Tampilkan tautan navigasi.
- Tampilkan informasi kontak.
- Tampilkan tautan media sosial.
- Gunakan susunan yang responsif.

### B. Halaman Daftar Mitra Industri (`/mitra`)

Buat halaman dengan komponen:

- Judul halaman.
- Deskripsi singkat.
- Breadcrumb.
- Kolom pencarian.
- Filter bidang industri berdasarkan informasi yang tersedia.
- Grid kartu mitra.
- Logo perusahaan.
- Nama perusahaan.
- Bidang industri.
- Alamat atau kota.
- Tautan website.
- Tombol untuk melihat detail mitra.
- Pagination.

Gunakan kartu dengan desain konsisten dan informasi yang mudah dipindai.

### C. Halaman Detail Mitra Industri (`/mitra/{slug}`)

Tampilkan informasi:

- Breadcrumb.
- Logo perusahaan.
- Nama perusahaan.
- Deskripsi perusahaan.
- Alamat.
- Bidang industri.
- Website.
- Status kerja sama.

Susun informasi secara teratur dengan hierarki visual yang jelas.

### D. Halaman Daftar Lowongan Magang (`/magang`)

Buat halaman dengan komponen:

- Judul halaman.
- Deskripsi singkat.
- Breadcrumb.
- Kolom pencarian posisi.
- Filter berdasarkan mitra industri.
- Filter lokasi.
- Tab Semua, Buka, dan Ditutup.
- Grid kartu lowongan.
- Pagination.

Setiap kartu lowongan menampilkan:

- Judul lowongan.
- Nama perusahaan.
- Lokasi.
- Kuota.
- Tanggal pembukaan.
- Tanggal penutupan.
- Status lowongan.
- Tombol Lihat Detail.

Gunakan badge status yang mudah dibedakan.

### E. Halaman Detail Lowongan Magang (`/magang/{slug}`)

Tampilkan:

- Breadcrumb.
- Judul lowongan.
- Nama dan logo mitra.
- Status lowongan.
- Lokasi.
- Kuota.
- Tanggal pembukaan dan penutupan.
- Deskripsi pekerjaan.
- Persyaratan.

Gunakan layout utama dan area informasi pendukung yang rapi.

Jangan menambahkan fitur pendaftaran atau pengiriman lamaran online.

## 5. RANCANGAN HALAMAN ADMIN

### A. Login (`/login`)

Buat halaman login dengan:

- Logo atau identitas Politeknik.
- Judul Login Admin.
- Input email.
- Input password.
- Tombol Login.
- Desain sederhana, profesional, dan responsif.

Jangan membuat fitur registrasi akun publik.

### B. Layout Utama Admin

Gunakan satu layout yang digunakan bersama oleh seluruh halaman admin.

**Sidebar kiri:**
- Logo kecil dan nama Politeknik.
- Kelompok menu Utama: Dashboard.
- Kelompok menu Konten Kampus: Berita, Pengumuman, Program Studi, dan Fasilitas.
- Kelompok menu Modul Industri: Mitra Industri dan Lowongan Magang.
- Kelompok menu Sistem: Manajemen Pengguna.

**Topbar:**
- Tombol menu untuk tampilan mobile.
- Judul halaman aktif.
- Nama pengguna.
- Badge role.
- Tombol Logout.

Gunakan Deep Maroon sebagai warna identitas utama dan Muted Gold sebagai aksen aktif.

### C. Dashboard (`/admin`)

Tampilkan empat kartu statistik:

1. Jumlah Berita.
2. Jumlah Pengumuman.
3. Jumlah Mitra Industri.
4. Jumlah Lowongan Magang Aktif.

Tambahkan tabel ringkas lowongan magang terbaru yang mendekati tanggal penutupan.

Gunakan data ilustratif.

### D. Halaman Pengelolaan Data

Buat halaman pengelolaan dengan tampilan yang konsisten.

Halaman yang harus tersedia:

1. Pengelolaan Berita.
2. Pengelolaan Pengumuman.
3. Pengelolaan Program Studi.
4. Pengelolaan Fasilitas.
5. Pengelolaan Mitra Industri.
6. Pengelolaan Lowongan Magang.
7. Pengelolaan Pengguna.

Komponen setiap halaman pengelolaan:

- Judul halaman.
- Tombol Tambah Data.
- Kolom pencarian atau filter sederhana apabila relevan.
- Tabel data.
- Informasi data yang relevan.
- Thumbnail untuk data yang memiliki gambar.
- Badge status apabila tersedia.
- Tombol Edit.
- Tombol Hapus.
- Pagination.

Gunakan tampilan tabel yang konsisten. Jangan membuat layout dashboard atau sidebar baru untuk setiap halaman.

### E. Form Mitra Industri

Sediakan rancangan form tambah dan edit mitra industri dengan field:

- Nama perusahaan.
- Logo.
- Deskripsi.
- Alamat.
- Bidang industri.
- Website.
- Status kerja sama.

Gunakan label yang jelas dan validasi visual pada input.

### F. Form Lowongan Magang

Sediakan rancangan form tambah dan edit lowongan magang dengan field:

- Judul lowongan.
- Perusahaan penyedia.
- Deskripsi pekerjaan.
- Persyaratan.
- Lokasi.
- Kuota.
- Tanggal pembukaan.
- Tanggal penutupan.
- Status lowongan.

Gunakan input dan pilihan yang sesuai dengan jenis data.

### G. Pengelolaan Pengguna

Buat halaman pengelolaan pengguna dengan:

- Tabel daftar pengguna.
- Nama pengguna.
- Email.
- Role.
- Status jika tersedia.
- Tombol Tambah, Edit, dan Hapus.
- Pagination.

Halaman ini hanya tersedia untuk Admin.

## 6. HAK AKSES DAN NAVIGASI

Terdapat dua role pengguna:

### Admin

- Memiliki akses ke seluruh halaman admin.
- Dapat mengelola berita.
- Dapat mengelola pengumuman.
- Dapat mengelola program studi.
- Dapat mengelola fasilitas.
- Dapat mengelola mitra industri.
- Dapat mengelola lowongan magang.
- Dapat mengelola pengguna dan hak akses.

### Editor

- Dapat mengelola berita.
- Dapat mengelola pengumuman.
- Dapat mengelola mitra industri.
- Dapat mengelola lowongan magang.
- Tidak dapat mengelola program studi.
- Tidak dapat mengelola fasilitas.
- Tidak dapat mengelola pengguna.

Pada desain navigasi:
- Menu yang tidak memiliki izin tidak ditampilkan kepada Editor.
- Menu Manajemen Pengguna hanya ditampilkan untuk Admin.
- Jangan membuat tampilan yang menyiratkan Editor memiliki akses ke seluruh fitur Admin.

Pembatasan akses sebenarnya akan diterapkan di backend. Desain hanya perlu mencerminkan pembagian menu tersebut.

## 7. ATURAN RESPONSIVITAS

Buat rancangan untuk dua ukuran layar utama:

- Desktop: 1366 px.
- Mobile: 360 px.

Ketentuan:

### A. Navbar dan Sidebar
- Desktop menampilkan navigasi penuh.
- Mobile menggunakan tombol hamburger dan drawer.
- Sidebar admin dapat dibuka dan ditutup pada mobile.

### B. Grid Kartu
- Desktop menggunakan tiga sampai empat kolom jika ruang mencukupi.
- Tablet menggunakan dua kolom.
- Mobile 360 px menggunakan satu kolom.

### C. Tombol Hero
- Desktop menampilkan tombol secara horizontal.
- Mobile menampilkan tombol secara vertikal dengan lebar penuh.

### D. Tabel Admin
- Pada mobile, tabel menggunakan area horizontal scroll.
- Gunakan overflow-x-auto.
- Jangan membuat seluruh halaman melebar akibat tabel.
- Pastikan tombol aksi tetap dapat digunakan.

### E. Form
- Form desktop dapat menggunakan dua kolom jika sesuai.
- Form mobile menggunakan satu kolom.
- Input dan tombol harus mudah digunakan pada layar kecil.

## 8. BATASAN DESAIN

- Jangan membuat fitur pendaftaran atau pengiriman lamaran magang online.
- Jangan membuat registrasi akun publik.
- Jangan membuat pembayaran atau fitur komunikasi.
- Jangan menambahkan fitur di luar PRD dan instruksi ini.
- Jangan mengubah pembagian hak akses Admin dan Editor.
- Jangan menggunakan data perusahaan sebagai klaim mitra resmi.
- Gunakan data contoh ilustratif.
- Jangan membuat layar duplikat.
- Jangan membuat beberapa sidebar atau dashboard dengan fungsi yang sama.
- Jangan menghasilkan kode program.
- Fokus pada rancangan visual UI/UX.

## 9. INSTRUKSI KHUSUS GOOGLE STITCH

Buat rancangan berdasarkan seluruh spesifikasi dalam prompt ini.

Ketentuan pengerjaan:

1. Buat setiap halaman sebagai layar desain terpisah dengan nama yang jelas.
2. Gunakan satu sistem Design System yang konsisten.
3. Gunakan satu layout admin yang dipakai bersama.
4. Jangan membuat layar admin duplikat.
5. Jangan menghilangkan halaman yang diminta.
6. Jangan menggabungkan halaman berbeda menjadi satu layar yang membingungkan.
7. Pastikan desain setiap halaman memiliki fungsi dan tujuan yang jelas.
8. Gunakan komponen visual yang realistis untuk diterapkan dengan Laravel 13, Blade, Tailwind CSS, dan Alpine.js.
9. Jika jumlah layar terlalu banyak untuk dibuat sekaligus, kerjakan secara bertahap tanpa mengubah spesifikasi atau menghilangkan halaman.
10. Jangan membuat keputusan fitur sendiri apabila informasi tidak tersedia.

## 10. PEMERIKSAAN HASIL DESAIN

Sebelum menyelesaikan rancangan, pastikan:

1. Semua halaman publik telah dibuat.
2. Halaman detail mitra industri tersedia.
3. Halaman daftar dan detail lowongan magang tersedia.
4. Halaman login dan dashboard admin tersedia.
5. Seluruh halaman pengelolaan data tersedia.
6. Form tambah dan edit mitra industri tersedia.
7. Form tambah dan edit lowongan magang tersedia.
8. Hak akses Admin dan Editor tercermin dalam navigasi.
9. Warna dan tipografi mengikuti Design System.
10. Tampilan desktop dan mobile responsif.
11. Tidak ada halaman yang duplikat.
12. Tidak ada fitur di luar kebutuhan proyek.

Hasil akhir harus berupa rancangan UI/UX Portal Institusi Politeknik yang konsisten, profesional, terstruktur, dan dapat dijadikan acuan pengembangan frontend.