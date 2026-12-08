<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\EventOfficerModel;
use App\Models\TicketCategoryModel;
use App\Models\UserModel;
use App\Services\ActivityLogService;
use App\Services\BookingService;
use CodeIgniter\HTTP\RedirectResponse;

class TicketController extends BaseController
{
    public function index(int $eventId): string|RedirectResponse
    {
        (new BookingService())->releaseExpiredBookings();

        $event = $this->findAuthorizedEvent($eventId);
        if (! $event) {
            return redirect()->to($this->portalPrefix() . '/events')->with('error', 'Acara tidak ditemukan atau bukan kewenangan Anda.');
        }

        $tickets          = (new TicketCategoryModel())->getByEvent($eventId, false);
        $assignedOfficers = (new EventOfficerModel())->getOfficersForEvent($eventId);
        $allOfficers      = (new UserModel())->getByRoleName('officer');

        return view('management/tickets/index', [
            'title'            => 'Kategori Tiket & Petugas — ' . $event['event_name'],
            'portalPrefix'     => $this->portalPrefix(),
            'activeNav'        => 'events',
            'event'            => $event,
            'tickets'          => $tickets,
            'assignedOfficers' => $assignedOfficers,
            'allOfficers'      => $allOfficers,
        ]);
    }

    public function store(int $eventId): RedirectResponse
    {
        $event = $this->findAuthorizedEvent($eventId);
        if (! $event) {
            return redirect()->to($this->portalPrefix() . '/events')->with('error', 'Akses ditolak.');
        }

        $rules = [
            'ticket_name'   => 'required|min_length[2]|max_length[120]',
            'price'         => 'required|numeric|greater_than_equal_to[0]',
            'quota'         => 'required|integer|greater_than[0]',
            'max_per_order' => 'required|integer|greater_than[0]|less_than_equal_to[20]',
            'status'        => 'required|in_list[active,inactive]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $saleStart = trim((string) $this->request->getPost('sale_start'));
        $saleEnd   = trim((string) $this->request->getPost('sale_end'));

        $saleStartSql = $saleStart !== '' ? date('Y-m-d H:i:s', strtotime($saleStart)) : null;
        $saleEndSql   = $saleEnd !== '' ? date('Y-m-d H:i:s', strtotime($saleEnd)) : null;

        if ($saleStartSql !== null && $saleEndSql !== null && strtotime($saleEndSql) < strtotime($saleStartSql)) {
            return redirect()->back()->withInput()->with('error', 'Batas akhir penjualan tidak boleh lebih awal dari waktu mulai penjualan.');
        }

        (new TicketCategoryModel())->insert([
            'event_id'      => $eventId,
            'ticket_name'   => trim((string) $this->request->getPost('ticket_name')),
            'description'   => trim((string) $this->request->getPost('description')),
            'price'         => (float) $this->request->getPost('price'),
            'quota'         => (int) $this->request->getPost('quota'),
            'reserved_qty'  => 0,
            'sold_qty'      => 0,
            'max_per_order' => (int) $this->request->getPost('max_per_order'),
            'sale_start'    => $saleStartSql,
            'sale_end'      => $saleEndSql,
            'status'        => (string) $this->request->getPost('status'),
        ]);

        (new ActivityLogService())->log(
            $this->currentUserId(),
            'ticket_category.created',
            "Menambah kategori tiket {$this->request->getPost('ticket_name')} pada {$event['event_name']}"
        );

        return redirect()->to($this->portalPrefix() . '/events/' . $eventId . '/tickets')
            ->with('success', 'Kategori tiket berhasil ditambahkan.');
    }

    public function update(int $ticketId): RedirectResponse
    {
        $tcModel = new TicketCategoryModel();
        $ticket  = $tcModel->find($ticketId);
        if (! $ticket) {
            return redirect()->back()->with('error', 'Kategori tiket tidak ditemukan.');
        }

        $event = $this->findAuthorizedEvent((int) $ticket['event_id']);
        if (! $event) {
            return redirect()->to($this->portalPrefix() . '/events')->with('error', 'Akses ditolak.');
        }

        $rules = [
            'ticket_name'   => 'required|min_length[2]|max_length[120]',
            'price'         => 'required|numeric|greater_than_equal_to[0]',
            'quota'         => 'required|integer|greater_than[0]',
            'max_per_order' => 'required|integer|greater_than[0]|less_than_equal_to[20]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $newQuota = (int) $this->request->getPost('quota');
        $minQuota = (int) $ticket['sold_qty'] + (int) $ticket['reserved_qty'];
        if ($newQuota < $minQuota) {
            return redirect()->back()->with('error', "Kuota tidak boleh lebih kecil dari jumlah terjual + reservasi ({$minQuota}).");
        }

        $saleStart    = trim((string) $this->request->getPost('sale_start'));
        $saleEnd      = trim((string) $this->request->getPost('sale_end'));
        $saleStartSql = $saleStart !== '' ? date('Y-m-d H:i:s', strtotime($saleStart)) : null;
        $saleEndSql   = $saleEnd !== '' ? date('Y-m-d H:i:s', strtotime($saleEnd)) : null;

        if ($saleStartSql !== null && $saleEndSql !== null && strtotime($saleEndSql) < strtotime($saleStartSql)) {
            return redirect()->back()->with('error', 'Batas akhir penjualan tidak boleh lebih awal dari waktu mulai penjualan.');
        }

        $tcModel->update($ticketId, [
            'ticket_name'   => trim((string) $this->request->getPost('ticket_name')),
            'description'   => trim((string) $this->request->getPost('description')),
            'price'         => (float) $this->request->getPost('price'),
            'quota'         => $newQuota,
            'max_per_order' => max(1, (int) $this->request->getPost('max_per_order')),
            'sale_start'    => $saleStartSql,
            'sale_end'      => $saleEndSql,
            'status'        => in_array($this->request->getPost('status'), ['active', 'inactive'], true)
                ? (string) $this->request->getPost('status')
                : $ticket['status'],
        ]);

        return redirect()->back()->with('success', 'Kategori tiket berhasil diperbarui.');
    }

    public function toggleStatus(int $ticketId): RedirectResponse
    {
        $tcModel = new TicketCategoryModel();
        $ticket  = $tcModel->find($ticketId);
        if (! $ticket || ! $this->findAuthorizedEvent((int) $ticket['event_id'])) {
            return redirect()->back()->with('error', 'Kategori tiket tidak ditemukan atau akses ditolak.');
        }

        $next = $ticket['status'] === 'active' ? 'inactive' : 'active';
        $tcModel->update($ticketId, ['status' => $next]);

        return redirect()->back()->with('success', 'Status kategori tiket diubah menjadi ' . status_label_id($next) . '.');
    }

    public function delete(int $ticketId): RedirectResponse
    {
        $tcModel = new TicketCategoryModel();
        $ticket  = $tcModel->find($ticketId);
        if (! $ticket || ! $this->findAuthorizedEvent((int) $ticket['event_id'])) {
            return redirect()->back()->with('error', 'Kategori tiket tidak ditemukan atau akses ditolak.');
        }

        if ((int) $ticket['reserved_qty'] > 0) {
            return redirect()->back()->with('error', 'Kategori tiket masih memiliki reservasi aktif.');
        }

        $tcModel->delete($ticketId);

        return redirect()->back()->with('success', 'Kategori tiket berhasil dihapus.');
    }

    public function assignOfficer(int $eventId): RedirectResponse
    {
        $event = $this->findAuthorizedEvent($eventId);
        if (! $event) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $officerId = (int) $this->request->getPost('officer_id');
        $eoModel   = new EventOfficerModel();

        $exists = $eoModel->where('event_id', $eventId)->where('officer_id', $officerId)->first();
        if ($exists) {
            return redirect()->back()->with('error', 'Petugas tersebut sudah ditugaskan ke acara ini.');
        }

        $eoModel->insert([
            'event_id'    => $eventId,
            'officer_id'  => $officerId,
            'assigned_at' => date('Y-m-d H:i:s'),
        ]);

        (new ActivityLogService())->log($this->currentUserId(), 'officer.assigned', "Menugaskan officer #{$officerId} ke acara {$event['event_name']}");

        return redirect()->back()->with('success', 'Ticket Officer berhasil ditugaskan ke acara ini.');
    }

    public function removeOfficer(int $eventId, int $officerId): RedirectResponse
    {
        if (! $this->findAuthorizedEvent($eventId)) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        (new EventOfficerModel())->where('event_id', $eventId)->where('officer_id', $officerId)->delete();

        return redirect()->back()->with('success', 'Penugasan Ticket Officer dihapus.');
    }

    private function findAuthorizedEvent(int $id): ?array
    {
        $event = (new EventModel())->find($id);
        if (! $event) {
            return null;
        }
        if ($this->currentRole() !== 'admin' && (int) $event['organizer_id'] !== $this->currentUserId()) {
            return null;
        }

        return $event;
    }
}
