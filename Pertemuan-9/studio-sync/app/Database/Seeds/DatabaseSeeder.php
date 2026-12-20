<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Seed Users (Admin & Customer)
        $users = [
            [
                'name'       => 'Admin StudioSync',
                'email'      => 'admin@studiosync.test',
                'phone'      => '081200000001',
                'password'   => password_hash('admin1234', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Dimas Pratama',
                'email'      => 'user@studiosync.test',
                'phone'      => '081234567890',
                'password'   => password_hash('user1234', PASSWORD_DEFAULT),
                'role'       => 'customer',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        $userBuilder = $this->db->table('users');
        foreach ($users as $user) {
            $exists = $userBuilder->where('email', $user['email'])->get()->getRowArray();
            if (! $exists) {
                $userBuilder->insert($user);
            }
        }

        $customer = $this->db->table('users')
            ->where('email', 'user@studiosync.test')
            ->get()
            ->getRowArray();

        // 2. Seed 5 Music Studios
        $studios = [
            [
                'name'           => 'Studio A — Amber Rehearsal Hall',
                'room_type'      => 'Rehearsal',
                'capacity'       => 8,
                'equipment'      => 'Tama Starclassic Drum Kit (Zildjian A-Custom Cymbals), Marshall JCM900 Half-Stack, Fender Twin Reverb, Ampeg SVT-4 Pro Bass Amp, Yamaha MG16XU Mixer, 3x Shure SM58 Vocal Mics, Korg Kronos 88 Keyboard',
                'price_per_hour' => 95000,
                'description'    => 'Ruang latihan band berkapasitas besar dengan peredam akustik profesional dan pencahayaan hangat. Cocok untuk latihan full band, persiapan konser, maupun jamming bersama teman.',
                'image'          => null,
                'status'         => 'available',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'name'           => 'Studio B — Velvet Compact Rehearsal',
                'room_type'      => 'Rehearsal',
                'capacity'       => 5,
                'equipment'      => 'Pearl Export 5-Piece Drum Kit, Roland JC-120 Guitar Amp, Orange Crush Pro 120, Hartke HD500 Bass Combo, Behringer Xenyx QX1202USB, 2x Shure SM58, Roland Juno-DS61',
                'price_per_hour' => 85000,
                'description'    => 'Ruang rehearsal ringkas dan nyaman dengan respon akustik yang tight. Pilihan ekonomis untuk trio hingga quintet yang ingin berlatih rutin.',
                'image'          => null,
                'status'         => 'available',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'name'           => 'Studio C — Analog Live Recording Suite',
                'room_type'      => 'Recording',
                'capacity'       => 6,
                'equipment'      => 'Universal Audio Apollo x16 Interface, Neve 1073SPX Preamp, Neumann U87 Ai Condenser, Shure SM7B, Royer R-121 Ribbon Mic, Pro Tools HDX & Logic Pro, Focal Twin6 Be Monitors, Isolated Vocal & Drum Booth',
                'price_per_hour' => 250000,
                'description'    => 'Ruang rekaman multi-track dengan control room terpisah dan live room berakustik presisi. Sudah termasuk dukungan sound engineer untuk sesi tracking vokal maupun instrumen live.',
                'image'          => null,
                'status'         => 'available',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'name'           => 'Studio D — Precision Mixing & Mastering Room',
                'room_type'      => 'Mixing',
                'capacity'       => 3,
                'equipment'      => 'Genelec 8351B SAM Coaxial Monitors, Yamaha NS-10M Reference, SSL UF8 DAW Controller, Warm Audio WA-2A Opto Compressor, FabFilter & UAD Complete Plugin Suite, Acoustically Treated Bass Traps',
                'price_per_hour' => 200000,
                'description'    => 'Ruang mixing dan mastering terkalibrasi datar dengan monitoring kelas referensi. Ideal untuk finishing single, EP, film scoring, hingga audio post-production.',
                'image'          => null,
                'status'         => 'available',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'name'           => 'Studio E — Echo Podcast & Voiceover Lounge',
                'room_type'      => 'Podcast',
                'capacity'       => 4,
                'equipment'      => '4x Shure SM7B Broadcast Mics, RØDECaster Pro II Console, 4x Audio-Technica ATH-M50x Headphones, Acoustic Desk & Boom Arms, Sony ZV-E10 Multi-Cam Lighting Rig Ready',
                'price_per_hour' => 120000,
                'description'    => 'Lounge podcast kedap suara dengan tata ruang sofa dan meja broadcast modern. Siap pakai untuk rekaman podcast audio/video, wawancara, audiobook, dan voiceover.',
                'image'          => null,
                'status'         => 'available',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ];

        $studioBuilder = $this->db->table('studios');
        foreach ($studios as $studio) {
            $exists = $studioBuilder->where('name', $studio['name'])->get()->getRowArray();
            if (! $exists) {
                $studioBuilder->insert($studio);
            }
        }

        $seededStudios = $this->db->table('studios')->orderBy('id', 'ASC')->get()->getResultArray();

        // 3. Seed 2 Sample Bookings for Demo Customer
        if ($customer && count($seededStudios) >= 3) {
            $tomorrow    = date('Y-m-d', strtotime('+1 day'));
            $nextTwoDays = date('Y-m-d', strtotime('+2 days'));

            $bookings = [
                [
                    'booking_code'  => 'SS-' . date('Ymd', strtotime('+1 day')) . '-10001',
                    'user_id'       => $customer['id'],
                    'studio_id'     => $seededStudios[0]['id'],
                    'booking_date'  => $tomorrow,
                    'start_time'    => '14:00:00',
                    'end_time'      => '16:00:00',
                    'duration'      => 2,
                    'total_price'   => (int) $seededStudios[0]['price_per_hour'] * 2,
                    'payment_proof' => null,
                    'status'        => 'confirmed',
                    'notes'         => 'Latihan full band untuk persiapan gig akhir pekan. Mohon siapkan 3 mic vokal.',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
                [
                    'booking_code'  => 'SS-' . date('Ymd', strtotime('+2 days')) . '-10002',
                    'user_id'       => $customer['id'],
                    'studio_id'     => $seededStudios[2]['id'],
                    'booking_date'  => $nextTwoDays,
                    'start_time'    => '18:00:00',
                    'end_time'      => '21:00:00',
                    'duration'      => 3,
                    'total_price'   => (int) $seededStudios[2]['price_per_hour'] * 3,
                    'payment_proof' => null,
                    'status'        => 'pending',
                    'notes'         => 'Sesi tracking vokal & gitar akustik untuk demo single.',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
            ];

            $bookingBuilder = $this->db->table('bookings');
            foreach ($bookings as $booking) {
                $exists = $bookingBuilder->where('booking_code', $booking['booking_code'])->get()->getRowArray();
                if (! $exists) {
                    $bookingBuilder->insert($booking);
                }
            }
        }
    }
}
