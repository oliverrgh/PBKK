<?php

namespace App\Controllers;

use App\Models\RoleModel;
use App\Models\UserModel;
use App\Services\ActivityLogService;
use CodeIgniter\HTTP\RedirectResponse;

class UserController extends BaseController
{
    public function index(): string
    {
        $roleFilter   = trim((string) $this->request->getGet('role'));
        $statusFilter = trim((string) $this->request->getGet('status'));
        $search       = trim((string) $this->request->getGet('q'));

        $users = (new UserModel())->getUsersWithRoles($roleFilter ?: null, $statusFilter ?: null, $search ?: null);
        $roles = (new RoleModel())->findAll();

        return view('management/users/index', [
            'title'        => 'Manajemen Pengguna — TIKETIN',
            'portalPrefix' => 'admin',
            'activeNav'    => 'users',
            'users'        => $users,
            'roles'        => $roles,
            'roleFilter'   => $roleFilter,
            'statusFilter' => $statusFilter,
            'search'       => $search,
        ]);
    }

    public function create(): string
    {
        return view('management/users/form', [
            'title'        => 'Tambah Pengguna Baru — TIKETIN',
            'portalPrefix' => 'admin',
            'activeNav'    => 'users',
            'mode'         => 'create',
            'user'         => null,
            'roles'        => (new RoleModel())->findAll(),
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'name'     => 'required|min_length[3]|max_length[120]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'role_id'  => 'required|integer',
            'phone'    => 'permit_empty|max_length[25]',
            'password' => 'required|min_length[8]',
            'status'   => 'required|in_list[active,inactive]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new UserModel())->insert([
            'role_id'  => (int) $this->request->getPost('role_id'),
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'    => trim((string) $this->request->getPost('phone')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'status'   => (string) $this->request->getPost('status'),
        ]);

        (new ActivityLogService())->log($this->currentUserId(), 'user.created', 'Menambah akun pengguna: ' . $this->request->getPost('email'));

        return redirect()->to('/admin/users')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(int $id): string|RedirectResponse
    {
        $user = (new UserModel())->find($id);
        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        return view('management/users/form', [
            'title'        => 'Edit Pengguna — TIKETIN',
            'portalPrefix' => 'admin',
            'activeNav'    => 'users',
            'mode'         => 'edit',
            'user'         => $user,
            'roles'        => (new RoleModel())->findAll(),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $userModel = new UserModel();
        $user      = $userModel->find($id);
        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $rules = [
            'name'    => 'required|min_length[3]|max_length[120]',
            'email'   => "required|valid_email|is_unique[users.email,id,{$id}]",
            'role_id' => 'required|integer',
            'status'  => 'required|in_list[active,inactive]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'role_id' => (int) $this->request->getPost('role_id'),
            'name'    => trim((string) $this->request->getPost('name')),
            'email'   => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'   => trim((string) $this->request->getPost('phone')),
            'status'  => (string) $this->request->getPost('status'),
        ];

        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            if (strlen($newPassword) < 8) {
                return redirect()->back()->withInput()->with('error', 'Password baru minimal 8 karakter.');
            }
            $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $data);
        (new ActivityLogService())->log($this->currentUserId(), 'user.updated', 'Memperbarui pengguna #' . $id);

        return redirect()->to('/admin/users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggleStatus(int $id): RedirectResponse
    {
        if ($id === $this->currentUserId()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find($id);
        if (! $user) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan.');
        }

        $next = $user['status'] === 'active' ? 'inactive' : 'active';
        $userModel->update($id, ['status' => $next]);

        (new ActivityLogService())->log($this->currentUserId(), 'user.status', "Status akun {$user['email']} diubah menjadi {$next}");

        return redirect()->back()->with('success', 'Status akun ' . $user['name'] . ' diubah menjadi ' . status_label_id($next) . '.');
    }

    public function delete(int $id): RedirectResponse
    {
        if ($id === $this->currentUserId()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find($id);
        if (! $user) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan.');
        }

        $userModel->delete($id);
        (new ActivityLogService())->log($this->currentUserId(), 'user.deleted', "Menghapus (soft-delete) pengguna {$user['email']}");

        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil dihapus.');
    }
}
