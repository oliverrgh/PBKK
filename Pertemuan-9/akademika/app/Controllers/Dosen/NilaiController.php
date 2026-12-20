<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\KelasModel;
use App\Models\KrsDetailModel;
use CodeIgniter\HTTP\RedirectResponse;

class NilaiController extends BaseController
{
    public function edit(int $kelasId)
    {
        $dosenModel = new DosenModel();
        $dosen      = $dosenModel->findByUserId((int) $this->session->get('user_id'));

        if (! $dosen) {
            return redirect()->to('/logout')->with('error', 'Profil dosen tidak ditemukan.');
        }

        $kelasModel = new KelasModel();
        $kelas      = $kelasModel->findWithDetails($kelasId);

        if (! $kelas || (int) $kelas['dosen_id'] !== (int) $dosen['id']) {
            return redirect()->to('/dosen/kelas')->with('error', 'Kelas tidak ditemukan atau bukan wewenang Anda.');
        }

        $krsModel = new KrsDetailModel();

        return view('dosen/nilai/form', [
            'title'       => 'Input Nilai Kelas',
            'activeMenu'  => 'kelas',
            'dosen'       => $dosen,
            'kelas'       => $kelas,
            'pesertaList' => $krsModel->getByKelas($kelasId),
        ]);
    }

    public function update(int $kelasId): RedirectResponse
    {
        $dosenModel = new DosenModel();
        $dosen      = $dosenModel->findByUserId((int) $this->session->get('user_id'));

        if (! $dosen) {
            return redirect()->to('/logout')->with('error', 'Profil dosen tidak ditemukan.');
        }

        $kelasModel = new KelasModel();
        $kelas      = $kelasModel->find($kelasId);

        if (! $kelas || (int) $kelas['dosen_id'] !== (int) $dosen['id']) {
            return redirect()->to('/dosen/kelas')->with('error', 'Kelas tidak ditemukan atau bukan wewenang Anda.');
        }

        $nilaiInput = $this->request->getPost('nilai');
        if (! is_array($nilaiInput)) {
            return redirect()->to('/dosen/nilai/' . $kelasId)->with('error', 'Tidak ada data nilai yang dikirim.');
        }

        $krsModel = new KrsDetailModel();
        $updated  = 0;

        foreach ($nilaiInput as $krsId => $rawNilai) {
            $krsIdInt = (int) $krsId;
            $row      = $krsModel->where('id', $krsIdInt)->where('kelas_id', $kelasId)->first();
            if (! $row) {
                continue;
            }

            $trimmed = trim((string) $rawNilai);
            if ($trimmed === '') {
                $krsModel->update($krsIdInt, [
                    'nilai_angka' => null,
                    'nilai_huruf' => null,
                    'bobot'       => null,
                ]);
                $updated++;
                continue;
            }

            if (! is_numeric($trimmed)) {
                continue;
            }

            $angka = max(0.0, min(100.0, (float) $trimmed));
            $hasil = KrsDetailModel::konversiNilai($angka);

            $krsModel->update($krsIdInt, [
                'nilai_angka' => round($angka, 2),
                'nilai_huruf' => $hasil['huruf'],
                'bobot'       => $hasil['bobot'],
            ]);
            $updated++;
        }

        return redirect()
            ->to('/dosen/nilai/' . $kelasId)
            ->with('success', "Nilai berhasil disimpan untuk {$updated} mahasiswa.");
    }
}
