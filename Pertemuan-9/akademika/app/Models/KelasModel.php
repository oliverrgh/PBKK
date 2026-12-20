<?php

namespace App\Models;

use CodeIgniter\Model;

class KelasModel extends Model
{
    protected $table            = 'kelas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'mata_kuliah_id',
        'dosen_id',
        'nama_kelas',
        'tahun_ajaran',
        'jadwal',
        'ruangan',
        'kuota',
    ];

    public function getAllWithDetails(?int $dosenId = null): array
    {
        $builder = $this->select(
            'kelas.*, mata_kuliah.kode_mk, mata_kuliah.nama_mk, mata_kuliah.sks, mata_kuliah.semester AS semester_mk, '
            . 'program_studi.kode_prodi, program_studi.nama_prodi, dosen.nama AS nama_dosen, dosen.nip AS nip_dosen, '
            . 'COUNT(krs_detail.id) AS terisi'
        )
            ->join('mata_kuliah', 'mata_kuliah.id = kelas.mata_kuliah_id')
            ->join('program_studi', 'program_studi.id = mata_kuliah.prodi_id')
            ->join('dosen', 'dosen.id = kelas.dosen_id')
            ->join('krs_detail', 'krs_detail.kelas_id = kelas.id', 'left')
            ->groupBy('kelas.id')
            ->orderBy('kelas.tahun_ajaran', 'DESC')
            ->orderBy('mata_kuliah.kode_mk', 'ASC');

        if ($dosenId !== null) {
            $builder->where('kelas.dosen_id', $dosenId);
        }

        return $builder->findAll();
    }

    public function findWithDetails(int $id): ?array
    {
        return $this->select(
            'kelas.*, mata_kuliah.kode_mk, mata_kuliah.nama_mk, mata_kuliah.sks, mata_kuliah.semester AS semester_mk, '
            . 'program_studi.kode_prodi, program_studi.nama_prodi, dosen.nama AS nama_dosen, dosen.nip AS nip_dosen, '
            . 'COUNT(krs_detail.id) AS terisi'
        )
            ->join('mata_kuliah', 'mata_kuliah.id = kelas.mata_kuliah_id')
            ->join('program_studi', 'program_studi.id = mata_kuliah.prodi_id')
            ->join('dosen', 'dosen.id = kelas.dosen_id')
            ->join('krs_detail', 'krs_detail.kelas_id = kelas.id', 'left')
            ->where('kelas.id', $id)
            ->groupBy('kelas.id')
            ->first();
    }

    public function getEnrolledCount(int $kelasId): int
    {
        return (int) $this->db->table('krs_detail')
            ->where('kelas_id', $kelasId)
            ->countAllResults();
    }
}
