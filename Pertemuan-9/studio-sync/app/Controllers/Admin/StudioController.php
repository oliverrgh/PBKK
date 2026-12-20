<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StudioModel;
use CodeIgniter\HTTP\RedirectResponse;

class StudioController extends BaseController
{
    public function index(): string
    {
        $studioModel = new StudioModel();
        $studios     = $studioModel->orderBy('id', 'DESC')->findAll();

        return view('admin/studios/index', [
            'title'      => 'Kelola Studio — StudioSync Admin',
            'activeMenu' => 'studios',
            'studios'    => $studios,
            'roomTypes'  => StudioModel::ROOM_TYPES,
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'name'           => 'required|min_length[3]|max_length[120]',
            'room_type'      => 'required|in_list[Rehearsal,Recording,Mixing,Podcast]',
            'capacity'       => 'required|is_natural_no_zero|less_than_equal_to[50]',
            'price_per_hour' => 'required|is_natural_no_zero',
            'equipment'      => 'permit_empty|max_length[2000]',
            'description'    => 'permit_empty|max_length[2000]',
            'status'         => 'required|in_list[available,maintenance]',
        ];

        $imageFile = $this->request->getFile('image');
        if ($imageFile && $imageFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['image'] = 'uploaded[image]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|ext_in[image,jpg,jpeg,png,webp]|max_size[image,2048]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = null;
        if ($imageFile && $imageFile->isValid() && ! $imageFile->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/studios';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $imageName = $imageFile->getRandomName();
            $imageFile->move($uploadDir, $imageName);
        }

        $studioModel = new StudioModel();
        $studioModel->insert([
            'name'           => trim((string) $this->request->getPost('name')),
            'room_type'      => (string) $this->request->getPost('room_type'),
            'capacity'       => (int) $this->request->getPost('capacity'),
            'price_per_hour' => (int) $this->request->getPost('price_per_hour'),
            'equipment'      => trim((string) $this->request->getPost('equipment')) ?: null,
            'description'    => trim((string) $this->request->getPost('description')) ?: null,
            'image'          => $imageName,
            'status'         => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/studios')->with('success', 'Studio baru berhasil ditambahkan.');
    }

    public function update(int $id): RedirectResponse
    {
        $studioModel = new StudioModel();
        $studio      = $studioModel->find($id);

        if (! $studio) {
            return redirect()->to('/admin/studios')->with('error', 'Studio tidak ditemukan.');
        }

        $rules = [
            'name'           => 'required|min_length[3]|max_length[120]',
            'room_type'      => 'required|in_list[Rehearsal,Recording,Mixing,Podcast]',
            'capacity'       => 'required|is_natural_no_zero|less_than_equal_to[50]',
            'price_per_hour' => 'required|is_natural_no_zero',
            'equipment'      => 'permit_empty|max_length[2000]',
            'description'    => 'permit_empty|max_length[2000]',
            'status'         => 'required|in_list[available,maintenance]',
        ];

        $imageFile = $this->request->getFile('image');
        if ($imageFile && $imageFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['image'] = 'uploaded[image]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|ext_in[image,jpg,jpeg,png,webp]|max_size[image,2048]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = $studio['image'];
        if ($imageFile && $imageFile->isValid() && ! $imageFile->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/studios';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            if (! empty($studio['image'])) {
                $oldPath = $uploadDir . DIRECTORY_SEPARATOR . $studio['image'];
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $imageName = $imageFile->getRandomName();
            $imageFile->move($uploadDir, $imageName);
        }

        $studioModel->update($id, [
            'name'           => trim((string) $this->request->getPost('name')),
            'room_type'      => (string) $this->request->getPost('room_type'),
            'capacity'       => (int) $this->request->getPost('capacity'),
            'price_per_hour' => (int) $this->request->getPost('price_per_hour'),
            'equipment'      => trim((string) $this->request->getPost('equipment')) ?: null,
            'description'    => trim((string) $this->request->getPost('description')) ?: null,
            'image'          => $imageName,
            'status'         => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/studios')->with('success', 'Data studio berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $studioModel = new StudioModel();
        $studio      = $studioModel->find($id);

        if (! $studio) {
            return redirect()->to('/admin/studios')->with('error', 'Studio tidak ditemukan.');
        }

        if (! empty($studio['image'])) {
            $filePath = FCPATH . 'uploads/studios/' . $studio['image'];
            if (is_file($filePath)) {
                @unlink($filePath);
            }
        }

        $studioModel->delete($id);

        return redirect()->to('/admin/studios')->with('success', 'Studio berhasil dihapus.');
    }
}
