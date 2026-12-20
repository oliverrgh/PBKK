<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\KelasModel;
use App\Models\KrsDetailModel;
use App\Models\MahasiswaModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $dosenModel = new DosenModel();
        $dosen      = $dosenModel->findByUserId((int) $this->session->get('user_id'));

        if (! $dosen) {
            return redirect()->to('/logout')->with('error', 'Profil dosen tidak ditemukan.');
        }

        $kelasModel = new KelasModel();
        $mhsModel   = new MahasiswaModel();
        $krsModel   = new KrsDetailModel();

        $kelasList = $kelasModel->getAllWithDetails((int) $dosen['id']);
        $waliList  = $mhsModel->getByDosenWali((int) $dosen['id']);

        $totalPeserta    = 0;
        $belumDinilai    = 0;
        foreach ($kelasList as $kelas) {
            $peserta = $krsModel->getByKelas((int) $kelas['id']);
            $totalPeserta += count($peserta);
            foreach ($peserta as $p) {
                if ($p['nilai_angka'] === null) {
                    $belumDinilai++;
                }
            }
        }

        return view('dosen/dashboard', [
            'title'         => 'Dashboard Dosen',
            'activeMenu'    => 'dashboard',
            'dosen'         => $dosen,
            'kelasList'     => $kelasList,
            'totalKelas'    => count($kelasList),
            'totalPeserta'  => $totalPeserta,
            'belumDinilai'  => $belumDinilai,
            'totalWali'     => count($waliList),
        ]);
    }
}
