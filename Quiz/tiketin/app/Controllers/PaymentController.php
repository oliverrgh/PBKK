<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\EventModel;
use App\Models\PaymentModel;
use App\Services\BookingService;
use App\Services\PaymentService;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class PaymentController extends BaseController
{
    /**
     * Customer creates a payment transaction (Virtual Account, QRIS, E-Wallet, Bank Transfer, Manual).
     */
    public function store(): RedirectResponse
    {
        $bookingCode = trim((string) $this->request->getPost('booking_code'));
        $method      = trim((string) $this->request->getPost('payment_method'));
        $channel     = trim((string) $this->request->getPost('payment_channel'));

        $allowedMethods = ['virtual_account', 'qris', 'e_wallet', 'bank_transfer', 'manual_transfer'];
        if (! in_array($method, $allowedMethods, true)) {
            return redirect()->back()->with('error', 'Pilih metode pembayaran yang valid.');
        }

        $booking = (new BookingModel())->findDetailByCode($bookingCode);
        if (! $booking || (int) $booking['user_id'] !== $this->currentUserId()) {
            return redirect()->to('/customer/bookings')->with('error', 'Booking tidak ditemukan.');
        }

        $proofFilename = null;
        $proofFile     = $this->request->getFile('proof_file');
        if ($proofFile && $proofFile->isValid() && ! $proofFile->hasMoved()) {
            $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'];
            if (! in_array($proofFile->getMimeType(), $allowedMimes, true)) {
                return redirect()->back()->with('error', 'Bukti pembayaran harus berformat JPG, PNG, WEBP, atau PDF.');
            }
            if ($proofFile->getSize() > 2 * 1024 * 1024) {
                return redirect()->back()->with('error', 'Ukuran file bukti pembayaran maksimal 2 MB.');
            }
            $targetDir = FCPATH . 'uploads/payments';
            if (! is_dir($targetDir)) {
                mkdir($targetDir, 0775, true);
            }
            $proofFilename = $proofFile->getRandomName();
            $proofFile->move($targetDir, $proofFilename);
        }

        if ($method === 'manual_transfer' && $proofFilename === null) {
            return redirect()->back()->with('error', 'Untuk Konfirmasi Manual, silakan unggah file bukti transfer terlebih dahulu.');
        }

        if ($channel === '') {
            $channel = payment_method_label($method);
        }

        $res = (new PaymentService())->createPayment(
            (int) $booking['id'],
            $this->currentUserId(),
            $method,
            $channel,
            $proofFilename
        );

        if (! $res['success']) {
            return redirect()->to('/customer/bookings/' . $bookingCode)->with('error', $res['message']);
        }

        $msg = $method === 'manual_transfer'
            ? 'Konfirmasi pembayaran manual ' . $res['payment_reference'] . ' berhasil dikirim. Menunggu verifikasi Admin/Organizer.'
            : 'Transaksi pembayaran ' . $res['payment_reference'] . ' berhasil dibuat! Gunakan simulator Payment Gateway di bawah untuk menyelesaikan pembayaran sandbox.';

        return redirect()->to('/customer/bookings/' . $bookingCode)->with('success', $msg);
    }

    /**
     * Sandbox Payment Gateway Simulator (Customer invokes signed webhook callback locally).
     */
    public function simulateSandbox(int $paymentId): RedirectResponse
    {
        $payment = (new PaymentModel())->find($paymentId);
        if (! $payment) {
            return redirect()->to('/customer/bookings')->with('error', 'Transaksi pembayaran tidak ditemukan.');
        }

        $booking = (new BookingModel())->find((int) $payment['booking_id']);
        if (! $booking || (int) $booking['user_id'] !== $this->currentUserId()) {
            return redirect()->to('/customer/bookings')->with('error', 'Akses ditolak.');
        }

        $outcome = strtolower(trim((string) $this->request->getPost('outcome')));
        if (! in_array($outcome, ['paid', 'failed', 'expired'], true)) {
            return redirect()->back()->with('error', 'Status simulasi tidak valid.');
        }

        $payloadArr = [
            'gateway_event_id'  => 'SBX-' . strtoupper(bin2hex(random_bytes(5))),
            'payment_reference' => $payment['payment_reference'],
            'amount'            => (float) $payment['amount'],
            'status'            => $outcome,
            'timestamp'         => date('c'),
        ];
        $rawBody   = json_encode($payloadArr, JSON_UNESCAPED_SLASHES) ?: '{}';
        $service   = new PaymentService();
        $signature = $service->computeSignature($rawBody);

        $res = $service->processWebhook($payloadArr, $rawBody, $signature);

        return redirect()->to('/customer/bookings/' . $booking['booking_code'])
            ->with(($res['success'] ?? false) ? 'success' : 'error', (string) ($res['message'] ?? 'Simulasi diproses.'));
    }

    /**
     * Official Payment Gateway Webhook Endpoint: POST /webhooks/payment
     * CSRF-exempt; verified via X-Tiketin-Signature (HMAC-SHA256).
     */
    public function webhook(): ResponseInterface
    {
        $rawBody   = (string) $this->request->getBody();
        $signature = (string) $this->request->getHeaderLine('X-Tiketin-Signature');
        $payload   = json_decode($rawBody, true);

        if (! is_array($payload)) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Invalid JSON payload.',
            ]);
        }

        $res = (new PaymentService())->processWebhook($payload, $rawBody, $signature);

        return $this->response
            ->setStatusCode((int) ($res['http_code'] ?? 200))
            ->setJSON([
                'success'    => (bool) ($res['success'] ?? false),
                'idempotent' => (bool) ($res['idempotent'] ?? false),
                'message'    => (string) ($res['message'] ?? ''),
            ]);
    }

    // ---------------------------------------------------------------------
    // Management Portal (Admin & Event Organizer)
    // ---------------------------------------------------------------------

    public function index(): string
    {
        (new BookingService())->releaseExpiredBookings();

        $organizerId = $this->scopeOrganizerId();
        $status      = trim((string) $this->request->getGet('status'));
        $payments    = (new PaymentModel())->getManagedPayments($organizerId, $status ?: null);

        return view('management/payments/index', [
            'title'        => 'Manajemen Pembayaran — TIKETIN',
            'portalPrefix' => $this->portalPrefix(),
            'activeNav'    => 'payments',
            'payments'     => $payments,
            'statusFilter' => $status,
        ]);
    }

    public function verifyManual(int $paymentId): RedirectResponse
    {
        $payment = (new PaymentModel())->find($paymentId);
        if (! $payment) {
            return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $booking = (new BookingModel())->find((int) $payment['booking_id']);
        $event   = $booking ? (new EventModel())->find((int) $booking['event_id']) : null;

        if ($this->currentRole() !== 'admin' && (! $event || (int) $event['organizer_id'] !== $this->currentUserId())) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak verifikasi untuk acara ini.');
        }

        $decision = (string) $this->request->getPost('decision');
        $res      = (new PaymentService())->verifyManualPayment($paymentId, $this->currentUserId(), $decision);

        return redirect()->back()->with($res['success'] ? 'success' : 'error', $res['message']);
    }
}
