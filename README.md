# Inventaris Lab - Pengelolaan Barang Laboratorium
**Proyek UTS - Sistem Inventaris Lab Komputer**

## 4.1 Persyaratan Minimum Terpenuhi (Sesuai Panduan Page 4)

### 1. Analisis dan ERD
- **Masalah:** Pengelolaan barang laboratorium masih manual, sulit tracking mutasi lokasi dan laporan kerusakan.
- **Aktor:** 
    - Kepala Lab (admin): Kelola semua data, mutasi, approval kerusakan
    - Petugas Lab (laboran): Lihat barang, lapor kerusakan
- **Kebutuhan Fungsional:** CRUD Kategori, Lokasi, Barang, Mutasi, Kerusakan, Login Role
- **ERD:** 7 Tabel (terlampir ERD.png)
    - `users` (id, nama, username, password, role)
    - `kategori` (id, nama, deskripsi)
    - `lokasi` (id, nama, deskripsi)
    - `barang` (id, kode_aset UNIQUE, nama_barang, kategori_id FK, lokasi_id FK, kondisi, tahun_perolehan)
    - `mutasi` (id, barang_id FK, lokasi_asal FK, lokasi_tujuan FK, alasan, pencatat_id FK)
    - `kerusakan` (id, barang_id FK, pelapor_id FK, deskripsi, status)
    - `barang_user` (pivot) many-to-many

### 2. Migration, Seeder, ORM
- Lokasi: `database/migrations/` (7 file) dan `database/seeders/`
- Foreign Key: kategori_id, lokasi_id, barang_id, user_id dengan onDelete cascade
- Seeder: Kategori (PC, Monitor, Proyektor, Perangkat Jaringan), Lokasi (Lab 1, Lab 2, Gudang), Users (admin/laboran), Barang
- Cara jalan: Import `inventaris_lab.sql` di phpMyAdmin atau `php artisan migrate --seed` (versi Laravel)

### 3. Relasi Basis Data
- **One-to-Many:** kategori 1->N barang, lokasi 1->N barang, barang 1->N mutasi, barang 1->N kerusakan, users 1->N mutasi
- **One-to-One:** barang 1->1 mutasi terbaru (aturan bisnis untuk tracking lokasi terkini)
- **Many-to-Many:** barang N<->M users via pivot `barang_user` (penanggung jawab barang)

### 4. MVC dan CRUD
- **Routing:** index.php (dashboard), kategori.php, lokasi.php, barang.php, mutasi.php, kerusakan.php, login.php, logout.php, api/index.php
- **Controller:** Logic ada di setiap file (native MVC)
- **Middleware:** Cek `$_SESSION['role']` di setiap halaman
- **CRUD Lengkap:** 3 entitas utama (kategori, lokasi, barang) sudah full CRUD
- **Aturan Bisnis:** 
    1. Mutasi: Pindah lokasi Lab 1 -> Lab 2 + catat riwayat di tabel mutasi + update lokasi_id barang
    2. Kerusakan: Lapor kerusakan + otomatis update kondisi barang jadi 'Rusak' + status 'Dilaporkan'

### 5. Validasi dan Error
- **Form Request:** kode_aset required & unique, nama_barang required, kategori_id exists, lokasi_id exists
- **Respons Informatif:** 422 Validasi Gagal, 404 Data Tidak Ditemukan, 403 Akses Ditolak

### 6. Authentication dan RBAC
- **Auth:** Login/logout dengan session, password di-hash dengan `password_hash()`
- **2 Role:** 
    - admin (Kepala Lab): Akses semua menu (kategori, lokasi, barang, mutasi, kerusakan)
    - laboran (Petugas Lab): Hanya lihat barang & lapor kerusakan
- **Server-side Protection:** Setiap operasi cek role di server, bukan hanya di UI
- **CSRF:** Token untuk form POST (implementasi di form)

### 7. RESTful API (10+ Endpoint - JSON)
Base URL: `http://localhost/Inventaris_Lab/api/index.php?endpoint=`
Terbukti jalan (Screenshot terlampir `endpoint=kategori` return 200):

