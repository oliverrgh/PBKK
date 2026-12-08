<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $now   = date('Y-m-d H:i:s');
        $roles = [
            [
                'role_name'    => 'admin',
                'display_name' => 'Super Admin',
                'description'  => 'Akses penuh terhadap pengguna, acara, transaksi, konfigurasi, dan laporan.',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'role_name'    => 'organizer',
                'display_name' => 'Event Organizer',
                'description'  => 'Mengelola acara, kategori tiket, kuota, peserta, dan laporan acara miliknya.',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'role_name'    => 'officer',
                'display_name' => 'Ticket Officer',
                'description'  => 'Memindai QR Code, memvalidasi tiket, dan memeriksa status kehadiran.',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'role_name'    => 'customer',
                'display_name' => 'Customer',
                'description'  => 'Mencari acara, memesan tiket, membayar, mengunduh e-ticket, dan melihat riwayat.',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];

        foreach ($roles as $role) {
            $exists = $this->db->table('roles')->where('role_name', $role['role_name'])->get()->getRowArray();
            if (! $exists) {
                $this->db->table('roles')->insert($role);
            }
        }
    }
}
