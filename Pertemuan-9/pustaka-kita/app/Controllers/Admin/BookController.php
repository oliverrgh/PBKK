<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookModel;
use App\Models\CategoryModel;

class BookController extends BaseController
{
    public function index()
    {
        $bookModel = new BookModel();
        $books     = $bookModel->getAllWithCategory();

        return view('admin/books/index', [
            'title' => 'Kelola Buku — Admin PustakaKita',
            'books' => $books,
        ]);
    }

    public function create()
    {
        $categoryModel = new CategoryModel();

        return view('admin/books/form', [
            'title'      => 'Tambah Buku — Admin PustakaKita',
            'book'       => null,
            'categories' => $categoryModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'category_id' => 'required|is_natural_no_zero',
            'isbn'        => 'required|max_length[30]|is_unique[books.isbn]',
            'title'       => 'required|min_length[2]|max_length[200]',
            'author'      => 'required|max_length[150]',
            'publisher'   => 'required|max_length[150]',
            'format'      => 'required|in_list[Hardcover,Paperback,E-Book]',
            'pages'       => 'required|is_natural',
            'price'       => 'required|is_natural_no_zero',
            'stock'       => 'required|is_natural',
            'description' => 'required|min_length[10]',
            'cover_image' => 'permit_empty|is_image[cover_image]|max_size[cover_image,2048]|mime_in[cover_image,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $coverName = $this->handleCoverUpload();

        $bookModel = new BookModel();
        $title     = trim((string) $this->request->getPost('title'));

        $bookModel->insert([
            'category_id' => (int) $this->request->getPost('category_id'),
            'isbn'        => trim((string) $this->request->getPost('isbn')),
            'title'       => $title,
            'slug'        => $bookModel->generateUniqueSlug($title),
            'author'      => trim((string) $this->request->getPost('author')),
            'publisher'   => trim((string) $this->request->getPost('publisher')),
            'format'      => (string) $this->request->getPost('format'),
            'pages'       => (int) $this->request->getPost('pages'),
            'price'       => (int) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'description' => trim((string) $this->request->getPost('description')),
            'cover_image' => $coverName,
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
        ]);

        return redirect()->to('/admin/books')->with('success', 'Buku "' . $title . '" berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $bookModel     = new BookModel();
        $categoryModel = new CategoryModel();
        $book          = $bookModel->find($id);

        if (! $book) {
            return redirect()->to('/admin/books')->with('error', 'Buku tidak ditemukan.');
        }

        return view('admin/books/form', [
            'title'      => 'Edit Buku — Admin PustakaKita',
            'book'       => $book,
            'categories' => $categoryModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $bookModel = new BookModel();
        $book      = $bookModel->find($id);

        if (! $book) {
            return redirect()->to('/admin/books')->with('error', 'Buku tidak ditemukan.');
        }

        $rules = [
            'category_id' => 'required|is_natural_no_zero',
            'isbn'        => 'required|max_length[30]|is_unique[books.isbn,id,' . $id . ']',
            'title'       => 'required|min_length[2]|max_length[200]',
            'author'      => 'required|max_length[150]',
            'publisher'   => 'required|max_length[150]',
            'format'      => 'required|in_list[Hardcover,Paperback,E-Book]',
            'pages'       => 'required|is_natural',
            'price'       => 'required|is_natural_no_zero',
            'stock'       => 'required|is_natural',
            'description' => 'required|min_length[10]',
            'cover_image' => 'permit_empty|is_image[cover_image]|max_size[cover_image,2048]|mime_in[cover_image,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $coverName = $book['cover_image'];
        $uploaded  = $this->handleCoverUpload();
        if ($uploaded !== null) {
            if (! empty($book['cover_image'])) {
                $oldPath = FCPATH . 'uploads/books/' . $book['cover_image'];
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $coverName = $uploaded;
        }

        $title = trim((string) $this->request->getPost('title'));

        $bookModel->update($id, [
            'category_id' => (int) $this->request->getPost('category_id'),
            'isbn'        => trim((string) $this->request->getPost('isbn')),
            'title'       => $title,
            'slug'        => $bookModel->generateUniqueSlug($title, $id),
            'author'      => trim((string) $this->request->getPost('author')),
            'publisher'   => trim((string) $this->request->getPost('publisher')),
            'format'      => (string) $this->request->getPost('format'),
            'pages'       => (int) $this->request->getPost('pages'),
            'price'       => (int) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'description' => trim((string) $this->request->getPost('description')),
            'cover_image' => $coverName,
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
        ]);

        return redirect()->to('/admin/books')->with('success', 'Data buku "' . $title . '" berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $bookModel = new BookModel();
        $book      = $bookModel->find($id);

        if (! $book) {
            return redirect()->to('/admin/books')->with('error', 'Buku tidak ditemukan.');
        }

        if (! empty($book['cover_image'])) {
            $oldPath = FCPATH . 'uploads/books/' . $book['cover_image'];
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $bookModel->delete($id);
        return redirect()->to('/admin/books')->with('success', 'Buku "' . $book['title'] . '" berhasil dihapus.');
    }

    private function handleCoverUpload(): ?string
    {
        $file = $this->request->getFile('cover_image');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $uploadDir = FCPATH . 'uploads/books';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);

        return $newName;
    }
}
