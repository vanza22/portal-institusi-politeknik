# PRD — PORTAL INSTITUSI POLITEKNIK

## 1. Fitur Halaman Publik

Halaman publik dapat diakses oleh seluruh pengunjung tanpa login.

Fitur yang tersedia:

1. **Hero:** Menampilkan informasi utama dan identitas politeknik.
2. **Sambutan:** Menampilkan sambutan pimpinan politeknik.
3. **Berita:** Menampilkan berita dan informasi terbaru.
4. **Pengumuman:** Menampilkan pengumuman institusi.
5. **Visi dan Misi:** Menampilkan visi serta misi politeknik.
6. **Program Studi:** Menampilkan daftar program studi.
7. **Fasilitas:** Menampilkan informasi fasilitas politeknik.
8. **Mitra Industri:** Menampilkan daftar perusahaan yang bekerja sama dengan politeknik.
9. **Lowongan Magang:** Menampilkan informasi kesempatan magang bagi mahasiswa.
10. **Footer:** Menampilkan kontak dan informasi institusi.

### Modul Khusus: Mitra Industri dan Lowongan Magang

Modul khusus ini menjadi fitur utama Portal Institusi Politeknik sesuai Project Nomor 2.

**A. Mitra Industri**

Informasi yang ditampilkan:
- Nama perusahaan.
- Logo perusahaan.
- Deskripsi perusahaan.
- Alamat.
- Bidang industri.
- Website perusahaan.
- Status kerja sama.

Fitur yang tersedia:
- Menampilkan daftar mitra industri.
- Menampilkan detail setiap mitra industri.
- Mencari mitra berdasarkan nama perusahaan.
- Memfilter mitra berdasarkan bidang industri.
- Menampilkan daftar mitra dengan pagination.

**B. Lowongan Magang**

Informasi yang ditampilkan:
- Judul lowongan.
- Perusahaan penyedia.
- Deskripsi pekerjaan.
- Persyaratan.
- Lokasi magang.
- Kuota peserta.
- Tanggal pembukaan dan penutupan.
- Status lowongan.

Fitur yang tersedia:
- Menampilkan daftar lowongan magang.
- Menampilkan detail setiap lowongan.
- Mencari lowongan berdasarkan judul atau posisi magang.
- Memfilter lowongan berdasarkan perusahaan penyedia.
- Memfilter lowongan berdasarkan lokasi.
- Memfilter lowongan berdasarkan status terbuka atau ditutup.
- Menampilkan daftar lowongan dengan pagination.

Pengunjung dapat melihat daftar dan detail mitra industri maupun lowongan magang tanpa harus login.

## 2. Fitur Halaman Admin

Halaman admin digunakan untuk mengelola informasi dan konten website.

Fitur yang tersedia:

1. Login dan logout.
2. Dashboard admin.
3. CRUD berita.
4. CRUD pengumuman.
5. CRUD program studi.
6. CRUD fasilitas.
7. CRUD mitra industri.
8. CRUD lowongan magang.
9. Manajemen pengguna dan role (khusus Admin).
10. Pengelolaan informasi profil institusi yang ditampilkan pada halaman publik.

## 3. Hak Akses Pengguna

Website memiliki dua role pengguna:

### A. Admin

Admin memiliki hak akses penuh untuk:
- Melihat dashboard.
- Mengelola seluruh data website.
- Menambah, melihat, mengubah, dan menghapus berita.
- Mengelola pengumuman.
- Mengelola program studi dan fasilitas.
- Mengelola mitra industri dan lowongan magang.
- Mengelola informasi profil institusi.
- Mengelola akun pengguna.
- Menentukan role pengguna.

### B. Editor

Editor memiliki hak akses terbatas untuk:
- Melihat dashboard.
- Mengelola berita.
- Mengelola pengumuman.
- Mengelola mitra industri.
- Mengelola lowongan magang.

Editor tidak diperbolehkan mengakses:
- Manajemen pengguna.
- Pengaturan role pengguna.
- Pengelolaan program studi dan fasilitas.
- Pengelolaan informasi profil institusi.

Jika Editor mencoba mengakses halaman atau melakukan tindakan yang tidak diizinkan, sistem harus memberikan respons HTTP 403 Forbidden.

## 4. Kebutuhan Data

Database menggunakan MySQL untuk pengembangan lokal dan PostgreSQL melalui Supabase untuk versi online.

Tabel yang digunakan:

| No. | Nama Tabel | Keterangan |
|---|---|---|
| 1 | users | Menyimpan akun pengguna dan role |
| 2 | partners | Menyimpan data mitra industri |
| 3 | internships | Menyimpan data lowongan magang |
| 4 | news | Menyimpan data berita |
| 5 | announcements | Menyimpan data pengumuman |
| 6 | study_programs | Menyimpan data program studi |
| 7 | facilities | Menyimpan data fasilitas |

Tabel `internships` memiliki relasi dengan tabel `partners` untuk menghubungkan lowongan magang dengan perusahaan penyedia.

Data konten yang ditampilkan secara publik menggunakan slug unik.

## 5. Kriteria Selesai

Proyek dinyatakan selesai apabila:

1. Halaman publik dapat diakses tanpa login.
2. Seluruh fitur dasar portal dapat ditampilkan.
3. Modul mitra industri dan lowongan magang tersedia pada halaman publik.
4. Pengunjung dapat melihat daftar dan detail mitra industri.
5. Pengunjung dapat mencari dan memfilter mitra industri.
6. Pengunjung dapat melihat daftar dan detail lowongan magang.
7. Pengunjung dapat mencari dan memfilter lowongan magang.
8. Daftar mitra industri dan lowongan magang memiliki pagination.
9. Admin dapat melakukan CRUD seluruh data sesuai hak aksesnya.
10. Editor dapat mengelola konten sesuai hak aksesnya.
11. Editor tidak dapat mengakses manajemen pengguna (HTTP 403).
12. Validasi data dilakukan di sisi server.
13. Daftar data memiliki pagination.
14. Konten publik memiliki slug unik.
15. Minimal lima feature test berhasil dijalankan.
16. Database online menggunakan PostgreSQL Supabase.
17. Gambar dapat disimpan melalui Supabase Storage.
18. Website berhasil di-deploy dan dapat diakses secara online.
19. Tampilan responsif pada ukuran layar 360 px dan 1366 px.