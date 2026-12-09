<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image',
        'status',
    ];

    public function getFeaturedProducts(int $limit = 8): array
    {
        return $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'active')
            ->where('categories.is_active', 1)
            ->orderBy('products.created_at', 'DESC')
            ->findAll($limit);
    }

    public function buildCatalogQuery(?string $search = null, ?string $categorySlug = null, string $sort = 'newest'): self
    {
        $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'active')
            ->where('categories.is_active', 1);

        if (! empty($search)) {
            $term = trim($search);
            $this->groupStart()
                ->like('products.name', $term)
                ->orLike('products.description', $term)
                ->orLike('categories.name', $term)
                ->groupEnd();
        }

        if (! empty($categorySlug)) {
            $this->where('categories.slug', $categorySlug);
        }

        match ($sort) {
            'price_asc'  => $this->orderBy('products.price', 'ASC'),
            'price_desc' => $this->orderBy('products.price', 'DESC'),
            'name_asc'   => $this->orderBy('products.name', 'ASC'),
            default      => $this->orderBy('products.created_at', 'DESC'),
        };

        return $this;
    }

    public function findActiveBySlug(string $slug): ?array
    {
        return $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.slug', $slug)
            ->where('products.status', 'active')
            ->where('categories.is_active', 1)
            ->first();
    }

    public function isReferencedInOrders(int $productId): bool
    {
        return $this->db->table('order_items')
            ->where('product_id', $productId)
            ->countAllResults() > 0;
    }

    public function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = make_slug($name);
        $slug = $base;
        $i    = 1;

        while (true) {
            $builder = $this->where('slug', $slug);
            if ($ignoreId !== null) {
                $builder->where('id !=', $ignoreId);
            }
            if (! $builder->first()) {
                return $slug;
            }
            $slug = $base . '-' . (++$i);
        }
    }
}
