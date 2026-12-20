<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\StudioModel;
use CodeIgniter\HTTP\RedirectResponse;

class BookingController extends BaseController
{
    public function create(int $studioId): string|RedirectResponse
    {
        $studioModel  = new StudioModel();
        $bookingModel = new BookingModel();

        $studio = $studioModel->find($studioId);
        if (! $studio) {
            return redirect()->to('/')->with('error', 'Studio yang dipilih tidak ditemukan.');
        }

        if ($studio['status'] !== 'available') {
            return redirect()->to('/')->with('error', 'Maaf, studio ini sedang dalam perawatan (maintenance).');
        }

        $upcomingSlots = $bookingModel->getUpcomingBookedSlots($studioId, 12);

        return view('booking/create', [
            'title'         => 'Booking ' . $studio['name'] . ' — StudioSync',
            'studio'        => $studio,
            'upcomingSlots' => $upcomingSlots,
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'studio_id'    => 'required|is_natural_no_zero',
            'booking_date' => 'required|valid_date[Y-m-d]',
            'start_hour'   => 'required|integer|greater_than_equal_to[9]|less_than_equal_to[22]',
            'duration'     => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[6]',
            'notes'        => 'permit_empty|max_length[500]',
        ];

        $paymentFile = $this->request->getFile('payment_proof');
        if ($paymentFile && $paymentFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['payment_proof'] = 'uploaded[payment_proof]|is_image[payment_proof]|mime_in[payment_proof,image/jpg,image/jpeg,image/png,image/webp]|ext_in[payment_proof,jpg,jpeg,png,webp]|max_size[payment_proof,2048]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $studioId    = (int) $this->request->getPost('studio_id');
        $bookingDate = (string) $this->request->getPost('booking_date');
        $startHour   = (int) $this->request->getPost('start_hour');
        $duration    = (int) $this->request->getPost('duration');
        $endHour     = $startHour + $duration;

        if ($bookingDate < date('Y-m-d')) {
            return redirect()->back()->withInput()->with('error', 'Tanggal booking tidak boleh di masa lalu.');
        }

        if ($startHour < 9 || $endHour > 23) {
            return redirect()->back()->withInput()->with('error', 'Jam operasional StudioSync adalah 09:00 hingga 23:00 WIB.');
        }

        $studioModel = new StudioModel();
        $studio      = $studioModel->find($studioId);

        if (! $studio || $studio['status'] !== 'available') {
            return redirect()->to('/')->with('error', 'Studio tidak tersedia untuk dibooking saat ini.');
        }

        $startTime = sprintf('%02d:00:00', $startHour);
        $endTime   = sprintf('%02d:00:00', $endHour);

        $bookingModel = new BookingModel();
        if ($bookingModel->isSlotBooked($studioId, $bookingDate, $startTime, $endTime)) {
            return redirect()->back()->withInput()->with('error', 'Jadwal yang Anda pilih bentrok dengan booking lain. Silakan pilih jam atau tanggal berbeda.');
        }

        $paymentProofName = null;
        if ($paymentFile && $paymentFile->isValid() && ! $paymentFile->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/payments';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $paymentProofName = $paymentFile->getRandomName();
            $paymentFile->move($uploadDir, $paymentProofName);
        }

        $totalPrice  = $duration * (int) $studio['price_per_hour'];
        $bookingCode = $bookingModel->generateBookingCode($bookingDate);

        $bookingModel->insert([
            'booking_code'  => $bookingCode,
            'user_id'       => (int) session()->get('user_id'),
            'studio_id'     => $studioId,
            'booking_date'  => $bookingDate,
            'start_time'    => $startTime,
            'end_time'      => $endTime,
            'duration'      => $duration,
            'total_price'   => $totalPrice,
            'payment_proof' => $paymentProofName,
            'status'        => 'pending',
            'notes'         => trim((string) $this->request->getPost('notes')) ?: null,
        ]);

        return redirect()->to('/my-bookings')
            ->with('success', "Booking berhasil dibuat dengan kode {$bookingCode}. Menunggu verifikasi admin.");
    }

    public function myBookings(): string
    {
        $bookingModel = new BookingModel();
        $bookings     = $bookingModel->getUserBookings((int) session()->get('user_id'));

        return view('booking/my_bookings', [
            'title'    => 'Booking Saya — StudioSync',
            'bookings' => $bookings,
        ]);
    }

    public function uploadPayment(int $id): RedirectResponse
    {
        $bookingModel = new BookingModel();
        $booking      = $bookingModel->find($id);

        if (! $booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/my-bookings')->with('error', 'Booking tidak ditemukan.');
        }

        if ($booking['status'] === 'cancelled') {
            return redirect()->to('/my-bookings')->with('error', 'Tidak dapat mengunggah bukti pembayaran untuk booking yang dibatalkan.');
        }

        $rules = [
            'payment_proof' => 'uploaded[payment_proof]|is_image[payment_proof]|mime_in[payment_proof,image/jpg,image/jpeg,image/png,image/webp]|ext_in[payment_proof,jpg,jpeg,png,webp]|max_size[payment_proof,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/my-bookings')->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('payment_proof');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->to('/my-bookings')->with('error', 'Gagal memproses file bukti pembayaran.');
        }

        $uploadDir = FCPATH . 'uploads/payments';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        if (! empty($booking['payment_proof'])) {
            $oldPath = $uploadDir . DIRECTORY_SEPARATOR . $booking['payment_proof'];
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);

        $bookingModel->update($id, ['payment_proof' => $newName]);

        return redirect()->to('/my-bookings')->with('success', 'Bukti pembayaran berhasil diunggah.');
    }

    public function cancel(int $id): RedirectResponse
    {
        $bookingModel = new BookingModel();
        $booking      = $bookingModel->find($id);

        if (! $booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/my-bookings')->with('error', 'Booking tidak ditemukan.');
        }

        if ($booking['status'] !== 'pending') {
            return redirect()->to('/my-bookings')->with('error', 'Hanya booking dengan status pending yang dapat dibatalkan.');
        }

        $bookingModel->update($id, ['status' => 'cancelled']);

        return redirect()->to('/my-bookings')->with('success', 'Booking ' . $booking['booking_code'] . ' berhasil dibatalkan.');
    }
}
