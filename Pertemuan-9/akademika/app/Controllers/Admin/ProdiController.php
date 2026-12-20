<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProdiModel;
use CodeIgniter\HTTP\RedirectResponse;

class ProdiController extends BaseController
{
    private ProdiModel $prodiModel;

    public function __construct()
    {
        $this->prodiModel = new ProdiModel();
    }

    public function index(): string
    {
        return view('admin/prodi/index', [
            'title'      => 'Program Studi',
            'activeMenu' => 'prodi',
            'prodiList'  => $this->prodiModel->orderBy('kode_prodi', 'ASC')->findAll(),
        ]);
    }

    public function create(): string
    {
        return view('admin/prodi/form', [
            'title'      => 'Tambah Program Studi',
            'activeMenu' => 'prodi',
            'prodi'      => null,
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'kode_prodi' => 'required|max_length[20]|is_unique[program_studi.kode_prodi]',
            'nama_prodi' => 'required|max_length[120]',
            'fakultas'   => 'required|max_length[120]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->prodiModel->insert([
            'kode_prodi' => strtoupper(trim((string) $this->request->getPost('kode_prodi'))),
            'nama_prodi' => trim((string) $this->request->getPost('nama_prodi')),
            'fakultas'   => trim((string) $this->request->getPost('fakultas')),
        ]);

        return redirect()->to('/admin/prodi')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $prodi = $this->prodiModel->find($id);
        if (! $prodi) {
            return redirect()->to('/admin/prodi')->with('error', 'Program studi tidak ditemukan.');
        }

        return view('admin/prodi/form', [
            'title'      => 'Edit Program Studi',
            'activeMenu' => 'prodi',
            'prodi'      => $prodi,
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $prodi = $this->prodiModel->find($id);
        if (! $prodi) {
            return redirect()->to('/admin/prodi')->with('error', 'Program studi tidak ditemukan.');
        }

        $rules = [
            'kode_prodi' => "required|max_length[20]|is_unique[program_studi.kode_prodi,id,{$id}]",
            'nama_prodi' => 'required|max_length[120]',
            'fakultas'   => 'required|max_length[120]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->prodiModel->update($id, [
            'kode_prodi' => strtoupper(trim((string) $this->request->getPost('kode_prodi'))),
            'nama_prodi' => trim((string) $this->request->getPost('nama_prodi')),
            'fakultas'   => trim((string) $this->request->getPost('fakultas')),
        ]);

        return redirect()->to('/admin/prodi')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        try {
            $this->prodiModel->delete($id);

            return redirect()->to('/admin/prodi')->with('success', 'Program studi berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/admin/prodi')->with('error', 'Program studi tidak dapat dihapus karena masih digunakan oleh dosen atau mahasiswa.');
        }
    }
}
