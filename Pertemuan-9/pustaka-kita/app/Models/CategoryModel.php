<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table            = 'categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'name',
        'slug',
        'description',
    ];

    public function getWithBookCounts(): array
    {
        return $this->select('categories.*, COUNT(books.id) AS book_count')
            ->join('books', 'books.category_id = categories.id', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.name', 'ASC')
            ->findAll();
    }

    public function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = url_title($name, '-', true);
        if ($base === '') {
            $base = 'kategori';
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
