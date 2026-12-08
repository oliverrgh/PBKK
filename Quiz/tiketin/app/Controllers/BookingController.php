<?php

namespace App\Controllers;

use App\Models\BookingItemModel;
use App\Models\BookingModel;
use App\Models\ETicketModel;
use App\Models\EventModel;
use App\Models\PaymentModel;
use App\Services\BookingService;
use App\Services\PaymentService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class BookingController extends BaseController
{
    // ---------------------------------------------------------------------
    // Customer Portal: Booking History, Create Booking, Detail & Cancel
    // ---------------------------------------------------------------------

    public function index(): string
    {
        (new BookingService())->releaseExpiredBookings();

        $status   = trim((string) $this->request->getGet('status'));
        $bookings = (new BookingModel())->getCustomerBookings($this->currentUserId(), $status ?: null);

        return view('customer/bookings/index', [
            'title'        => 'Riwayat Pemesanan — TIKETIN',
            'activeMenu'   => 'bookings',
            'bookings'     => $bookings,
            'statusFilter' => $status,
        ]);
    }

    public function store(): RedirectResponse
    {
        $eventId = (int) $this->request->getPost('event_id');
        $qtyMap  = $this->request->getPost('quantities');
        if (! is_array($qtyMap)) {
            $qtyMap = [];
        }

        $rules = [
            'event_id'       => 'required|integer',
            'customer_name'  => 'required|min_length[3]|max_length[120]',
            'customer_email' => 'required|valid_email|max_length[150]',
            'customer_phone' => 'required|min_length[8]|max_length[25]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $service = new BookingService();
        $result  = $service->createBooking($this->currentUserId(), $eventId, $qtyMap, [
            'customer_name'  => $this->request->getPost('customer_name'),
            'customer_email' => $this->request->getPost('customer_email'),
            'customer_phone' => $this->request->getPost('customer_phone'),
        ]);

        if (! $result['success']) {
            return redirect()->back()->withInput()->with('error', $result['message']);
        }

        return redirect()->to('/customer/bookings/' . $result['booking_code'])
            ->with('success', 'Booking ' . $result['booking_code'] . ' berhasil dibuat! Selesaikan pembayaran sebelum waktu reservasi berakhir.');
    }

    public function show(string $bookingCode): string
    {
        (new BookingService())->releaseExpiredBookings();

        $booking = (new BookingModel())->findDetailByCode($bookingCode);
        if (! $booking || (int) $booking['user_id'] !== $this->currentUserId()) {
            throw PageNotFoundException::forPageNotFound('Data booking tidak ditemukan.');
        }

        $items    = (new BookingItemModel())->getByBooking((int) $booking['id']);
        $payments = (new PaymentModel())->getByBooking((int) $booking['id']);
        $tickets  = (new ETicketModel())->where('booking_id', (int) $booking['id'])->findAll();

        $activePayment = null;
        foreach ($payments as $p) {
            if ($p['payment_status'] === 'pending') {
                $activePayment = $p;
                break;
            }
        }

        return view('customer/bookings/detail', [
            'title'         => 'Booking ' . $booking['booking_code'] . ' — TIKETIN',
            'activeMenu'    => 'bookings',
            'booking'       => $booking,
            'items'         => $items,
            'payments'      => $payments,
            'activePayment' => $activePayment,
            'tickets'       => $tickets,
        ]);
    }

    public function cancel(string $bookingCode): RedirectResponse
    {
        $booking = (new BookingModel())->findDetailByCode($bookingCode);
        if (! $booking || (int) $booking['user_id'] !== $this->currentUserId()) {
            return redirect()->to('/customer/bookings')->with('error', 'Booking tidak ditemukan.');
        }

        $result = (new BookingService())->cancelBooking((int) $booking['id'], $this->currentUserId(), 'Dibatalkan oleh Customer');

        return redirect()->to('/customer/bookings/' . $bookingCode)
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    // ---------------------------------------------------------------------
    // Management Portal (Admin & Event Organizer)
    // ---------------------------------------------------------------------

    public function adminIndex(): string
    {
        (new BookingService())->releaseExpiredBookings();

        $organizerId = $this->scopeOrganizerId();
        $status      = trim((string) $this->request->getGet('status'));
        $eventId     = (int) $this->request->getGet('event_id');

        $bookings = (new BookingModel())->getManagedBookings($organizerId, $status ?: null, $eventId ?: null);
        $events   = (new EventModel())->getManagedEvents($organizerId);

        return view('management/bookings/index', [
            'title'        => 'Manajemen Pemesanan — TIKETIN',
            'portalPrefix' => $this->portalPrefix(),
            'activeNav'    => 'bookings',
            'bookings'     => $bookings,
            'events'       => $events,
            'statusFilter' => $status,
            'eventFilter'  => $eventId,
        ]);
    }

    public function adminShow(string $bookingCode): string|RedirectResponse
    {
        (new BookingService())->releaseExpiredBookings();

        $booking = (new BookingModel())->findDetailByCode($bookingCode);
        if (! $booking) {
            return redirect()->to($this->portalPrefix() . '/bookings')->with('error', 'Booking tidak ditemukan.');
        }

        if ($this->currentRole() !== 'admin' && (int) $booking['organizer_id'] !== $this->currentUserId()) {
            return redirect()->to($this->portalPrefix() . '/bookings')->with('error', 'Anda tidak memiliki akses ke booking acara ini.');
        }

        $items    = (new BookingItemModel())->getByBooking((int) $booking['id']);
        $payments = (new PaymentModel())->getByBooking((int) $booking['id']);
        $tickets  = (new ETicketModel())->where('booking_id', (int) $booking['id'])->findAll();

        return view('management/bookings/detail', [
            'title'        => 'Detail Booking ' . $booking['booking_code'] . ' — TIKETIN',
            'portalPrefix' => $this->portalPrefix(),
            'activeNav'    => 'bookings',
            'booking'      => $booking,
            'items'        => $items,
            'payments'     => $payments,
            'tickets'      => $tickets,
        ]);
    }

    public function adminCancel(int $bookingId): RedirectResponse
    {
        $booking = (new BookingModel())->find($bookingId);
        if (! $booking) {
            return redirect()->back()->with('error', 'Booking tidak ditemukan.');
        }

        $event = (new EventModel())->find((int) $booking['event_id']);
        if ($this->currentRole() !== 'admin' && (! $event || (int) $event['organizer_id'] !== $this->currentUserId())) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $res = (new BookingService())->cancelBooking($bookingId, $this->currentUserId(), 'Dibatalkan oleh Pengelola');

        return redirect()->back()->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function adminRefund(int $bookingId): RedirectResponse
    {
        $booking = (new BookingModel())->find($bookingId);
        if (! $booking) {
            return redirect()->back()->with('error', 'Booking tidak ditemukan.');
        }

        $event = (new EventModel())->find((int) $booking['event_id']);
        if ($this->currentRole() !== 'admin' && (! $event || (int) $event['organizer_id'] !== $this->currentUserId())) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $res = (new PaymentService())->refundBooking($bookingId, $this->currentUserId());

        return redirect()->back()->with($res['success'] ? 'success' : 'error', $res['message']);
    }
}
