# FolkShop (TOKOKU) — Multi-Seller E-Commerce Web Application

**Final Project Pemrograman Berbasis Kerangka Kerja (PBKK) — Laravel 12**

## Deskripsi Aplikasi

**FolkShop** (tema **TOKOKU — E-Commerce Sederhana**) adalah aplikasi e-commerce multi-seller berbasis web yang terinspirasi dari **Shopee**, dirancang untuk mempermudah pengguna dalam berbelanja berbagai kebutuhan secara daring dalam satu platform terpadu. Aplikasi mengusung desain **Warm Terracotta & Cream** berbasis **Bootstrap 5** yang responsif di desktop maupun mobile, dengan pemisahan peran (**Role-Based Access Control / RBAC**) untuk 3 peran: **Admin**, **Seller (Penjual)**, dan **Customer (Pembeli)**.

### Fitur Utama

| Modul | Role | Fitur Kunci |
| --- | --- | --- |
| **Storefront & Katalog** | Publik / Semua | Hero promo carousel, 8 kategori pilihan, **Flash Deals** dengan countdown live, toko pilihan, pencarian keyword, filter kategori, rentang harga, kota toko, rating minimal, status diskon/stok, pengurutan, & halaman profil toko |
| **Autentikasi & RBAC** | Semua | Registrasi sebagai Pembeli atau langsung Penjual (membuat toko otomatis), Login aman (`bcrypt` + regenerasi sesi + redirect sesuai role), Logout, aktivasi akun, & fitur *Buka Toko* bagi Pembeli |
| **Keranjang & Wishlist** | Login | Keranjang dikelompokkan per toko ala Shopee, pilih semua / per toko / per item, stepper kuantitas AJAX real-time dengan validasi stok, serta daftar produk favorit (Wishlist) |
| **Checkout & Voucher** | Login | Buku alamat tersimpan + tambah alamat baru, pilih kurir & ongkir per toko (`Hemat`, `Reguler`, `Express`), validasi kode voucher real-time (`FOLK10`, `HEMAT25K`, `WELCOME15`), transaksi atomik `DB::transaction` + `lockForUpdate` pemecahan pesanan per toko |
| **Pembayaran & Pesanan** | Login | Metode Transfer Bank/VA, QRIS, E-Wallet, COD; unggah bukti transfer (verifikasi manual Admin) & tombol **Simulasi Bayar Instan (Demo)**; pelacakan timeline pesanan + No. Resi, Konfirmasi Diterima, Pembatalan (stok kembali atomik), **Ulasan & Rating**, serta **Cetak Invoice** |
| **Seller Center** | `seller` | Dashboard pendapatan & grafik Chart.js 7 hari + alert stok menipis, **CRUD Produk** (upload gambar + preview), kelola pesanan masuk + input No. Resi, pengaturan profil toko, serta **Laporan Penjualan Toko** (filter periode/status + ekspor CSV & cetak PDF) |
| **Admin Panel** | `admin` | Dashboard GMV platform & Chart.js, **CRUD Kategori**, **CRUD Produk** lintas toko, **CRUD Pengguna & Role**, **CRUD Voucher Promo**, verifikasi/suspend Toko, **Verifikasi Bukti Pembayaran**, kelola semua pesanan, serta **Laporan Penjualan Platform** (ekspor CSV & cetak PDF) |

---

## Ketentuan Teknis & Technology Stack

- **Framework Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: HTML5, CSS3 (Custom FolkShop Terracotta & Cream Design System), **Bootstrap 5.3**, Bootstrap Icons, JavaScript (Vanilla ES6+), Chart.js 4.4
- **Database**: **MySQL / MariaDB** (`db_folkshop`, 12 tabel domain relasional ber-Foreign Key + InnoDB `utf8mb4`)
- **Responsivitas**: Mobile-first grid, offcanvas sidebar/filter pada perangkat mobile, print stylesheet untuk Invoice & Laporan

---

## Arsitektur Database & ERD (12 Tabel Relasional)

Skema `db_folkshop` terdiri atas **12 tabel domain utama** (melampaui ketentuan minimal 5 tabel relasional): `users`, `stores`, `categories`, `products`, `shipping_addresses`, `cart_items`, `wishlists`, `vouchers`, `orders`, `order_items`, `payments`, dan `reviews`.

