# PBKK Pertemuan 10 — ShopEase (Online Store Frontend & DummyCatalog)

| Identitas | Keterangan |
| --- | --- |
| **Nama**  | Nathanael Oliver Amadhika Yuswana |
| **NRP** | `5025241109` |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |
| **Kelas** | [Kelas] |
| **Proyek** | ShopEase — Aplikasi Toko Online Berbasis CodeIgniter 4 |
| **Framework** | CodeIgniter 4.7.6 (PHP 8.2+, MySQL / MySQLi, & Bootstrap 5.3) |

---

## Ringkasan Proyek

**ShopEase** adalah aplikasi toko online berbasis web yang dikembangkan secara bertahap menggunakan **CodeIgniter 4**. Pada **Pertemuan 10 (Tahap 1)**, fokus pengembangan mencakup arsitektur **Routing, Controller, View Layouts**, serta perancangan antarmuka (*frontend*) responsif tanpa koneksi database terlebih dahulu.

Data kategori (**5 kategori**) dan produk (**12 produk aktif + 1 produk nonaktif**) disiapkan dalam library PHP terpisah (`App\Libraries\DummyCatalog`) dengan aset gambar lokal di folder `public/uploads/products/` (beserta fallback placeholder SVG), sehingga struktur datanya siap dimigrasikan ke Model MySQL pada tahap Pertemuan 12.

| Halaman | URL | Controller & Method | Fitur Utama |
| --- | --- | --- | --- |
| **Beranda** | `/` | `HomeController::index` | Hero banner dengan corak dekoratif, 5 kategori populer, & 8 produk unggulan |
| **Katalog Produk** | `/catalog` | `ProductController::index` | Daftar 12 produk aktif, pencarian kata kunci, filter kategori, urut harga/nama, & pagination |
| **Detail Produk** | `/products/{slug}` | `ProductController::show` | Foto produk, harga IDR, status stok, deskripsi, produk serupa, & proteksi item nonaktif (`404`) |
| **Tentang Kami** | `/about` | `PageController::about` | Profil aplikasi ShopEase & ringkasan statistik katalog |
| **Kontak** | `/contact` | `PageController::contact` | Informasi kontak & alamat toko simulasi |

---

## Daftar Isi

