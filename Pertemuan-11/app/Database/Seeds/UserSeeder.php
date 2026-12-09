<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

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
    }
}
