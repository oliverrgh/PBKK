# PBKK Pertemuan 13 — Laravel Hello World

| Identitas | Keterangan |
| --- | --- |
| **Nama** | Nathanael Oliver Amadhika Yuswana |
| **NRP** | 5025241109 |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |
| **Kelas** | D |
| **Proyek** | Latihan Pertemuan 13 — Laravel Hello World |
| **Framework** | Laravel 13.x (PHP 8.3+ & Composer 2.x) |

---

## Ringkasan Proyek

Proyek ini merupakan latihan pengenalan framework **Laravel**. Fokus utama latihan ini adalah melakukan instalasi proyek Laravel menggunakan **Composer**, memahami mekanisme dasar *routing* pada file `routes/web.php`, serta memodifikasi route utama (`/`) agar mengembalikan respons HTML berupa teks **Hello, World!** langsung ke browser tanpa memerlukan *Controller* atau *Blade View*.

---

## Daftar Isi

1. [Alur Request Aplikasi](#1-alur-request-aplikasi)
2. [Lingkungan Pengembangan](#2-lingkungan-pengembangan)
3. [Implementasi Route Hello World](#3-implementasi-route-hello-world)
4. [Langkah Instalasi dan Menjalankan Aplikasi](#4-langkah-instalasi-dan-menjalankan-aplikasi)
5. [Dokumentasi Tampilan (Screenshot)](#5-dokumentasi-tampilan-screenshot)
6. [Struktur Folder Proyek](#6-struktur-folder-proyek)

---

## 1. Alur Request Aplikasi

Ketika pengguna mengakses alamat root (`/`), Laravel memproses permintaan `GET` melalui file `routes/web.php` dan langsung mengembalikan string HTML ke browser:

```mermaid
flowchart LR
    A[Browser<br/>GET http://127.0.0.1:8000/] --> B[routes/web.php<br/>Route::get]
    B --> C[Closure Function]
    C --> D["Respons HTML<br/>&lt;h1&gt;&lt;b&gt;Hello, World!&lt;/b&gt;&lt;/h1&gt;"]
```

---

## 2. Lingkungan Pengembangan

| Komponen | Spesifikasi / Versi | Perintah Verifikasi |
| --- | --- | --- |
| **Sistem Operasi** | Windows 11 | - |
| **PHP** | PHP 8.3+ (terpasang PHP 8.6.0) | `php -v` |
| **Package Manager** | Composer 2.x (2.11.3) | `composer -V` |
| **Framework** | Laravel 13.x (`v13.46.0`) | `php artisan --version` |

---

## 3. Implementasi Route Hello World

Perubahan dilakukan pada file `routes/web.php` dengan mengganti route bawaan halaman *welcome* Laravel menjadi fungsi *closure* yang mengembalikan tag HTML:

```php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return '<h1><b>Hello, World!</b></h1>';
});
```

### Detail Route

| Method | Endpoint | File | Output |
| :---: | --- | --- | --- |
| `GET` | `/` | `routes/web.php` | Menampilkan teks **Hello, World!** dalam format heading (`<h1>`) dan tebal (`<b>`) |

---

## 4. Langkah Instalasi dan Menjalankan Aplikasi

### 4.1 Prasyarat

Pastikan **PHP 8.3+** dan **Composer** sudah terpasang dan terdaftar pada `PATH` sistem.

### 4.2 Membuat Proyek Baru atau Menyiapkan dari Repository

Jika membuat proyek baru dari awal:

```powershell
composer create-project laravel/laravel hello-world
cd hello-world
```

Jika menjalankan hasil *clone* dari repository:

```powershell
cd hello-world
composer install
Copy-Item .env.example .env
php artisan key:generate
```

> **Catatan Konfigurasi `.env` (Tanpa Database):** Pada `.env` bawaan Laravel, `SESSION_DRIVER` dan `CACHE_STORE` bernilai `database` (SQLite). Karena latihan ini tidak menggunakan database, ubah pada `.env` menjadi `SESSION_DRIVER=file`, `CACHE_STORE=file`, dan `QUEUE_CONNECTION=sync` agar aplikasi langsung berjalan tanpa migrasi tabel `sessions`.

### 4.3 Menjalankan Server Lokal

Jalankan server pengembangan bawaan Laravel:

```powershell
php artisan serve
```

Buka browser dan akses `http://127.0.0.1:8000/`. Jika port `8000` sedang digunakan, jalankan pada port lain (misalnya `php artisan serve --port=8080`). Tekan `Ctrl + C` di terminal untuk menghentikan server.

> **Catatan:** Karena latihan ini hanya menampilkan teks statis melalui route, konfigurasi database tidak diperlukan.

---

## 5. Dokumentasi Tampilan (Screenshot)

* **Halaman Utama (`http://127.0.0.1:8000/`)**
  ![Tampilan Hello World](Documentation/01-hello-world.png)

---

## 6. Struktur Folder Proyek

```text
Pertemuan-13/
├── .gitignore
├── README.md
├── Documentation/              # Folder penyimpanan screenshot hasil
│   └── 01-hello-world.png
└── hello-world/
    ├── app/                    # Logika utama aplikasi Laravel
    ├── bootstrap/              # File inisialisasi dan cache framework
    ├── config/                 # File konfigurasi aplikasi
    ├── public/                 # Entry point aplikasi (index.php)
    ├── resources/              # View (Blade) dan aset frontend
    ├── routes/
    │   └── web.php             # Definisi route Hello World
    ├── storage/                # Log, cache, dan file sementara
    ├── .env                    # Konfigurasi environment aktif (file session/cache)
    ├── .env.example            # Template konfigurasi environment
    ├── artisan                 # Command-line interface (CLI) Laravel
    └── composer.json           # Daftar dependensi proyek
```
