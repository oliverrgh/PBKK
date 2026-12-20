<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\KrsDetailModel;
use App\Models\MahasiswaModel;

class NilaiController extends BaseController
{
    public function index()
    {
        $mhsModel  = new MahasiswaModel();
        $mahasiswa = $mhsModel->findByUserId((int) $this->session->get('user_id'));

        if (! $mahasiswa) {
            return redirect()->to('/logout')->with('error', 'Profil mahasiswa tidak ditemukan.');
        }

        $krsModel  = new KrsDetailModel();
        $mhsId     = (int) $mahasiswa['id'];
        $allKrs    = $krsModel->getByMahasiswa($mhsId);

        $perSemester = [];
        foreach ($allKrs as $row) {
            $smt = (int) $row['semester_ambil'];
            if (! isset($perSemester[$smt])) {
                $perSemester[$smt] = [
                    'semester'  => $smt,
                    'items'     => [],
                    'total_sks' => 0,
                    'ips'       => $krsModel->hitungIps($mhsId, $smt),
                ];
            }
            $perSemester[$smt]['items'][]   = $row;
            $perSemester[$smt]['total_sks'] += (int) $row['sks'];
        }
        ksort($perSemester);

        return view('mahasiswa/nilai/index', [
            'title'       => 'KHS & Transkrip Nilai',
            'activeMenu'  => 'nilai',
            'mahasiswa'   => $mahasiswa,
            'perSemester' => $perSemester,
            'ipk'         => $krsModel->hitungIpk($mhsId),
            'sksLulus'    => $krsModel->getTotalSksLulus($mhsId),
        ]);
    }

    public function cetakKrs()
    {
        $mhsModel  = new MahasiswaModel();
        $mahasiswa = $mhsModel->findByUserId((int) $this->session->get('user_id'));

        if (! $mahasiswa) {
            return redirect()->to('/logout')->with('error', 'Profil mahasiswa tidak ditemukan.');
        }

        $krsModel = new KrsDetailModel();
        $mhsId    = (int) $mahasiswa['id'];
        $smtAktif = (int) $mahasiswa['semester_aktif'];

        return view('mahasiswa/print/krs', [
            'title'     => 'Cetak KRS - ' . $mahasiswa['nrp'],
            'mahasiswa' => $mahasiswa,
            'krsList'   => $krsModel->getByMahasiswa($mhsId, $smtAktif),
            'totalSks'  => $krsModel->getTotalSksSemester($mhsId, $smtAktif),
        ]);
    }

    public function cetakTranskrip()
    {
        $mhsModel  = new MahasiswaModel();
        $mahasiswa = $mhsModel->findByUserId((int) $this->session->get('user_id'));

        if (! $mahasiswa) {
            return redirect()->to('/logout')->with('error', 'Profil mahasiswa tidak ditemukan.');
        }

        $krsModel = new KrsDetailModel();
        $mhsId    = (int) $mahasiswa['id'];
        $allKrs   = $krsModel->getByMahasiswa($mhsId);

        $graded = array_values(array_filter(
            $allKrs,
            static fn ($row) => $row['nilai_huruf'] !== null && $row['bobot'] !== null
        ));

        return view('mahasiswa/print/transkrip', [
            'title'      => 'Cetak Transkrip - ' . $mahasiswa['nrp'],
            'mahasiswa'  => $mahasiswa,
            'nilaiList'  => $graded,
            'ipk'        => $krsModel->hitungIpk($mhsId),
            'sksLulus'   => $krsModel->getTotalSksLulus($mhsId),
        ]);
    }
}
