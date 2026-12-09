<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class CategoryController extends BaseController
{
    public function index(): string
    {
        $categoryModel = new CategoryModel();
        $search        = trim((string) $this->request->getGet('q'));

        $categoryModel
            ->select('categories.*, COUNT(products.id) AS product_count')
            ->join('products', 'products.category_id = categories.id', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.created_at', 'DESC');

        if ($search !== '') {
            $categoryModel->like('categories.name', $search);
        }

        return view('admin/categories/index', [
            'title'      => 'Manajemen Kategori — ShopEase Admin',
            'categories' => $categoryModel->paginate(10, 'categories'),
            'pager'      => $categoryModel->pager,
            'search'     => $search,
        ]);
    }

    public function create(): string
    {
        return view('admin/categories/form', [
            'title'    => 'Tambah Kategori — ShopEase Admin',
            'category' => null,
            'action'   => site_url('admin/categories/store'),
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'name'        => 'required|min_length[2]|max_length[120]',
            'description' => 'permit_empty|max_length[500]',
            'is_active'   => 'required|in_list[0,1]',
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
            'is_active'   => (int) $this->request->getPost('is_active'),
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori "' . $name . '" berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        return view('admin/categories/form', [
            'title'    => 'Edit Kategori — ShopEase Admin',
            'category' => $category,
            'action'   => site_url('admin/categories/update/' . $id),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        $rules = [
            'name'        => 'required|min_length[2]|max_length[120]',
            'description' => 'permit_empty|max_length[500]',
            'is_active'   => 'required|in_list[0,1]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));

        $categoryModel->update($id, [
            'name'        => $name,
            'slug'        => $categoryModel->generateUniqueSlug($name, $id),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'is_active'   => (int) $this->request->getPost('is_active'),
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        // FR-005 & Section 11.1: Respect FK relation; deactivate instead of breaking products
        if ($categoryModel->hasProducts($id)) {
            $categoryModel->update($id, ['is_active' => 0]);
            return redirect()->to('/admin/categories')
                ->with('warning', 'Kategori masih memiliki produk terkait sehingga dinonaktifkan (bukan dihapus permanen).');
        }

        $categoryModel->delete($id);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus.');
    }
}
