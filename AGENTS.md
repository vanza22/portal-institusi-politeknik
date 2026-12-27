# AGENTS.md

## 1. Konteks Proyek

Proyek ini adalah Portal Institusi Politeknik untuk Ujian Akhir Semester (UAS) mata kuliah WEB.

Proyek yang dikerjakan adalah Project 02: Politeknik, dengan modul khusus **Mitra Industri dan Lowongan Magang**.

Dokumen utama yang menjadi acuan kebutuhan proyek adalah `docs/PRD.md`.

Semua pekerjaan harus mengikuti PRD dan ketentuan UAS. Jangan membuat asumsi sendiri apabila kebutuhan belum dijelaskan.

## 2. Teknologi yang Wajib Digunakan

Gunakan teknologi berikut:

- Laravel 13 sebagai framework backend.
- Blade sebagai template engine.
- Tailwind CSS untuk styling.
- Alpine.js untuk interaksi frontend.
- MySQL untuk database lokal.
- PostgreSQL melalui Supabase untuk database online.
- Supabase Storage untuk penyimpanan gambar.
- Vercel untuk deployment.

Jangan mengganti teknologi tersebut dengan framework atau layanan lain tanpa persetujuan pengguna.

## 3. Fitur yang Harus Dikembangkan

### A. Halaman Publik

Halaman publik dapat diakses tanpa login dan mencakup:

- Hero atau halaman utama.
- Sambutan.
- Berita.
- Pengumuman.
- Visi dan misi.
- Program studi.
- Fasilitas.
- Mitra industri.
- Lowongan magang.
- Footer.

### B. Halaman Admin

Halaman admin harus menyediakan:

- Login dan logout.
- Dashboard.
- CRUD berita.
- CRUD pengumuman.
- CRUD program studi.
- CRUD fasilitas.
- CRUD mitra industri.
- CRUD lowongan magang.
- Pengelolaan pengguna dan hak akses khusus Admin.

### C. Modul Khusus: Mitra Industri dan Lowongan Magang

Data mitra industri mencakup:

- Nama perusahaan.
- Logo.
- Deskripsi.
- Alamat.
- Bidang industri.
- Website.
- Status kerja sama.

Data lowongan magang mencakup:

- Judul lowongan.
- Perusahaan penyedia.
- Deskripsi pekerjaan.
- Persyaratan.
- Lokasi.
- Kuota.
- Tanggal pembukaan dan penutupan.
- Status lowongan.

Pengunjung dapat melihat daftar dan detail mitra industri serta lowongan magang.

## 4. Hak Akses Pengguna

### Admin

- Dapat mengelola seluruh data dan fitur admin.
- Dapat mengelola pengguna dan hak akses.

### Editor

- Dapat mengelola berita.
- Dapat mengelola pengumuman.
- Dapat mengelola mitra industri.
- Dapat mengelola lowongan magang.
- Tidak boleh mengakses pengelolaan pengguna.

Pembatasan harus diterapkan di backend, bukan hanya menyembunyikan tombol atau menu. Akses Editor ke pengelolaan pengguna harus menghasilkan HTTP 403.

## 5. Ketentuan Database

Gunakan tabel utama berikut:

- `users`
- `partners`
- `internships`
- `news`
- `announcements`
- `study_programs`
- `facilities`

Ketentuan:

- Satu lowongan magang berhubungan dengan satu mitra industri.
- Gunakan relasi database yang sesuai.
- Konten publik menggunakan slug yang unik.
- Database lokal menggunakan MySQL.
- Database online menggunakan PostgreSQL Supabase.

## 6. Ketentuan Pengembangan

- Ikuti kebutuhan pada `docs/PRD.md`.
- Gunakan struktur dan konvensi Laravel 13.
- Terapkan validasi data di server.
- Terapkan pagination pada daftar data yang sesuai.
- Pastikan tampilan responsif pada lebar 360 px dan 1366 px.
- Jangan menambahkan fitur di luar PRD tanpa persetujuan pengguna.
- Jangan menghapus atau mengganti kode yang sudah ada tanpa alasan yang jelas.
- Periksa struktur proyek sebelum mengubah file.
- Lindungi password, API key, token, dan informasi rahasia lainnya.
- Jangan memasukkan file `.env` ke repository.

## 7. Ketentuan Pengujian

Buat minimal 5 feature tests.

Pengujian harus mencakup fungsi utama aplikasi dan pembatasan hak akses. Salah satu pengujian wajib membuktikan bahwa Editor tidak dapat mengakses pengelolaan pengguna dan menerima HTTP 403.

