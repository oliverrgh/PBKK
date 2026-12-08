# PBKK Pertemuan 14 (Kuis CI4) — TIKETIN (Online Ticket Booking & Management System)

### Identitas Kelompok

| No. | Nama Anggota | NRP |
| :---: | --- | :---: |
| 1 | **Rennard Filbert Tanjaya** | `5025241122` |
| 2 | **Nathanael Oliver Amadhika Yuswana** | `5025241109` |

| Informasi Proyek | Keterangan |
| --- | --- |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |
| **Kelas** | D |
| **Proyek** | Kuis CodeIgniter 4 — **TIKETIN** (Online Ticket Booking & Management System) |
| **Framework & Stack** | CodeIgniter 4.7.6 (PHP 8.2+, MySQL / MySQLi, Bootstrap 5.3, Chart.js 4.4, DataTables, `html5-qrcode`, Dompdf, OpenSpout, & `chillerlan/php-qrcode`) |

---

## Ringkasan Proyek

**TIKETIN** adalah platform pemesanan dan pengelolaan tiket acara berbasis web dengan arsitektur *client-server* yang dibangun menggunakan **CodeIgniter 4** sebagai backend framework dan **MySQL** sebagai database relasional. Aplikasi ini mengatasi kendala pemesanan tiket konvensional — mulai dari transaksi manual, informasi stok yang tidak akurat, hingga validasi tiket fisik yang lambat dan rentan duplikasi.

Aplikasi mendukung **5 jenis tiket utama** (*Seminar & Workshop*, *Konser & Pertunjukan*, *Kegiatan Pendidikan*, *Festival & Pameran*, serta *Kegiatan Komunitas*) dan memisahkan pengalaman menjadi **Customer Portal** dan **Management Portal** berbasis **Role-Based Access Control (RBAC)** untuk 4 peran: **Super Admin**, **Event Organizer**, **Ticket Officer**, dan **Customer**.

| Modul Utama | URL Utama | Role yang Diizinkan | Fitur Kunci |
| --- | --- | --- | --- |
| **Authentication & RBAC** | `/login`, `/register`, `/forgot-password`, `/reset-password/{token}` | Publik / Semua Role | Registrasi, login aman (`password_hash` + session regeneration + smart redirect), reset password, aktivasi akun, & audit log |
| **Storefront & Event Discovery** | `/`, `/events`, `/events/{slug}` | Publik | Hero editorial *Box-Office* + *Featured Ticket Pass*, direktori 5 kategori berindeks (`01–05`), filter kota/harga/populer, *Agenda Mendatang*, & kalkulator harga real-time |
| **Event & Ticket Management** | `/admin/events`, `/organizer/events`, `.../tickets` | `admin`, `organizer` | CRUD acara + upload poster aman, publikasi/arsip terpisah dari hapus, CRUD kategori tiket (harga, kuota, batas beli, periode), & penugasan Ticket Officer |
| **Booking & Reservasi Stok** | `/customer/bookings`, `/customer/bookings/{code}` | `customer` (semua login) | Reservasi stok atomik (`FOR UPDATE`), countdown 15 menit (auto-reload saat habis), auto-expire & pelepasan kuota otomatis |
| **Payment & Webhook Sandbox** | `/customer/payments`, `/webhooks/payment`, `/admin/payments` | `customer`, `admin`, `organizer`, Gateway | Virtual Account, QRIS, E-Wallet, Transfer Manual (wajib upload bukti), simulator callback HMAC-SHA256, idempotency, & verifikasi manual |
| **E-Ticket & QR Code** | `/customer/tickets`, `/customer/tickets/{code}/pdf` | `customer`, `admin`, `organizer` | Penerbitan otomatis pasca-lunas, token QR acak 48-char, desain *perforated ticket stub*, & unduh PDF (Dompdf) |
| **QR Validation & Check-in** | `/officer/checkin`, `/organizer/checkin`, `/admin/checkin` | `officer`, `organizer`, `admin` | Pemindai kamera QR (`html5-qrcode`) + input manual, locking atomik anti-duplikat, live update riwayat + sinkronisasi CSRF |
| **Analytics & Reporting** | `/admin/dashboard`, `/organizer/dashboard`, `.../reports` | `admin`, `organizer` | Grafik penjualan Chart.js, statistik kehadiran, serta 7 jenis laporan ekspor **PDF** & **Excel (`.xlsx`)** |

---

## Daftar Isi

