<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\UserModel;
use App\Services\ActivityLogService;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Tiketin;

class SettingController extends BaseController
{
    public function index(): string
    {
        $userId = $this->currentUserId();
        $user   = (new UserModel())->findWithRole($userId);
        $logs   = (new ActivityLogModel())->getRecentLogs(
            40,
            $this->currentRole() === 'admin' ? null : $userId
        );

        return view('management/settings/index', [
            'title'        => 'Pengaturan & Audit Log — TIKETIN',
            'portalPrefix' => $this->portalPrefix(),
            'activeNav'    => 'settings',
            'user'         => $user,
            'config'       => config(Tiketin::class),
            'logs'         => $logs,
        ]);
    }

    public function updateProfile(): RedirectResponse
    {
        $rules = [
            'name'  => 'required|min_length[3]|max_length[120]',
            'phone' => 'required|min_length[8]|max_length[25]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name  = trim((string) $this->request->getPost('name'));
        $phone = trim((string) $this->request->getPost('phone'));

        (new UserModel())->update($this->currentUserId(), [
            'name'  => $name,
            'phone' => $phone,
        ]);

        session()->set(['name' => $name, 'phone' => $phone]);
        (new ActivityLogService())->log($this->currentUserId(), 'settings.profile', 'Memperbarui profil akun pengelola');

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(): RedirectResponse
    {
        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[8]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $user      = $userModel->find($this->currentUserId());
        if (! $user || ! password_verify((string) $this->request->getPost('current_password'), (string) $user['password'])) {
            return redirect()->back()->with('error', 'Password saat ini tidak sesuai.');
        }

        $userModel->update($this->currentUserId(), [
            'password' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT),
        ]);

        (new ActivityLogService())->log($this->currentUserId(), 'settings.password', 'Mengubah password akun');

        return redirect()->back()->with('success', 'Password berhasil diubah.');
    }
}
