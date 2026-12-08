<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Services\ActivityLogService;
use CodeIgniter\HTTP\RedirectResponse;

class CategoryController extends BaseController
{
    public function index(): string
    {
        $categories = (new EventCategoryModel())->getAllWithTotalEvents();

        return view('management/categories/index', [
            'title'        => 'Kategori Acara — TIKETIN',
            'portalPrefix' => 'admin',
            'activeNav'    => 'categories',
            'categories'   => $categories,
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'category_name' => 'required|min_length[3]|max_length[100]',
            'icon'          => 'permit_empty|max_length[60]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name  = trim((string) $this->request->getPost('category_name'));
        $model = new EventCategoryModel();
        $slug  = slugify_text($name);
        if ($model->withDeleted()->where('slug', $slug)->first()) {
            $slug .= '-' . time();
        }

        $model->insert([
            'category_name' => $name,
            'slug'          => $slug,
            'icon'          => trim((string) ($this->request->getPost('icon') ?: 'bi-calendar-event')),
            'description'   => trim((string) $this->request->getPost('description')),
        ]);

        (new ActivityLogService())->log($this->currentUserId(), 'category.created', 'Menambah kategori acara: ' . $name);

        return redirect()->to('/admin/categories')->with('success', 'Kategori acara berhasil ditambahkan.');
    }

    public function update(int $id): RedirectResponse
    {
        $model = new EventCategoryModel();
        if (! $model->find($id)) {
            return redirect()->back()->with('error', 'Kategori tidak ditemukan.');
        }

        $name = trim((string) $this->request->getPost('category_name'));
        if (strlen($name) < 3) {
            return redirect()->back()->with('error', 'Nama kategori minimal 3 karakter.');
        }

        $model->update($id, [
            'category_name' => $name,
            'icon'          => trim((string) ($this->request->getPost('icon') ?: 'bi-calendar-event')),
            'description'   => trim((string) $this->request->getPost('description')),
        ]);

        (new ActivityLogService())->log($this->currentUserId(), 'category.updated', 'Memperbarui kategori acara: ' . $name);

        return redirect()->to('/admin/categories')->with('success', 'Kategori acara berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $eventCount = (new EventModel())->where('category_id', $id)->countAllResults();
        if ($eventCount > 0) {
            return redirect()->back()->with('error', "Kategori tidak dapat dihapus karena masih digunakan oleh {$eventCount} acara.");
        }

        (new EventCategoryModel())->delete($id);
        (new ActivityLogService())->log($this->currentUserId(), 'category.deleted', 'Menghapus kategori acara #' . $id);

        return redirect()->to('/admin/categories')->with('success', 'Kategori acara berhasil dihapus.');
    }
}
