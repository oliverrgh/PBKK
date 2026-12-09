<?php

namespace App\Controllers;

use App\Models\CartItemModel;
use App\Models\CartModel;
use App\Models\ProductModel;
use App\Services\OrderCalculationService;
use CodeIgniter\HTTP\RedirectResponse;

class CartController extends BaseController
{
    public function index(): string
    {
        $userId     = (int) session()->get('user_id');
        $cartModel  = new CartModel();
        $calculator = new OrderCalculationService();

        $items    = $cartModel->getItemsWithProduct($userId);
        $subtotal = '0.00';
        $warnings = [];

        foreach ($items as &$item) {
            $itemSubtotal      = $calculator->calculateItemSubtotal($item['price'], (int) $item['quantity']);
            $item['subtotal']  = $itemSubtotal;
            $check             = $calculator->validateItemForPurchase(
                (int) $item['quantity'],
                (int) $item['stock'],
                (string) $item['status'],
                (bool) $item['category_active']
            );
            $item['is_valid']  = $check['valid'];
            $item['issue']     = $check['valid'] ? null : $check['message'];

            if ($check['valid']) {
                $subtotal = bcadd($subtotal, $itemSubtotal, 2);
            } else {
                $warnings[] = $item['name'] . ': ' . $check['message'];
            }
        }
        unset($item);

        $shippingCost = $calculator->calculateShippingCost($subtotal);
        $total        = bcadd($subtotal, $shippingCost, 2);

        return view('frontend/cart', [
            'title'        => 'Keranjang Belanja — ShopEase',
            'items'        => $items,
            'subtotal'     => $subtotal,
            'shippingCost' => $shippingCost,
            'total'        => $total,
            'warnings'     => $warnings,
            'cartCount'    => $this->getCartCount(),
        ]);
    }

    public function add(): RedirectResponse
    {
        $rules = [
            'product_id' => 'required|is_natural_no_zero',
            'quantity'   => 'required|is_natural_no_zero',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', 'Input produk atau kuantitas tidak valid.');
        }

        $productId = (int) $this->request->getPost('product_id');
        $quantity  = (int) $this->request->getPost('quantity');

        $productModel = new ProductModel();
        $product      = $productModel
            ->select('products.*, categories.is_active AS category_active')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.id', $productId)
            ->first();

        if (! $product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        $userId        = (int) session()->get('user_id');
        $cartModel     = new CartModel();
        $cartItemModel = new CartItemModel();
        $calculator    = new OrderCalculationService();

        $cart         = $cartModel->getOrCreateByUserId($userId);
        $existingItem = $cartItemModel
            ->where('cart_id', $cart['id'])
            ->where('product_id', $productId)
            ->first();

        $newQty = $existingItem ? ((int) $existingItem['quantity'] + $quantity) : $quantity;

        // BR-002 & BR-003 validation on server
        $check = $calculator->validateItemForPurchase(
            $newQty,
            (int) $product['stock'],
            (string) $product['status'],
            (bool) $product['category_active']
        );

        if (! $check['valid']) {
            return redirect()->back()->with('error', $check['message']);
        }

        if ($existingItem) {
            $cartItemModel->update($existingItem['id'], ['quantity' => $newQty]);
        } else {
            $cartItemModel->insert([
                'cart_id'    => $cart['id'],
                'product_id' => $productId,
                'quantity'   => $newQty,
            ]);
        }

        return redirect()->to('/cart')->with('success', '"' . $product['name'] . '" berhasil ditambahkan ke keranjang.');
    }

    public function update(int $cartItemId): RedirectResponse
    {
        $rules = [
            'quantity' => 'required|is_natural_no_zero',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/cart')->with('error', 'Kuantitas item harus berupa bilangan bulat positif minimal 1.');
        }

        $userId        = (int) session()->get('user_id');
        $cartModel     = new CartModel();
        $cartItemModel = new CartItemModel();
        $productModel  = new ProductModel();
        $calculator    = new OrderCalculationService();

        $cart = $cartModel->where('user_id', $userId)->first();
        if (! $cart) {
            return redirect()->to('/cart')->with('error', 'Keranjang tidak ditemukan.');
        }

        $cartItem = $cartItemModel
            ->where('id', $cartItemId)
            ->where('cart_id', $cart['id'])
            ->first();

        if (! $cartItem) {
            return redirect()->to('/cart')->with('error', 'Item keranjang tidak ditemukan.');
        }

        $product = $productModel
            ->select('products.*, categories.is_active AS category_active')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.id', $cartItem['product_id'])
            ->first();

        if (! $product) {
            $cartItemModel->delete($cartItemId);
            return redirect()->to('/cart')->with('error', 'Produk sudah tidak tersedia dan dihapus dari keranjang.');
        }

        $newQty = (int) $this->request->getPost('quantity');
        $check  = $calculator->validateItemForPurchase(
            $newQty,
            (int) $product['stock'],
            (string) $product['status'],
            (bool) $product['category_active']
        );

        if (! $check['valid']) {
            return redirect()->to('/cart')->with('error', $product['name'] . ': ' . $check['message']);
        }

        $cartItemModel->update($cartItemId, ['quantity' => $newQty]);

        return redirect()->to('/cart')->with('success', 'Kuantitas keranjang berhasil diperbarui.');
    }

    public function remove(int $cartItemId): RedirectResponse
    {
        $userId        = (int) session()->get('user_id');
        $cartModel     = new CartModel();
        $cartItemModel = new CartItemModel();

        $cart = $cartModel->where('user_id', $userId)->first();
        if (! $cart) {
            return redirect()->to('/cart');
        }

        $cartItemModel
            ->where('id', $cartItemId)
            ->where('cart_id', $cart['id'])
            ->delete();

        return redirect()->to('/cart')->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}
