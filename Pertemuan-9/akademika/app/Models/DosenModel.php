<?php

namespace App\Models;

use CodeIgniter\Model;

class DosenModel extends Model
{
    protected $table            = 'dosen';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'user_id',
        'prodi_id',
        'nip',
        'nama',
    ];

    public function getAllWithRelations(): array
    {
        return $this->select('dosen.*, users.email, program_studi.kode_prodi, program_studi.nama_prodi')
            ->join('users', 'users.id = dosen.user_id')
            ->join('program_studi', 'program_studi.id = dosen.prodi_id')
            ->orderBy('dosen.nama', 'ASC')
            ->findAll();
    }

    public function findWithRelations(int $id): ?array
    {
        return $this->select('dosen.*, users.email, program_studi.kode_prodi, program_studi.nama_prodi')
            ->join('users', 'users.id = dosen.user_id')
            ->join('program_studi', 'program_studi.id = dosen.prodi_id')
            ->where('dosen.id', $id)
            ->first();
    }

    public function findByUserId(int $userId): ?array
    {
        return $this->select('dosen.*, users.email, program_studi.kode_prodi, program_studi.nama_prodi, program_studi.fakultas')
            ->join('users', 'users.id = dosen.user_id')
            ->join('program_studi', 'program_studi.id = dosen.prodi_id')
            ->where('dosen.user_id', $userId)
            ->first();
    }
}
