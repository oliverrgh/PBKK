<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        // 1. Program Studi
        $this->db->table('program_studi')->insertBatch([
            [
                'kode_prodi' => 'IF',
                'nama_prodi' => 'Teknik Informatika',
                'fakultas'   => 'Fakultas Teknologi Elektro dan Informatika Cerdas',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_prodi' => 'SI',
                'nama_prodi' => 'Sistem Informasi',
                'fakultas'   => 'Fakultas Teknologi Elektro dan Informatika Cerdas',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $prodiIf = $this->db->table('program_studi')->where('kode_prodi', 'IF')->get()->getRowArray();
        $prodiSi = $this->db->table('program_studi')->where('kode_prodi', 'SI')->get()->getRowArray();

        // 2. Users (Admin, 2 Dosen, 2 Mahasiswa)
        $this->db->table('users')->insertBatch([
            [
                'name'       => 'Administrator Akademika',
                'email'      => 'admin@akademika.test',
                'password'   => password_hash('admin1234', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Dr. Hendra Wijaya, S.Kom., M.T.',
                'email'      => 'dosen1@akademika.test',
                'password'   => password_hash('dosen1234', PASSWORD_DEFAULT),
                'role'       => 'dosen',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Siti Rahmawati, S.T., M.Sc.',
                'email'      => 'dosen2@akademika.test',
                'password'   => password_hash('dosen1234', PASSWORD_DEFAULT),
                'role'       => 'dosen',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Nadia Kusuma',
                'email'      => 'mhs1@akademika.test',
                'password'   => password_hash('mahasiswa1234', PASSWORD_DEFAULT),
                'role'       => 'mahasiswa',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Raka Mahendra',
                'email'      => 'mhs2@akademika.test',
                'password'   => password_hash('mahasiswa1234', PASSWORD_DEFAULT),
                'role'       => 'mahasiswa',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $uDosen1 = $this->db->table('users')->where('email', 'dosen1@akademika.test')->get()->getRowArray();
        $uDosen2 = $this->db->table('users')->where('email', 'dosen2@akademika.test')->get()->getRowArray();
        $uMhs1   = $this->db->table('users')->where('email', 'mhs1@akademika.test')->get()->getRowArray();
        $uMhs2   = $this->db->table('users')->where('email', 'mhs2@akademika.test')->get()->getRowArray();

        // 3. Dosen
        $this->db->table('dosen')->insertBatch([
            [
                'user_id'    => $uDosen1['id'],
                'prodi_id'   => $prodiIf['id'],
                'nip'        => '198204152008121001',
                'nama'       => 'Dr. Hendra Wijaya, S.Kom., M.T.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id'    => $uDosen2['id'],
                'prodi_id'   => $prodiSi['id'],
                'nip'        => '198709222014042002',
                'nama'       => 'Siti Rahmawati, S.T., M.Sc.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $dosen1 = $this->db->table('dosen')->where('nip', '198204152008121001')->get()->getRowArray();
        $dosen2 = $this->db->table('dosen')->where('nip', '198709222014042002')->get()->getRowArray();

        // 4. Mahasiswa
        $this->db->table('mahasiswa')->insertBatch([
            [
                'user_id'        => $uMhs1['id'],
                'prodi_id'       => $prodiIf['id'],
                'dosen_wali_id'  => $dosen1['id'],
                'nrp'            => '5025241001',
                'nama'           => 'Nadia Kusuma',
                'angkatan'       => 2024,
                'semester_aktif' => 5,
                'batas_sks'      => 24,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'user_id'        => $uMhs2['id'],
                'prodi_id'       => $prodiSi['id'],
                'dosen_wali_id'  => $dosen2['id'],
                'nrp'            => '5025241002',
                'nama'           => 'Raka Mahendra',
                'angkatan'       => 2025,
                'semester_aktif' => 3,
                'batas_sks'      => 24,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ]);

        $mhs1 = $this->db->table('mahasiswa')->where('nrp', '5025241001')->get()->getRowArray();
        $mhs2 = $this->db->table('mahasiswa')->where('nrp', '5025241002')->get()->getRowArray();

        // 5. Mata Kuliah (6 MK)
        $this->db->table('mata_kuliah')->insertBatch([
            [
                'prodi_id'   => $prodiIf['id'],
                'kode_mk'    => 'IF234501',
                'nama_mk'    => 'Pemrograman Berbasis Kerangka Kerja',
                'sks'        => 3,
                'semester'   => 5,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'prodi_id'   => $prodiIf['id'],
                'kode_mk'    => 'IF234502',
                'nama_mk'    => 'Rekayasa Perangkat Lunak',
                'sks'        => 3,
                'semester'   => 5,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'prodi_id'   => $prodiIf['id'],
                'kode_mk'    => 'IF234301',
                'nama_mk'    => 'Struktur Data dan Algoritma',
                'sks'        => 4,
                'semester'   => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'prodi_id'   => $prodiIf['id'],
                'kode_mk'    => 'IF234401',
                'nama_mk'    => 'Sistem Basis Data',
                'sks'        => 3,
                'semester'   => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'prodi_id'   => $prodiSi['id'],
                'kode_mk'    => 'SI234301',
                'nama_mk'    => 'Analisis dan Perancangan Sistem',
                'sks'        => 3,
                'semester'   => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'prodi_id'   => $prodiSi['id'],
                'kode_mk'    => 'SI234302',
                'nama_mk'    => 'Manajemen Proses Bisnis',
                'sks'        => 3,
                'semester'   => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $mkMap = [];
        foreach ($this->db->table('mata_kuliah')->get()->getResultArray() as $mk) {
            $mkMap[$mk['kode_mk']] = $mk['id'];
        }

        // 6. Kelas (6 Kelas)
        $this->db->table('kelas')->insertBatch([
            [
                'mata_kuliah_id' => $mkMap['IF234501'],
                'dosen_id'       => $dosen1['id'],
                'nama_kelas'     => 'PBKK-A',
                'tahun_ajaran'   => '2025/2026 Ganjil',
                'jadwal'         => 'Senin, 08:00 - 10:30',
                'ruangan'        => 'IF-105',
                'kuota'          => 40,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'mata_kuliah_id' => $mkMap['IF234502'],
                'dosen_id'       => $dosen1['id'],
                'nama_kelas'     => 'RPL-A',
                'tahun_ajaran'   => '2025/2026 Ganjil',
                'jadwal'         => 'Rabu, 10:00 - 12:30',
                'ruangan'        => 'IF-108',
                'kuota'          => 35,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'mata_kuliah_id' => $mkMap['IF234301'],
                'dosen_id'       => $dosen1['id'],
                'nama_kelas'     => 'SDA-A',
                'tahun_ajaran'   => '2024/2025 Ganjil',
                'jadwal'         => 'Selasa, 08:00 - 11:20',
                'ruangan'        => 'IF-102',
                'kuota'          => 40,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'mata_kuliah_id' => $mkMap['IF234401'],
                'dosen_id'       => $dosen2['id'],
                'nama_kelas'     => 'SBD-B',
                'tahun_ajaran'   => '2024/2025 Genap',
                'jadwal'         => 'Kamis, 13:00 - 15:30',
                'ruangan'        => 'IF-201',
                'kuota'          => 40,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'mata_kuliah_id' => $mkMap['SI234301'],
                'dosen_id'       => $dosen2['id'],
                'nama_kelas'     => 'APS-A',
                'tahun_ajaran'   => '2025/2026 Ganjil',
                'jadwal'         => 'Selasa, 13:00 - 15:30',
                'ruangan'        => 'SI-204',
                'kuota'          => 35,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'mata_kuliah_id' => $mkMap['SI234302'],
                'dosen_id'       => $dosen2['id'],
                'nama_kelas'     => 'MPB-A',
                'tahun_ajaran'   => '2025/2026 Ganjil',
                'jadwal'         => 'Jumat, 08:00 - 10:30',
                'ruangan'        => 'SI-202',
                'kuota'          => 35,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ]);

        $kelasMap = [];
        foreach ($this->db->table('kelas')->get()->getResultArray() as $kls) {
            $kelasMap[$kls['nama_kelas']] = $kls['id'];
        }

        // 7. Sample KRS + Nilai agar IPK/IPS langsung tampil
        $this->db->table('krs_detail')->insertBatch([
            // Mahasiswa 1 (Nadia Kusuma, Smt aktif 5)
            [
                'mahasiswa_id'   => $mhs1['id'],
                'kelas_id'       => $kelasMap['SDA-A'],
                'semester_ambil' => 3,
                'nilai_angka'    => 88.50,
                'nilai_huruf'    => 'A',
                'bobot'          => 4.00,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'mahasiswa_id'   => $mhs1['id'],
                'kelas_id'       => $kelasMap['SBD-B'],
                'semester_ambil' => 4,
                'nilai_angka'    => 81.00,
                'nilai_huruf'    => 'AB',
                'bobot'          => 3.50,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'mahasiswa_id'   => $mhs1['id'],
                'kelas_id'       => $kelasMap['PBKK-A'],
                'semester_ambil' => 5,
                'nilai_angka'    => 90.00,
                'nilai_huruf'    => 'A',
                'bobot'          => 4.00,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'mahasiswa_id'   => $mhs1['id'],
                'kelas_id'       => $kelasMap['RPL-A'],
                'semester_ambil' => 5,
                'nilai_angka'    => null,
                'nilai_huruf'    => null,
                'bobot'          => null,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],

            // Mahasiswa 2 (Raka Mahendra, Smt aktif 3)
            [
                'mahasiswa_id'   => $mhs2['id'],
                'kelas_id'       => $kelasMap['SBD-B'],
                'semester_ambil' => 2,
                'nilai_angka'    => 78.00,
                'nilai_huruf'    => 'AB',
                'bobot'          => 3.50,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'mahasiswa_id'   => $mhs2['id'],
                'kelas_id'       => $kelasMap['APS-A'],
                'semester_ambil' => 3,
                'nilai_angka'    => 86.00,
                'nilai_huruf'    => 'A',
                'bobot'          => 4.00,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'mahasiswa_id'   => $mhs2['id'],
                'kelas_id'       => $kelasMap['MPB-A'],
                'semester_ambil' => 3,
                'nilai_angka'    => null,
                'nilai_huruf'    => null,
                'bobot'          => null,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ]);
    }
}