1. [Arsitektur Database & ERD (13 Tabel)](#1-arsitektur-database--erd-13-tabel)
2. [Alur Siklus Booking, Pembayaran, E-Ticket, & Check-in](#2-alur-siklus-booking-pembayaran-e-ticket--check-in)
3. [Lingkungan Pengembangan & Technology Stack](#3-lingkungan-pengembangan--technology-stack)
4. [Katalog 10 Acara (5 Jenis Tiket) & Akun Demo (4 Role)](#4-katalog-10-acara-5-jenis-tiket--akun-demo-4-role)
5. [Arsitektur MVC + Service Layer & Daftar Route](#5-arsitektur-mvc--service-layer--daftar-route)
6. [Hak Akses (RBAC) & Mekanisme Keamanan Transaksi](#6-hak-akses-rbac--mekanisme-keamanan-transaksi)
7. [Langkah Instalasi dan Menjalankan Aplikasi](#7-langkah-instalasi-dan-menjalankan-aplikasi)
8. [Skenario Pengujian (PHPUnit, Integrasi, & UAT)](#8-skenario-pengujian-phpunit-integrasi--uat)
9. [Dokumentasi Tampilan (Screenshot)](#9-dokumentasi-tampilan-screenshot)
10. [Struktur Folder Proyek](#10-struktur-folder-proyek)

---

## 1. Arsitektur Database & ERD (13 Tabel)

Seluruh skema database `db_tiketin` dibangun dengan **3 file CodeIgniter Migrations** yang mencakup tepat **13 tabel utama** sesuai spesifikasi PRD, lengkap dengan *foreign key*, *unique index*, *composite index*, dan *soft delete* pada tabel master (`users`, `event_categories`, `events`, `ticket_categories`).

```mermaid
erDiagram
    roles ||--o{ users : memiliki
    users ||--o{ events : menyelenggarakan
    event_categories ||--o{ events : mengelompokkan
    events ||--o{ ticket_categories : menyediakan
    users ||--o{ bookings : membuat
    events ||--o{ bookings : dipesan_pada
    bookings ||--o{ booking_items : merinci
    ticket_categories ||--o{ booking_items : dipilih
    bookings ||--o{ payments : dibayar_melalui
    payments ||--o{ payment_logs : mencatat_callback
    booking_items ||--o{ e_tickets : menerbitkan
    e_tickets ||--o{ check_ins : divalidasi
    users ||--o{ check_ins : dipindai_officer
    users ||--o{ activity_logs : mencatat_audit
    events ||--o{ event_officers : menugaskan
    users ||--o{ event_officers : ditugaskan_sebagai

    roles {
        int id PK
        varchar role_name UK
        varchar display_name
    }
    users {
        int id PK
        int role_id FK
        varchar name
        varchar email UK
        varchar password
        enum status "active, inactive"
        datetime deleted_at
    }
    event_categories {
        int id PK
        varchar category_name
        varchar slug UK
        varchar icon
    }
    events {
        int id PK
        int organizer_id FK
        int category_id FK
        varchar event_name
        varchar slug UK
        date event_date
        varchar venue
        enum status "draft, published, archived"
    }
    ticket_categories {
        int id PK
        int event_id FK
        varchar ticket_name
        decimal price
        int quota
        int reserved_qty
        int sold_qty
        int max_per_order
        enum status "active, inactive"
    }
    bookings {
        int id PK
        varchar booking_code UK
        int user_id FK
        int event_id FK
        decimal subtotal
        decimal admin_fee
        decimal discount
        decimal total_amount
        enum status "pending, paid, expired, cancelled, refunded"
        datetime expired_at
    }
    booking_items {
        int id PK
        int booking_id FK
        int ticket_category_id FK
        varchar ticket_name_snapshot
        int quantity
        decimal unit_price
        decimal subtotal
    }
    payments {
        int id PK
        int booking_id FK
        varchar payment_reference UK
        varchar payment_method
        decimal amount
        enum payment_status "pending, paid, failed, expired, refunded"
        int verified_by FK
    }
    payment_logs {
        bigint id PK
        int payment_id FK
        varchar gateway_event_id UK
        text payload
        tinyint signature_valid
    }
    e_tickets {
        int id PK
        int booking_item_id FK
        int booking_id FK
        int event_id FK
        varchar ticket_code UK
        varchar attendee_name
        varchar qr_token UK
        enum status "valid, used, cancelled"
    }
    check_ins {
        int id PK
        int e_ticket_id FK
        int officer_id FK
        int event_id FK
        datetime checkin_time
        varchar status
    }
    activity_logs {
        bigint id PK
        int user_id FK
        varchar activity
        text description
        varchar ip_address
    }
    event_officers {
        int id PK
        int event_id FK
        int officer_id FK
        datetime assigned_at
    }
```

### Rumus Akurasi Stok (PRD 8.4)

$$\text{Available} = \text{Quota} - \text{Reserved Qty} - \text{Sold Qty}$$

* Saat booking dibuat, `reserved_qty` bertambah secara atomik menggunakan `SELECT ... FOR UPDATE`.
* Saat pembayaran terverifikasi (`paid`), kuantitas berpindah atomik dari `reserved_qty` ke `sold_qty`.
* Saat booking kedaluwarsa (`expired_at <= NOW()`) atau dibatalkan, `reserved_qty` otomatis dikembalikan.

---

## 2. Alur Siklus Booking, Pembayaran, E-Ticket, & Check-in

```mermaid
flowchart LR
    A[Customer Pilih Event & Tiket] --> B{Cek Stok Atomik<br/>FOR UPDATE}
    B -->|Habis / Melebihi Batas| C[Tolak Pemesanan]
    B -->|Tersedia| D[Buat Booking Pending<br/>Reservasi Stok 15 Menit]
    D --> E[Pilih Metode Pembayaran<br/>QRIS / VA / E-Wallet / Manual]
    E --> F{Verifikasi Callback HMAC<br/>atau Approve Admin/Org}
    F -->|Kedaluwarsa / Batal| G[Status Expired/Cancelled<br/>Lepas Reserved Qty]
    F -->|Gagal| H[Payment Failed<br/>Bisa Coba Bayar Ulang]
    F -->|Paid Terverifikasi| I[Pindah Reserved ke Sold<br/>Terbitkan E-Ticket & QR Token]
    I --> J[Customer Unduh E-Ticket PDF]
    J --> K[Ticket Officer Scan QR]
    K --> L{Validasi Atomik<br/>FOR UPDATE}
    L -->|Valid & Belum Dipakai| M[Status Used<br/>Catat Check-in]
    L -->|Sudah Dipakai / Tidak Valid| N[Tolak Akses & Catat Log]
```

---

## 3. Lingkungan Pengembangan & Technology Stack

| Komponen | Teknologi / Versi |
| --- | --- |
| **Sistem Operasi** | Windows 11 |
| **Server Lokal & Database** | XAMPP (MySQL / MariaDB port `3306`, driver `MySQLi`) |
| **Backend Framework** | CodeIgniter `4.7.6` (`codeigniter4/appstarter`, PHP `8.2+`) |
| **UI & Frontend** | HTML5, CSS3 Editorial Box-Office Design System (`tiketin.css`), Bootstrap `5.3.3`, Bootstrap Icons `1.11.3`, Google Fonts (*Bricolage Grotesque*, *Plus Jakarta Sans*, & *JetBrains Mono*) |
| **Visualisasi & Tabel** | Chart.js `4.4.4`, DataTables `1.13.8`, `html5-qrcode` `2.3.8` |
| **QR Code Generator** | `chillerlan/php-qrcode` `^6.0` (pure SVG base64 — tanpa dependensi `ext-gd`) |
| **PDF Generator** | `dompdf/dompdf` `^3.1` (E-Ticket PDF & 7 Laporan PDF) |
| **Excel Generator** | `openspout/openspout` `^4.28` (Ekspor `.xlsx` native) |
| **Design System Palette** | Deep Ink `#0C1E38` · Primary `#123B72` · Secondary `#2563EB` · Signal Accent `#F59E0B` · Warm Paper `#F6F5F0` |

---

## 4. Katalog 10 Acara (5 Jenis Tiket) & Akun Demo (4 Role)

### 4.1 Daftar 10 Acara Seeded (`EventCategorySeeder` & `EventSeeder`)

Setiap acara dilengkapi poster SVG lokal (`public/uploads/posters/`) serta 2–3 kategori tiket (*Early Bird*, *Regular*, *VIP*):

| No. | Nama Acara | Jenis Tiket (Kategori) | Kota & Venue | Harga Mulai | Catatan Demo |
| :---: | --- | --- | --- | :---: | --- |
| 1 | **Indonesia AI & Cloud Summit 2026** | Seminar & Workshop | Surabaya · Dyandra Convention Center | Rp 150.000 | Unggulan; *Early Bird* sengaja habis (demo FR-024) |
| 2 | **Full-Stack Web Engineering Bootcamp: Modern PHP & CI4** | Seminar & Workshop | Jakarta · Balai Kartini | Rp 120.000 | Student & Professional Pass |
| 3 | **Nusantara Symphony Live in Concert** | Konser & Pertunjukan | Jakarta · Istora Senayan | Rp 350.000 | Unggulan; Tribune, Festival, VVIP |
| 4 | **Surabaya Indie Soundscape Festival** | Konser & Pertunjukan | Surabaya · Jatim Expo | Rp 135.000 | Unggulan; Presale & VIP Lounge |
| 5 | **National Informatics Olympiad & Tech Career Fair 2026** | Kegiatan Pendidikan | Surabaya · Graha Sepuluh Nopember ITS | Rp 35.000 | Unggulan; Visitor & Olympiad Participant |
| 6 | **Global Scholarship & Study Abroad Expo** | Kegiatan Pendidikan | Bandung · Sabuga ITB | Rp 45.000 | General Entry & Essay Mentor Pass |
| 7 | **Java Creative & Digital Art Biennale** | Festival & Pameran | Yogyakarta · Jogja National Museum | Rp 75.000 | Regular & Curator Tour |
| 8 | **Archipelago Culinary & Specialty Coffee Festival** | Festival & Pameran | Bali · Nusa Dua Convention Hall | Rp 90.000 | Daily Tasting & Masterclass |
| 9 | **Surabaya DevFest & Open Source Community Meetup** | Kegiatan Komunitas | Surabaya · Koridor Siola | Rp 50.000 | Community & Supporter Ticket |
| 10 | **Run for Earth 10K Community Charity Run** | Kegiatan Komunitas | Jakarta · Gelora Bung Karno | Rp 175.000 | 5K Fun Run & 10K Challenge |

### 4.2 Akun Demo 4 Role (`RoleSeeder` & `UserSeeder`)

*(Pada halaman `/login`, tersedia tombol isi cepat untuk akun Super Admin, Event Organizer, Ticket Officer, dan kedua akun Customer di bawah ini.)*

| Role | Nama | Email | Password | Portal Tujuan |
| --- | --- | --- | --- | --- |
| **Super Admin** | Super Admin TIKETIN | `admin@tiketin.local` | `admin1234` | `/admin/dashboard` |
| **Event Organizer 1** | Nusantara Event Studio | `organizer@tiketin.local` | `organizer1234` | `/organizer/dashboard` |
| **Event Organizer 2** | Kreasi Kampus & Komunitas ID | `organizer2@tiketin.local` | `organizer1234` | `/organizer/dashboard` |
| **Ticket Officer 1** | Willy Marcelius (Gate Officer) | `officer@tiketin.local` | `officer1234` | `/officer/dashboard` |
| **Ticket Officer 2** | Mario Napitupulu (Gate Officer) | `officer2@tiketin.local` | `officer1234` | `/officer/dashboard` |
| **Customer 1** | Rennard Filbert Tanjaya | `rennard@tiketin.local` | `customer1234` | `/customer/dashboard` |
| **Customer 2** | Nathanael Oliver Amadhika Yuswana | `nathan@tiketin.local` | `customer1234` | `/customer/dashboard` |

---

## 5. Arsitektur MVC + Service Layer & Daftar Route

Seluruh logika bisnis kritikal dipisahkan dari Controller ke dalam **Service Layer (`app/Services/`)**:

* `BookingService.php` — Reservasi stok atomik (`FOR UPDATE`), validasi batas pembelian & periode penjualan, pembatalan, dan pelepasan otomatis booking kedaluwarsa (`releaseExpiredBookings()`).
* `PaymentService.php` — Pembuatan transaksi pembayaran multi-percobaan, penandatanganan & verifikasi webhook HMAC-SHA256 (`X-Tiketin-Signature`), *idempotency check* berbasis `gateway_event_id`, verifikasi manual, dan proses *refund*.
* `TicketService.php` — Kalkulasi ketersediaan & harga (`(Harga × Qty) + Admin Fee - Discount`) serta penerbitan E-Ticket idempoten dengan token QR acak kriptografis (`bin2hex(random_bytes(24))`).
* `QRCodeService.php` — Pembuatan SVG QR Code dan validasi check-in atomik (`FOR UPDATE`) untuk mencegah dua petugas memindai tiket yang sama secara bersamaan.
* `ReportService.php` — Agregasi KPI & grafik Chart.js serta ekspor PDF (Dompdf) dan Excel `.xlsx` (OpenSpout) untuk 7 jenis laporan PRD.
* `ActivityLogService.php` — Pencatatan audit log untuk login, registrasi, CRUD, pembayaran, refund, dan check-in.

### Ringkasan Route Utama (`app/Config/Routes.php`)

| Area / Filter | Method & Endpoint | Handler | Fungsi |
| --- | --- | --- | --- |
| **Publik** | `GET /`, `/events`, `/events/(:segment)` | `HomeController`, `EventController` | Beranda, katalog pencarian & filter acara, detail acara |
| **Autentikasi** | `GET/POST /login`, `/auth/login`, `/register`, `/auth/register`, `/logout`, `/forgot-password`, `/reset-password/(:segment)` | `AuthController` | Login, registrasi, logout, lupa & reset password |
| **Webhook** | `POST /webhooks/payment` *(CSRF-exempt, HMAC verified)* | `PaymentController::webhook` | Callback pembayaran Payment Gateway |
| **Customer (`auth`)** | `GET /customer/dashboard`, `/customer/profile`, `/customer/bookings`, `POST /customer/bookings`, `GET /customer/bookings/(:segment)` | `CustomerController`, `BookingController` | Dashboard, profil, pemesanan tiket, detail & batal booking |
| **Customer (`auth`)** | `POST /customer/payments`, `/customer/payments/(:num)/simulate`, `GET /customer/tickets`, `/customer/tickets/(:segment)/pdf` | `PaymentController`, `ETicketController` | Pembayaran, simulator sandbox, E-Ticket QR & unduh PDF |
| **Super Admin (`role:admin`)** | `/admin/dashboard`, `/admin/users/*`, `/admin/categories/*`, `/admin/events/*`, `/admin/bookings/*`, `/admin/payments/*`, `/admin/tickets`, `/admin/checkin`, `/admin/reports/*`, `/admin/settings` | `DashboardController`, `UserController`, `CategoryController`, `EventController`, `TicketController`, `BookingController`, `PaymentController`, `ETicketController`, `ValidationController`, `ReportController`, `SettingController` | Manajemen menyeluruh seluruh entitas, verifikasi, check-in, & 7 laporan PDF/Excel |
| **Event Organizer (`role:organizer,admin`)** | `/organizer/dashboard`, `/organizer/events/*`, `/organizer/bookings/*`, `/organizer/payments/*`, `/organizer/tickets`, `/organizer/checkin`, `/organizer/reports/*`, `/organizer/settings` | Shared Management Controllers *(scoped ke `organizer_id`)* | Kelola acara, kategori tiket, officer, transaksi, check-in, & laporan khusus acara miliknya |
| **Ticket Officer (`role:officer,organizer,admin`)** | `/officer/dashboard`, `/officer/checkin`, `POST /officer/checkin/verify`, `/officer/settings` | `DashboardController::officer`, `ValidationController` | Dashboard acara ditugaskan & pemindai QR check-in |

---

## 6. Hak Akses (RBAC) & Mekanisme Keamanan Transaksi

### Matriks Hak Akses

| Fitur | Super Admin | Event Organizer | Ticket Officer | Customer |
| --- | :---: | :---: | :---: | :---: |
| Dashboard | Ya | Ya | Ya | Ya |
| Kelola Pengguna & Kategori Acara | Ya | Tidak | Tidak | Tidak |
| Kelola Acara & Kategori Tiket | Ya | Ya* | Tidak | Tidak |
| Pemesanan & E-Ticket Pribadi | Ya | Ya* | Tidak | Ya |
| Verifikasi Pembayaran & Refund | Ya | Ya* | Tidak | Tidak |
| Validasi QR & Check-in | Ya | Ya* | Ya* | Tidak |
| Laporan PDF & Excel (7 Jenis) | Ya | Ya* | Tidak | Riwayat Sendiri |

*\*Event Organizer dan Ticket Officer otomatis dibatasi hanya pada acara yang dimiliki atau ditugaskan melalui tabel `event_officers`.*

### Praktik Keamanan yang Diterapkan

* **Proteksi CSRF & XSS:** Filter `'csrf'` aktif global pada seluruh `POST/PUT/DELETE` (kecuali `/webhooks/payment` yang diamankan signature HMAC-SHA256), serta seluruh output view memakai `esc()`.
* **Password & Sesi Aman:** Hashing memakai `password_hash(..., PASSWORD_DEFAULT)`, `session()->regenerate(true)` saat login, serta pengecekan ulang status akun `active` pada setiap request oleh `AuthFilter` dan `RoleFilter`.
* **Keamanan Upload File:** Validasi MIME asli (`image/jpeg`, `image/png`, `image/webp`, `application/pdf`), batas 2 MB, penamaan acak (`getRandomName()`), serta proteksi `.htaccess` pada `public/uploads/` untuk memblokir eksekusi skrip.
* **Integritas Transaksi & Anti-Overselling:** Database transaction + `SELECT ... FOR UPDATE` untuk reservasi stok, verifikasi pembayaran, dan check-in QR.

---

## 7. Langkah Instalasi dan Menjalankan Aplikasi

### 7.1 Prasyarat

Pastikan **XAMPP / Laragon** (layanan **MySQL** menyala pada port `3306`), **PHP 8.2+** (ekstensi `intl`, `mbstring`, `mysqli`, `zip`, `xml` aktif), dan **Composer** sudah terpasang.

### 7.2 Instalasi Dependensi & Konfigurasi `.env`

```powershell
cd "Kuis CI - Week 14/tiketin"
composer install
Copy-Item env .env
```

Pastikan pengaturan berikut aktif di dalam file `.env`:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
app.indexPage = ''
app.appTimezone = 'Asia/Jakarta'

database.default.hostname = localhost
database.default.database = db_tiketin
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306

tiketin.adminFee = 5000
tiketin.bookingExpiryMinutes = 15
tiketin.webhookSecret = 'tiketin-sandbox-hmac-secret-2026'
tiketin.gatewayMode = 'sandbox'
```

### 7.3 Buat Database, Migration, & Seeder

```powershell
php spark db:create db_tiketin
php spark migrate
php spark db:seed DatabaseSeeder
```

*(Untuk reset bersih seluruh tabel dan mengisi ulang data demo, jalankan `php spark migrate:refresh` lalu `php spark db:seed DatabaseSeeder`.)*

### 7.4 Menjalankan Server Lokal & Command Kedaluwarsa Booking

```powershell
php spark serve
```

Akses aplikasi melalui **`http://localhost:8080/`**.  
Untuk melepaskan booking kedaluwarsa secara terjadwal (CLI / Cron):

```powershell
php spark bookings:expire
```

---

## 8. Skenario Pengujian (PHPUnit, Integrasi, & UAT)

### 8.1 Unit Testing (PHPUnit)

Jalankan unit test di folder `tiketin`:

```powershell
composer test -- tests/unit/TiketinServiceTest.php
```

Cakupan: rumus stok (`Available = Quota - Reserved - Sold`), rumus kalkulasi harga (`Total = (Harga × Qty) + Admin Fee - Discount`), validasi HMAC-SHA256 webhook, generasi SVG QR Code, render PDF E-Ticket via Dompdf, dan ekspor `.xlsx` via OpenSpout.

### 8.2 Hasil Pengujian End-to-End & UAT

| No. | Skenario Pengujian | Hasil yang Diharapkan | Status |
| :---: | --- | --- | :---: |
| 1 | Registrasi, login, logout, dan reset password customer | Akun baru tersimpan dengan hash aman; login mengarahkan sesuai role. | Lulus |
| 2 | Pencarian, filter 5 jenis tiket, filter kota, & detail acara | 10 acara tampil dengan poster, sisa kuota akurat, & harga dinamis. | Lulus |
| 3 | Pemesanan tiket tersedia vs tiket habis (*Early Bird* AI Summit) | Tiket habis ditolak; tiket tersedia membuat booking & menambah `reserved_qty`. | Lulus |
| 4 | Webhook pembayaran: signature salah vs valid vs replay | Signature salah -> HTTP 401; valid -> `paid`, stok pindah ke `sold_qty`, E-Ticket terbit; replay -> idempoten. | Lulus |
| 5 | Booking kedaluwarsa (`expired_at` terlewati) | Status berubah `expired` dan `reserved_qty` otomatis dikembalikan. | Lulus |
| 6 | Unduh E-Ticket PDF dengan QR Code | File PDF valid terunduh dengan QR unik & info lengkap acara. | Lulus |
| 7 | Scan QR valid vs scan ulang tiket terpakai | Scan ke-1 sukses (`used`) & catat `check_ins`; scan ke-2 ditolak (`rejected_used`). | Lulus |
| 8 | Isolasi RBAC (Customer, Organizer, Officer, Admin) | Akses lintas role otomatis ditolak & diarahkan ke portal masing-masing (`HTTP 302`). | Lulus |
| 9 | Ekspor 7 jenis laporan ke PDF & Excel (`.xlsx`) | Seluruh 7 jenis laporan terunduh rapi dalam format PDF (Dompdf) & Excel (OpenSpout). | Lulus |

---

## 9. Dokumentasi Tampilan (Screenshot)

### 9.1 Storefront & Autentikasi (Publik)

* **Halaman Utama (Homepage), *Featured Ticket Pass*, 5 Kategori Tiket, & Agenda Mendatang (`/`)**
  ![Homepage TIKETIN](Documentation/01-homepage.png)
* **Daftar Acara & Filter Kategori/Kota (`/events`)**
  ![Daftar Acara](Documentation/02-events-list.png)
* **Detail Acara & Pemilihan Kategori Tiket (`/events/{slug}`)**
  ![Detail Acara](Documentation/03-event-detail.png)
  ![Detail Acara](Documentation/04-event-detail.png)
  ![Detail Acara](Documentation/05-event-detail.png)
* **Halaman Login, Registrasi, & Lupa Password (`/login`, `/register`, `/forgot-password`)**
  ![Login TIKETIN](Documentation/06-login.png)
  ![Register TIKETIN](Documentation/07-register.png)
  ![Lupa Password](Documentation/08-forgot-password.png)

### 9.2 Customer Portal

* **Dashboard Customer (`/customer/dashboard`)**
  ![Dashboard Customer](Documentation/09-customer-dashboard.png)
  ![Dashboard Customer](Documentation/10-customer-dashboard.png)
* **Riwayat Pemesanan Customer (`/customer/bookings`)**
  ![Riwayat Pemesanan Customer](Documentation/11-customer-bookings.png)
* **Detail Booking, Countdown 15 Menit, & Payment Gateway Sandbox (`/customer/bookings/{code}`)**
  <!-- ![Detail Booking & Pembayaran](Documentation/11-booking-payment.png) -->
  <!-- ![Simulasi Payment Gateway & Status Lunas](Documentation/12-booking-paid.png) -->
* **E-Ticket Saya, Pass Lengkap QR Code, & Unduh PDF (`/customer/tickets`, `/customer/tickets/{code}`, `.../pdf`)**
  <!-- ![Daftar E-Ticket Saya](Documentation/13-my-tickets.png) -->
  <!-- ![Detail Pass E-Ticket & QR Code](Documentation/14-eticket-detail.png) -->
  <!-- ![Hasil Unduh E-Ticket PDF](Documentation/15-eticket-pdf.png) -->
* **Profil Customer, Ubah Password, & Riwayat Aktivitas (`/customer/profile`)**
  <!-- ![Profil Customer](Documentation/16-customer-profile.png) -->

### 9.3 Super Admin Portal

* **Dashboard Super Admin & Grafik Penjualan Chart.js (`/admin/dashboard`)**
  <!-- ![Dashboard Super Admin](Documentation/17-admin-dashboard.png) -->
* **Manajemen Pengguna & RBAC (`/admin/users`, `/admin/users/create`)**
  <!-- ![Manajemen Pengguna](Documentation/18-admin-users.png) -->
* **Manajemen Kategori Acara (`/admin/categories`)**
  <!-- ![Manajemen Kategori Acara](Documentation/19-admin-categories.png) -->
* **Manajemen Acara, Kategori Tiket, & Penugasan Officer (`/admin/events`, `/admin/events/{id}/tickets`)**
  <!-- ![Manajemen Acara](Documentation/20-admin-events.png) -->
  <!-- ![Kategori Tiket & Penugasan Officer](Documentation/21-admin-event-tickets.png) -->
* **Manajemen Pemesanan, Detail Booking, & Refund (`/admin/bookings`, `/admin/bookings/{code}`)**
  <!-- ![Manajemen Pemesanan](Documentation/22-admin-bookings.png) -->
  <!-- ![Detail Pemesanan Admin](Documentation/23-admin-booking-detail.png) -->
* **Data & Verifikasi Pembayaran (`/admin/payments`)**
  <!-- ![Verifikasi Pembayaran](Documentation/24-admin-payments.png) -->
* **Daftar E-Ticket Terbit (`/admin/tickets`)**
  <!-- ![Daftar E-Ticket Terbit](Documentation/25-admin-etickets.png) -->
* **Laporan Penjualan & Kehadiran — Export PDF & Excel (`/admin/reports`, `.../pdf`, `.../excel`)**
  <!-- ![Laporan & Analitik](Documentation/26-admin-reports.png) -->
  <!-- ![Hasil Export Laporan PDF](Documentation/27-report-pdf.png) -->
  <!-- ![Hasil Export Laporan Excel](Documentation/28-report-excel.png) -->
* **Pengaturan & Audit Activity Logs (`/admin/settings`)**
  <!-- ![Pengaturan & Audit Log](Documentation/29-admin-settings.png) -->

### 9.4 Event Organizer Portal

* **Dashboard Event Organizer (`/organizer/dashboard`)**
  <!-- ![Dashboard Event Organizer](Documentation/30-organizer-dashboard.png) -->
* **Kelola Acara & Transaksi Milik Organizer (`/organizer/events`, `/organizer/bookings`)**
  <!-- ![Kelola Acara Organizer](Documentation/31-organizer-events.png) -->

### 9.5 Ticket Officer Portal (QR Check-in)

* **Dashboard Ticket Officer (`/officer/dashboard`)**
  <!-- ![Dashboard Ticket Officer](Documentation/32-officer-dashboard.png) -->
* **Pemindai QR Code, Validasi Tiket Valid, & Penolakan Tiket Duplikat (`/officer/checkin`)**
  <!-- ![QR Scanner Check-in Valid](Documentation/33-officer-checkin-valid.png) -->
  <!-- ![QR Scanner Penolakan Duplikat](Documentation/34-officer-checkin-duplicate.png) -->

---

## 10. Struktur Folder Proyek

```text
Kuis CI - Week 14/
├── .gitignore
├── README.md
├── Documentation/                        # Folder penyimpanan screenshot dokumentasi
└── tiketin/
    ├── app/
    │   ├── Commands/
    │   │   └── ExpireBookingsCommand.php # CLI: php spark bookings:expire
    │   ├── Config/
    │   │   ├── App.php
    │   │   ├── Autoload.php
    │   │   ├── Filters.php               # CSRF global (except webhook) + auth & role filter
    │   │   ├── Routes.php                # Routing Publik, Auth, Customer, Admin, Organizer, Officer, Webhook
    │   │   └── Tiketin.php               # Konfigurasi bisnis (adminFee, expiry, webhookSecret)
    │   ├── Controllers/
    │   │   ├── AuthController.php
    │   │   ├── BaseController.php
    │   │   ├── BookingController.php
    │   │   ├── CategoryController.php
    │   │   ├── CustomerController.php
    │   │   ├── DashboardController.php
    │   │   ├── ETicketController.php
    │   │   ├── EventController.php
    │   │   ├── HomeController.php
    │   │   ├── PaymentController.php
    │   │   ├── ReportController.php
    │   │   ├── SettingController.php
    │   │   ├── TicketController.php
    │   │   ├── UserController.php
    │   │   └── ValidationController.php
    │   ├── Database/
    │   │   ├── Migrations/
    │   │   │   ├── 2026-12-02-000001_CreateCoreAuthTables.php
    │   │   │   ├── 2026-12-02-000002_CreateEventTicketTables.php
    │   │   │   └── 2026-12-02-000003_CreateBookingPaymentCheckinTables.php
    │   │   └── Seeds/
    │   │       ├── DatabaseSeeder.php
    │   │       ├── RoleSeeder.php
    │   │       ├── UserSeeder.php
    │   │       ├── EventCategorySeeder.php
    │   │       ├── EventSeeder.php
    │   │       └── SampleTransactionSeeder.php
    │   ├── Filters/
    │   │   ├── AuthFilter.php
    │   │   └── RoleFilter.php
    │   ├── Helpers/
    │   │   └── tiketin_helper.php
    │   ├── Models/                       # 13 Model untuk 13 tabel relasional
    │   │   ├── ActivityLogModel.php
    │   │   ├── BookingItemModel.php
    │   │   ├── BookingModel.php
    │   │   ├── CheckInModel.php
    │   │   ├── ETicketModel.php
    │   │   ├── EventCategoryModel.php
    │   │   ├── EventModel.php
    │   │   ├── EventOfficerModel.php
    │   │   ├── PaymentLogModel.php
    │   │   ├── PaymentModel.php
    │   │   ├── RoleModel.php
    │   │   ├── TicketCategoryModel.php
    │   │   └── UserModel.php
    │   ├── Services/                     # Service Layer (Business Logic & Atomic Transactions)
    │   │   ├── ActivityLogService.php
    │   │   ├── BookingService.php
    │   │   ├── PaymentService.php
    │   │   ├── QRCodeService.php
    │   │   ├── ReportService.php
    │   │   └── TicketService.php
    │   └── Views/
    │       ├── layouts/                  # public.php & dashboard.php
    │       ├── auth/                     # login, register, forgot_password, reset_password
    │       ├── public/                   # home, events, event_detail
    │       ├── customer/                 # dashboard, profile, bookings/, tickets/
    │       ├── management/               # dashboard, officer_dashboard, users/, categories/, events/, tickets/, bookings/, payments/, checkin/, reports/, settings/
    │       └── pdf/                      # eticket.php & report.php (Dompdf templates)
    ├── public/
    │   ├── assets/css/tiketin.css        # Editorial Box-Office Design System (#0C1E38, #123B72, #2563EB, #F59E0B, #F6F5F0)
    │   └── uploads/
    │       ├── .htaccess                 # Proteksi non-executable upload directory
    │       ├── posters/                  # 11 poster SVG gaya cetak Swiss
    │       └── payments/                 # Bukti pembayaran manual
    ├── tests/unit/TiketinServiceTest.php # Unit test PHPUnit
    ├── .env                              # Konfigurasi lokal (di-ignore Git)
    ├── env                               # Template konfigurasi environment
    ├── composer.json
    └── spark
```
