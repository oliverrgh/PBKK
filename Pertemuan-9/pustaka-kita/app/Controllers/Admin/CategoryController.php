<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookModel;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    public function index()
    {
        $categoryModel = new CategoryModel();
        $categories    = $categoryModel->getWithBookCounts();

        return view('admin/categories/index', [
            'title'      => 'Kelola Kategori — Admin PustakaKita',
            'categories' => $categories,
        ]);
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $categoryModel = new CategoryModel();
        $name          = trim((string) $this->request->getPost('name'));

        $categoryModel->insert([
            'name'        => $name,
            'slug'        => $categoryModel->generateUniqueSlug($name),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori "' . $name . '" berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        $rules = [
            'name'        => 'required|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));

        $categoryModel->update($id, [
            'name'        => $name,
            'slug'        => $categoryModel->generateUniqueSlug($name, $id),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $categoryModel = new CategoryModel();
        $bookModel     = new BookModel();

        $category = $categoryModel->find($id);
        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        $bookCount = $bookModel->where('category_id', $id)->countAllResults();
        if ($bookCount > 0) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori "' . $category['name'] . '" tidak dapat dihapus karena masih memiliki ' . $bookCount . ' buku.');
        }

        $categoryModel->delete($id);
        return redirect()->to('/admin/categories')->with('success', 'Kategori "' . $category['name'] . '" berhasil dihapus.');
    }
}
