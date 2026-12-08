<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now   = date('Y-m-d H:i:s');
        $roles = [];
        foreach ($this->db->table('roles')->get()->getResultArray() as $r) {
            $roles[$r['role_name']] = (int) $r['id'];
        }

        $users = [
            [
                'role_id'    => $roles['admin'],
                'name'       => 'Super Admin TIKETIN',
                'email'      => 'admin@tiketin.local',
                'password'   => password_hash('admin1234', PASSWORD_DEFAULT),
                'phone'      => '081130001001',
                'status'     => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'role_id'    => $roles['organizer'],
                'name'       => 'Nusantara Event Studio',
                'email'      => 'organizer@tiketin.local',
                'password'   => password_hash('organizer1234', PASSWORD_DEFAULT),
                'phone'      => '081230002001',
                'status'     => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'role_id'    => $roles['organizer'],
                'name'       => 'Kreasi Kampus & Komunitas ID',
                'email'      => 'organizer2@tiketin.local',
                'password'   => password_hash('organizer1234', PASSWORD_DEFAULT),
                'phone'      => '081230002002',
                'status'     => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'role_id'    => $roles['officer'],
                'name'       => 'Willy Marcelius (Gate Officer)',
                'email'      => 'officer@tiketin.local',
                'password'   => password_hash('officer1234', PASSWORD_DEFAULT),
                'phone'      => '081330003001',
                'status'     => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'role_id'    => $roles['officer'],
                'name'       => 'Mario Napitupulu (Gate Officer)',
                'email'      => 'officer2@tiketin.local',
                'password'   => password_hash('officer1234', PASSWORD_DEFAULT),
                'phone'      => '081330003002',
                'status'     => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'role_id'    => $roles['customer'],
                'name'       => 'Rennard Filbert Tanjaya',
                'email'      => 'rennard@tiketin.local',
                'password'   => password_hash('customer1234', PASSWORD_DEFAULT),
                'phone'      => '081530004001',
                'status'     => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'role_id'    => $roles['customer'],
                'name'       => 'Nathanael Oliver Amadhika Yuswana',
                'email'      => 'nathan@tiketin.local',
                'password'   => password_hash('customer1234', PASSWORD_DEFAULT),
                'phone'      => '081530004002',
                'status'     => 'active',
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
    }
}
