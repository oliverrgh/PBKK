<?php

namespace App\Libraries;

/**
 * DummyCatalog menyediakan data kategori & produk statis dalam memori
 * untuk Pertemuan 10 (tanpa database) dan Pertemuan 11 (Auth & RBAC)
 * sebelum dimigrasikan ke MySQL pada Pertemuan 12.
 */
class DummyCatalog
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function rawCategories(): array
    {
        return [
            ['id' => 1, 'name' => 'Elektronik & Gadget', 'slug' => 'elektronik-gadget', 'description' => 'Perangkat elektronik, audio, dan aksesori kerja modern.', 'is_active' => 1],
            ['id' => 2, 'name' => 'Fashion & Aksesoris', 'slug' => 'fashion-aksesoris', 'description' => 'Pakaian kasual, tas, dan aksesoris harian berkualitas.', 'is_active' => 1],
            ['id' => 3, 'name' => 'Rumah & Dapur', 'slug' => 'rumah-dapur', 'description' => 'Perlengkapan rumah tangga minimalis dan peralatan dapur.', 'is_active' => 1],
            ['id' => 4, 'name' => 'Olahraga & Outdoor', 'slug' => 'olahraga-outdoor', 'description' => 'Peralatan kebugaran dan perlengkapan aktivitas luar ruang.', 'is_active' => 1],
            ['id' => 5, 'name' => 'Buku & Alat Tulis', 'slug' => 'buku-alat-tulis', 'description' => 'Buku pengembangan diri, catatan, dan alat tulis kantor.', 'is_active' => 1],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function rawProducts(): array
    {
        return [
            [
                'id'          => 1,
                'category_id' => 1,
                'name'        => 'Headphone Wireless Studio Pro',
                'slug'        => 'headphone-wireless-studio-pro',
                'description' => 'Headphone over-ear nirkabel dengan Active Noise Cancellation (ANC), baterai hingga 40 jam, dan bantalan empuk untuk kenyamanan sepanjang hari.',
                'price'       => 899000.00,
                'stock'       => 25,
                'image'       => 'headphone.png',
                'status'      => 'active',
                'created_at'  => '2026-11-04 12:00:00',
            ],
            [
                'id'          => 2,
                'category_id' => 1,
                'name'        => 'Keyboard Mekanikal Compact 75%',
                'slug'        => 'keyboard-mekanikal-compact-75',
                'description' => 'Keyboard mekanikal hot-swappable dengan switch tactile senyap, backlight putih hangat, dan koneksi USB-C serta Bluetooth multi-device.',
                'price'       => 645000.00,
                'stock'       => 18,
                'image'       => 'keyboard.png',
                'status'      => 'active',
                'created_at'  => '2026-11-04 11:55:00',
            ],
            [
                'id'          => 3,
                'category_id' => 1,
                'name'        => 'Smartwatch Fitness Pulse S2',
                'slug'        => 'smartwatch-fitness-pulse-s2',
                'description' => 'Jam tangan pintar tahan air 5ATM dengan pemantau detak jantung, pelacakan tidur, layar AMOLED cerah, dan daya tahan baterai 10 hari.',
                'price'       => 729000.00,
                'stock'       => 15,
                'image'       => 'smartwatch.png',
                'status'      => 'active',
                'created_at'  => '2026-11-04 11:50:00',
            ],
            [
                'id'          => 4,
                'category_id' => 1,
                'name'        => 'Powerbank Fast Charge 20000mAh',
                'slug'        => 'powerbank-fast-charge-20000mah',
                'description' => 'Powerbank kapasitas besar dengan dukungan PD 45W untuk laptop ringan dan smartphone, dilengkapi indikator persentase LED.',
                'price'       => 349000.00,
                'stock'       => 40,
                'image'       => 'powerbank.png',
                'status'      => 'active',
                'created_at'  => '2026-11-04 11:45:00',
            ],
            [
                'id'          => 5,
                'category_id' => 2,
                'name'        => 'Ransel Laptop Anti Air Urban 22L',
                'slug'        => 'ransel-laptop-anti-air-urban-22l',
                'description' => 'Tas ransel minimalis berbahan kanvas water-repellent dengan kompartemen khusus laptop 15,6 inci dan saku tersembunyi di bagian punggung.',
                'price'       => 285000.00,
                'stock'       => 32,
                'image'       => 'ransel.png',
                'status'      => 'active',
                'created_at'  => '2026-11-04 11:40:00',
            ],
            [
                'id'          => 6,
                'category_id' => 2,
                'name'        => 'Jaket Parasut Windbreaker Navy',
                'slug'        => 'jaket-parasut-windbreaker-navy',
                'description' => 'Jaket ringan tahan angin dengan lapisan dalam breathable, resleting anti macet, dan saku samping berritsleting.',
                'price'       => 239000.00,
                'stock'       => 22,
                'image'       => 'jaket.png',
                'status'      => 'active',
                'created_at'  => '2026-11-04 11:35:00',
            ],
            [
                'id'          => 7,
                'category_id' => 2,
                'name'        => 'Kacamata Anti Radiasi Bluelight',
                'slug'        => 'kacamata-anti-radiasi-bluelight',
                'description' => 'Bingkai TR90 super ringan dengan lensa penyaring cahaya biru untuk mengurangi kelelahan mata saat bekerja di depan layar.',
                'price'       => 145000.00,
                'stock'       => 50,
                'image'       => 'kacamata.png',
                'status'      => 'active',
                'created_at'  => '2026-11-04 11:30:00',
            ],
            [
                'id'          => 8,
                'category_id' => 3,
                'name'        => 'Tumbler Stainless Vacuum 750ml',
                'slug'        => 'tumbler-stainless-vacuum-750ml',
                'description' => 'Botol minum dinding ganda berbahan stainless steel 304 food-grade yang menjaga minuman dingin 24 jam dan panas hingga 12 jam.',
                'price'       => 165000.00,
                'stock'       => 45,
                'image'       => 'tumbler.png',
                'status'      => 'active',
                'created_at'  => '2026-11-04 11:25:00',
            ],
            [
                'id'          => 9,
                'category_id' => 3,
                'name'        => 'Lampu Meja LED Minimalis Touch',
                'slug'        => 'lampu-meja-led-minimalis-touch',
                'description' => 'Lampu belajar dan kerja dengan 3 mode suhu warna, pengaturan kecerahan sentuh, dan lengan fleksibel hemat energi.',
                'price'       => 195000.00,
                'stock'       => 28,
                'image'       => 'lampu.png',
                'status'      => 'active',
                'created_at'  => '2026-11-04 11:20:00',
            ],
            [
                'id'          => 10,
                'category_id' => 4,
                'name'        => 'Matras Yoga Anti Slip TPE 8mm',
                'slug'        => 'matras-yoga-anti-slip-tpe-8mm',
                'description' => 'Matras olahraga ramah lingkungan berbahan TPE bertekstur anti selip, tebal 8mm untuk perlindungan sendi, bonus tali gendong.',
                'price'       => 215000.00,
                'stock'       => 20,
                'image'       => 'matras.png',
                'status'      => 'active',
                'created_at'  => '2026-11-04 11:15:00',
            ],
            [
                'id'          => 11,
                'category_id' => 4,
                'name'        => 'Sepatu Lari Ringan AeroRun',
                'slug'        => 'sepatu-lari-ringan-aerorun',
                'description' => 'Sepatu lari dengan upper mesh sirkulasi udara tinggi dan midsole responsif untuk kenyamanan lari jarak pendek hingga menengah.',
                'price'       => 475000.00,
                'stock'       => 14,
                'image'       => 'sepatu.png',
                'status'      => 'active',
                'created_at'  => '2026-11-04 11:10:00',
            ],
            [
                'id'          => 12,
                'category_id' => 5,
                'name'        => 'Buku Panduan Praktis Web Framework',
                'slug'        => 'buku-panduan-praktis-web-framework',
                'description' => 'Buku referensi pengembangan aplikasi web modern berbasis arsitektur MVC, lengkap dengan studi kasus proyek toko online.',
                'price'       => 125000.00,
                'stock'       => 35,
                'image'       => 'buku.png',
                'status'      => 'active',
                'created_at'  => '2026-11-04 11:05:00',
            ],
            [
                'id'          => 13,
                'category_id' => 1,
                'name'        => 'Produk Arsip Lama (Nonaktif)',
                'slug'        => 'produk-arsip-lama-nonaktif',
                'description' => 'Contoh produk berstatus nonaktif untuk menguji aturan bisnis BR-002 (tidak tampil di katalog publik).',
                'price'       => 99000.00,
                'stock'       => 5,
                'image'       => null,
                'status'      => 'inactive',
                'created_at'  => '2026-11-04 11:00:00',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function categoryMap(): array
    {
        $map = [];
        foreach (self::rawCategories() as $cat) {
            $map[$cat['id']] = $cat;
        }
        return $map;
    }

    /**
     * Enrich active products with category name and slug.
     *
     * @return list<array<string, mixed>>
     */
    public static function getActiveProducts(): array
    {
        $catMap = self::categoryMap();
        $result = [];

        foreach (self::rawProducts() as $prod) {
            $cat = $catMap[$prod['category_id']] ?? null;
            if ($prod['status'] !== 'active' || ! $cat || (int) $cat['is_active'] !== 1) {
                continue;
            }
            $prod['category_name'] = $cat['name'];
            $prod['category_slug'] = $cat['slug'];
            $result[]              = $prod;
        }

        return $result;
    }

    /**
     * Active categories along with active product count.
     *
     * @return list<array<string, mixed>>
     */
    public static function getCategoriesWithProductCount(): array
    {
        $counts = [];
        foreach (self::getActiveProducts() as $prod) {
            $cid          = (int) $prod['category_id'];
            $counts[$cid] = ($counts[$cid] ?? 0) + 1;
        }

        $categories = [];
        foreach (self::rawCategories() as $cat) {
            if ((int) $cat['is_active'] !== 1) {
                continue;
            }
            $cat['active_product_count'] = $counts[$cat['id']] ?? 0;
            $categories[]                = $cat;
        }

        usort($categories, static fn (array $a, array $b): int => strcmp($a['name'], $b['name']));

        return $categories;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function getFeaturedProducts(int $limit = 8): array
    {
        $products = self::getActiveProducts();
        usort($products, static fn (array $a, array $b): int => strcmp($b['created_at'], $a['created_at']));

        return array_slice($products, 0, $limit);
    }

    /**
     * Search, filter by category slug, sort, and paginate DummyCatalog products.
     *
     * @return array{
     *   items: list<array<string, mixed>>,
     *   total: int,
     *   page: int,
     *   perPage: int,
     *   totalPages: int
     * }
     */
    public static function filterProducts(
        ?string $search = null,
        ?string $categorySlug = null,
        string $sort = 'newest',
        int $page = 1,
        int $perPage = 9
    ): array {
        $products = self::getActiveProducts();

        if (! empty($search)) {
            $needle   = mb_strtolower(trim($search));
            $products = array_values(array_filter(
                $products,
                static fn (array $p): bool => str_contains(mb_strtolower($p['name']), $needle)
                    || str_contains(mb_strtolower($p['description']), $needle)
                    || str_contains(mb_strtolower($p['category_name']), $needle)
            ));
        }

        if (! empty($categorySlug)) {
            $products = array_values(array_filter(
                $products,
                static fn (array $p): bool => $p['category_slug'] === $categorySlug
            ));
        }

        match ($sort) {
            'price_asc'  => usort($products, static fn (array $a, array $b): int => $a['price'] <=> $b['price']),
            'price_desc' => usort($products, static fn (array $a, array $b): int => $b['price'] <=> $a['price']),
            'name_asc'   => usort($products, static fn (array $a, array $b): int => strcmp($a['name'], $b['name'])),
            default      => usort($products, static fn (array $a, array $b): int => strcmp($b['created_at'], $a['created_at'])),
        };

        $total      = count($products);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page       = max(1, min($page, $totalPages));
        $offset     = ($page - 1) * $perPage;

        return [
            'items'      => array_slice($products, $offset, $perPage),
            'total'      => $total,
            'page'       => $page,
            'perPage'    => $perPage,
            'totalPages' => $totalPages,
        ];
    }

    public static function findActiveBySlug(string $slug): ?array
    {
        foreach (self::getActiveProducts() as $prod) {
            if ($prod['slug'] === $slug) {
                return $prod;
            }
        }
        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function getRelatedProducts(int $categoryId, int $excludeId, int $limit = 4): array
    {
        $related = array_values(array_filter(
            self::getActiveProducts(),
            static fn (array $p): bool => (int) $p['category_id'] === $categoryId && (int) $p['id'] !== $excludeId
        ));

        return array_slice($related, 0, $limit);
    }

    /**
     * Summary stats for dashboards in Pertemuan 11.
     *
     * @return array{totalProducts: int, activeProducts: int, totalCategories: int, totalStock: int}
     */
    public static function getSummaryStats(): array
    {
        $all    = self::rawProducts();
        $active = self::getActiveProducts();
        $stock  = 0;
        foreach ($active as $p) {
            $stock += (int) $p['stock'];
        }

        return [
            'totalProducts'   => count($all),
            'activeProducts'  => count($active),
            'totalCategories' => count(self::getCategoriesWithProductCount()),
            'totalStock'      => $stock,
        ];
    }
}
