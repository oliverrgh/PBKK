<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\KrsDetailModel;
use App\Models\MahasiswaModel;

class PerwalianController extends BaseController
{
    public function index()
    {
        $dosenModel = new DosenModel();
        $dosen      = $dosenModel->findByUserId((int) $this->session->get('user_id'));

        if (! $dosen) {
            return redirect()->to('/logout')->with('error', 'Profil dosen tidak ditemukan.');
        }

        $mhsModel = new MahasiswaModel();
        $krsModel = new KrsDetailModel();

        $waliList = $mhsModel->getByDosenWali((int) $dosen['id']);
        foreach ($waliList as &$mhs) {
            $mhsId            = (int) $mhs['id'];
            $mhs['sks_aktif'] = $krsModel->getTotalSksSemester($mhsId, (int) $mhs['semester_aktif']);
            $mhs['ipk']       = $krsModel->hitungIpk($mhsId);
            $mhs['sks_lulus'] = $krsModel->getTotalSksLulus($mhsId);
        }
        unset($mhs);

        return view('dosen/perwalian/index', [
            'title'      => 'Mahasiswa Perwalian',
            'activeMenu' => 'perwalian',
            'dosen'      => $dosen,
            'waliList'   => $waliList,
        ]);
    }
}