Jangan menyatakan pengujian berhasil apabila belum benar-benar menjalankannya.

## 8. Instruksi untuk AI Agent

Sebelum mengerjakan tugas:

1. Baca `docs/PRD.md` dan pedoman ini.
2. Periksa struktur serta kondisi proyek saat ini.
3. Pahami tugas yang diminta pengguna.
4. Jelaskan rencana perubahan sebelum melakukan perubahan besar.

Saat mengerjakan:

1. Kerjakan sesuai instruksi pengguna dan urutan modul UAS.
2. Jangan mengerjakan tahap berikutnya sebelum tahap saat ini selesai.
3. Jangan membuat fitur, tabel, halaman, atau teknologi tambahan tanpa dasar.
4. Pertahankan kode yang sudah benar.
5. Jika terdapat informasi yang kurang, tanyakan kepada pengguna daripada menebak.

Setelah mengerjakan:

1. Sebutkan file yang dibuat atau diubah.
2. Jelaskan fungsi perubahan secara singkat.
3. Berikan perintah pengujian yang perlu dijalankan.
4. Laporkan hasil pengujian berdasarkan hasil sebenarnya.
5. Jelaskan apabila ada bagian yang belum selesai atau mengalami kendala.

## 9. Aturan Penggunaan Dokumen dan Prompt

- `docs/PRD.md` merupakan acuan utama kebutuhan dan ruang lingkup proyek.
- Ketentuan UAS pada modul dosen tetap wajib dipatuhi.
- Jangan mengubah, menghapus, atau menafsirkan ulang kebutuhan PRD tanpa persetujuan pengguna.
- Setiap prompt yang dibuat untuk AI harus mengacu pada PRD, AGENTS.md, dan ketentuan UAS yang relevan.
- Prompt harus menjelaskan tujuan pekerjaan, konteks, instruksi, batasan, dan hasil yang diharapkan.
- Gunakan nama file, teknologi, fitur, dan istilah yang konsisten dengan dokumen proyek.
- Jangan meminta AI mengerjakan tahap yang belum diperintahkan pengguna.
- Jangan menganggap hasil pekerjaan berhasil sebelum hasilnya diperiksa.

## 10. Penanganan Ketidakjelasan

Jika terdapat instruksi yang bertentangan antara dokumen, jangan memilih salah satunya secara sepihak.

Jelaskan bagian yang bertentangan kepada pengguna dan minta keputusan sebelum melanjutkan.

Jika kebutuhan tidak dijelaskan dalam PRD maupun modul UAS, jangan mengarang kebutuhan baru.

## 11. Pedoman Visual dan Antarmuka

Gunakan Design System berikut sebagai standar tampilan seluruh aplikasi:

### Palet Warna
- Primer: #7F1D1D (Deep Maroon).
- Sekunder: #CA8A04 (Muted Gold).
- Background: #FAFAF9.
- Surface: #FFFFFF.
- Border: #E7E5E4.
- Teks utama: #1C1917.
- Teks sekunder: #57534E.
- Status Buka: #15803D.
- Status Ditutup: #6B7280.
- Error dan Hapus: #B91C1C.

### Tipografi
- Gunakan Plus Jakarta Sans.
- Terapkan ukuran dan ketebalan teks secara konsisten.
- Pastikan teks mudah dibaca pada desktop dan mobile.

### Komponen dan Layout
- Kartu menggunakan rounded-xl.
- Tombol dan input menggunakan rounded-lg.
- Gunakan shadow-sm secara halus.
- Container maksimal 1280 px.
- Padding container px-4 md:px-6.
- Gunakan komponen yang konsisten pada seluruh halaman.

### Responsivitas
- Desktop: 1366 px.
- Mobile: 360 px.
- Navigasi publik dan sidebar admin menyesuaikan ukuran layar.
- Grid kartu menyesuaikan lebar layar.
- Tabel admin pada mobile menggunakan horizontal scrolling.

Jangan menggunakan warna, font, atau pola layout yang bertentangan dengan pedoman ini tanpa persetujuan pengguna.

## 12. Konsistensi Antar Dokumen

- `docs/PRD.md` menjadi acuan kebutuhan dan ruang lingkup fitur.
- `docs/prompt-desain.md` menjadi acuan rancangan visual.
- `AGENTS.md` menjadi pedoman pengembangan dan konsistensi proyek.
- Jika terdapat perbedaan instruksi, jangan mengubah kebutuhan secara sepihak. Minta keputusan pengguna.
- Setiap prompt pengembangan frontend dan backend wajib mengikuti ketiga dokumen tersebut serta ketentuan UAS.