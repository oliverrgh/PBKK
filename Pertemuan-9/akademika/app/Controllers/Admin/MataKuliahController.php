<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MataKuliahModel;
use App\Models\ProdiModel;
use CodeIgniter\HTTP\RedirectResponse;

class MataKuliahController extends BaseController
{
    private MataKuliahModel $mkModel;
    private ProdiModel $prodiModel;

    public function __construct()
    {
        $this->mkModel    = new MataKuliahModel();
        $this->prodiModel = new ProdiModel();
    }

    public function index(): string
    {
        return view('admin/matkul/index', [
            'title'      => 'Mata Kuliah',
            'activeMenu' => 'matkul',
            'matkulList' => $this->mkModel->getAllWithProdi(),
        ]);
    }

    public function create(): string
    {
        return view('admin/matkul/form', [
            'title'      => 'Tambah Mata Kuliah',
            'activeMenu' => 'matkul',
            'matkul'     => null,
            'prodiList'  => $this->prodiModel->orderBy('nama_prodi', 'ASC')->findAll(),
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'prodi_id' => 'required|is_natural_no_zero',
            'kode_mk'  => 'required|max_length[20]|is_unique[mata_kuliah.kode_mk]',
            'nama_mk'  => 'required|max_length[150]',
            'sks'      => 'required|integer|greater_than[0]|less_than_equal_to[6]',
            'semester' => 'required|integer|greater_than[0]|less_than_equal_to[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->mkModel->insert([
            'prodi_id' => (int) $this->request->getPost('prodi_id'),
            'kode_mk'  => strtoupper(trim((string) $this->request->getPost('kode_mk'))),
            'nama_mk'  => trim((string) $this->request->getPost('nama_mk')),
            'sks'      => (int) $this->request->getPost('sks'),
            'semester' => (int) $this->request->getPost('semester'),
        ]);

        return redirect()->to('/admin/matkul')->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $matkul = $this->mkModel->find($id);
        if (! $matkul) {
            return redirect()->to('/admin/matkul')->with('error', 'Mata kuliah tidak ditemukan.');
        }

        return view('admin/matkul/form', [
            'title'      => 'Edit Mata Kuliah',
            'activeMenu' => 'matkul',
            'matkul'     => $matkul,
            'prodiList'  => $this->prodiModel->orderBy('nama_prodi', 'ASC')->findAll(),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $matkul = $this->mkModel->find($id);
        if (! $matkul) {
            return redirect()->to('/admin/matkul')->with('error', 'Mata kuliah tidak ditemukan.');
        }

        $rules = [
            'prodi_id' => 'required|is_natural_no_zero',
            'kode_mk'  => "required|max_length[20]|is_unique[mata_kuliah.kode_mk,id,{$id}]",
            'nama_mk'  => 'required|max_length[150]',
            'sks'      => 'required|integer|greater_than[0]|less_than_equal_to[6]',
            'semester' => 'required|integer|greater_than[0]|less_than_equal_to[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->mkModel->update($id, [
            'prodi_id' => (int) $this->request->getPost('prodi_id'),
            'kode_mk'  => strtoupper(trim((string) $this->request->getPost('kode_mk'))),
            'nama_mk'  => trim((string) $this->request->getPost('nama_mk')),
            'sks'      => (int) $this->request->getPost('sks'),
            'semester' => (int) $this->request->getPost('semester'),
        ]);

        return redirect()->to('/admin/matkul')->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $this->mkModel->delete($id);

        return redirect()->to('/admin/matkul')->with('success', 'Mata kuliah berhasil dihapus.');
    }
}
