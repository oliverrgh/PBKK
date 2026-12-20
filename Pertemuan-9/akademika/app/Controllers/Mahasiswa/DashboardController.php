<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\KrsDetailModel;
use App\Models\MahasiswaModel;

class DashboardController extends BaseController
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
        $smtAktif  = (int) $mahasiswa['semester_aktif'];

        $krsAktif  = $krsModel->getByMahasiswa($mhsId, $smtAktif);
        $sksAktif  = $krsModel->getTotalSksSemester($mhsId, $smtAktif);
        $ipk       = $krsModel->hitungIpk($mhsId);
        $ipsAktif  = $krsModel->hitungIps($mhsId, $smtAktif);
        $sksLulus  = $krsModel->getTotalSksLulus($mhsId);

        return view('mahasiswa/dashboard', [
            'title'      => 'Dashboard Mahasiswa',
            'activeMenu' => 'dashboard',
            'mahasiswa'  => $mahasiswa,
            'krsAktif'   => $krsAktif,
            'sksAktif'   => $sksAktif,
            'ipk'        => $ipk,
            'ipsAktif'   => $ipsAktif,
            'sksLulus'   => $sksLulus,
        ]);
    }
}
