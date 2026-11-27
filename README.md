# SIPEJA (Sistem Informasi Pengurusan Jenazah)

[![Laravel](https://img.shields.io/badge/Laravel-13.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3%2B-blue.svg)](https://php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple.svg)](https://getbootstrap.com)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-orange.svg)](https://mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

**SIPEJA (Sistem Informasi Pengurusan Jenazah)** adalah platform aplikasi web terpadu yang dirancang untuk mengelola dan memfasilitasi seluruh proses penanganan kematian warga secara tertib, transparan, profesional, dan penuh kepedulian. Sistem ini menghubungkan pengurus rukun kematian, administrator, bendahara, tim fardhu kifayah/petugas lapangan, dan Ketua RW setempat dalam satu ekosistem digital terintegrasi.

---

## 📋 Daftar Isi

1. [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
2. [Persyaratan Sistem](#-persyaratan-sistem)
3. [Konfigurasi Database & Lingkungan](#-konfigurasi-database--lingkungan)
4. [Cara Menjalankan Aplikasi di Laragon](#-cara-menjalankan-aplikasi-di-laragon)
5. [Menjalankan Migrasi & Seeder](#-menjalankan-migrasi--seeder)
6. [Akun Pengguna untuk Demonstrasi](#-akun-pengguna-untuk-demonstrasi)
7. [Struktur Hak Akses (Role Pengguna)](#-struktur-hak-akses-role-pengguna)
8. [Penjelasan Fitur Utama Aplikasi](#-penjelasan-fitur-utama-aplikasi)
9. [Struktur Database](#-struktur-database)
10. [Pengujian Otomatis (Automated Testing)](#-pengujian-otomatis-automated-testing)

---

## 🛠️ Teknologi yang Digunakan

- **Backend:** PHP 8.3+ & Laravel Framework 13.x
- **Frontend Template:** Laravel Blade Engine, HTML5, CSS3, JavaScript (Vanilla ES6)
- **CSS Framework:** Bootstrap 5.3 (Kustomisasi tema hijau SIPEJA `#00843D`, `#006B32`, `#F5F7F5`)
- **Tipografi:** Google Font *Poppins*
- **Ikonografi:** Font Awesome 6 & Lucide Icons
- **Database:** MySQL 8.0
- **PDF Generator:** Barryvdh Laravel DomPDF (v3.1)
- **Local Server Environment:** Laragon (Apache/Nginx & MySQL)

---

## 💻 Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan komputer Anda telah terpasang:
- **Laragon** (atau paket web server Apache/Nginx + MySQL)
- **PHP** versi 8.2 atau 8.3 (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `gd`)
- **Composer** versi 2.x
- **Web Browser Modern** (Google Chrome, Microsoft Edge, Mozilla Firefox)

---

## ⚙️ Konfigurasi Database & Lingkungan

1. Pastikan server **MySQL Laragon** telah aktif (klik tombol **Start All** pada Laragon).
2. Buka **phpMyAdmin** melalui browser di `http://localhost/phpmyadmin` atau gunakan antarmuka Laragon Database (HeidiSQL).
3. Buat database baru bernama:
   ```sql
   CREATE DATABASE sipeja_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
4. Periksa file konfigurasi `.env` pada direktori root proyek (`D:\SIPEJA\.env`). Pastikan koneksi database telah sesuai:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sipeja_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(Catatan: Sesuaikan `DB_PASSWORD` jika MySQL lokal Anda menggunakan kata sandi khusus).*

---

## 🚀 Cara Menjalankan Aplikasi di Laragon

### Opsi A: Menggunakan Virtual Host Otomatis Laragon
1. Tempatkan proyek pada direktori web Laragon atau arahkan Virtual Host Laragon ke direktori `D:\SIPEJA`.
2. Buka browser dan akses alamat domain lokal:
   ```
   http://sipeja.test
   ```

### Opsi B: Menggunakan Terminal Artisan (Sangat Disarankan)
1. Buka terminal (PowerShell atau Command Prompt) di folder proyek:
   ```bash
   cd D:\SIPEJA
   ```
2. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```
3. Buka peramban (browser) dan akses URL:
   ```
   http://localhost:8000
   ```

---

## 📦 Menjalankan Migrasi & Seeder

Untuk membangun seluruh struktur tabel database beserta data awal (akun pengguna, laporan duka, penugasan, aset, perlengkapan, kepala keluarga, dan riwayat kas):

```bash
php artisan migrate:fresh --seed
```

Perintah di atas akan menjalankan seluruh migrasi secara bersih dan mengeksekusi `UserSeeder` serta `OperationalSeeder`.

---

## 👥 Akun Pengguna untuk Demonstrasi

Gunakan akun-akun berikut untuk menguji hak akses masing-masing peran:

| Peran (Role) | Email Login | Password | Cakupan Hak Akses |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@sipeja.id` | `password` | **Akses Penuh:** Manajemen pengguna, kelola seluruh kabar duka, penugasan tim, aset & stok perlengkapan, buku kas, dan seluruh laporan. |
| **Bendahara** | `bendahara@sipeja.id` | `password` | **Keuangan & Iuran:** Mengelola data Kepala Keluarga, mencatat iuran bulanan, mencatat kas masuk & keluar, melihat laporan keuangan. |
| **Petugas** | `petugas@sipeja.id` | `password` | **Operasional Lapangan:** Melihat daftar tugas yang diberikan kepadanya, memperbarui status fardhu kifayah, dan mencetak laporan tugas mandiri. |
| **Ketua RW 03** | `rw03@sipeja.id` | `password` | **Wilayah RW 03:** Melihat laporan kabar duka dan laporan keuangan khusus warga RW 03 (Read-Only). |
| **Ketua RW 05** | `rw05@sipeja.id` | `password` | **Wilayah RW 05:** Melihat laporan kabar duka dan laporan keuangan khusus warga RW 05 (Read-Only). |

---

## 🔐 Struktur Hak Akses (Role Pengguna)

SIPEJA menerapkan kontrol akses ketat (*Role-Based Access Control / RBAC*) yang dilindungi pada tingkat antarmuka, rute (*route*), dan pengontrol (*controller middleware*):

```mermaid
flowchart TD
    User([Pengguna Login]) --> CheckRole{Pemeriksaan Role}
    
    CheckRole -->|admin| AdminAccess[Akses Penuh Seluruh Modul]
    CheckRole -->|bendahara| BendaharaAccess[Modul Keuangan, Iuran, KK & Laporan Keuangan]
    CheckRole -->|petugas| PetugasAccess[Modul Penugasan Saya & Laporan Tugas Pribadi]
    CheckRole -->|ketua_rw| RwAccess[Modul Kabar Duka & Keuangan Scoped RW Miliknya]
    
    AdminAccess --> CRUD[Create, Read, Update, Delete]
    BendaharaAccess --> KasCRUD[Kelola Iuran & Buku Kas]
    PetugasAccess --> UpdateStatus[Perbarui Status Tugas Lapangan]
    RwAccess --> ReadOnly[Melihat & Mencetak Laporan Wilayah RW]
```

---

## ✨ Penjelasan Fitur Utama Aplikasi

### 1. Sistem Autentikasi & Manajemen Pengguna
- Login aman berbasis email dan kata sandi yang dienkripsi menggunakan algoritma *Bcrypt*.
- Logout dengan proteksi *CSRF token*.
- Administrator dapat menambah, mengubah, menonaktifkan, atau menghapus pengguna, serta menetapkan peran dan wilayah RW pengguna.

### 2. Dashboard Dinamis Multi-Peran
- **Dashboard Admin:** Menampilkan statistik global jumlah laporan duka, pengurusan aktif, inventaris aset, stok menipis, saldo kas terpusat, dan tabel aktivitas terbaru.
- **Dashboard Bendahara:** Menampilkan saldo kas, total pemasukan, total pengeluaran, perbandingan KK lunas vs belum lunas, dan riwayat transaksi kas terkini.
- **Dashboard Petugas:** Menampilkan jumlah penugasan yang menunggu, sedang diproses, dan telah selesai khusus untuk petugas yang login.
- **Dashboard Ketua RW:** Menampilkan ringkasan kabar duka dan kondisi kas khusus wilayah RW yang dipimpinnya.

### 3. Laporan Kabar Duka & Kependudukan
- Pencatatan data jenazah (nama almarhum, usia, jenis kelamin, waktu wafat, alamat duka, RT/RW, tahap pemulasaraan).
- Pelindungan data keluarga dan kontak pelapor yang dapat dihubungi.
- Pencarian cerdas dan filter berdasarkan rentang tanggal serta wilayah RW.

### 4. Penugasan Petugas Fardhu Kifayah
- Admin menugaskan tim pemulasaraan jenazah berdasarkan laporan kabar duka yang masuk.
- Pencatatan nama petugas, sopir ambulans, lokasi tugas, dan catatan operasional.
- Petugas dapat memperbarui status penugasan (*Menunggu*, *Sedang Diproses*, *Selesai*).
- Setiap perubahan status tercatat dalam tabel riwayat penugasan (*audit trail*).

### 5. Pengelolaan Aset & Perlengkapan (Inventaris)
- **Aset Tetap:** Pendataan mobil ambulans jenazah, keranda stainless steel, dipan pemandian, tenda duka, dan kursi lipat tamu lengkap dengan kondisi fisiknya.
- **Perlengkapan Habis Pakai:** Manajemen stok kain kafan pria/wanita, kapas medis, kapur barus, sabun bidara, minyak wangi non-alkohol, dan nisan kayu.
- **Peringatan Stok Otomatis:** Banner peringatan otomatis muncul jika stok perlengkapan berada pada atau di bawah batas minimum (`stok <= minimum_stok`).
- **Transaksi Mutasi Stok:** Pencatatan otomatis barang masuk (pembelian/restok) dan barang keluar (digunakan untuk jenazah), dengan validasi ketat yang melarang pengeluaran melebihi sisa stok.

### 6. Keuangan & Iuran Warga
- **Data Kepala Keluarga:** Pencatatan nama KK, alamat, RW/RT, nomor telepon, dan status keaktifan warga.
- **Iuran Warga:** Pencatatan iuran bulanan kematian (standar Rp20.000 / bulan / KK).
- **Pencegahan Pembayaran Ganda:** Sistem menolak pencatatan pembayaran jika Kepala Keluarga telah memiliki catatan pada bulan dan tahun yang sama.
- **Buku Kas Masuk & Keluar:** Pencatatan donasi infaq dan pengeluaran operasional ambulans serta perlengkapan dengan validasi nominal positif (> 0).
- **Sinkronisasi Otomatis:** Setiap pembayaran iuran berstatus *Lunas* otomatis menambah saldo kas dan tercatat di buku mutasi kas.
- **Rumus Saldo Kas Real-Time:**
  $$\text{Saldo Kas} = \sum \text{Pemasukan} - \sum \text{Pengeluaran}$$

### 7. Laporan Terpadu, Cetak & Ekspor PDF
- Menghasilkan 4 jenis laporan langsung dari basis data:
  1. Laporan Kabar Duka
  2. Laporan Penugasan Tim
  3. Laporan Inventaris Aset & Perlengkapan
  4. Laporan Keuangan & Rekapitulasi Iuran
- **Fitur Cetak (`window.print`):** Layout surat formal dilengkapi Kop Surat SIPEJA, tabel data, ringkasan angka, dan kolom tanda tangan pengesahan.
- **Fitur Ekspor PDF:** Mengunduh berkas `.pdf` formal berbasis *DomPDF* dengan penataan otomatis ukuran kertas A4.

---

## 🗄️ Struktur Database

Database `sipeja_db` tersusun atas tabel-tabel terelasi berikut:

```
sipeja_db
 ├── users                     (Akun pengguna, role: admin/bendahara/petugas/ketua_rw, rw)
 ├── laporan_kabar_duka        (Data jenazah, alamat, rw, tanggal wafat, status pemulasaraan)
 ├── penugasan                 (Tugas fardhu kifayah, foreignId laporan & petugas, status)
 ├── riwayat_penugasan         (Log perubahan status penugasan)
 ├── aset                      (Aset tetap & perlengkapan habis pakai, stok, min_stok, kondisi)
 ├── transaksi_stok            (Mutasi barang masuk & keluar, foreignId aset & user)
 ├── kepala_keluarga           (Data KK wajib iuran, alamat, rw, status_keaktifan)
 ├── kas_transaksi             (Buku kas pemasukan & pengeluaran, kategori, nominal, rw)
 └── pembayaran_iuran          (Iuran bulanan per KK, foreignId KK & kas_transaksi, unique index)
```

---

## 🧪 Pengujian Otomatis (Automated Testing)

Seluruh fungsionalitas dan keamanan sistem SIPEJA telah divalidasi menggunakan suite pengujian otomatis PHPUnit:

```bash
php artisan test
```

### Hasil Ringkasan Pengujian:
- **AuthAndRoleTest:** 14 pengujian (login, hashing kata sandi, isolasi hak akses 4 role, proteksi CSRF).
- **LaporanAndPenugasanTest:** 16 pengujian (CRUD kabar duka, penugasan petugas, update status, riwayat penugasan).
- **AsetAndPerlengkapanTest:** 13 pengujian (CRUD aset, inventaris perlengkapan, mutasi stok masuk/keluar, peringatan stok minimum, pencegahan stok minus).
- **KeuanganAndIuranTest:** 11 pengujian (CRUD kepala keluarga, pencatatan iuran, pencegahan pembayaran ganda, transaksi kas masuk/keluar, kalkulasi saldo kas).
- **LaporanTest:** 9 pengujian (filter rentang tanggal, filter RW, pencarian kata kunci, cetak HTML kop formal, ekspor stream PDF).

```text
Tests:    63 passed (231 assertions)
Status:   100% PASS
```

---

## 📄 Lisensi & Hak Cipta

Aplikasi ini dikembangkan untuk keperluan demonstrasi dan implementasi sistem informasi pelayanan publik kemasyarakatan. Hak cipta dilindungi undang-undang.