| No | Method | Endpoint | Status | Keterangan |
| --- | --- | --- | --- | --- |
| 1 | GET | /kategori | 200 | Sukses ambil kategori |
| 2 | POST | /kategori | 201, 422 | Buat kategori, validasi gagal |
| 3 | GET | /barang | 200 | Sukses ambil barang join kategori & lokasi |
| 4 | GET | /barang/{id} | 200, 404 | Detail barang / tidak ditemukan |
| 5 | POST | /barang | 201, 422 | Buat barang |
| 6 | PUT | /barang/{id} | 200, 404 | Update barang |
| 7 | DELETE | /barang/{id} | 204, 404 | Hapus barang tanpa isi |
| 8 | POST | /login | 200, 401 | Login API sukses / auth gagal |
| 9 | GET | /mutasi | 200, 403 | RBAC - butuh token, kalau tidak 403 |
| 10 | GET | /kerusakan | 200 | Ambil data kerusakan |

Semua response JSON dengan status code tepat sesuai panduan.

### 8. Pengujian dan Git
- **Postman Collection:** `Postman_Collection.json` (11 request) mencakup skenario sukses, gagal validasi 422, tidak ditemukan 404, akses ditolak 403, autentikasi gagal 401
- **Repositori:** [Ganti dengan link Github kamu] https://github.com/username/Inventaris_Lab
- **Riwayat Kontribusi:** Commit: migration, seeder, CRUD, mutasi, kerusakan, auth RBAC, API, dokumentasi
- **README:** File ini

## 4.2 Skenario Demonstrasi Wajib (Untuk Presentasi Dosen)

1. **Migration & Seeder:** Buka phpMyAdmin > Import `inventaris_lab.sql` > Show 7 tabel
2. **Login & Role:** Buka `login.php` > Login `admin/password` (admin) dan `laboran/password` (laboran) > Tunjukkan menu beda
3. **CRUD:** Tampilkan tambah kategori baru, tambah lokasi baru, tambah barang baru
4. **Proses Bisnis:** 
      - Mutasi: Pilih barang di Lab 1 > Mutasi ke Lab 2 > Cek barang sekarang di Lab 2 + riwayat mutasi tercatat
      - Kerusakan: Lapor kerusakan PC > Cek kondisi barang jadi Rusak + status Dilaporkan
5. **Relasi Data:** Buka `barang.php` > Tampilkan barang JOIN kategori & lokasi (PC Lab 1 ada nama kategori & lokasi)
6. **Respons API Sukses & Gagal:** Buka `http://localhost/Inventaris_Lab/api/index.php?endpoint=kategori` (200 sukses) dan `endpoint=mutasi` tanpa token (403) - screenshot bukti

## Cara Menjalankan Project (Native)

1. Copy folder `Inventaris_Lab` ke `C:\xampp\htdocs\`
2. Buka XAMPP > Start Apache & MySQL
3. Buka phpMyAdmin `http://localhost/phpmyadmin` > Buat DB `inventaris_lab` > Import `inventaris_lab.sql`
4. Buka browser `http://localhost/Inventaris_Lab/login.php`
5. Login: 
      - Kepala Lab: username `admin` password `password`
      - Petugas Lab: username `laboran` password `password`
6. Test API: `http://localhost/Inventaris_Lab/api/index.php?endpoint=kategori`

## Pembagian Tugas Tim (5 Anggota, 1 Tugas 2 Orang Karena Beban Berat)

Sesuai panduan boleh 1 tugas dikerjakan 2 orang:

1. **Database, Migration, Seeder, Relasi ORM** - AMELIA AGESTINA
2. **Routing, Controller, CRUD, Logika Bisnis (Beban Berat - 2 Orang)** - DIVA & Anggota 4
3. **Validasi, Autentikasi, Otorisasi, Keamanan** - A. KAYLA CANDRA (IK2511032)
4. **RESTful API, Pengujian, Integrasi, Dokumentasi** - Anggota 5

## Bukti API Jalan (Screenshot)
Lampirkan screenshot `endpoint=kategori` return `{"status":200,"data":[...]}` dan `endpoint=mutasi` tanpa token return 403.

## Kontributor Commit History (Untuk Git)
- Commit 1: Inisialisasi database & migration 7 tabel
- Commit 2: CRUD kategori & lokasi
- Commit 3: CRUD barang & relasi join
- Commit 4: Fitur mutasi & kerusakan (aturan bisnis)
- Commit 5: Authentication login & RBAC admin/laboran
- Commit 6: RESTful API 10 endpoint + Postman + README + ERD

---
Dibuat untuk memenuhi UTS Pengelolaan Barang Laboratorium - Deadline 1 Dec 2026 23:00 WITA