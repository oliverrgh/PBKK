<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EventCategorySeeder extends Seeder
{
    public function run(): void
    {
        $now        = date('Y-m-d H:i:s');
        $categories = [
            [
                'category_name' => 'Seminar & Workshop',
                'slug'          => 'seminar-workshop',
                'icon'          => 'bi-easel2',
                'description'   => 'Konferensi teknologi, pelatihan praktis, bootcamp, dan seminar profesional bersertifikat.',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'category_name' => 'Konser & Pertunjukan',
                'slug'          => 'konser-pertunjukan',
                'icon'          => 'bi-music-note-beamed',
                'description'   => 'Konser musik live, orkestra simfoni, pertunjukan teater, dan festival musik.',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'category_name' => 'Kegiatan Pendidikan',
                'slug'          => 'kegiatan-pendidikan',
                'icon'          => 'bi-mortarboard',
                'description'   => 'Olimpiade nasional, pameran beasiswa, kuliah umum, dan bursa karier kampus.',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'category_name' => 'Festival & Pameran',
                'slug'          => 'festival-pameran',
                'icon'          => 'bi-stars',
                'description'   => 'Pameran seni digital, festival kuliner nusantara, expo kreatif, dan bazar budaya.',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'category_name' => 'Kegiatan Komunitas',
                'slug'          => 'kegiatan-komunitas',
                'icon'          => 'bi-people',
                'description'   => 'Meetup developer, lari amal, gathering hobi, dan kolaborasi open-source.',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        foreach ($categories as $cat) {
            $exists = $this->db->table('event_categories')->where('slug', $cat['slug'])->get()->getRowArray();
            if (! $exists) {
                $this->db->table('event_categories')->insert($cat);
            }
        }
    }
}
