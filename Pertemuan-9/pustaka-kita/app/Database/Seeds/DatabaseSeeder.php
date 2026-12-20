<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Seed Users
        $users = [
            [
                'name'       => 'Admin PustakaKita',
                'email'      => 'admin@pustakakita.test',
                'phone'      => '081200000001',
                'address'    => 'Jl. Literasi No. 1, Surabaya',
                'password'   => password_hash('admin1234', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Arif Budiman',
                'email'      => 'pembaca@pustakakita.test',
                'phone'      => '081234567890',
                'address'    => 'Jl. Dharmahusada Indah No. 42, Surabaya',
                'password'   => password_hash('pembaca1234', PASSWORD_DEFAULT),
                'role'       => 'customer',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($users as $user) {
            $exists = $this->db->table('users')->where('email', $user['email'])->get()->getRowArray();
            if (! $exists) {
                $this->db->table('users')->insert($user);
            }
        }

        // 2. Seed Categories
        $categories = [
            [
                'name'        => 'Pemrograman & Tech',
                'slug'        => 'pemrograman-tech',
                'description' => 'Buku rekayasa perangkat lunak, arsitektur sistem, web development, dan teknologi modern.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Fiksi & Sastra',
                'slug'        => 'fiksi-sastra',
                'description' => 'Novel pilihan, kumpulan cerpen, dan karya sastra klasik maupun kontemporer.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Bisnis & Finansial',
                'slug'        => 'bisnis-finansial',
                'description' => 'Strategi bisnis, kepemimpinan, investasi, dan manajemen keuangan pribadi.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Sains Populer',
                'slug'        => 'sains-populer',
                'description' => 'Eksplorasi fisika, biologi, astronomi, dan sejarah ilmu pengetahuan untuk pembaca umum.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $existing = $this->db->table('categories')->where('slug', $cat['slug'])->get()->getRowArray();
            if ($existing) {
                $categoryMap[$cat['slug']] = (int) $existing['id'];
            } else {
                $this->db->table('categories')->insert($cat);
                $categoryMap[$cat['slug']] = (int) $this->db->insertID();
            }
        }

        // 3. Seed 8 Books
        $books = [
            [
                'category_id' => $categoryMap['pemrograman-tech'],
                'isbn'        => '978-602-001-0011',
                'title'       => 'Arsitektur Aplikasi Web Modern dengan PHP 8',
                'slug'        => 'arsitektur-aplikasi-web-modern-dengan-php-8',
                'author'      => 'Dimas Pratama',
                'publisher'   => 'Pustaka Kode Nusantara',
                'format'      => 'Hardcover',
                'pages'       => 412,
                'price'       => 185000,
                'stock'       => 18,
                'description' => 'Panduan komprehensif membangun aplikasi web tangguh, terstruktur, dan aman menggunakan PHP 8 dan pola arsitektur MVC modern.',
                'cover_image' => null,
                'is_featured' => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'category_id' => $categoryMap['pemrograman-tech'],
                'isbn'        => '978-602-001-0028',
                'title'       => 'Algoritma & Struktur Data Praktis',
                'slug'        => 'algoritma-struktur-data-praktis',
                'author'      => 'Rina Kusuma',
                'publisher'   => 'Informatika Press',
                'format'      => 'Paperback',
                'pages'       => 328,
                'price'       => 125000,
                'stock'       => 4,
                'description' => 'Membedah struktur data fundamental hingga algoritma graf dan pemrograman dinamis dengan studi kasus nyata industri perangkat lunak.',
                'cover_image' => null,
                'is_featured' => 0,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'category_id' => $categoryMap['fiksi-sastra'],
                'isbn'        => '978-602-002-0035',
                'title'       => 'Senja di Pelabuhan Lama',
                'slug'        => 'senja-di-pelabuhan-lama',
                'author'      => 'Nadia Larasati',
                'publisher'   => 'Aksara Senja',
                'format'      => 'Paperback',
                'pages'       => 286,
                'price'       => 89000,
                'stock'       => 24,
                'description' => 'Sebuah roman tentang persahabatan, kenangan keluarga pelaut, dan pencarian jati diri di kota pelabuhan pesisir utara Jawa.',
                'cover_image' => null,
                'is_featured' => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'category_id' => $categoryMap['fiksi-sastra'],
                'isbn'        => '978-602-002-0042',
                'title'       => 'Catatan Penjaga Perpustakaan Kota',
                'slug'        => 'catatan-penjaga-perpustakaan-kota',
                'author'      => 'Bagas Wirawan',
                'publisher'   => 'Lentera Sastra',
                'format'      => 'E-Book',
                'pages'       => 214,
                'price'       => 65000,
                'stock'       => 50,
                'description' => 'Kumpulan kisah hangat tentang para pengunjung perpustakaan tua yang diam-diam menemukan jawaban hidup di antara rak-rak buku.',
                'cover_image' => null,
                'is_featured' => 0,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'category_id' => $categoryMap['bisnis-finansial'],
                'isbn'        => '978-602-003-0059',
                'title'       => 'Strategi Produk Digital yang Bertumbuh',
                'slug'        => 'strategi-produk-digital-yang-bertumbuh',
                'author'      => 'Hendra Wijaya',
                'publisher'   => 'Karya Niaga Mandiri',
                'format'      => 'Hardcover',
                'pages'       => 356,
                'price'       => 165000,
                'stock'       => 3,
                'description' => 'Kerangka kerja praktis untuk merancang, memvalidasi, dan menskalakan produk digital dari tahap awal hingga profitabel.',
                'cover_image' => null,
                'is_featured' => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'category_id' => $categoryMap['bisnis-finansial'],
                'isbn'        => '978-602-003-0066',
                'title'       => 'Kompas Finansial Generasi Muda',
                'slug'        => 'kompas-finansial-generasi-muda',
                'author'      => 'Clara Santoso',
                'publisher'   => 'Cakrawala Ekonomi',
                'format'      => 'Paperback',
                'pages'       => 248,
                'price'       => 95000,
                'stock'       => 15,
                'description' => 'Langkah sistematis mengatur arus kas, dana darurat, dan portofolio investasi jangka panjang secara rasional dan tenang.',
                'cover_image' => null,
                'is_featured' => 0,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'category_id' => $categoryMap['sains-populer'],
                'isbn'        => '978-602-004-0073',
                'title'       => 'Jejak Kosmos: Dari Atom ke Galaksi',
                'slug'        => 'jejak-kosmos-dari-atom-ke-galaksi',
                'author'      => 'Dr. Satrio Nugroho',
                'publisher'   => 'Bintang Ilmu',
                'format'      => 'Hardcover',
                'pages'       => 390,
                'price'       => 175000,
                'stock'       => 12,
                'description' => 'Perjalanan naratif menelusuri misteri semesta, mulai dari partikel subatomik hingga lahirnya bintang dan galaksi.',
                'cover_image' => null,
                'is_featured' => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'category_id' => $categoryMap['sains-populer'],
                'isbn'        => '978-602-004-0080',
                'title'       => 'Rahasia Ekosistem Hutan Tropis',
                'slug'        => 'rahasia-ekosistem-hutan-tropis',
                'author'      => 'Maya Puspita',
                'publisher'   => 'Nusantara Alam',
                'format'      => 'E-Book',
                'pages'       => 260,
                'price'       => 78000,
                'stock'       => 40,
                'description' => 'Mengungkap jaringan kehidupan menakjubkan di balik kanopi hutan hujan tropis Indonesia dan perannya menjaga iklim bumi.',
                'cover_image' => null,
                'is_featured' => 0,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        foreach ($books as $book) {
            $exists = $this->db->table('books')->where('isbn', $book['isbn'])->get()->getRowArray();
            if (! $exists) {
                $this->db->table('books')->insert($book);
            }
        }
    }
}