```mermaid
erDiagram
    users ||--o| stores : memiliki_toko
    users ||--o{ shipping_addresses : menyimpan_alamat
    users ||--o{ cart_items : mengisi_keranjang
    users ||--o{ wishlists : menyukai
    users ||--o{ orders : memesan
    users ||--o{ reviews : menulis_ulasan
    stores ||--o{ products : menjual
    categories ||--o{ products : mengelompokkan
    products ||--o{ cart_items : dipilih_di
    products ||--o{ wishlists : disimpan_di
    products ||--o{ order_items : dirinci_di
    products ||--o{ reviews : dinilai_di
    stores ||--o{ orders : menerima_pesanan
    vouchers ||--o{ orders : memberi_diskon
    orders ||--|{ order_items : berisi
    orders ||--|| payments : dibayar_melalui
    orders ||--o{ reviews : mengizinkan_ulasan
    users ||--o{ payments : memverifikasi

    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar phone
        enum role "admin, seller, customer"
        boolean is_active
    }
    stores {
        bigint id PK
        bigint user_id FK
        varchar name
        varchar slug UK
        varchar city
        boolean is_verified
        enum status "active, suspended"
    }
    categories {
        bigint id PK
        varchar name
        varchar slug UK
        varchar icon
        boolean is_active
    }
    products {
        bigint id PK
        bigint store_id FK
        bigint category_id FK
        varchar sku UK
        varchar name
        varchar slug UK
        decimal price
        decimal original_price
        int stock
        boolean is_flash_sale
        int sold_count
    }
    shipping_addresses {
        bigint id PK
        bigint user_id FK
        varchar label
        varchar recipient_name
        text address_line
        varchar city
        boolean is_default
    }
    cart_items {
        bigint id PK
        bigint user_id FK
        bigint product_id FK
        int quantity
        boolean is_selected
    }
    wishlists {
        bigint id PK
        bigint user_id FK
        bigint product_id FK
    }
    vouchers {
        bigint id PK
        varchar code UK
        enum type "percentage, fixed"
        decimal value
        decimal min_purchase
        int quota
        int used_count
    }
    orders {
        bigint id PK
        varchar order_code UK
        bigint user_id FK
        bigint store_id FK
        bigint voucher_id FK
        decimal subtotal
        decimal shipping_cost
        decimal discount_amount
        decimal total_amount
        varchar tracking_number
        enum status "pending_payment, processing, shipped, completed, cancelled"
    }
    order_items {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        varchar product_name
        decimal product_price
        int quantity
        decimal subtotal
    }
    payments {
        bigint id PK
        bigint order_id FK
        varchar payment_code UK
        enum method "bank_transfer, qris, ewallet, cod"
        decimal amount
        enum status "unpaid, waiting_verification, paid, rejected, refunded"
        bigint verified_by FK
    }
    reviews {
        bigint id PK
        bigint user_id FK
        bigint product_id FK
        bigint order_id FK
        tinyint rating
        text comment
    }
```

### Alur Transaksi End-to-End (Activity Diagram)

```mermaid
flowchart LR
    A[Customer Cari & Filter Produk] --> B[Tambah ke Keranjang / Beli Sekarang]
    B --> C[Checkout: Pilih Alamat, Kurir per Toko, Voucher & Metode Bayar]
    C --> D["OrderService::checkout() - DB Transaction & Lock Stok"]
    D -->|COD| E[Order: Processing]
    D -->|Non-COD| F[Order: Pending Payment]
    F -->|Upload Bukti| G[Admin Verifikasi Pembayaran]
    F -->|Simulasi Bayar Instan| E
    G -->|Disetujui| E
    E --> H[Seller Proses & Input No. Resi]
    H --> I[Order: Shipped]
    I --> J[Customer Konfirmasi Diterima]
    J --> K[Order: Completed & Tambah Sold Count]
    K --> L[Customer Tulis Ulasan & Rating]
```

---

## Akun Demo Siap Pakai

Seluruh akun demo menggunakan kata sandi **`password123`** (juga tersedia tombol *Isi Cepat* di halaman `/login`):

