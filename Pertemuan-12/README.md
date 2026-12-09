# ShopEase — Aplikasi Toko Online Berbasis CodeIgniter 4

| Identitas | Keterangan |
| --- | --- |
| **Nama**  | Nathanael Oliver Amadhika Yuswana |
| **NRP** | `5025241109` |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |
| **Kelas** | D |
| **Proyek** | ShopEase — Aplikasi Toko Online Berbasis CodeIgniter 4 |
| **Framework** | CodeIgniter 4.7.6 (PHP 8.2+, MySQL / MySQLi, & Bootstrap 5.3) |

---

## Ringkasan Proyek

**ShopEase** adalah aplikasi toko online berbasis web yang dibangun menggunakan **CodeIgniter 4**, **PHP 8+**, **MySQL**, dan **Bootstrap 5** yang melanjutkan fondasi tampilan Week 10 dan sistem autentikasi Week 11. Pada Pertemuan 12, seluruh katalog produk dimigrasikan penuh dari data dummy ke database relasional MySQL (`db_shopease`) serta dilengkapi siklus transaksi e-commerce menyeluruh (end-to-end).

## Fitur Utama

### 1. Storefront & Alur Belanja Customer
- **Homepage & Katalog Produk**: Menampilkan kategori aktif, produk unggulan, pencarian kata kunci, filter kategori, sorting (Terbaru, Harga Terendah/Tertinggi, Nama A–Z), serta pagination (`FR-008`, `FR-009`, `FR-020`).
- **Detail Produk**: Foto, kategori, deskripsi, harga (IDR), stok tersedia, produk serupa, dan aksi tambah ke keranjang (`FR-010`). Produk berstatus `inactive` disembunyikan dan tidak dapat dibeli (`BR-002`).
- **Autentikasi & RBAC**: Registrasi customer, login dengan pesan error generik, logout aman via POST+CSRF, password hashing `password_hash()`, dan proteksi rute berbasis role (`customer`, `admin`, `operator`) (`FR-001`–`FR-004`).
- **Keranjang & Checkout Transaksional**: Validasi stok di server (`BR-003`), manajemen alamat pengiriman, pencegahan submit ganda (one-time checkout token), penguncian baris produk (`SELECT ... FOR UPDATE`), snapshot harga & nama produk ke `order_items` (`BR-004`, `BR-005`), serta pengurangan stok atomik dalam database transaction (`BR-009`, `BR-010`).
- **Pembayaran Manual & Pelacakan**: Instruksi transfer bank manual, unggah bukti pembayaran (JPG/PNG/PDF maks. 2 MB dengan nama file acak dan penyimpanan aman di luar direktori publik), riwayat pesanan khusus pemilik (`BR-006`), konfirmasi pesanan diterima, pembatalan pesanan sebelum bayar (mengembalikan stok otomatis), serta audit trail perubahan status (`BR-012`).

### 2. Panel Administrator (`role: admin`)
- **Dashboard**: Kartu statistik omzet terverifikasi, total pesanan, antrean verifikasi, jumlah produk/pelanggan, rekap status pesanan, peringatan stok menipis, dan daftar pesanan terbaru (`FR-018`).
- **CRUD Kategori & Produk**: Tambah, edit, cari, filter, pagination, upload gambar produk tervalidasi, manajemen stok, serta penonaktifan otomatis (soft deactivate) jika data sudah direferensikan transaksi (`FR-005`, `FR-006`, `FR-007`).
- **Manajemen Pesanan & Verifikasi Pembayaran**: Hanya Administrator yang dapat menyetujui atau menolak bukti pembayaran (`BR-007`, `FR-015`). Pesanan yang sudah dibayar tidak memiliki opsi hapus fisik (`BR-011`).
- **Manajemen Pelanggan**: Daftar pelanggan, ringkasan belanja, dan aktivasi/nonaktivasi akun.
- **Laporan Penjualan**: Rekap penjualan berdasarkan rentang tanggal, status pesanan, dan status pembayaran dilengkapi ekspor CSV (`FR-019`).

### 3. Panel Operator Toko (`role: operator`)
- **Pemenuhan Pesanan & Pengiriman**: Melihat daftar pesanan terverifikasi, mengisi kurir, nomor resi, dan memperbarui status pengiriman (`pending` → `packed` → `shipped` → `delivered`) sesuai kewenangan tanpa akses ke verifikasi pembayaran atau manajemen katalog (`FR-016`, `AC-12`).

---

## Struktur Direktori Utama

