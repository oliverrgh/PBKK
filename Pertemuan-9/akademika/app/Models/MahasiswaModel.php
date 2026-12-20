<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table            = 'mahasiswa';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'user_id',
        'prodi_id',
        'dosen_wali_id',
        'nrp',
        'nama',
        'angkatan',
        'semester_aktif',
        'batas_sks',
    ];

    public function getAllWithRelations(): array
    {
        return $this->select('mahasiswa.*, users.email, program_studi.kode_prodi, program_studi.nama_prodi, dosen.nama AS nama_dosen_wali')
            ->join('users', 'users.id = mahasiswa.user_id')
            ->join('program_studi', 'program_studi.id = mahasiswa.prodi_id')
            ->join('dosen', 'dosen.id = mahasiswa.dosen_wali_id', 'left')
            ->orderBy('mahasiswa.nrp', 'ASC')
            ->findAll();
    }

    public function findWithRelations(int $id): ?array
    {
        return $this->select('mahasiswa.*, users.email, program_studi.kode_prodi, program_studi.nama_prodi, program_studi.fakultas, dosen.nama AS nama_dosen_wali, dosen.nip AS nip_dosen_wali')
            ->join('users', 'users.id = mahasiswa.user_id')
            ->join('program_studi', 'program_studi.id = mahasiswa.prodi_id')
            ->join('dosen', 'dosen.id = mahasiswa.dosen_wali_id', 'left')
            ->where('mahasiswa.id', $id)
            ->first();
    }

    public function findByUserId(int $userId): ?array
    {
        return $this->select('mahasiswa.*, users.email, program_studi.kode_prodi, program_studi.nama_prodi, program_studi.fakultas, dosen.nama AS nama_dosen_wali, dosen.nip AS nip_dosen_wali')
            ->join('users', 'users.id = mahasiswa.user_id')
            ->join('program_studi', 'program_studi.id = mahasiswa.prodi_id')
            ->join('dosen', 'dosen.id = mahasiswa.dosen_wali_id', 'left')
            ->where('mahasiswa.user_id', $userId)
            ->first();
    }

    public function getByDosenWali(int $dosenId): array
    {
        return $this->select('mahasiswa.*, users.email, program_studi.kode_prodi, program_studi.nama_prodi')
            ->join('users', 'users.id = mahasiswa.user_id')
            ->join('program_studi', 'program_studi.id = mahasiswa.prodi_id')
            ->where('mahasiswa.dosen_wali_id', $dosenId)
            ->orderBy('mahasiswa.nrp', 'ASC')
            ->findAll();
    }
}
