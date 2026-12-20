<?php

namespace App\Models;

use CodeIgniter\Model;

class KrsDetailModel extends Model
{
    protected $table            = 'krs_detail';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'mahasiswa_id',
        'kelas_id',
        'semester_ambil',
        'nilai_angka',
        'nilai_huruf',
        'bobot',
    ];

    /**
     * Konversi nilai angka (0-100) ke nilai huruf dan bobot (0.00 - 4.00).
     *
     * @return array{huruf: string, bobot: float}
     */
    public static function konversiNilai(float $nilai): array
    {
        if ($nilai >= 86) {
            return ['huruf' => 'A', 'bobot' => 4.00];
        }
        if ($nilai >= 76) {
            return ['huruf' => 'AB', 'bobot' => 3.50];
        }
        if ($nilai >= 66) {
            return ['huruf' => 'B', 'bobot' => 3.00];
        }
        if ($nilai >= 61) {
            return ['huruf' => 'BC', 'bobot' => 2.50];
        }
        if ($nilai >= 56) {
            return ['huruf' => 'C', 'bobot' => 2.00];
        }
        if ($nilai >= 41) {
            return ['huruf' => 'D', 'bobot' => 1.00];
        }

        return ['huruf' => 'E', 'bobot' => 0.00];
    }

    public function getByMahasiswa(int $mahasiswaId, ?int $semester = null): array
    {
        $builder = $this->select(
            'krs_detail.*, kelas.nama_kelas, kelas.tahun_ajaran, kelas.jadwal, kelas.ruangan, kelas.kuota, '
            . 'mata_kuliah.kode_mk, mata_kuliah.nama_mk, mata_kuliah.sks, dosen.nama AS nama_dosen'
        )
            ->join('kelas', 'kelas.id = krs_detail.kelas_id')
            ->join('mata_kuliah', 'mata_kuliah.id = kelas.mata_kuliah_id')
            ->join('dosen', 'dosen.id = kelas.dosen_id')
            ->where('krs_detail.mahasiswa_id', $mahasiswaId)
            ->orderBy('krs_detail.semester_ambil', 'ASC')
            ->orderBy('mata_kuliah.kode_mk', 'ASC');

        if ($semester !== null) {
            $builder->where('krs_detail.semester_ambil', $semester);
        }

        return $builder->findAll();
    }

    public function getByKelas(int $kelasId): array
    {
        return $this->select(
            'krs_detail.*, mahasiswa.nrp, mahasiswa.nama AS nama_mahasiswa, mahasiswa.angkatan, program_studi.nama_prodi'
        )
            ->join('mahasiswa', 'mahasiswa.id = krs_detail.mahasiswa_id')
            ->join('program_studi', 'program_studi.id = mahasiswa.prodi_id')
            ->where('krs_detail.kelas_id', $kelasId)
            ->orderBy('mahasiswa.nrp', 'ASC')
            ->findAll();
    }

    public function getTotalSksSemester(int $mahasiswaId, int $semester): int
    {
        $row = $this->selectSum('mata_kuliah.sks', 'total_sks')
            ->join('kelas', 'kelas.id = krs_detail.kelas_id')
            ->join('mata_kuliah', 'mata_kuliah.id = kelas.mata_kuliah_id')
            ->where('krs_detail.mahasiswa_id', $mahasiswaId)
            ->where('krs_detail.semester_ambil', $semester)
            ->first();

        return (int) ($row['total_sks'] ?? 0);
    }

    public function hitungIps(int $mahasiswaId, int $semester): float
    {
        $rows = $this->select('krs_detail.bobot, mata_kuliah.sks')
            ->join('kelas', 'kelas.id = krs_detail.kelas_id')
            ->join('mata_kuliah', 'mata_kuliah.id = kelas.mata_kuliah_id')
            ->where('krs_detail.mahasiswa_id', $mahasiswaId)
            ->where('krs_detail.semester_ambil', $semester)
            ->where('krs_detail.bobot IS NOT NULL', null, false)
            ->findAll();

        $totalBobotSks = 0.0;
        $totalSks      = 0;

        foreach ($rows as $row) {
            $sks = (int) $row['sks'];
            $totalBobotSks += ((float) $row['bobot']) * $sks;
            $totalSks += $sks;
        }

        return $totalSks > 0 ? round($totalBobotSks / $totalSks, 2) : 0.00;
    }

    public function hitungIpk(int $mahasiswaId): float
    {
        $rows = $this->select('krs_detail.bobot, mata_kuliah.sks')
            ->join('kelas', 'kelas.id = krs_detail.kelas_id')
            ->join('mata_kuliah', 'mata_kuliah.id = kelas.mata_kuliah_id')
            ->where('krs_detail.mahasiswa_id', $mahasiswaId)
            ->where('krs_detail.bobot IS NOT NULL', null, false)
            ->findAll();

        $totalBobotSks = 0.0;
        $totalSks      = 0;

        foreach ($rows as $row) {
            $sks = (int) $row['sks'];
            $totalBobotSks += ((float) $row['bobot']) * $sks;
            $totalSks += $sks;
        }

        return $totalSks > 0 ? round($totalBobotSks / $totalSks, 2) : 0.00;
    }

    public function getTotalSksLulus(int $mahasiswaId): int
    {
        $row = $this->selectSum('mata_kuliah.sks', 'total_sks')
            ->join('kelas', 'kelas.id = krs_detail.kelas_id')
            ->join('mata_kuliah', 'mata_kuliah.id = kelas.mata_kuliah_id')
            ->where('krs_detail.mahasiswa_id', $mahasiswaId)
            ->where('krs_detail.bobot IS NOT NULL', null, false)
            ->where('krs_detail.bobot >=', 1.00)
            ->first();

        return (int) ($row['total_sks'] ?? 0);
    }
}