```text
Pertemuan 10/
├── app/
│   ├── Config/
│   │   ├── App.php
│   │   ├── Database.php
│   │   ├── Filters.php
│   │   ├── Pager.php
│   │   ├── Routes.php
│   │   └── Security.php
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── ProductController.php
│   │   ├── CartController.php
│   │   ├── CheckoutController.php
│   │   ├── OrderController.php
│   │   └── Admin/
│   │       ├── DashboardController.php
│   │       ├── CategoryController.php
│   │       ├── ProductController.php
│   │       ├── OrderController.php
│   │       ├── CustomerController.php
│   │       └── ReportController.php
│   ├── Database/
│   │   ├── Migrations/2026-11-04-000001_CreateShopEaseTables.php
│   │   └── Seeds/ShopEaseSeeder.php
│   ├── Filters/
│   │   ├── AuthFilter.php
│   │   ├── RoleFilter.php
│   │   └── GuestFilter.php
│   ├── Helpers/shopease_helper.php
│   ├── Models/ (11 Model sesuai skema database)
│   ├── Services/
│   │   ├── OrderCalculationService.php
│   │   ├── OrderWorkflowService.php
│   │   └── CheckoutService.php
│   └── Views/
│       ├── layouts/ (frontend.php, admin.php)
│       ├── auth/ (login.php, register.php)
│       ├── frontend/ (home, catalog, product_detail, cart, checkout, orders, order_detail)
│       ├── admin/ (dashboard, categories, products, orders, customers, reports)
│       ├── pagers/bootstrap_full.php
│       └── errors/html/error_403.php
├── database/
│   └── db_shopease.sql        # Skema lengkap + seed data siap impor
├── public/
│   ├── assets/css/shopease.css
│   ├── assets/img/placeholder-product.svg
│   └── uploads/products/      # 12 gambar produk demo + .htaccess anti-eksekusi script
├── writable/uploads/payments/ # Penyimpanan aman bukti transfer (non-publik)
├── tests/unit/                # PHPUnit test suite
└── .env
```

---

## Panduan Instalasi & Menjalankan Aplikasi

### Prasyarat
- PHP 8.1+ (ekstensi `intl`, `mbstring`, `mysqli`, `pdo_mysql`, `gd`, `fileinfo`, `bcmath`)
- Composer
- MySQL 8.0+ / MariaDB 10.4+ (XAMPP / Laragon / MySQL Service)

### Langkah Setup Database (Pilih Salah Satu Cara)

**Cara A — Impor file SQL langsung (tercepat, cocok untuk XAMPP/phpMyAdmin):**
1. Jalankan MySQL melalui XAMPP/Laragon.
2. Impor file `database/db_shopease.sql` ke MySQL (melalui phpMyAdmin atau CLI `mysql -u root < database/db_shopease.sql`). File ini otomatis membuat database `db_shopease`, 11 tabel berelasi, serta seluruh data contoh.

**Cara B — Menggunakan CodeIgniter 4 Migration & Seeder:**
1. Buat database kosong bernama `db_shopease` di MySQL.
2. Sesuaikan konfigurasi database pada file `.env` jika username/password MySQL berbeda.
3. Jalankan perintah berikut di terminal dalam folder `Pertemuan 10`:
   ```bash
   php spark migrate
   php spark db:seed ShopEaseSeeder
   ```

### Menjalankan Server Pengembangan
```bash
php spark serve
```
Buka browser dan kunjungi: **http://localhost:8080**

---

## Akun Demo (Seed Data)

| Role | Email | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@shopease.test` | `Admin123!` | Dashboard, Kategori, Produk, Pesanan, Verifikasi Pembayaran, Pelanggan, Laporan |
| **Operator Toko** | `operator@shopease.test` | `Operator123!` | Daftar Pesanan, Detail Pesanan, Update Pengiriman & Nomor Resi |
| **Customer 1** | `budi@shopease.test` | `Customer123!` | Belanja, Keranjang, Checkout, Upload Bukti Bayar, Riwayat Pesanan |
| **Customer 2** | `siti@shopease.test` | `Customer123!` | Belanja, Keranjang, Checkout, Upload Bukti Bayar, Riwayat Pesanan |

---

## Menjalankan Pengujian Otomatis (PHPUnit)

```bash
php vendor/phpunit/phpunit/phpunit tests/unit/OrderCalculationServiceTest.php tests/unit/OrderWorkflowServiceTest.php tests/unit/SecurityAndAuthFilterTest.php
```
