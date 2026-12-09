<?php

namespace App\Controllers;

use App\Models\AddressModel;
use App\Models\CartModel;
use App\Services\CheckoutService;
use App\Services\OrderCalculationService;
use CodeIgniter\HTTP\RedirectResponse;
use Throwable;

class CheckoutController extends BaseController
{
    private const PAYMENT_METHODS = [
        'Transfer Bank BCA'     => 'BCA — 1234567890 a.n. PT ShopEase Indonesia',
        'Transfer Bank Mandiri' => 'Mandiri — 0987654321 a.n. PT ShopEase Indonesia',
        'Transfer Bank BNI'     => 'BNI — 1122334455 a.n. PT ShopEase Indonesia',
        'Transfer Bank BRI'     => 'BRI — 5566778899 a.n. PT ShopEase Indonesia',
    ];

    public function index(): string|RedirectResponse
    {
        $userId     = (int) session()->get('user_id');
        $cartModel  = new CartModel();
        $calculator = new OrderCalculationService();

        $items = $cartModel->getItemsWithProduct($userId);
        if (empty($items)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        try {
            $summary = $calculator->calculateOrderSummary($items);
        } catch (Throwable $e) {
            return redirect()->to('/cart')->with('error', $e->getMessage());
        }

        $addressModel = new AddressModel();
        $addresses    = $addressModel->getByUserId($userId);

        // One-time token to prevent double submit (Section 13)
        $checkoutToken = bin2hex(random_bytes(16));
        session()->set('checkout_token', $checkoutToken);

        return view('frontend/checkout', [
            'title'          => 'Checkout — ShopEase',
            'items'          => $items,
            'summary'        => $summary,
            'addresses'      => $addresses,
            'paymentMethods' => self::PAYMENT_METHODS,
            'checkoutToken'  => $checkoutToken,
            'cartCount'      => $this->getCartCount(),
        ]);
    }

    public function storeAddress(): RedirectResponse
    {
        $rules = [
            'recipient_name' => 'required|min_length[3]|max_length[120]',
            'phone'          => 'required|min_length[8]|max_length[30]',
            'address'        => 'required|min_length[10]|max_length[500]',
            'city'           => 'required|min_length[2]|max_length[100]',
            'province'       => 'required|min_length[2]|max_length[100]',
            'postal_code'    => 'required|min_length[4]|max_length[15]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/checkout')->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId       = (int) session()->get('user_id');
        $addressModel = new AddressModel();
        $isDefault    = $this->request->getPost('is_default') ? 1 : 0;

        if ($isDefault === 1) {
            $addressModel->where('user_id', $userId)->set(['is_default' => 0])->update();
        }

        $addressModel->insert([
            'user_id'        => $userId,
            'recipient_name' => trim((string) $this->request->getPost('recipient_name')),
            'phone'          => trim((string) $this->request->getPost('phone')),
            'address'        => trim((string) $this->request->getPost('address')),
            'city'           => trim((string) $this->request->getPost('city')),
            'province'       => trim((string) $this->request->getPost('province')),
            'postal_code'    => trim((string) $this->request->getPost('postal_code')),
            'is_default'     => $isDefault,
        ]);

        return redirect()->to('/checkout')->with('success', 'Alamat pengiriman baru berhasil disimpan.');
    }

    public function process(): RedirectResponse
    {
        // Prevent double submission using one-time checkout token
        $submittedToken = (string) $this->request->getPost('checkout_token');
        $expectedToken  = (string) session()->get('checkout_token');
        session()->remove('checkout_token');

        if ($submittedToken === '' || ! hash_equals($expectedToken, $submittedToken)) {
            return redirect()->to('/checkout')->with('error', 'Sesi checkout sudah digunakan atau kadaluwarsa. Silakan periksa kembali pesanan Anda.');
        }

        $rules = [
            'address_id'     => 'required|is_natural_no_zero',
            'payment_method' => 'required|in_list[' . implode(',', array_keys(self::PAYMENT_METHODS)) . ']',
            'notes'          => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/checkout')->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId        = (int) session()->get('user_id');
        $addressId     = (int) $this->request->getPost('address_id');
        $paymentMethod = (string) $this->request->getPost('payment_method');
        $notes         = (string) $this->request->getPost('notes');

        try {
            $checkoutService = new CheckoutService();
            $result          = $checkoutService->processCheckout($userId, $addressId, $paymentMethod, $notes);

            return redirect()->to('/orders/' . $result['order_id'])
                ->with('success', 'Pesanan ' . $result['order_number'] . ' berhasil dibuat! Silakan selesaikan pembayaran dan unggah bukti transfer.');
        } catch (Throwable $e) {
            return redirect()->to('/cart')->with('error', 'Checkout gagal: ' . $e->getMessage());
        }
    }
}
