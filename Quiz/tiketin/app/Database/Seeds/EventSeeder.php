<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        $org1 = $this->db->table('users')->where('email', 'organizer@tiketin.local')->get()->getRowArray();
        $org2 = $this->db->table('users')->where('email', 'organizer2@tiketin.local')->get()->getRowArray();
        $off1 = $this->db->table('users')->where('email', 'officer@tiketin.local')->get()->getRowArray();
        $off2 = $this->db->table('users')->where('email', 'officer2@tiketin.local')->get()->getRowArray();

        $cats = [];
        foreach ($this->db->table('event_categories')->get()->getResultArray() as $c) {
            $cats[$c['slug']] = (int) $c['id'];
        }

        $saleStart = date('Y-m-d H:i:s', strtotime('-7 days'));
        $saleEnd   = date('Y-m-d H:i:s', strtotime('+90 days'));

        $eventsData = [
            [
                'organizer_id' => (int) $org1['id'],
                'category_id'  => $cats['seminar-workshop'],
                'event_name'   => 'Indonesia AI & Cloud Summit 2026',
                'slug'         => 'indonesia-ai-cloud-summit-2026',
                'description'  => "Konferensi kecerdasan buatan dan arsitektur cloud terbesar di Jawa Timur. Menghadirkan 20+ pembicara praktisi dari perusahaan teknologi global, sesi hands-on Generative AI, arsitektur microservices, serta networking lounge.\n\nPeserta mendapatkan akses ke seluruh keynote, e-sertifikat resmi, starter kit peserta, serta makan siang & coffee break.",
                'poster'       => 'ai-cloud-summit.svg',
                'event_date'   => date('Y-m-d', strtotime('+18 days')),
                'start_time'   => '08:30:00',
                'end_time'     => '17:00:00',
                'venue'        => 'Dyandra Convention Center',
                'city'         => 'Surabaya',
                'address'      => 'Jl. Basuki Rahmat No. 93-105, Embong Kaliasin, Genteng, Surabaya',
                'status'       => 'published',
                'is_featured'  => 1,
                'officers'     => [(int) $off1['id'], (int) $off2['id']],
                'tickets'      => [
                    ['ticket_name' => 'Early Bird Pass', 'description' => 'Akses penuh seluruh sesi keynote & workshop (kuota terbatas)', 'price' => 150000, 'quota' => 40, 'sold_qty' => 40, 'max_per_order' => 4],
                    ['ticket_name' => 'Regular Pass', 'description' => 'Akses seluruh sesi konferensi, e-sertifikat, dan lunch box', 'price' => 250000, 'quota' => 150, 'sold_qty' => 28, 'max_per_order' => 5],
                    ['ticket_name' => 'VIP Executive Pass', 'description' => 'Baris depan, VIP networking dinner bersama pembicara, dan merchandise eksklusif', 'price' => 550000, 'quota' => 40, 'sold_qty' => 11, 'max_per_order' => 3],
                ],
            ],
            [
                'organizer_id' => (int) $org1['id'],
                'category_id'  => $cats['seminar-workshop'],
                'event_name'   => 'Full-Stack Web Engineering Bootcamp: Modern PHP & CI4',
                'slug'         => 'fullstack-web-engineering-bootcamp-ci4',
                'description'  => "Workshop intensif 1 hari membangun sistem aplikasi web berskala produksi dengan CodeIgniter 4, Service Layer Architecture, transaksi database atomik, keamanan OWASP, hingga deployment.\n\nWajib membawa laptop masing-masing. Tersedia repo starter, modul PDF lengkap, dan sesi code review langsung.",
                'poster'       => 'fullstack-bootcamp.svg',
                'event_date'   => date('Y-m-d', strtotime('+25 days')),
                'start_time'   => '09:00:00',
                'end_time'     => '16:30:00',
                'venue'        => 'Balai Kartini Nusa Indah Hall',
                'city'         => 'Jakarta',
                'address'      => 'Jl. Gatot Subroto Kav. 37, Kuningan Timur, Jakarta Selatan',
                'status'       => 'published',
                'is_featured'  => 0,
                'officers'     => [(int) $off1['id']],
                'tickets'      => [
                    ['ticket_name' => 'Student Ticket', 'description' => 'Khusus mahasiswa aktif dengan KTM, termasuk modul & sertifikat', 'price' => 120000, 'quota' => 60, 'sold_qty' => 19, 'max_per_order' => 3],
                    ['ticket_name' => 'Professional Ticket', 'description' => 'Akses penuh workshop + sesi 1-on-1 architecture clinic', 'price' => 275000, 'quota' => 80, 'sold_qty' => 22, 'max_per_order' => 5],
                ],
            ],
            [
                'organizer_id' => (int) $org1['id'],
                'category_id'  => $cats['konser-pertunjukan'],
                'event_name'   => 'Nusantara Symphony Live in Concert',
                'slug'         => 'nusantara-symphony-live-in-concert',
                'description'  => "Malam spektakuler yang memadukan orkestra simfoni 65 musisi dengan instrumen tradisional Nusantara dan aransemen modern sinematik.\n\nNikmati tata suara kelas internasional dan tata cahaya panggung megah di Istora Senayan bersama bintang tamu vokalis terbaik tanah air.",
                'poster'       => 'nusantara-symphony.svg',
                'event_date'   => date('Y-m-d', strtotime('+14 days')),
                'start_time'   => '19:00:00',
                'end_time'     => '22:30:00',
                'venue'        => 'Istora Senayan',
                'city'         => 'Jakarta',
                'address'      => 'Jl. Pintu Satu Senayan, Gelora, Tanah Abang, Jakarta Pusat',
                'status'       => 'published',
                'is_featured'  => 1,
                'officers'     => [(int) $off1['id'], (int) $off2['id']],
                'tickets'      => [
                    ['ticket_name' => 'Tribune Regular', 'description' => 'Area tribun tengah dengan sudut pandang luas ke panggung utama', 'price' => 350000, 'quota' => 250, 'sold_qty' => 88, 'max_per_order' => 6],
                    ['ticket_name' => 'Festival Standing', 'description' => 'Area dekat panggung utama dengan pengalaman akustik imersif', 'price' => 500000, 'quota' => 180, 'sold_qty' => 64, 'max_per_order' => 4],
                    ['ticket_name' => 'VVIP Royal Box', 'description' => 'Kursi terbaik, fast-track gate, welcome drink, & photobook bertanda tangan', 'price' => 1250000, 'quota' => 30, 'sold_qty' => 14, 'max_per_order' => 2],
                ],
            ],
            [
                'organizer_id' => (int) $org1['id'],
                'category_id'  => $cats['konser-pertunjukan'],
                'event_name'   => 'Surabaya Indie Soundscape Festival',
                'slug'         => 'surabaya-indie-soundscape-festival',
                'description'  => "Festival musik indie lintas generasi dengan 2 panggung utama, 12 band pilihan, area vinyl market, serta instalasi visual mapping.\n\nBuka gerbang pukul 15:00 WIB. Dilengkapi zona kuliner lokal dan merchandise resmi band.",
                'poster'       => 'surabaya-indie-soundscape.svg',
                'event_date'   => date('Y-m-d', strtotime('+30 days')),
                'start_time'   => '15:00:00',
                'end_time'     => '23:00:00',
                'venue'        => 'Jatim Expo International',
                'city'         => 'Surabaya',
                'address'      => 'Jl. Ahmad Yani No. 99, Jemur Wonosari, Wonocolo, Surabaya',
                'status'       => 'published',
                'is_featured'  => 1,
                'officers'     => [(int) $off1['id']],
                'tickets'      => [
                    ['ticket_name' => 'Presale 1', 'description' => 'Tiket masuk general admission harga spesial presale', 'price' => 135000, 'quota' => 120, 'sold_qty' => 52, 'max_per_order' => 5],
                    ['ticket_name' => 'VIP Lounge', 'description' => 'Akses viewing deck tinggi, jalur masuk cepat, & free 2 minuman', 'price' => 325000, 'quota' => 60, 'sold_qty' => 18, 'max_per_order' => 4],
                ],
            ],
            [
                'organizer_id' => (int) $org2['id'],
                'category_id'  => $cats['kegiatan-pendidikan'],
                'event_name'   => 'National Informatics Olympiad & Tech Career Fair 2026',
                'slug'         => 'national-informatics-olympiad-career-fair-2026',
                'description'  => "Ajang kompetisi pemrograman kompetitif tingkat nasional yang dirangkaikan dengan bursa karier teknologi bersama 35+ perusahaan digital, sesi CV clinic, dan kuliah tamu profesor ilmu komputer.",
                'poster'       => 'informatics-olympiad.svg',
                'event_date'   => date('Y-m-d', strtotime('+21 days')),
                'start_time'   => '08:00:00',
                'end_time'     => '17:00:00',
                'venue'        => 'Graha Sepuluh Nopember ITS',
                'city'         => 'Surabaya',
                'address'      => 'Kampus ITS Sukolilo, Jl. Raya ITS, Keputih, Surabaya',
                'status'       => 'published',
                'is_featured'  => 1,
                'officers'     => [(int) $off1['id'], (int) $off2['id']],
                'tickets'      => [
                    ['ticket_name' => 'Career Fair Visitor', 'description' => 'Akses seluruh booth rekrutmen & talkshow karier', 'price' => 35000, 'quota' => 300, 'sold_qty' => 95, 'max_per_order' => 5],
                    ['ticket_name' => 'Olympiad Participant', 'description' => 'Registrasi peserta kompetisi + kaos acara + e-sertifikat nasional', 'price' => 110000, 'quota' => 150, 'sold_qty' => 61, 'max_per_order' => 3],
                ],
            ],
            [
                'organizer_id' => (int) $org2['id'],
                'category_id'  => $cats['kegiatan-pendidikan'],
                'event_name'   => 'Global Scholarship & Study Abroad Expo',
                'slug'         => 'global-scholarship-study-abroad-expo',
                'description'  => "Temui langsung perwakilan 50 universitas top dunia dan awardee beasiswa LPDP, MEXT, Chevening, serta Erasmus+. Tersedia simulasi wawancara, review esai, dan tes prediksi IELTS gratis.",
                'poster'       => 'global-scholarship-expo.svg',
                'event_date'   => date('Y-m-d', strtotime('+34 days')),
                'start_time'   => '09:30:00',
                'end_time'     => '17:30:00',
                'venue'        => 'Sasana Budaya Ganesha (Sabuga ITB)',
                'city'         => 'Bandung',
                'address'      => 'Jl. Tamansari No. 73, Lb. Siliwangi, Coblong, Bandung',
                'status'       => 'published',
                'is_featured'  => 0,
                'officers'     => [(int) $off2['id']],
                'tickets'      => [
                    ['ticket_name' => 'General Entry', 'description' => 'Akses expo universitas & seminar beasiswa utama', 'price' => 45000, 'quota' => 250, 'sold_qty' => 70, 'max_per_order' => 5],
                    ['ticket_name' => 'Essay & Mock Interview Pass', 'description' => 'General Entry + sesi privat 30 menit review esai bersama mentor', 'price' => 150000, 'quota' => 50, 'sold_qty' => 24, 'max_per_order' => 2],
                ],
            ],
            [
                'organizer_id' => (int) $org1['id'],
                'category_id'  => $cats['festival-pameran'],
                'event_name'   => 'Java Creative & Digital Art Biennale',
                'slug'         => 'java-creative-digital-art-biennale',
                'description'  => "Pameran seni kontemporer interaktif yang menggabungkan instalasi proyeksi 360 derajat, seni generatif, ilustrasi, dan karya desainer muda dari seluruh Nusantara.",
                'poster'       => 'java-art-biennale.svg',
                'event_date'   => date('Y-m-d', strtotime('+16 days')),
                'start_time'   => '10:00:00',
                'end_time'     => '21:00:00',
                'venue'        => 'Jogja National Museum',
                'city'         => 'Yogyakarta',
                'address'      => 'Jl. Prof. Ki Amri Yahya No. 1, Pakuncen, Wirobrajan, Yogyakarta',
                'status'       => 'published',
                'is_featured'  => 0,
                'officers'     => [(int) $off2['id']],
                'tickets'      => [
                    ['ticket_name' => 'Weekday / Regular Pass', 'description' => 'Akses 4 galeri pameran utama & taman instalasi', 'price' => 75000, 'quota' => 200, 'sold_qty' => 55, 'max_per_order' => 6],
                    ['ticket_name' => 'Curator Tour Pass', 'description' => 'Tur terpandu bersama kurator + katalog cetak eksklusif', 'price' => 195000, 'quota' => 40, 'sold_qty' => 12, 'max_per_order' => 4],
                ],
            ],
            [
                'organizer_id' => (int) $org1['id'],
                'category_id'  => $cats['festival-pameran'],
                'event_name'   => 'Archipelago Culinary & Specialty Coffee Festival',
                'slug'         => 'archipelago-culinary-coffee-festival',
                'description'  => "Perayaan cita rasa kopi spesialti dari Aceh hingga Papua berdampingan dengan 80 tenant kuliner autentik, kompetisi manual brew nasional, dan demo masak chef ternama.",
                'poster'       => 'archipelago-coffee-fest.svg',
                'event_date'   => date('Y-m-d', strtotime('+42 days')),
                'start_time'   => '10:00:00',
                'end_time'     => '22:00:00',
                'venue'        => 'Bali Nusa Dua Convention Hall',
                'city'         => 'Bali',
                'address'      => 'Kawasan Pariwisata Nusa Dua Lot NW/1, Badung, Bali',
                'status'       => 'published',
                'is_featured'  => 0,
                'officers'     => [(int) $off1['id']],
                'tickets'      => [
                    ['ticket_name' => 'Daily Tasting Pass', 'description' => 'Tiket masuk 1 hari + 3 kupon cicip kopi spesialti', 'price' => 90000, 'quota' => 220, 'sold_qty' => 41, 'max_per_order' => 5],
                    ['ticket_name' => 'Masterclass & All-Access', 'description' => 'Akses penuh + kelas cupping kopi & voucher kuliner Rp 100.000', 'price' => 260000, 'quota' => 60, 'sold_qty' => 15, 'max_per_order' => 3],
                ],
            ],
            [
                'organizer_id' => (int) $org2['id'],
                'category_id'  => $cats['kegiatan-komunitas'],
                'event_name'   => 'Surabaya DevFest & Open Source Community Meetup',
                'slug'         => 'surabaya-devfest-open-source-meetup',
                'description'  => "Pertemuan tahunan komunitas pengembang perangkat lunak, desainer UI/UX, dan kontributor open-source di Surabaya. Dilengkapi sesi lightning talk, hackathon mini, dan pembagian stiker komunitas.",
                'poster'       => 'surabaya-devfest.svg',
                'event_date'   => date('Y-m-d', strtotime('+12 days')),
                'start_time'   => '13:00:00',
                'end_time'     => '18:30:00',
                'venue'        => 'Koridor Coworking Space Siola',
                'city'         => 'Surabaya',
                'address'      => 'Gedung Siola Lt. 3, Jl. Tunjungan No. 1, Genteng, Surabaya',
                'status'       => 'published',
                'is_featured'  => 0,
                'officers'     => [(int) $off1['id'], (int) $off2['id']],
                'tickets'      => [
                    ['ticket_name' => 'Community Member', 'description' => 'Akses seluruh sesi meetup, snack, & sticker pack komunitas', 'price' => 50000, 'quota' => 120, 'sold_qty' => 48, 'max_per_order' => 4],
                    ['ticket_name' => 'Supporter Ticket', 'description' => 'Mendukung kas komunitas + t-shirt edisi DevFest Surabaya', 'price' => 140000, 'quota' => 50, 'sold_qty' => 16, 'max_per_order' => 3],
                ],
            ],
            [
                'organizer_id' => (int) $org2['id'],
                'category_id'  => $cats['kegiatan-komunitas'],
                'event_name'   => 'Run for Earth 10K Community Charity Run',
                'slug'         => 'run-for-earth-10k-charity-run',
                'description'  => "Ajang lari santai dan amal komunitas peduli lingkungan. Setiap tiket yang terjual menyumbangkan penanaman 3 bibit mangrove di pesisir utara Jawa. Termasuk jersey dry-fit, medali finisher, dan refreshment.",
                'poster'       => 'run-for-earth.svg',
                'event_date'   => date('Y-m-d', strtotime('+28 days')),
                'start_time'   => '05:30:00',
                'end_time'     => '10:30:00',
                'venue'        => 'Plaza Timur Gelora Bung Karno',
                'city'         => 'Jakarta',
                'address'      => 'Jl. Pintu Satu Senayan, Gelora, Jakarta Pusat',
                'status'       => 'published',
                'is_featured'  => 0,
                'officers'     => [(int) $off2['id']],
                'tickets'      => [
                    ['ticket_name' => '5K Fun Run', 'description' => 'Race pack, BIB, jersey dry-fit, medali finisher & donasi 2 bibit', 'price' => 175000, 'quota' => 200, 'sold_qty' => 63, 'max_per_order' => 5],
                    ['ticket_name' => '10K Challenge', 'description' => 'Race pack lengkap, timing chip, jersey, medali & donasi 3 bibit', 'price' => 250000, 'quota' => 150, 'sold_qty' => 47, 'max_per_order' => 4],
                ],
            ],
        ];

        foreach ($eventsData as $ev) {
            $existing = $this->db->table('events')->where('slug', $ev['slug'])->get()->getRowArray();
            if ($existing) {
                continue;
            }

            $tickets  = $ev['tickets'];
            $officers = $ev['officers'];
            unset($ev['tickets'], $ev['officers']);

            $ev['created_at'] = $now;
            $ev['updated_at'] = $now;

            $this->db->table('events')->insert($ev);
            $eventId = (int) $this->db->insertID();

            foreach ($tickets as $t) {
                $this->db->table('ticket_categories')->insert([
                    'event_id'      => $eventId,
                    'ticket_name'   => $t['ticket_name'],
                    'description'   => $t['description'],
                    'price'         => $t['price'],
                    'quota'         => $t['quota'],
                    'reserved_qty'  => 0,
                    'sold_qty'      => $t['sold_qty'],
                    'max_per_order' => $t['max_per_order'],
                    'sale_start'    => $saleStart,
                    'sale_end'      => $saleEnd,
                    'status'        => 'active',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }

            foreach ($officers as $officerId) {
                $this->db->table('event_officers')->insert([
                    'event_id'    => $eventId,
                    'officer_id'  => $officerId,
                    'assigned_at' => $now,
                ]);
            }
        }
    }
}
