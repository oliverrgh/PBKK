<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ShopEaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        // 1. Users (admin, operator, 2 sample customers — fictional test data per PRD section 20)
        $users = [
            [
                'id'            => 1,
                'name'          => 'Admin ShopEase',
                'email'         => 'admin@shopease.test',
                'password_hash' => password_hash('Admin123!', PASSWORD_DEFAULT),
                'role'          => 'admin',
                'phone'         => '081200000001',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 2,
                'name'          => 'Operator Gudang',
                'email'         => 'operator@shopease.test',
                'password_hash' => password_hash('Operator123!', PASSWORD_DEFAULT),
                'role'          => 'operator',
                'phone'         => '081200000002',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 3,
                'name'          => 'Budi Santoso',
                'email'         => 'budi@shopease.test',
                'password_hash' => password_hash('Customer123!', PASSWORD_DEFAULT),
                'role'          => 'customer',
                'phone'         => '081200000003',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 4,
                'name'          => 'Siti Rahmawati',
                'email'         => 'siti@shopease.test',
                'password_hash' => password_hash('Customer123!', PASSWORD_DEFAULT),
                'role'          => 'customer',
                'phone'         => '081200000004',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];
        $this->db->table('users')->ignore(true)->insertBatch($users);

        // 2. Categories
        $categories = [
            ['id' => 1, 'name' => 'Elektronik & Gadget', 'slug' => 'elektronik-gadget', 'description' => 'Perangkat elektronik, audio, dan aksesori kerja modern.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Fashion & Aksesoris', 'slug' => 'fashion-aksesoris', 'description' => 'Pakaian kasual, tas, dan aksesoris harian berkualitas.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Rumah & Dapur', 'slug' => 'rumah-dapur', 'description' => 'Perlengkapan rumah tangga minimalis dan peralatan dapur.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Olahraga & Outdoor', 'slug' => 'olahraga-outdoor', 'description' => 'Peralatan kebugaran dan perlengkapan aktivitas luar ruang.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'name' => 'Buku & Alat Tulis', 'slug' => 'buku-alat-tulis', 'description' => 'Buku pengembangan diri, catatan, dan alat tulis kantor.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('categories')->ignore(true)->insertBatch($categories);

        // 3. Products (12 active + 1 inactive for testing BR-002 / AC-04)
        $products = [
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
                'created_at'  => $now,
                'updated_at'  => $now,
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
                'created_at'  => $now,
                'updated_at'  => $now,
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
                'created_at'  => $now,
                'updated_at'  => $now,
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
                'created_at'  => $now,
                'updated_at'  => $now,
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
                'created_at'  => $now,
                'updated_at'  => $now,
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
                'created_at'  => $now,
                'updated_at'  => $now,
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
                'created_at'  => $now,
                'updated_at'  => $now,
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
                'created_at'  => $now,
                'updated_at'  => $now,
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
                'created_at'  => $now,
                'updated_at'  => $now,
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
                'created_at'  => $now,
                'updated_at'  => $now,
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
                'created_at'  => $now,
                'updated_at'  => $now,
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
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 13,
                'category_id' => 1,
                'name'        => 'Produk Arsip Lama (Nonaktif)',
                'slug'        => 'produk-arsip-lama-nonaktif',
                'description' => 'Contoh produk berstatus nonaktif untuk menguji aturan bisnis BR-002 dan AC-04.',
                'price'       => 99000.00,
                'stock'       => 5,
                'image'       => null,
                'status'      => 'inactive',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];
        $this->db->table('products')->ignore(true)->insertBatch($products);

        // 4. Sample Addresses (fictional)
        $addresses = [
            [
                'id'             => 1,
                'user_id'        => 3,
                'recipient_name' => 'Budi Santoso',
                'phone'          => '081200000003',
                'address'        => 'Jl. Contoh Merdeka No. 12, Sukolilo',
                'city'           => 'Surabaya',
                'province'       => 'Jawa Timur',
                'postal_code'    => '60111',
                'is_default'     => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'id'             => 2,
                'user_id'        => 4,
                'recipient_name' => 'Siti Rahmawati',
                'phone'          => '081200000004',
                'address'        => 'Jl. Simulasi Melati No. 88, Coblong',
                'city'           => 'Bandung',
                'province'       => 'Jawa Barat',
                'postal_code'    => '40132',
                'is_default'     => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ];
        $this->db->table('addresses')->ignore(true)->insertBatch($addresses);

        // 5. Sample Orders so dashboard & reports show meaningful demo data immediately
        $twoDaysAgo = date('Y-m-d H:i:s', strtotime('-2 days'));
        $oneDayAgo  = date('Y-m-d H:i:s', strtotime('-1 day'));

        $orders = [
            [
                'id'                => 1,
                'user_id'           => 3,
                'address_id'        => 1,
                'order_number'      => 'SE-20261104-0001',
                'order_date'        => $twoDaysAgo,
                'subtotal'          => 1184000.00,
                'shipping_cost'     => 0.00,
                'total'             => 1184000.00,
                'order_status'      => 'completed',
                'notes'             => 'Mohon dikemas rapi dengan bubble wrap.',
                'status_updated_by' => 2,
                'status_updated_at' => $oneDayAgo,
                'created_at'        => $twoDaysAgo,
                'updated_at'        => $oneDayAgo,
            ],
            [
                'id'                => 2,
                'user_id'           => 4,
                'address_id'        => 2,
                'order_number'      => 'SE-20261105-0002',
                'order_date'        => $oneDayAgo,
                'subtotal'          => 330000.00,
                'shipping_cost'     => 15000.00,
                'total'             => 345000.00,
                'order_status'      => 'processing',
                'notes'             => 'Pengiriman hari kerja.',
                'status_updated_by' => 1,
                'status_updated_at' => $now,
                'created_at'        => $oneDayAgo,
                'updated_at'        => $now,
            ],
        ];
        $this->db->table('orders')->ignore(true)->insertBatch($orders);

        $orderItems = [
            [
                'id'           => 1,
                'order_id'     => 1,
                'product_id'   => 1,
                'product_name' => 'Headphone Wireless Studio Pro',
                'price'        => 899000.00,
                'quantity'     => 1,
                'subtotal'     => 899000.00,
            ],
            [
                'id'           => 2,
                'order_id'     => 1,
                'product_id'   => 5,
                'product_name' => 'Ransel Laptop Anti Air Urban 22L',
                'price'        => 285000.00,
                'quantity'     => 1,
                'subtotal'     => 285000.00,
            ],
            [
                'id'           => 3,
                'order_id'     => 2,
                'product_id'   => 8,
                'product_name' => 'Tumbler Stainless Vacuum 750ml',
                'price'        => 165000.00,
                'quantity'     => 2,
                'subtotal'     => 330000.00,
            ],
        ];
        $this->db->table('order_items')->ignore(true)->insertBatch($orderItems);

        $payments = [
            [
                'id'                => 1,
                'order_id'          => 1,
                'method'            => 'Transfer Bank BCA',
                'amount'            => 1184000.00,
                'proof_file'        => null,
                'payment_status'    => 'verified',
                'verification_note' => 'Pembayaran terverifikasi sesuai nominal.',
                'verified_by'       => 1,
                'verified_at'       => $twoDaysAgo,
                'created_at'        => $twoDaysAgo,
                'updated_at'        => $twoDaysAgo,
            ],
            [
                'id'                => 2,
                'order_id'          => 2,
                'method'            => 'Transfer Bank Mandiri',
                'amount'            => 345000.00,
                'proof_file'        => null,
                'payment_status'    => 'verified',
                'verification_note' => 'Dana masuk, siap diproses operator.',
                'verified_by'       => 1,
                'verified_at'       => $oneDayAgo,
                'created_at'        => $oneDayAgo,
                'updated_at'        => $oneDayAgo,
            ],
        ];
        $this->db->table('payments')->ignore(true)->insertBatch($payments);

        $shipments = [
            [
                'id'              => 1,
                'order_id'        => 1,
                'courier'         => 'JNE Reguler',
                'tracking_number' => 'JNE202611048891',
                'shipment_status' => 'delivered',
                'shipped_at'      => $twoDaysAgo,
                'delivered_at'    => $oneDayAgo,
                'updated_by'      => 2,
                'created_at'      => $twoDaysAgo,
                'updated_at'      => $oneDayAgo,
            ],
            [
                'id'              => 2,
                'order_id'        => 2,
                'courier'         => 'SiCepat Best',
                'tracking_number' => null,
                'shipment_status' => 'packed',
                'shipped_at'      => null,
                'delivered_at'    => null,
                'updated_by'      => 2,
                'created_at'      => $oneDayAgo,
                'updated_at'      => $now,
            ],
        ];
        $this->db->table('shipments')->ignore(true)->insertBatch($shipments);

        $logs = [
            ['order_id' => 1, 'changed_by' => 3, 'status_type' => 'order', 'old_status' => null, 'new_status' => 'pending_payment', 'note' => 'Pesanan dibuat oleh customer.', 'created_at' => $twoDaysAgo],
            ['order_id' => 1, 'changed_by' => 1, 'status_type' => 'payment', 'old_status' => 'submitted', 'new_status' => 'verified', 'note' => 'Pembayaran disetujui admin.', 'created_at' => $twoDaysAgo],
            ['order_id' => 1, 'changed_by' => 2, 'status_type' => 'shipment', 'old_status' => 'packed', 'new_status' => 'shipped', 'note' => 'Dikirim via JNE Reguler (Resi: JNE202611048891).', 'created_at' => $twoDaysAgo],
            ['order_id' => 1, 'changed_by' => 2, 'status_type' => 'order', 'old_status' => 'shipped', 'new_status' => 'completed', 'note' => 'Pesanan telah diterima pelanggan.', 'created_at' => $oneDayAgo],
            ['order_id' => 2, 'changed_by' => 4, 'status_type' => 'order', 'old_status' => null, 'new_status' => 'pending_payment', 'note' => 'Pesanan dibuat oleh customer.', 'created_at' => $oneDayAgo],
            ['order_id' => 2, 'changed_by' => 1, 'status_type' => 'payment', 'old_status' => 'submitted', 'new_status' => 'verified', 'note' => 'Pembayaran terverifikasi, masuk antrean pemrosesan.', 'created_at' => $oneDayAgo],
        ];
        $this->db->table('order_status_logs')->ignore(true)->insertBatch($logs);
    }
}
