# PBKK — Framework CodeIgniter 4 (Latihan 1 & Latihan 2)

| Informasi | Keterangan |
| --- | --- |
| **Nama**  | Nathanael Oliver Amadhika Yuswana |
| **NRP** | `5025241109` |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |
| **Materi** | Pengenalan Framework CodeIgniter 4 (MVC, Routing, Filters, Migration & Seeder) |
| **Framework** | CodeIgniter 4.7.7 (PHP 8.2+ & MySQL) |
| **Referensi Tugas** | [PBKK-2 Pengenalan Framework CodeIgniter](https://fajarbaskoro.blogspot.com/2019/02/pbkk-2-pengenalan-framework-code-igniter.html) |

---

## Ringkasan Proyek

Repository ini berisi implementasi **3 aplikasi web independen berbasis CodeIgniter 4** dengan pola arsitektur **Model–View–Controller (MVC)** untuk menyelesaikan rangkaian **Latihan 1** dan **Latihan 2**. Setiap proyek memiliki folder, database MySQL, `.env`, cookie session, port lokal, dan desain antarmuka masing-masing agar dapat dijalankan bersamaan tanpa konflik.

| Latihan | Nama Aplikasi | Domain | Folder | URL Lokal | Database MySQL |
| --- | --- | --- | --- | --- | --- |
| **Latihan 1** | **StudioSync** | Booking Studio Musik | `studio-sync` | `http://localhost:8080` | `studiosync_db` |
| **Latihan 2.1** | **Akademika** | Sistem Informasi Akademik (SIAKAD) | `akademika` | `http://localhost:8081` | `akademika_db` |
| **Latihan 2.2** | **PustakaKita** | Toko Buku Online (E-Commerce) | `pustaka-kita` | `http://localhost:8082` | `pustakakita_db` |

---

## 1. Arsitektur MVC di CodeIgniter 4

| Lapisan | Lokasi | Peran |
| --- | --- | --- |
| **Routes** | `app/Config/Routes.php` | Memetakan URL dan metode HTTP ke Controller serta memasang Filter akses |
| **Filters** | `app/Filters/` & `app/Config/Filters.php` | Middleware global CSRF, autentikasi (`AuthFilter`), dan pembatasan peran (`AdminFilter`, `RoleFilter`) |
| **Controllers** | `app/Controllers/` | Memproses request, validasi input, aturan bisnis, upload file, dan transaksi database |
| **Models** | `app/Models/` | Mengelola tabel MySQL, relasi `JOIN`, perhitungan IPK/IPS, cek bentrok jadwal, dan statistik |
| **Views** | `app/Views/` | Merender HTML menggunakan *View Layouts* (`extend`, `section`, `renderSection`) dengan `esc()` & `csrf_field()` |

---

## 2. Ringkasan Fitur & ERD Tiap Aplikasi

### 2.1 Latihan 1 — StudioSync (`studio-sync/`)

Aplikasi pemesanan studio musik dengan tema **Dark Acoustic Studio** dan dua peran (**Pelanggan** & **Admin**).

- **Pengunjung / Publik:** Katalog studio musik dengan filter tipe ruangan (*Rehearsal*, *Recording*, *Mixing*, *Podcast*), spesifikasi alat, serta halaman registrasi & login.
- **Pelanggan (`auth` filter):** Form booking studio dengan kalkulator harga otomatis, validasi jam operasional (`09:00–23:00`), pengecekan bentrok jadwal di database, upload bukti transfer (langsung atau menyusul), dan pembatalan booking berstatus `pending`.
- **Admin (`admin` filter):** Dashboard statistik & estimasi omzet, CRUD Studio + upload foto studio, serta verifikasi bukti bayar & pembaruan status booking (`pending`, `confirmed`, `completed`, `cancelled`).

```mermaid
erDiagram
    users ||--o{ bookings : "membuat"
    studios ||--o{ bookings : "dipesan"

    users {
        int id PK
        varchar name
        varchar email UK
        varchar phone
        varchar password
        enum role "admin, customer"
    }
    studios {
        int id PK
        varchar name
        enum room_type "Rehearsal, Recording, Mixing, Podcast"
        int capacity
        text equipment
        int price_per_hour
        text description
        varchar image
        enum status "available, maintenance"
    }
    bookings {
        int id PK
        varchar booking_code UK
        int user_id FK
        int studio_id FK
        date booking_date
        time start_time
        time end_time
        int duration
        int total_price
        varchar payment_proof
        enum status "pending, confirmed, completed, cancelled"
        text notes
    }
```

---

### 2.2 Latihan 2.1 — Akademika (`akademika/`)

Portal SIAKAD terpadu dengan tema **Clean Teal Academic Portal** dan tiga peran (**Admin**, **Dosen**, **Mahasiswa**) yang dikontrol oleh satu `RoleFilter` dinamis (`role:admin`, `role:dosen`, `role:mahasiswa`).

- **Admin:** Dashboard ringkasan akademik, CRUD Program Studi, Mata Kuliah, Kelas (jadwal, ruangan, kuota), Dosen (otomatis buat akun login), dan Mahasiswa (otomatis buat akun login & penetapan Dosen Wali).
- **Dosen:** Dashboard, daftar kelas yang diampu, input nilai mahasiswa (konversi otomatis angka ke huruf `A/AB/B/BC/C/D/E` & bobot), serta daftar mahasiswa perwalian beserta SKS aktif dan IPK.
- **Mahasiswa:** Dashboard profil akademik, pengisian & drop KRS (validasi anti-duplikat kelas, kuota kelas, dan batas SKS), lihat KHS/IPS per semester & IPK kumulatif, serta halaman cetak KRS & Transkrip Nilai.

```mermaid
erDiagram
    users ||--o| dosen : "akun"
    users ||--o| mahasiswa : "akun"
    program_studi ||--o{ dosen : "menaungi"
    program_studi ||--o{ mahasiswa : "menaungi"
    program_studi ||--o{ mata_kuliah : "memiliki"
    dosen ||--o{ mahasiswa : "dosen wali"
    dosen ||--o{ kelas : "mengampu"
    mata_kuliah ||--o{ kelas : "dibuka di"
    mahasiswa ||--o{ krs_detail : "mengambil"
    kelas ||--o{ krs_detail : "dipilih pada"

    users {
        int id PK
        varchar name
        varchar email UK
        varchar password
        enum role "admin, dosen, mahasiswa"
    }
    program_studi {
        int id PK
        varchar kode_prodi UK
        varchar nama_prodi
        varchar fakultas
    }
    dosen {
        int id PK
        int user_id FK,UK
        int prodi_id FK
        varchar nip UK
        varchar nama
    }
    mahasiswa {
        int id PK
        int user_id FK,UK
        int prodi_id FK
        int dosen_wali_id FK
        varchar nrp UK
        varchar nama
        int angkatan
        int semester_aktif
        int batas_sks
    }
    mata_kuliah {
        int id PK
        int prodi_id FK
        varchar kode_mk UK
        varchar nama_mk
        int sks
        int semester
    }
    kelas {
        int id PK
        int mata_kuliah_id FK
        int dosen_id FK
        varchar nama_kelas
        varchar tahun_ajaran
        varchar jadwal
        varchar ruangan
        int kuota
    }
    krs_detail {
        int id PK
        int mahasiswa_id FK
        int kelas_id FK
        int semester_ambil
        decimal nilai_angka
        varchar nilai_huruf
        decimal bobot
    }
```

---

### 2.3 Latihan 2.2 — PustakaKita (`pustaka-kita/`)

Toko buku online bertema **Warm Editorial Bookstore** dengan dua peran (**Pelanggan** & **Admin**).

- **Pengunjung / Publik:** Storefront buku unggulan, katalog dengan pencarian (judul/penulis/ISBN), filter kategori & format (*Hardcover*, *Paperback*, *E-Book*), urut harga, detail buku + buku terkait, dan keranjang belanja berbasis session dengan validasi harga & stok terbaru dari database.
- **Pelanggan (`auth` filter):** Checkout dalam transaksi database (memotong stok otomatis dan menyimpan *snapshot* judul, format, dan harga di `order_items`) serta riwayat pesanan (`/my-orders`).
- **Admin (`admin` filter):** Dashboard omzet & peringatan stok menipis ($\le 5$), CRUD Kategori, CRUD Buku + upload cover, serta kelola status pesanan (pengembalian stok otomatis satu kali saat status diubah ke `cancelled`).

```mermaid
erDiagram
    users ||--o{ orders : "melakukan"
    categories ||--o{ books : "mengelompokkan"
    orders ||--|{ order_items : "berisi"
    books ||--o{ order_items : "dipesan"

    users {
        int id PK
        varchar name
        varchar email UK
        varchar phone
        text address
        varchar password
        enum role "admin, customer"
    }
    categories {
        int id PK
        varchar name
        varchar slug UK
        text description
    }
    books {
        int id PK
        int category_id FK
        varchar isbn UK
        varchar title
        varchar slug UK
        varchar author
        varchar publisher
        enum format "Hardcover, Paperback, E-Book"
        int pages
        int price
        int stock
        text description
        varchar cover_image
        tinyint is_featured
    }
    orders {
        int id PK
        varchar order_code UK
        int user_id FK
        varchar recipient_name
        varchar phone
        text shipping_address
        varchar payment_method
        int total_price
        enum status "pending, paid, shipped, completed, cancelled"
        text notes
    }
    order_items {
        int id PK
        int order_id FK
        int book_id FK
        varchar book_title
        varchar book_format
        int price
        int quantity
        int subtotal
    }
```

---

## 3. Langkah Instalasi & Menjalankan Aplikasi

### 3.1 Buat 3 Database di MySQL (XAMPP / phpMyAdmin)

Aktifkan layanan **MySQL** di XAMPP Control Panel, lalu buat tiga database berikut:

```sql
CREATE DATABASE IF NOT EXISTS studiosync_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS akademika_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS pustakakita_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3.2 Jalankan Migration & Seeder

File `.env` dan folder `vendor/` sudah disiapkan di masing-masing proyek (jika di-clone ulang tanpa `vendor/`, jalankan `composer install --ignore-platform-req=php`). Jalankan perintah berikut di tiap folder:

```powershell
# 1. StudioSync
cd studio-sync
php spark migrate
php spark db:seed DatabaseSeeder
cd ..

# 2. Akademika
cd akademika
php spark migrate
php spark db:seed DatabaseSeeder
cd ..

# 3. PustakaKita
cd pustaka-kita
php spark migrate
php spark db:seed DatabaseSeeder
cd ..
```

### 3.3 Jalankan Server Lokal (3 Terminal Terpisah)

```powershell
# Terminal 1 — StudioSync (http://localhost:8080)
cd studio-sync
php spark serve --port 8080

# Terminal 2 — Akademika (http://localhost:8081)
cd akademika
php spark serve --port 8081

# Terminal 3 — PustakaKita (http://localhost:8082)
cd pustaka-kita
php spark serve --port 8082
```

---

## 4. Daftar Akun Demo (Hasil Seeder)

| Aplikasi | Role | Email | Kata Sandi | Keterangan |
| --- | --- | --- | --- | --- |
| **StudioSync** | Admin | `admin@studiosync.test` | `admin1234` | Panel Admin (CRUD Studio & Kelola Booking) |
| **StudioSync** | Pelanggan | `user@studiosync.test` | `user1234` | Dimas Pratama (Booking & Upload Bukti Bayar) |
| **Akademika** | Admin | `admin@akademika.test` | `admin1234` | CRUD Prodi, Dosen, Mahasiswa, MK, Kelas |
| **Akademika** | Dosen 1 | `dosen1@akademika.test` | `dosen1234` | Dr. Hendra Wijaya, S.Kom., M.T. |
| **Akademika** | Dosen 2 | `dosen2@akademika.test` | `dosen1234` | Siti Rahmawati, S.T., M.Sc. |
| **Akademika** | Mahasiswa 1 | `mhs1@akademika.test` | `mahasiswa1234` | Nadia Kusuma (NRP `5025241001`, Smt 5) |
| **Akademika** | Mahasiswa 2 | `mhs2@akademika.test` | `mahasiswa1234` | Raka Mahendra (NRP `5025241002`, Smt 3) |
| **PustakaKita** | Admin | `admin@pustakakita.test` | `admin1234` | Panel Admin (CRUD Kategori, Buku, & Order) |
| **PustakaKita** | Pelanggan | `pembaca@pustakakita.test` | `pembaca1234` | Arif Budiman (Keranjang, Checkout, Riwayat Order) |
