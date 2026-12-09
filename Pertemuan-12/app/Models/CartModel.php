<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table            = 'carts';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['user_id'];

    public function getOrCreateByUserId(int $userId): array
    {
        $cart = $this->where('user_id', $userId)->first();
        if ($cart) {
            return $cart;
        }

        $id = $this->insert(['user_id' => $userId], true);
        return $this->find($id);
    }

    public function getItemsWithProduct(int $userId): array
    {
        $cart = $this->where('user_id', $userId)->first();
        if (! $cart) {
            return [];
        }

        return $this->db->table('cart_items')
            ->select('cart_items.id AS cart_item_id, cart_items.cart_id, cart_items.product_id, cart_items.quantity, products.name, products.slug, products.price, products.stock, products.image, products.status, categories.name AS category_name, categories.is_active AS category_active')
            ->join('products', 'products.id = cart_items.product_id')
            ->join('categories', 'categories.id = products.category_id')
            ->where('cart_items.cart_id', $cart['id'])
            ->orderBy('cart_items.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function countUserCartItems(int $userId): int
    {
        $cart = $this->where('user_id', $userId)->first();
        if (! $cart) {
            return 0;
        }

        $row = $this->db->table('cart_items')
            ->selectSum('quantity', 'total_qty')
            ->where('cart_id', $cart['id'])
            ->get()
            ->getRowArray();

        return (int) ($row['total_qty'] ?? 0);
    }
}
