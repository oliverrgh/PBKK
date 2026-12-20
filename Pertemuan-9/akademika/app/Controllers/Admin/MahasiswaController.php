<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\MahasiswaModel;
use App\Models\ProdiModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class MahasiswaController extends BaseController
{
    private MahasiswaModel $mhsModel;
    private ProdiModel $prodiModel;
    private DosenModel $dosenModel;
    private UserModel $userModel;

    public function __construct()
    {
        $this->mhsModel   = new MahasiswaModel();
        $this->prodiModel = new ProdiModel();
        $this->dosenModel = new DosenModel();
        $this->userModel  = new UserModel();
    }

    public function index(): string
    {
        return view('admin/mahasiswa/index', [
            'title'         => 'Data Mahasiswa',
            'activeMenu'    => 'mahasiswa',
            'mahasiswaList' => $this->mhsModel->getAllWithRelations(),
        ]);
    }

    public function create(): string
    {
        return view('admin/mahasiswa/form', [
            'title'      => 'Tambah Mahasiswa',
            'activeMenu' => 'mahasiswa',
            'mahasiswa'  => null,
            'prodiList'  => $this->prodiModel->orderBy('nama_prodi', 'ASC')->findAll(),
            'dosenList'  => $this->dosenModel->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'nrp'            => 'required|max_length[30]|is_unique[mahasiswa.nrp]',
            'nama'           => 'required|max_length[120]',
            'prodi_id'       => 'required|is_natural_no_zero',
            'dosen_wali_id'  => 'permit_empty|is_natural_no_zero',
            'angkatan'       => 'required|integer|greater_than[2000]|less_than[2100]',
            'semester_aktif' => 'required|integer|greater_than[0]|less_than_equal_to[14]',
            'batas_sks'      => 'required|integer|greater_than[0]|less_than_equal_to[24]',
            'email'          => 'required|valid_email|is_unique[users.email]',
            'password'       => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nama        = trim((string) $this->request->getPost('nama'));
        $dosenWaliId = $this->request->getPost('dosen_wali_id');

        $db = db_connect();
        $db->transStart();

        $userId = $this->userModel->insert([
            'name'     => $nama,
            'email'    => trim((string) $this->request->getPost('email')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'mahasiswa',
        ], true);

        $this->mhsModel->insert([
            'user_id'        => $userId,
            'prodi_id'       => (int) $this->request->getPost('prodi_id'),
            'dosen_wali_id'  => $dosenWaliId !== '' && $dosenWaliId !== null ? (int) $dosenWaliId : null,
            'nrp'            => trim((string) $this->request->getPost('nrp')),
            'nama'           => $nama,
            'angkatan'       => (int) $this->request->getPost('angkatan'),
            'semester_aktif' => (int) $this->request->getPost('semester_aktif'),
            'batas_sks'      => (int) $this->request->getPost('batas_sks'),
        ]);

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data mahasiswa.');
        }

        return redirect()->to('/admin/mahasiswa')->with('success', 'Data mahasiswa dan akun login berhasil dibuat.');
    }

    public function edit(int $id)
    {
        $mahasiswa = $this->mhsModel->findWithRelations($id);
        if (! $mahasiswa) {
            return redirect()->to('/admin/mahasiswa')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        return view('admin/mahasiswa/form', [
            'title'      => 'Edit Mahasiswa',
            'activeMenu' => 'mahasiswa',
            'mahasiswa'  => $mahasiswa,
            'prodiList'  => $this->prodiModel->orderBy('nama_prodi', 'ASC')->findAll(),
            'dosenList'  => $this->dosenModel->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $mahasiswa = $this->mhsModel->find($id);
        if (! $mahasiswa) {
            return redirect()->to('/admin/mahasiswa')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $userId = (int) $mahasiswa['user_id'];

        $rules = [
            'nrp'            => "required|max_length[30]|is_unique[mahasiswa.nrp,id,{$id}]",
            'nama'           => 'required|max_length[120]',
            'prodi_id'       => 'required|is_natural_no_zero',
            'dosen_wali_id'  => 'permit_empty|is_natural_no_zero',
            'angkatan'       => 'required|integer|greater_than[2000]|less_than[2100]',
            'semester_aktif' => 'required|integer|greater_than[0]|less_than_equal_to[14]',
            'batas_sks'      => 'required|integer|greater_than[0]|less_than_equal_to[24]',
            'email'          => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'password'       => 'permit_empty|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nama        = trim((string) $this->request->getPost('nama'));
        $dosenWaliId = $this->request->getPost('dosen_wali_id');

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

        $this->mhsModel->update($id, [
            'prodi_id'       => (int) $this->request->getPost('prodi_id'),
            'dosen_wali_id'  => $dosenWaliId !== '' && $dosenWaliId !== null ? (int) $dosenWaliId : null,
            'nrp'            => trim((string) $this->request->getPost('nrp')),
            'nama'           => $nama,
            'angkatan'       => (int) $this->request->getPost('angkatan'),
            'semester_aktif' => (int) $this->request->getPost('semester_aktif'),
            'batas_sks'      => (int) $this->request->getPost('batas_sks'),
        ]);

        $db->transComplete();

        return redirect()->to('/admin/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $mahasiswa = $this->mhsModel->find($id);
        if (! $mahasiswa) {
            return redirect()->to('/admin/mahasiswa')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $this->userModel->delete((int) $mahasiswa['user_id']);

        return redirect()->to('/admin/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
