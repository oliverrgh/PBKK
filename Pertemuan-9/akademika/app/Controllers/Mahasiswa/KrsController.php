<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\KelasModel;
use App\Models\KrsDetailModel;
use App\Models\MahasiswaModel;
use CodeIgniter\HTTP\RedirectResponse;

class KrsController extends BaseController
{
    public function index()
    {
        $mhsModel  = new MahasiswaModel();
        $mahasiswa = $mhsModel->findByUserId((int) $this->session->get('user_id'));

        if (! $mahasiswa) {
            return redirect()->to('/logout')->with('error', 'Profil mahasiswa tidak ditemukan.');
        }

        $kelasModel = new KelasModel();
        $krsModel   = new KrsDetailModel();

        $mhsId    = (int) $mahasiswa['id'];
        $smtAktif = (int) $mahasiswa['semester_aktif'];

        $krsAktif      = $krsModel->getByMahasiswa($mhsId, $smtAktif);
        $semuaKrs      = $krsModel->getByMahasiswa($mhsId);
        $takenKelasIds = array_map(static fn ($row) => (int) $row['kelas_id'], $semuaKrs);
        $sksAktif      = $krsModel->getTotalSksSemester($mhsId, $smtAktif);

        return view('mahasiswa/krs/index', [
            'title'         => 'Pengisian KRS',
            'activeMenu'    => 'krs',
            'mahasiswa'     => $mahasiswa,
            'krsAktif'      => $krsAktif,
            'sksAktif'      => $sksAktif,
            'kelasTersedia' => $kelasModel->getAllWithDetails(),
            'takenKelasIds' => $takenKelasIds,
        ]);
    }

    public function ambil(): RedirectResponse
    {
        $mhsModel  = new MahasiswaModel();
        $mahasiswa = $mhsModel->findByUserId((int) $this->session->get('user_id'));

        if (! $mahasiswa) {
            return redirect()->to('/logout')->with('error', 'Profil mahasiswa tidak ditemukan.');
        }

        $kelasId = (int) $this->request->getPost('kelas_id');
        if ($kelasId <= 0) {
            return redirect()->to('/mahasiswa/krs')->with('error', 'Kelas tidak valid.');
        }

        $kelasModel = new KelasModel();
        $kelas      = $kelasModel->findWithDetails($kelasId);

        if (! $kelas) {
            return redirect()->to('/mahasiswa/krs')->with('error', 'Kelas tidak ditemukan.');
        }

        $krsModel = new KrsDetailModel();
        $mhsId    = (int) $mahasiswa['id'];
        $smtAktif = (int) $mahasiswa['semester_aktif'];

        // 1. Cek duplikasi kelas
        $existing = $krsModel
            ->where('mahasiswa_id', $mhsId)
            ->where('kelas_id', $kelasId)
            ->first();

        if ($existing) {
            return redirect()->to('/mahasiswa/krs')->with('error', 'Anda sudah mengambil kelas ' . $kelas['nama_kelas'] . '.');
        }

        // 2. Cek kuota kelas
        $terisi = $kelasModel->getEnrolledCount($kelasId);
        if ($terisi >= (int) $kelas['kuota']) {
            return redirect()->to('/mahasiswa/krs')->with('error', 'Kuota kelas ' . $kelas['nama_kelas'] . ' sudah penuh.');
        }

        // 3. Cek batas SKS semester aktif
        $sksAktif = $krsModel->getTotalSksSemester($mhsId, $smtAktif);
        $sksBaru  = (int) $kelas['sks'];
        $batasSks = (int) $mahasiswa['batas_sks'];

        if (($sksAktif + $sksBaru) > $batasSks) {
            return redirect()->to('/mahasiswa/krs')->with(
                'error',
                "Total SKS melebihi batas ({$batasSks} SKS). Saat ini terambil {$sksAktif} SKS, ditambah {$sksBaru} SKS."
            );
        }

        $krsModel->insert([
            'mahasiswa_id'   => $mhsId,
            'kelas_id'       => $kelasId,
            'semester_ambil' => $smtAktif,
            'nilai_angka'    => null,
            'nilai_huruf'    => null,
            'bobot'          => null,
        ]);

        return redirect()->to('/mahasiswa/krs')->with('success', 'Berhasil mengambil kelas ' . $kelas['nama_mk'] . ' (' . $kelas['nama_kelas'] . ').');
    }

    public function drop(int $krsId): RedirectResponse
    {
        $mhsModel  = new MahasiswaModel();
        $mahasiswa = $mhsModel->findByUserId((int) $this->session->get('user_id'));

        if (! $mahasiswa) {
            return redirect()->to('/logout')->with('error', 'Profil mahasiswa tidak ditemukan.');
        }

        $krsModel = new KrsDetailModel();
        $krs      = $krsModel
            ->where('id', $krsId)
            ->where('mahasiswa_id', (int) $mahasiswa['id'])
            ->first();

        if (! $krs) {
            return redirect()->to('/mahasiswa/krs')->with('error', 'Data KRS tidak ditemukan.');
        }

        if ($krs['nilai_angka'] !== null || $krs['nilai_huruf'] !== null) {
            return redirect()->to('/mahasiswa/krs')->with('error', 'Mata kuliah yang sudah dinilai tidak dapat di-drop.');
        }

        $krsModel->delete($krsId);

        return redirect()->to('/mahasiswa/krs')->with('success', 'Mata kuliah berhasil di-drop dari KRS.');
    }
}
