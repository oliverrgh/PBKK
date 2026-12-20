<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\ProdiModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class DosenController extends BaseController
{
    private DosenModel $dosenModel;
    private ProdiModel $prodiModel;
    private UserModel $userModel;

    public function __construct()
    {
        $this->dosenModel = new DosenModel();
        $this->prodiModel = new ProdiModel();
        $this->userModel  = new UserModel();
    }

    public function index(): string
    {
        return view('admin/dosen/index', [
            'title'      => 'Data Dosen',
            'activeMenu' => 'dosen',
            'dosenList'  => $this->dosenModel->getAllWithRelations(),
        ]);
    }

    public function create(): string
    {
        return view('admin/dosen/form', [
            'title'      => 'Tambah Dosen',
            'activeMenu' => 'dosen',
            'dosen'      => null,
            'prodiList'  => $this->prodiModel->orderBy('nama_prodi', 'ASC')->findAll(),
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'nip'      => 'required|max_length[30]|is_unique[dosen.nip]',
            'nama'     => 'required|max_length[120]',
            'prodi_id' => 'required|is_natural_no_zero',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $db->transStart();

        $nama = trim((string) $this->request->getPost('nama'));

        $userId = $this->userModel->insert([
            'name'     => $nama,
            'email'    => trim((string) $this->request->getPost('email')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'dosen',
        ], true);

        $this->dosenModel->insert([
            'user_id'  => $userId,
            'prodi_id' => (int) $this->request->getPost('prodi_id'),
            'nip'      => trim((string) $this->request->getPost('nip')),
            'nama'     => $nama,
        ]);

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data dosen.');
        }

        return redirect()->to('/admin/dosen')->with('success', 'Data dosen dan akun login berhasil dibuat.');
    }

    public function edit(int $id)
    {
        $dosen = $this->dosenModel->findWithRelations($id);
        if (! $dosen) {
            return redirect()->to('/admin/dosen')->with('error', 'Data dosen tidak ditemukan.');
        }

        return view('admin/dosen/form', [
            'title'      => 'Edit Dosen',
            'activeMenu' => 'dosen',
            'dosen'      => $dosen,
            'prodiList'  => $this->prodiModel->orderBy('nama_prodi', 'ASC')->findAll(),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $dosen = $this->dosenModel->find($id);
        if (! $dosen) {
            return redirect()->to('/admin/dosen')->with('error', 'Data dosen tidak ditemukan.');
        }

        $userId = (int) $dosen['user_id'];

        $rules = [
            'nip'      => "required|max_length[30]|is_unique[dosen.nip,id,{$id}]",
            'nama'     => 'required|max_length[120]',
            'prodi_id' => 'required|is_natural_no_zero',
            'email'    => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'password' => 'permit_empty|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nama = trim((string) $this->request->getPost('nama'));

        $db = db_connect();
        $db->transStart();

        $userUpdate = [
            'name'  => $nama,
            'email' => trim((string) $this->request->getPost('email')),
        ];

        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            $userUpdate['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $this->userModel->update($userId, $userUpdate);

        $this->dosenModel->update($id, [
            'prodi_id' => (int) $this->request->getPost('prodi_id'),
            'nip'      => trim((string) $this->request->getPost('nip')),
            'nama'     => $nama,
        ]);

        $db->transComplete();

        return redirect()->to('/admin/dosen')->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $dosen = $this->dosenModel->find($id);
        if (! $dosen) {
            return redirect()->to('/admin/dosen')->with('error', 'Data dosen tidak ditemukan.');
        }

        try {
            $this->userModel->delete((int) $dosen['user_id']);

            return redirect()->to('/admin/dosen')->with('success', 'Data dosen berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/admin/dosen')->with('error', 'Dosen tidak dapat dihapus karena masih mengampu kelas aktif.');
        }
    }
}
