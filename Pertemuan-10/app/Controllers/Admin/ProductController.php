<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class ProductController extends BaseController
{
    public function index(): string
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        $search     = trim((string) $this->request->getGet('q'));
        $categoryId = (int) $this->request->getGet('category_id');
        $status     = trim((string) $this->request->getGet('status'));

        $productModel
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->orderBy('products.created_at', 'DESC');

        if ($search !== '') {
            $productModel->groupStart()
                ->like('products.name', $search)
                ->orLike('categories.name', $search)
                ->groupEnd();
        }

        if ($categoryId > 0) {
            $productModel->where('products.category_id', $categoryId);
        }

        if (in_array($status, ['active', 'inactive'], true)) {
            $productModel->where('products.status', $status);
        }

        return view('admin/products/index', [
            'title'           => 'Manajemen Produk — ShopEase Admin',
            'products'        => $productModel->paginate(10, 'products'),
            'pager'           => $productModel->pager,
            'categories'      => $categoryModel->orderBy('name', 'ASC')->findAll(),
            'search'          => $search,
            'currentCategory' => $categoryId,
            'currentStatus'   => $status,
        ]);
    }

    public function create(): string
    {
        $categoryModel = new CategoryModel();

        return view('admin/products/form', [
            'title'      => 'Tambah Produk — ShopEase Admin',
            'product'    => null,
            'categories' => $categoryModel->orderBy('name', 'ASC')->findAll(),
            'action'     => site_url('admin/products/store'),
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
            'name'        => 'required|min_length[3]|max_length[180]',
            'description' => 'permit_empty|max_length[3000]',
            'price'       => 'required|numeric|greater_than_equal_to[0]',
            'stock'       => 'required|is_natural',
            'status'      => 'required|in_list[active,inactive]',
            'image'       => 'if_exist|max_size[image,2048]|is_image[image]|ext_in[image,jpg,jpeg,png,webp]|mime_in[image,image/jpeg,image/png,image/webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = null;
        $file      = $this->request->getFile('image');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (! $file->isValid() || $file->hasMoved()) {
                return redirect()->back()->withInput()->with('error', 'Upload gambar produk gagal.');
            }
            $uploadDir = FCPATH . 'uploads/products';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $imageName = $file->getRandomName();
            $file->move($uploadDir, $imageName);
        }

        $productModel = new ProductModel();
        $name         = trim((string) $this->request->getPost('name'));

        $productModel->insert([
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => $name,
            'slug'        => $productModel->generateUniqueSlug($name),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'price'       => number_format((float) $this->request->getPost('price'), 2, '.', ''),
            'stock'       => (int) $this->request->getPost('stock'),
            'image'       => $imageName,
            'status'      => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk "' . $name . '" berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();
        $product       = $productModel->find($id);

        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return view('admin/products/form', [
            'title'      => 'Edit Produk — ShopEase Admin',
            'product'    => $product,
            'categories' => $categoryModel->orderBy('name', 'ASC')->findAll(),
            'action'     => site_url('admin/products/update/' . $id),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $productModel = new ProductModel();
        $product      = $productModel->find($id);

        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        $rules = [
            'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
            'name'        => 'required|min_length[3]|max_length[180]',
            'description' => 'permit_empty|max_length[3000]',
            'price'       => 'required|numeric|greater_than_equal_to[0]',
            'stock'       => 'required|is_natural',
            'status'      => 'required|in_list[active,inactive]',
            'image'       => 'if_exist|max_size[image,2048]|is_image[image]|ext_in[image,jpg,jpeg,png,webp]|mime_in[image,image/jpeg,image/png,image/webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = $product['image'];
        $file      = $this->request->getFile('image');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (! $file->isValid() || $file->hasMoved()) {
                return redirect()->back()->withInput()->with('error', 'Upload gambar produk gagal.');
            }
            $uploadDir = FCPATH . 'uploads/products';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $imageName = $file->getRandomName();
            $file->move($uploadDir, $imageName);

            if (! empty($product['image'])) {
                $oldPath = $uploadDir . DIRECTORY_SEPARATOR . basename($product['image']);
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
        }

        $name = trim((string) $this->request->getPost('name'));

        $productModel->update($id, [
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => $name,
            'slug'        => $productModel->generateUniqueSlug($name, $id),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'price'       => number_format((float) $this->request->getPost('price'), 2, '.', ''),
            'stock'       => (int) $this->request->getPost('stock'),
            'image'       => $imageName,
            'status'      => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $productModel = new ProductModel();
        $product      = $productModel->find($id);

        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        // Section 11.1 & AC-03: Soft-deactivate if already referenced in transactions
        if ($productModel->isReferencedInOrders($id)) {
            $productModel->update($id, ['status' => 'inactive']);
            return redirect()->to('/admin/products')
                ->with('warning', 'Produk sudah pernah masuk transaksi sehingga dinonaktifkan agar riwayat pesanan tetap terjaga.');
        }

        if (! empty($product['image'])) {
            $path = FCPATH . 'uploads/products/' . basename($product['image']);
            if (is_file($path)) {
                @unlink($path);
            }
        }

        $productModel->delete($id);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dihapus.');
    }

    public function toggleStatus(int $id): RedirectResponse
    {
        $productModel = new ProductModel();
        $product      = $productModel->find($id);

        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $newStatus = $product['status'] === 'active' ? 'inactive' : 'active';
        $productModel->update($id, ['status' => $newStatus]);

        $label = $newStatus === 'active' ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->to('/admin/products')->with('success', 'Produk "' . $product['name'] . '" berhasil ' . $label . '.');
    }
}
