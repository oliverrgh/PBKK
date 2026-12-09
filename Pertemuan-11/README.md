# PBKK Pertemuan 11 — ShopEase (Authentication & Role-Based Authorization)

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

Proyek ini merupakan pengembangan lanjutan dari **ShopEase** (**Pertemuan 10**) dengan menambahkan modul **Authentication & Role-Based Authorization (RBAC)** menggunakan **CodeIgniter 4** dan database **MySQL (`db_shopease`)**.

Pada tahap ini, pengunjung dapat mendaftar akun baru sebagai `customer`, masuk menggunakan email dan kata sandi ter-hash, serta keluar dari sesi secara aman. Sistem juga menerapkan **Migration & Seeder** untuk menyiapkan skema tabel `users` beserta akun demo tiga peran (`admin`, `operator`, dan `customer`), serta **HTTP Filter (`AuthFilter` & `GuestFilter`)** untuk melindungi halaman berdasarkan status login dan hak akses peran. Katalog produk tetap menggunakan `DummyCatalog` dari Pertemuan 10 dan dimigrasikan ke database MySQL pada tahap final (Pertemuan 12).

| Halaman / Endpoint | URL | Metode | Akses |
| --- | --- | :---: | --- |
| **Beranda, Katalog, Detail, About, Kontak** | `/`, `/catalog`, `/products/{slug}`, `/about`, `/contact` | `GET` | Publik |
| **Registrasi Akun** | `/register` | `GET`, `POST` | Pengunjung (`guest`) |
| **Login Pengguna** | `/login` | `GET`, `POST` | Pengunjung (`guest`) |
| **Logout** | `/logout` | `POST` | Semua pengguna login (`auth`) |
| **Profil Customer** | `/profile` | `GET` | Khusus role `customer` (`auth:customer`) |
| **Dashboard Admin** | `/admin`, `/admin/dashboard` | `GET` | Khusus role `admin` (`auth:admin`) |
| **Dashboard Operator** | `/operator`, `/operator/dashboard` | `GET` | Khusus role `operator` (`auth:operator`) |

---

## Daftar Isi

