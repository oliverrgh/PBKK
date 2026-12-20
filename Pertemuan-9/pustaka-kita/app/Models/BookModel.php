<?php

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    protected $table            = 'books';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'category_id',
        'isbn',
        'title',
        'slug',
        'author',
        'publisher',
        'format',
        'pages',
        'price',
        'stock',
        'description',
        'cover_image',
        'is_featured',
    ];

    public function getCatalogBooks(array $filters = []): array
    {
        $builder = $this->select('books.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = books.category_id', 'left');

        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('books.title', $q)
                ->orLike('books.author', $q)
                ->orLike('books.isbn', $q)
                ->groupEnd();
        }

        if (! empty($filters['category'])) {
            $cat = (string) $filters['category'];
            if (ctype_digit($cat)) {
                $builder->where('books.category_id', (int) $cat);
            } else {
                $builder->where('categories.slug', $cat);
            }
        }

        if (! empty($filters['format']) && in_array($filters['format'], ['Hardcover', 'Paperback', 'E-Book'], true)) {
            $builder->where('books.format', $filters['format']);
        }

        $sort = $filters['sort'] ?? 'newest';
        switch ($sort) {
            case 'price_asc':
                $builder->orderBy('books.price', 'ASC');
                break;
            case 'price_desc':
                $builder->orderBy('books.price', 'DESC');
                break;
            case 'newest':
            default:
                $builder->orderBy('books.created_at', 'DESC')->orderBy('books.id', 'DESC');
                break;
        }

        return $builder->findAll();
    }

    public function getFeaturedBooks(int $limit = 4): array
    {
        return $this->select('books.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = books.category_id', 'left')
            ->where('books.is_featured', 1)
            ->orderBy('books.id', 'DESC')
            ->findAll($limit);
    }

    public function getLowStockBooks(int $threshold = 5): array
    {
        return $this->select('books.*, categories.name AS category_name')
            ->join('categories', 'categories.id = books.category_id', 'left')
            ->where('books.stock <=', $threshold)
            ->orderBy('books.stock', 'ASC')
            ->findAll();
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->select('books.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = books.category_id', 'left')
            ->where('books.slug', $slug)
            ->first();
    }

    public function getRelatedBooks(int $categoryId, int $excludeBookId, int $limit = 4): array
    {
        return $this->select('books.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = books.category_id', 'left')
            ->where('books.category_id', $categoryId)
            ->where('books.id !=', $excludeBookId)
            ->orderBy('books.id', 'DESC')
            ->findAll($limit);
    }

    public function getAllWithCategory(): array
    {
        return $this->select('books.*, categories.name AS category_name')
            ->join('categories', 'categories.id = books.category_id', 'left')
            ->orderBy('books.id', 'DESC')
            ->findAll();
    }

    public function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = url_title($title, '-', true);
        if ($base === '') {
            $base = 'buku';
        }

        $slug = $base;
        $counter = 1;
        while (true) {
            $builder = $this->where('slug', $slug);
            if ($ignoreId !== null) {
                $builder->where('id !=', $ignoreId);
            }
            if (! $builder->first()) {
                return $slug;
            }
            $slug = $base . '-' . $counter;
            $counter++;
        }
    }
}
