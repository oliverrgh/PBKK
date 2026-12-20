<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\KelasModel;
use App\Models\KrsDetailModel;
use App\Models\MahasiswaModel;
use App\Models\MataKuliahModel;
use App\Models\ProdiModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $prodiModel  = new ProdiModel();
        $dosenModel  = new DosenModel();
        $mhsModel    = new MahasiswaModel();
        $mkModel     = new MataKuliahModel();
        $kelasModel  = new KelasModel();
        $krsModel    = new KrsDetailModel();

        return view('admin/dashboard', [
            'title'         => 'Dashboard Admin',
            'activeMenu'    => 'dashboard',
            'totalProdi'    => $prodiModel->countAllResults(),
            'totalDosen'    => $dosenModel->countAllResults(),
            'totalMhs'      => $mhsModel->countAllResults(),
            'totalMk'       => $mkModel->countAllResults(),
            'totalKelas'    => $kelasModel->countAllResults(),
            'totalKrs'      => $krsModel->countAllResults(),
            'recentKelas'   => array_slice($kelasModel->getAllWithDetails(), 0, 6),
        ]);
    }
}