| Role | Email | Kata Sandi | Keterangan |
| --- | --- | --- | --- |
| **Admin** | `admin@folkshop.id` | `password123` | Akses penuh Admin Panel (`/admin/dashboard`) |
| **Seller 1** | `seller@folkshop.id` | `password123` | Pemilik *Nusantara Craft & Living* — Surabaya (`/seller/dashboard`) |
| **Seller 2** | `techseller@folkshop.id` | `password123` | Pemilik *Karya Tech Official* — Bandung |
| **Seller 3** | `fashionseller@folkshop.id` | `password123` | Pemilik *Loom & Linen Studio* — Yogyakarta |
| **Customer 1** | `customer@folkshop.id` | `password123` | Alya Putri — punya alamat, keranjang, wishlist & riwayat pesanan |
| **Customer 2** | `rizky@folkshop.id` | `password123` | Rizky Mahendra — punya pesanan & bukti transfer menunggu verifikasi |

### Kode Voucher Demo
- `FOLK10` — Diskon 10% (min. belanja Rp 100.000, maks. Rp 50.000)
- `HEMAT25K` — Potongan langsung Rp 25.000 (min. belanja Rp 150.000)
- `WELCOME15` — Diskon 15% (min. belanja Rp 75.000, maks. Rp 40.000)

---

## Cara Instalasi & Menjalankan Aplikasi (XAMPP MySQL)

1. **Nyalakan MySQL** melalui XAMPP Control Panel (`Apache` opsional, `MySQL` wajib aktif di port `3306`).
2. **Siapkan Database MySQL `db_folkshop`** (pilih salah satu cara):
   - **Cara A (Direkomendasikan — via Laravel Artisan)**:
     Buat database kosong `db_folkshop` di phpMyAdmin (`http://localhost/phpmyadmin`), lalu jalankan:
     ```bash
     cd FinalProject/folk-shop
     composer install
     php artisan migrate:fresh --seed
     ```
   - **Cara B (Impor SQL langsung)**:
     Impor file `FinalProject/database.sql` (atau `FinalProject/folk-shop/database/db_folkshop.sql`) di phpMyAdmin. File sudah mencakup `CREATE DATABASE db_folkshop`, seluruh tabel, foreign key, dan data awal lengkap.
3. **Konfigurasi `.env`** (sudah dikonfigurasi default untuk XAMPP):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_folkshop
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Jalankan Server Aplikasi**:
   ```bash
   cd FinalProject/folk-shop
   php artisan serve
   ```
   Buka browser di **`http://127.0.0.1:8000`**.

---

## Struktur Direktori Penting

```text
FinalProject/
├── database.sql                     # Dump MySQL siap impor (phpMyAdmin / CLI)
├── README.md                        # Dokumentasi proyek, ERD, & panduan instalasi
└── folk-shop/                       # Aplikasi Web Laravel 12
    ├── app/
    │   ├── Http/
    │   │   ├── Controllers/         # Storefront, Auth, Cart, Checkout, Orders, Account
    │   │   │   ├── Seller/          # Seller Center (Dashboard, Products, Orders, Store, Reports)
    │   │   │   └── Admin/           # Admin Panel (Dashboard, CRUDs, Payments, Stores, Reports)
    │   │   └── Middleware/          # EnsureUserHasRole (RBAC 3 role)
    │   ├── Models/                  # 12 Model Eloquent berelasi
    │   ├── Services/                # OrderService (transaksi atomik & stock locking)
    │   └── Support/                 # Format helper (@rupiah)
    ├── database/
    │   ├── migrations/              # 12 tabel domain + tabel sistem Laravel
    │   ├── seeders/                 # DatabaseSeeder realistis
    │   └── db_folkshop.sql          # Salinan dump MySQL
    ├── public/
    │   ├── css/folkshop.css         # Desain Warm Terracotta & Cream (Bootstrap 5)
    │   ├── js/folkshop.js           # Countdown Flash Deals, Stepper, Preview, Demo Fill
    │   └── uploads/products/        # 17 aset ilustrasi produk SVG lokal + folder upload
    ├── resources/views/             # Blade Templates (Storefront, Auth, Customer, Seller, Admin)
    ├── routes/web.php               # 87 route terstruktur dengan middleware RBAC
    └── tests/Feature/               # Pengujian otomatis alur utama FolkShop
```