1. [Alur Autentikasi dan Otorisasi](#1-alur-autentikasi-dan-otorisasi)
2. [Lingkungan Pengembangan](#2-lingkungan-pengembangan)
3. [Database, Migration, dan Seeder](#3-database-migration-dan-seeder)
4. [Implementasi Routing, Model, Controller, Filter, dan View](#4-implementasi-routing-model-controller-filter-dan-view)
5. [Hak Akses Berdasarkan Role dan Keamanan](#5-hak-akses-berdasarkan-role-dan-keamanan)
6. [Langkah Instalasi dan Menjalankan Aplikasi](#6-langkah-instalasi-dan-menjalankan-aplikasi)
7. [Skenario Pengujian](#7-skenario-pengujian)
8. [Dokumentasi Tampilan (Screenshot)](#8-dokumentasi-tampilan-screenshot)
9. [Struktur Folder Proyek](#9-struktur-folder-proyek)

---

## 1. Alur Autentikasi dan Otorisasi

1. **Registrasi (`POST /register`):** Pengunjung mengisi formulir pendaftaran (`name`, `email`, `phone`, `password`, `password_confirm`). `AuthController::register()` memvalidasi nama, keunikan email (`is_unique[users.email]`), panjang password minimal 8 karakter, serta kesamaan konfirmasi password. Password di-hash menggunakan `password_hash(..., PASSWORD_DEFAULT)` dan role ditetapkan otomatis sebagai `customer`.
2. **Login (`POST /login`):** `AuthController::login()` menormalisasi email, mencari pengguna melalui `UserModel::findByEmail()`, memeriksa status `is_active`, dan memverifikasi kecocokan hash menggunakan `password_verify()`. Jika valid, session ID diregenerasi (`session()->regenerate(true)`), identitas pengguna disimpan di session, lalu pengguna diarahkan sesuai perannya (`admin` → `/admin`, `operator` → `/operator`, `customer` → `/profile`).
3. **Proteksi Halaman (`AuthFilter`):** Setiap permintaan ke `/profile`, `/admin/*`, atau `/operator/*` diperiksa oleh `AuthFilter::before()`. Pengunjung yang belum login diarahkan ke `/login`, sedangkan pengguna dengan role yang tidak berwenang ditolak dengan halaman **HTTP 403 Forbidden** (`error_403.php`).
4. **Logout (`POST /logout`):** Sesi dihancurkan melalui `session()->destroy()` via permintaan `POST` yang dilindungi token CSRF, lalu diarahkan kembali ke `/login`.

```mermaid
flowchart TD
    A[Browser Request] --> B{Route Terlindungi?}
    B -- Tidak --> C[HomeController / ProductController / AuthController]
    B -- Ya --> D[AuthFilter::before]
    D --> E{Sudah Login?}
    E -- Tidak --> F[Redirect ke /login + Flash Error]
    E -- Ya --> G{Role Sesuai Argumen Filter?}
    G -- Tidak --> H[HTTP 403 Forbidden]
    G -- Ya --> I[AccountController / Admin / Operator Dashboard]
```

---

## 2. Lingkungan Pengembangan

| Komponen | Spesifikasi / Versi |
| --- | --- |
| **Sistem Operasi** | Windows 11 |
| **Server Lokal & Database** | XAMPP / Laragon (MySQL / MariaDB port `3306`, driver `MySQLi`) |
| **PHP** | PHP 8.2+ (ekstensi `intl`, `mbstring`, `mysqli`, `gd` aktif) |
| **Framework** | CodeIgniter `4.7.6` (`codeigniter4/appstarter`) |
| **Package Manager** | Composer |
| **Code Editor** | Visual Studio Code + ekstensi PHP Intelephense |
| **Frontend & UI** | Bootstrap 5.3.3, Bootstrap Icons 1.11.3, Google Fonts (*Plus Jakarta Sans*), & Custom CSS (`shopease.css`) |

---

## 3. Database, Migration, dan Seeder

### 3.1 Struktur Tabel `users` (`db_shopease`)

Tabel dibuat menggunakan **CodeIgniter Migration** (`app/Database/Migrations/2026-11-04-000001_CreateUsersTable.php`) agar skema mudah direproduksi ulang:

| Kolom | Tipe Data | Constraint / Keterangan |
| --- | --- | --- |
| `id` | `BIGINT UNSIGNED` | Primary Key, `AUTO_INCREMENT` |
| `name` | `VARCHAR(120)` | `NOT NULL` — Nama lengkap pengguna |
| `email` | `VARCHAR(150)` | `NOT NULL`, `UNIQUE` (`uq_users_email`) — Email login |
| `password_hash` | `VARCHAR(255)` | `NOT NULL` — Hash password (`PASSWORD_DEFAULT`) |
| `role` | `ENUM('customer','admin','operator')` | `NOT NULL`, default `'customer'`, Index `idx_users_role` |
| `phone` | `VARCHAR(30)` | `NULL` — Nomor telepon (opsional) |
| `is_active` | `TINYINT(1)` | `NOT NULL`, default `1` — Status aktif akun |
| `created_at` | `DATETIME` | `NULL` — Waktu registrasi (otomatis oleh CI4) |
| `updated_at` | `DATETIME` | `NULL` — Waktu pembaruan terakhir |

```mermaid
erDiagram
    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar password_hash
        enum role "customer, admin, operator"
        varchar phone
        tinyint is_active
        datetime created_at
        datetime updated_at
    }
```

### 3.2 Daftar Akun Demo Hasil Seeder (`UserSeeder.php`)

Formulir registrasi publik tidak menyediakan pilihan role `admin` atau `operator`. Akun dengan hak istimewa disiapkan melalui `UserSeeder` (dilengkapi `ignore(true)` agar aman dijalankan berulang kali tanpa duplikasi):

| Role | Nama | Email | Password | Tujuan Redirect |
| --- | --- | --- | --- | --- |
| **Admin** | Admin ShopEase | `admin@shopease.test` | `Admin123!` | `/admin` |
| **Operator** | Operator Gudang | `operator@shopease.test` | `Operator123!` | `/operator` |
| **Customer 1** | Budi Santoso | `budi@shopease.test` | `Customer123!` | `/profile` |
| **Customer 2** | Siti Rahmawati | `siti@shopease.test` | `Customer123!` | `/profile` |

---

## 4. Implementasi Routing, Model, Controller, Filter, dan View

### 4.1 Routing (`app/Config/Routes.php`)

```php
// Publik (DummyCatalog dari Pertemuan 10)
$routes->get('/', 'HomeController::index');
$routes->get('catalog', 'ProductController::index');
$routes->get('products/(:segment)', 'ProductController::show/$1');
$routes->get('about', 'PageController::about');
$routes->get('contact', 'PageController::contact');

// Autentikasi (GuestFilter untuk login & register)
$routes->group('', ['filter' => 'guest'], static function (RouteCollection $routes) {
    $routes->get('login', 'AuthController::loginForm');
    $routes->post('login', 'AuthController::login');
    $routes->get('register', 'AuthController::registerForm');
    $routes->post('register', 'AuthController::register');
});
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);

// Halaman Terlindungi Role (AuthFilter RBAC)
$routes->get('profile', 'AccountController::index', ['filter' => 'auth:customer']);

$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'auth:admin'], static function ($routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('dashboard', 'DashboardController::index');
});

$routes->group('operator', ['namespace' => 'App\Controllers\Operator', 'filter' => 'auth:operator'], static function ($routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('dashboard', 'DashboardController::index');
});
```

### 4.2 UserModel (`app/Models/UserModel.php`)

Mengelola akses ke tabel `users` dengan primary key `id`, `$allowedFields`, timestamps otomatis, serta helper `findByEmail()`:

```php
class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'name', 'email', 'password_hash', 'role', 'phone', 'is_active',
    ];

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', strtolower(trim($email)))->first();
    }
}
```

### 4.3 Autentikasi & Regenerasi Session (`app/Controllers/AuthController.php`)

Proses login memverifikasi hash password, mengecek status aktif akun, meregenerasi ID session untuk mencegah *session fixation*, lalu menyimpan identitas pengguna ke dalam session:

```php
$user = $userModel->findByEmail($email);

if (! $user || ! password_verify($password, $user['password_hash'])) {
    return redirect()->back()
        ->withInput(['email' => $email])
        ->with('error', 'Email atau password tidak valid.');
}

session()->regenerate(true);
session()->set([
    'is_logged_in' => true,
    'user_id'      => (int) $user['id'],
    'user_name'    => $user['name'],
    'user_email'   => $user['email'],
    'user_role'    => $user['role'],
]);
```

### 4.4 AuthFilter & CSRF Protection (`app/Filters/AuthFilter.php` & `app/Config/Filters.php`)

Alias `'auth' => \App\Filters\AuthFilter::class`, `'guest' => \App\Filters\GuestFilter::class`, dan filter global `'csrf'` diaktifkan pada `app/Config/Filters.php`. `AuthFilter` memeriksa status login sekaligus kecocokan role:

```php
if (! session()->get('is_logged_in')) {
    return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
}

$allowedRoles = $arguments ?? [];
$userRole     = session()->get('user_role');

if (! empty($allowedRoles) && ! in_array($userRole, $allowedRoles, true)) {
    return service('response')
        ->setStatusCode(403)
        ->setBody(view('errors/html/error_403', [
            'title'   => 'Akses Ditolak (403)',
            'message' => 'Anda tidak memiliki hak akses peran untuk membuka halaman ini.',
        ]));
}
```

### 4.5 Pembaruan Antarmuka & Navbar Dinamis (`app/Views/`)

Seluruh halaman autentikasi (`auth/login.php`, `auth/register.php`), profil (`frontend/profile.php`), dan dashboard (`admin/dashboard.php`, `operator/dashboard.php`) mewarisi layout `layouts/frontend.php` atau `layouts/admin.php`:
* Saat belum login, navbar menampilkan tombol **Masuk** (`/login`) dan **Daftar** (`/register`).
* Saat sudah login, navbar menampilkan dropdown profil (untuk `customer`) atau tombol **Panel Admin** / **Panel Operator** beserta tombol **Keluar** berbasis form `POST` bertoken CSRF.
* Pesan flashdata (`success`, `error`, `errors`) ditampilkan otomatis melalui `partials/flash_messages.php`.

---

## 5. Hak Akses Berdasarkan Role dan Keamanan

### Matriks Hak Akses

| Fitur / Halaman | Pengunjung | Customer | Operator | Admin |
| --- | :---: | :---: | :---: | :---: |
| Beranda, Katalog, Detail Produk, About, Kontak | Ya | Ya | Ya | Ya |
| Halaman `/login` dan `/register` | Ya | Redirect `/` | Redirect `/operator` | Redirect `/admin` |
| Logout (`POST /logout`) | Tidak | Ya | Ya | Ya |
| Profil Customer (`/profile`) | Redirect `/login` | **Ya** | `403 Forbidden` | `403 Forbidden` |
| Dashboard Operator (`/operator`) | Redirect `/login` | `403 Forbidden` | **Ya** | `403 Forbidden` |
| Dashboard Admin (`/admin`) + Daftar Pengguna | Redirect `/login` | `403 Forbidden` | `403 Forbidden` | **Ya** |

### Praktik Keamanan yang Diterapkan

* **Password Hashing:** Kata sandi disimpan menggunakan `password_hash()` dan diverifikasi dengan `password_verify()`.
* **CSRF Protection:** Filter CSRF aktif secara global dan seluruh form `POST` menyertakan `<?= csrf_field() ?>`.
* **Session Security:** Menggunakan `session()->regenerate(true)` setelah autentikasi berhasil dan `session()->destroy()` saat logout.
* **Privilege Escalation Prevention:** Role pada registrasi publik di-hardcode menjadi `'customer'` di sisi server dan tidak menerima input role dari form.
* **Generic Error Message & Output Escaping:** Pesan gagal login (`Email atau password tidak valid.`) tidak membocorkan apakah email terdaftar atau tidak, dan seluruh output di View di-escape menggunakan `esc()`.

---

## 6. Langkah Instalasi dan Menjalankan Aplikasi

### 6.1 Prasyarat
Pastikan **XAMPP / Laragon** (layanan **MySQL** menyala), **PHP 8.2+** (ekstensi `intl`, `mbstring`, `mysqli`, `gd`), dan **Composer** sudah terpasang.

### 6.2 Buat Database, Migration, & Seeder via Spark CLI
Jalankan perintah berikut dari dalam folder `Pertemuan-11` (tempat file `spark` berada):

```powershell
php spark db:create db_shopease
php spark migrate
php spark db:seed UserSeeder
php spark serve
```

*(Alternatif cepat: impor file `database/db_shopease_users.sql` lewat phpMyAdmin, lalu jalankan `php spark serve`.)*

Buka **http://localhost:8080** di browser. Untuk memeriksa route dan menjalankan unit test PHPUnit:

```powershell
php spark routes
php vendor/phpunit/phpunit/phpunit --no-coverage --testdox tests/unit/DummyCatalogTest.php tests/unit/AuthFilterRbacTest.php
```

---

## 7. Skenario Pengujian

| No. | Skenario Pengujian | Hasil yang Diharapkan | Status |
| :---: | --- | --- | :---: |
| 1 | Registrasi akun customer baru melalui `/register` | Akun tersimpan di `users` dengan `password_hash` dan redirect ke `/login`. | Lulus |
| 2 | Registrasi menggunakan email yang sudah terdaftar | Ditolak dengan pesan *"Email sudah terdaftar. Silakan gunakan email lain atau login."* | Lulus |
| 3 | Registrasi dengan password kurang dari 8 karakter | Ditolak dengan pesan *"Password minimal harus terdiri dari 8 karakter."* | Lulus |
| 4 | Registrasi dengan konfirmasi password tidak cocok | Ditolak dengan pesan *"Konfirmasi password tidak cocok dengan password."* | Lulus |
| 5 | Login dengan akun `customer`, `admin`, dan `operator` yang valid | Session terbuat dan diarahkan ke `/profile`, `/admin`, atau `/operator`. | Lulus |
| 6 | Login menggunakan email atau password yang salah | Ditolak dengan pesan generik *"Email atau password tidak valid."* | Lulus |
| 7 | Logout melalui dropdown navbar atau tombol di dashboard | Session berakhir (`session()->destroy()`) dan redirect ke `/login`. | Lulus |
| 8 | Akses `/admin` tanpa login, atau akses `/admin` menggunakan akun `customer` / `operator` | Tanpa login → redirect `/login`; role tidak sesuai → HTTP `403 Forbidden` (teruji di `AuthFilterRbacTest`). | Lulus |

---

## 8. Dokumentasi Tampilan (Screenshot)

> *Tambahkan screenshot hasil pengujian ke folder `Documentation/` lalu sesuaikan tautan berikut jika diperlukan:*

* **Halaman Registrasi & Validasi (`/register`)** — `Documentation/01-register.png`
* **Halaman Login & Error Generik (`/login`)** — `Documentation/02-login.png`
* **Profil Customer (`/profile`) & Logout** — `Documentation/03-customer-profile.png`
* **Dashboard Admin (`/admin`) & Dashboard Operator (`/operator`)** — `Documentation/04-admin-operator.png`
* **Pembatasan Akses oleh `AuthFilter` (HTTP 403 Forbidden)** — `Documentation/05-auth-filter-403.png`

---

## 9. Struktur Folder Proyek

```text
Pertemuan-11/
├── README.md
├── database/
│   └── db_shopease_users.sql
├── app/
│   ├── Config/
│   │   ├── Filters.php
│   │   ├── Routes.php
│   │   └── Services.php
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   ├── HomeController.php
│   │   ├── ProductController.php
│   │   ├── PageController.php
│   │   ├── AuthController.php
│   │   ├── AccountController.php
│   │   ├── Admin/
│   │   │   └── DashboardController.php
│   │   └── Operator/
│   │       └── DashboardController.php
│   ├── Database/
│   │   ├── Migrations/
│   │   │   └── 2026-11-04-000001_CreateUsersTable.php
│   │   └── Seeds/
│   │       └── UserSeeder.php
│   ├── Filters/
│   │   ├── AuthFilter.php
│   │   └── GuestFilter.php
│   ├── Helpers/
│   │   └── shopease_helper.php
│   ├── Libraries/
│   │   ├── DummyCatalog.php
│   │   └── ShopEaseExceptions.php
│   ├── Models/
│   │   └── UserModel.php
│   └── Views/
│       ├── layouts/
│       │   ├── frontend.php
│       │   └── admin.php
│       ├── auth/
│       │   ├── login.php
│       │   └── register.php
│       ├── admin/
│       │   └── dashboard.php
│       ├── operator/
│       │   └── dashboard.php
│       └── frontend/
│           ├── home.php
│           ├── catalog.php
│           ├── product_detail.php
│           ├── about.php
│           ├── contact.php
│           └── profile.php
├── public/
│   ├── assets/
│   │   ├── css/shopease.css
│   │   └── img/ (backdrop-pattern.svg, banner-pattern.svg, placeholder-product.svg)
│   └── uploads/
│       └── products/ (12 gambar produk)
├── tests/
│   └── unit/
│       ├── DummyCatalogTest.php
│       └── AuthFilterRbacTest.php
├── .env
├── composer.json
└── spark
```
