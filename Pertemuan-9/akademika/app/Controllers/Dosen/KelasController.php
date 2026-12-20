<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\KelasModel;

class KelasController extends BaseController
{
    public function index()
    {
        $dosenModel = new DosenModel();
        $dosen      = $dosenModel->findByUserId((int) $this->session->get('user_id'));

        if (! $dosen) {
            return redirect()->to('/logout')->with('error', 'Profil dosen tidak ditemukan.');
        }

        $kelasModel = new KelasModel();

        return view('dosen/kelas/index', [
            'title'      => 'Kelas Diampu',
            'activeMenu' => 'kelas',
            'dosen'      => $dosen,
            'kelasList'  => $kelasModel->getAllWithDetails((int) $dosen['id']),
        ]);
    }
}
