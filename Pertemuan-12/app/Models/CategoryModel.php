<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table            = 'categories';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'name',
        'slug',
        'description',
        'is_active',
    ];

    public function getActiveCategories(): array
    {
        return $this->where('is_active', 1)
            ->orderBy('name', 'ASC')
            ->findAll();
    }

    public function getCategoriesWithProductCount(): array
    {
        return $this->select('categories.*, COUNT(CASE WHEN products.status = "active" THEN 1 END) AS active_product_count')
            ->join('products', 'products.category_id = categories.id', 'left')
            ->where('categories.is_active', 1)
            ->groupBy('categories.id')
            ->orderBy('categories.name', 'ASC')
            ->findAll();
    }

    public function hasProducts(int $categoryId): bool
    {
        return $this->db->table('products')
            ->where('category_id', $categoryId)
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
