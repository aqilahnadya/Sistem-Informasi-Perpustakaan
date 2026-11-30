# Sistem Informasi Perpustakaan (Back-End & RESTful API)

Proyek Ujian Tengah Semester (UTS) Mata Kuliah Pemrograman Web / Pengembangan Aplikasi Web — Sistem Informasi Perpustakaan berbasis **Laravel 11** dengan arsitektur **RESTful API** dan autentikasi **Laravel Sanctum**.

## Identitas & Pembagian Tugas Anggota Kelompok
1. **Cintika Ayu Bella Sampe Toding** (`IK2511051`) — Inisiasi Proyek, Konfigurasi GitHub, & Pengujian API (Postman)
2. **Aqilah Nadyafalisa** (`IK2511013`) — Perancangan Skema Database (Migrations), Relasi Model, Seeder, & Diagram ERD
3. **Alif Mubarak** (`IK2511056`) — Autentikasi Laravel Sanctum & Role-Based Access Control (Admin & Petugas)
4. **Gabriella Elyazar Palumpun** (`IK2511053`) — Manajemen Master Data (CRUD Kategori & Buku)
5. **Inggrid Carolina** (`IK2511052`) — Manajemen Anggota, Transaksi Sirkulasi (Peminjaman/Pengembalian), & Laporan UTS

## Struktur Database (6 Tabel Utama)
1. `users` — Menyimpan data akun pengguna (`admin` dan `petugas`).
2. `categories` — Menyimpan kategori buku perpustakaan.
3. `books` — Menyimpan data katalog buku beserta jumlah stok (`stock`).
4. `members` — Menyimpan data anggota perpustakaan.
5. `loans` — Menyimpan header transaksi peminjaman dan pengembalian buku.
6. `loan_items` — Menyimpan rincian buku dan jumlah eksemplar pada setiap transaksi peminjaman.

## Panduan Instalasi Lokal
1. *Clone* repositori ini ke komputer lokal:
   ```bash
   git clone https://github.com
   cd Sistem-Informasi-Perpustakaan
   ```
2. Instal dependensi PHP menggunakan Composer:
   ```bash
   composer install
   ```
3. Salin file konfigurasi lingkungan dan buat *application key*:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Buat database baru bernama `db_perpustakaan2` di MySQL/phpMyAdmin, lalu sesuaikan pengaturan `DB_DATABASE` pada file `.env`.
5. Jalankan migrasi tabel sekaligus mengisi data uji awal (*seeder*):
   ```bash
   php artisan migrate --seed
   ```
6. Jalankan server pengembangan lokal:
   ```bash
   php artisan serve
   ```
   API dapat diakses melalui alamat `http://127.0.0`.

## Akun Uji Default (Seeder)
* **Role Admin:**
  * Email: `admin@perpus.test`
  * Password: `password123`
* **Role Petugas:**
  * Email: `petugas@perpus.test`
  * Password: `password123`

## Daftar Endpoint RESTful API

| Method | Endpoint | Hak Akses | Keterangan |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/login` | Publik | Login pengguna dan menghasilkan Bearer Token |
| `POST` | `/api/logout` | Admin, Petugas | Menghapus token akses yang sedang aktif |
| `GET` | `/api/categories` | Admin, Petugas | Menampilkan seluruh daftar kategori buku |
| `GET` | `/api/categories/{id}` | Admin, Petugas | Menampilkan detail satu kategori buku |
| `POST` | `/api/categories` | Admin | Menambahkan kategori buku baru |
| `PUT` | `/api/categories/{id}` | Admin | Memperbarui data kategori buku |
| `DELETE` | `/api/categories/{id}` | Admin | Menghapus data kategori buku |
| `GET` | `/api/books` | Admin, Petugas | Menampilkan seluruh daftar buku beserta kategorinya |
| `GET` | `/api/books/{id}` | Admin, Petugas | Menampilkan detail satu buku |
| `POST` | `/api/books` | Admin | Menambahkan data buku baru |
| `PUT` | `/api/books/{id}` | Admin | Memperbarui data buku |
| `DELETE` | `/api/books/{id}` | Admin | Menghapus data buku |
| `GET` | `/api/members` | Admin, Petugas | Menampilkan seluruh daftar anggota perpustakaan |
| `POST` | `/api/members` | Admin, Petugas | Mendaftarkan anggota perpustakaan baru |
| `PUT` | `/api/members/{id}` | Admin, Petugas | Memperbarui data anggota perpustakaan |
| `DELETE` | `/api/members/{id}` | Admin, Petugas | Menghapus data anggota perpustakaan |
| `GET` | `/api/loans` | Admin, Petugas | Menampilkan riwayat seluruh transaksi peminjaman |
| `POST` | `/api/loans` | Admin, Petugas | Mencatat transaksi peminjaman & memotong stok otomatis |
| `PATCH` | `/api/loans/{id}/return` | Admin, Petugas | Memproses pengembalian buku & memulihkan stok otomatis |

## Aturan Bisnis Utama
1. **Otorisasi Berbasis Peran (RBAC):** Hanya pengguna dengan peran `admin` yang diizinkan menambah, mengubah, atau menghapus data master (`categories` dan `books`). Pengguna dengan peran `petugas` hanya dapat membaca katalog serta mengelola anggota dan transaksi sirkulasi.
2. **Validasi & Pengurangan Stok Otomatis:** Saat transaksi peminjaman (`POST /api/loans`) dibuat, sistem memeriksa ketersediaan stok tiap buku. Jika stok mencukupi, stok otomatis berkurang sesuai jumlah pinjam menggunakan *database transaction*. Jika stok kurang, sistem menolak transaksi dengan kode status `422 Unprocessable Content`.
3. **Pemulihan Stok Otomatis:** Saat transaksi pengembalian (`PATCH /api/loans/{id}/return`) diproses, status transaksi berubah menjadi `returned`, tanggal kembali tercatat otomatis, dan stok seluruh buku yang dipinjam otomatis bertambah kembali.
