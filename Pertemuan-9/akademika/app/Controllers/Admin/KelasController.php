<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\KelasModel;
use App\Models\MataKuliahModel;
use CodeIgniter\HTTP\RedirectResponse;

class KelasController extends BaseController
{
    private KelasModel $kelasModel;
    private MataKuliahModel $mkModel;
    private DosenModel $dosenModel;

    public function __construct()
    {
        $this->kelasModel = new KelasModel();
        $this->mkModel    = new MataKuliahModel();
        $this->dosenModel = new DosenModel();
    }

    public function index(): string
    {
        return view('admin/kelas/index', [
            'title'      => 'Jadwal & Kelas',
            'activeMenu' => 'kelas',
            'kelasList'  => $this->kelasModel->getAllWithDetails(),
        ]);
    }

    public function create(): string
    {
        return view('admin/kelas/form', [
            'title'      => 'Tambah Kelas',
            'activeMenu' => 'kelas',
            'kelas'      => null,
            'matkulList' => $this->mkModel->getAllWithProdi(),
            'dosenList'  => $this->dosenModel->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'mata_kuliah_id' => 'required|is_natural_no_zero',
            'dosen_id'       => 'required|is_natural_no_zero',
            'nama_kelas'     => 'required|max_length[30]',
            'tahun_ajaran'   => 'required|max_length[30]',
            'jadwal'         => 'required|max_length[100]',
            'ruangan'        => 'required|max_length[60]',
            'kuota'          => 'required|integer|greater_than[0]|less_than_equal_to[200]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kelasModel->insert([
            'mata_kuliah_id' => (int) $this->request->getPost('mata_kuliah_id'),
            'dosen_id'       => (int) $this->request->getPost('dosen_id'),
            'nama_kelas'     => strtoupper(trim((string) $this->request->getPost('nama_kelas'))),
            'tahun_ajaran'   => trim((string) $this->request->getPost('tahun_ajaran')),
            'jadwal'         => trim((string) $this->request->getPost('jadwal')),
            'ruangan'        => trim((string) $this->request->getPost('ruangan')),
            'kuota'          => (int) $this->request->getPost('kuota'),
        ]);

        return redirect()->to('/admin/kelas')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $kelas = $this->kelasModel->find($id);
        if (! $kelas) {
            return redirect()->to('/admin/kelas')->with('error', 'Kelas tidak ditemukan.');
        }

        return view('admin/kelas/form', [
            'title'      => 'Edit Kelas',
            'activeMenu' => 'kelas',
            'kelas'      => $kelas,
            'matkulList' => $this->mkModel->getAllWithProdi(),
            'dosenList'  => $this->dosenModel->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $kelas = $this->kelasModel->find($id);
        if (! $kelas) {
            return redirect()->to('/admin/kelas')->with('error', 'Kelas tidak ditemukan.');
        }

        $rules = [
            'mata_kuliah_id' => 'required|is_natural_no_zero',
            'dosen_id'       => 'required|is_natural_no_zero',
            'nama_kelas'     => 'required|max_length[30]',
            'tahun_ajaran'   => 'required|max_length[30]',
            'jadwal'         => 'required|max_length[100]',
            'ruangan'        => 'required|max_length[60]',
            'kuota'          => 'required|integer|greater_than[0]|less_than_equal_to[200]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kelasModel->update($id, [
            'mata_kuliah_id' => (int) $this->request->getPost('mata_kuliah_id'),
            'dosen_id'       => (int) $this->request->getPost('dosen_id'),
            'nama_kelas'     => strtoupper(trim((string) $this->request->getPost('nama_kelas'))),
            'tahun_ajaran'   => trim((string) $this->request->getPost('tahun_ajaran')),
            'jadwal'         => trim((string) $this->request->getPost('jadwal')),
            'ruangan'        => trim((string) $this->request->getPost('ruangan')),
            'kuota'          => (int) $this->request->getPost('kuota'),
        ]);

        return redirect()->to('/admin/kelas')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $this->kelasModel->delete($id);

        return redirect()->to('/admin/kelas')->with('success', 'Kelas berhasil dihapus.');
    }
}