1. [Konsep Toko dan Alur MVC](#1-konsep-toko-dan-alur-mvc)
2. [Lingkungan Pengembangan](#2-lingkungan-pengembangan)
3. [Implementasi Routing, Controller, Data Dummy, dan View](#3-implementasi-routing-controller-data-dummy-dan-view)
4. [Katalog Produk Dummy (`DummyCatalog`)](#4-katalog-produk-dummy-dummycatalog)
5. [Desain Antarmuka dan Palet Warna](#5-desain-antarmuka-dan-palet-warna)
6. [Langkah Instalasi dan Menjalankan Aplikasi](#6-langkah-instalasi-dan-menjalankan-aplikasi)
7. [Dokumentasi Tampilan (Screenshot)](#7-dokumentasi-tampilan-screenshot)
8. [Struktur Folder Proyek](#8-struktur-folder-proyek)

---

## 1. Konsep Toko dan Alur MVC

### Konsep Aplikasi
ShopEase dirancang sesuai spesifikasi **Product Requirement Document (PRD) ShopEase v1.0** dengan katalog produk lintas kebutuhan harian (Elektronik & Gadget, Fashion & Aksesoris, Rumah & Dapur, Olahraga & Outdoor, serta Buku & Alat Tulis). Pada tahap awal ini, fokus diarahkan pada pengalaman penjelajahan katalog (*browsing*, pencarian, filter, sorting, pagination, dan detail produk) serta pemisahan layout yang bersih.

### Alur Permintaan (Request Lifecycle)

Pada tahap ini, alur MVC dipisahkan dengan jelas antara pemetaan URL, pengolahan logika di controller, sumber data sementara, dan rendering tampilan berbasis master layout:

```mermaid
flowchart LR
    A[Browser] --> B[app/Config/Routes.php]
    B --> C[Controller<br/>HomeController / ProductController / PageController]
    C --> D[App/Libraries/DummyCatalog.php]
    D --> C
    C --> E[app/Views/frontend/*.php]
    E --> F[app/Views/layouts/frontend.php]
    F --> A
```

---

## 2. Lingkungan Pengembangan

| Komponen | Spesifikasi / Versi |
| --- | --- |
| **Sistem Operasi** | Windows 11 |
| **PHP** | PHP 8.2+ (ekstensi `intl`, `mbstring`, `gd` aktif) |
| **Framework** | CodeIgniter `4.7.6` (`codeigniter4/appstarter`) |
| **Package Manager** | Composer |
| **Code Editor** | Visual Studio Code + ekstensi PHP Intelephense |
| **Frontend & UI** | Bootstrap 5.3.3, Bootstrap Icons 1.11.3, Google Fonts (*Plus Jakarta Sans*), Custom CSS (`shopease.css`), & Pola Dekoratif SVG |

---

## 3. Implementasi Routing, Controller, Data Dummy, dan View

### 3.1 Konfigurasi Helper (`app/Controllers/BaseController.php`)
Helper `form`, `url`, `text`, dan `shopease` (berisi `format_rupiah()`, `product_image_url()`, dan helper status) dimuat otomatis di `initController()` agar tersedia di seluruh controller dan view:

```php
public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
{
    $this->helpers = ['form', 'url', 'text', 'shopease'];

    parent::initController($request, $response, $logger);
}
```

### 3.2 Routing (`app/Config/Routes.php`)
Seluruh halaman didaftarkan secara eksplisit menggunakan format routing standar CodeIgniter 4:

```php
$routes->get('/', 'HomeController::index');
$routes->get('catalog', 'ProductController::index');
$routes->get('products/(:segment)', 'ProductController::show/$1');
$routes->get('about', 'PageController::about');
$routes->get('contact', 'PageController::contact');
```

| Method | Endpoint | Handler | Deskripsi |
| --- | --- | --- | --- |
| `GET` | `/` | `HomeController::index` | Menampilkan halaman beranda, kategori, & 8 produk unggulan |
| `GET` | `/catalog` | `ProductController::index` | Katalog produk dengan query `q`, `category`, `sort`, & `page` |
| `GET` | `/products/(:segment)` | `ProductController::show/$1` | Detail produk berdasarkan slug (mengembalikan `404` jika nonaktif/tidak ada) |
| `GET` | `/about` | `PageController::about` | Menampilkan halaman tentang toko |
| `GET` | `/contact` | `PageController::contact` | Menampilkan halaman kontak |

### 3.3 Pencarian, Filter, Pengurutan, dan Pagination (`app/Controllers/ProductController.php`)
Fitur pencarian kata kunci, filter kategori, pengurutan (`newest`, `price_asc`, `price_desc`, `name_asc`), serta pagination (9 produk per halaman) sudah berfungsi penuh melalui parameter `GET` (`/catalog?q=...&category=...&sort=...&page=...`):

```php
$search       = trim((string) $this->request->getGet('q'));
$categorySlug = trim((string) $this->request->getGet('category'));
$sort         = trim((string) $this->request->getGet('sort')) ?: 'newest';
$page         = max(1, (int) ($this->request->getGet('page') ?? 1));

$result = DummyCatalog::filterProducts($search ?: null, $categorySlug ?: null, $sort, $page, 9);
```

### 3.4 Master Layout & Keamanan Output (`app/Views/layouts/frontend.php`)
Seluruh view halaman (`home`, `catalog`, `product_detail`, `about`, `contact`) mewarisi layout utama menggunakan `$this->extend('layouts/frontend')` dan `$this->section('content')`.
* Seluruh data dinamis di view di-escape menggunakan fungsi `esc()` untuk mencegah XSS.
* Area `<main class="store-main-backdrop">` dilengkapi lapisan corak SVG ber-opacity rendah (`backdrop-pattern.svg`) di belakang banner dan header tiap halaman, terinspirasi dari gaya visual modern seperti tiket.com.

---

## 4. Katalog Produk Dummy (`DummyCatalog`)

Data produk disimpan di `app/Libraries/DummyCatalog.php`, terdiri dari **5 kategori** dan **12 produk aktif** (ditambah 1 produk berstatus `inactive` untuk menguji aturan bisnis `BR-002`) dengan format harga Rupiah (IDR) serta aset gambar PNG pada `public/uploads/products/`:

| ID | Nama Produk | Kategori | Harga (IDR) | Stok | Status | Nama File Aset (`public/uploads/products/`) |
| :---: | --- | --- | :---: | :---: | --- | --- |
| 1 | **Headphone Wireless Studio Pro** | Elektronik & Gadget | Rp 899.000 | 25 | `active` | `headphone.png` |
| 2 | **Keyboard Mekanikal Compact 75%** | Elektronik & Gadget | Rp 645.000 | 18 | `active` | `keyboard.png` |
| 3 | **Smartwatch Fitness Pulse S2** | Elektronik & Gadget | Rp 729.000 | 15 | `active` | `smartwatch.png` |
| 4 | **Powerbank Fast Charge 20000mAh** | Elektronik & Gadget | Rp 349.000 | 40 | `active` | `powerbank.png` |
| 5 | **Ransel Laptop Anti Air Urban 22L** | Fashion & Aksesoris | Rp 285.000 | 32 | `active` | `ransel.png` |
| 6 | **Jaket Parasut Windbreaker Navy** | Fashion & Aksesoris | Rp 239.000 | 22 | `active` | `jaket.png` |
| 7 | **Kacamata Anti Radiasi Bluelight** | Fashion & Aksesoris | Rp 145.000 | 50 | `active` | `kacamata.png` |
| 8 | **Tumbler Stainless Vacuum 750ml** | Rumah & Dapur | Rp 165.000 | 45 | `active` | `tumbler.png` |
| 9 | **Lampu Meja LED Minimalis Touch** | Rumah & Dapur | Rp 195.000 | 28 | `active` | `lampu.png` |
| 10 | **Matras Yoga Anti Slip TPE 8mm** | Olahraga & Outdoor | Rp 215.000 | 20 | `active` | `matras.png` |
| 11 | **Sepatu Lari Ringan AeroRun** | Olahraga & Outdoor | Rp 475.000 | 14 | `active` | `sepatu.png` |
| 12 | **Buku Panduan Praktis Web Framework** | Buku & Alat Tulis | Rp 125.000 | 35 | `active` | `buku.png` |
| 13 | **Produk Arsip Lama (Nonaktif)** | Elektronik & Gadget | Rp 99.000 | 5 | `inactive` | *(Disembunyikan dari katalog publik)* |

---

## 5. Desain Antarmuka dan Palet Warna

Antarmuka mengusung gaya **Clean Modern Light Storefront** dengan latar belakang dekoratif ber-opacity rendah di bagian atas setiap halaman (`backdrop-pattern.svg`) dan di dalam hero banner (`banner-pattern.svg`).

| Elemen | Kode Warna / Font | Penggunaan |
| --- | --- | --- |
| **Background Utama** | `#f8fafc` (*Slate Surface*) | Latar belakang utama halaman |
| **Surface / Card** | `#ffffff` + border `#e2e8f0` | Kartu produk, kotak filter, dan panel informasi |
| **Hero Banner** | Gradasi `#0f172a` → `#1e3a8a` → `#2563eb` | Banner utama beranda dengan pola gelombang & titik transparan |
| **Aksen Utama** | `#2563eb` & `#1e3a8a` (*Royal Blue*) | Tombol utama, badge kategori, harga produk, dan link aktif |
| **Aksen Sekunder** | `#0ea5e9` (*Sky Cyan*) | Aksen highlight dan ikon dekoratif |
| **Tipografi Utama** | *Plus Jakarta Sans* | Seluruh heading, navigasi, label, dan deskripsi produk |

---

## 6. Langkah Instalasi dan Menjalankan Aplikasi

### 6.1 Prasyarat
Pastikan **PHP 8.2+** (ekstensi `intl`, `mbstring`, `gd`) dan **Composer** sudah terpasang. *(Tahap Pertemuan 10 tidak membutuhkan database MySQL.)*

### 6.2 Menjalankan Server Lokal
Masuk ke folder `Pertemuan-10` (folder tempat file `spark` berada), lalu jalankan:

```powershell
php spark serve
```

Buka browser dan akses:
* **Beranda:** `http://localhost:8080/`
* **Katalog:** `http://localhost:8080/catalog`
* **Detail Produk:** `http://localhost:8080/products/headphone-wireless-studio-pro`
* **Tentang Kami:** `http://localhost:8080/about`
* **Kontak:** `http://localhost:8080/contact`

Untuk memeriksa daftar route dan menjalankan unit test PHPUnit:

```powershell
php spark routes
php vendor/phpunit/phpunit/phpunit --no-coverage --testdox tests/unit/DummyCatalogTest.php
```

---

## 7. Dokumentasi Tampilan (Screenshot)

> *Tambahkan screenshot hasil tampilan aplikasi ke folder `Documentation/` lalu sesuaikan tautan berikut jika diperlukan:*

* **Halaman Beranda (Hero Banner Dekoratif, Kategori, & Produk Unggulan)**
  `Documentation/01-home.png`
* **Halaman Katalog (Pencarian, Filter Kategori, Sort, & Pagination)**
  `Documentation/02-catalog.png`
* **Halaman Detail Produk & Produk Serupa**
  `Documentation/03-detail.png`
* **Halaman Tentang Kami & Kontak**
  `Documentation/04-about-contact.png`

---

## 8. Struktur Folder Proyek

```text
Pertemuan-10/
├── README.md
├── app/
│   ├── Config/
│   │   ├── Filters.php
│   │   ├── Routes.php
│   │   └── Services.php
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   ├── HomeController.php
│   │   ├── ProductController.php
│   │   └── PageController.php
│   ├── Helpers/
│   │   └── shopease_helper.php
│   ├── Libraries/
│   │   ├── DummyCatalog.php
│   │   └── ShopEaseExceptions.php
│   └── Views/
│       ├── layouts/
│       │   └── frontend.php
│       ├── partials/
│       │   └── flash_messages.php
│       └── frontend/
│           ├── home.php
│           ├── catalog.php
│           ├── product_detail.php
│           ├── about.php
│           └── contact.php
├── public/
│   ├── assets/
│   │   ├── css/shopease.css
│   │   └── img/ (backdrop-pattern.svg, banner-pattern.svg, placeholder-product.svg)
│   └── uploads/
│       └── products/ (12 gambar produk)
├── tests/
│   └── unit/
│       └── DummyCatalogTest.php
├── .env
├── composer.json
└── spark
```
