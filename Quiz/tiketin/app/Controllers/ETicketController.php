<?php

namespace App\Controllers;

use App\Models\ETicketModel;
use App\Models\EventModel;
use App\Services\QRCodeService;
use App\Services\ReportService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class ETicketController extends BaseController
{
    public function index(): string
    {
        $tickets   = (new ETicketModel())->getCustomerTickets($this->currentUserId());
        $qrService = new QRCodeService();

        foreach ($tickets as &$t) {
            $t['qr_data_uri'] = $qrService->generateSvgDataUri($t['qr_token'], 5);
        }
        unset($t);

        return view('customer/tickets/index', [
            'title'      => 'Tiket Saya (E-Ticket) — TIKETIN',
            'activeMenu' => 'tickets',
            'tickets'    => $tickets,
        ]);
    }

    public function show(string $ticketCode): string
    {
        $ticket = (new ETicketModel())->findDetailByCode($ticketCode);
        if (! $ticket) {
            throw PageNotFoundException::forPageNotFound('E-Ticket tidak ditemukan.');
        }

        // Enforce ownership (Customer owns it, or Admin, or owning Organizer)
        $role = $this->currentRole();
        $uid  = $this->currentUserId();
        $allowed = ($role === 'admin')
            || ((int) $ticket['user_id'] === $uid)
            || ($role === 'organizer' && (int) $ticket['organizer_id'] === $uid);

        if (! $allowed) {
            throw PageNotFoundException::forPageNotFound('E-Ticket tidak ditemukan.');
        }

        $qrDataUri = (new QRCodeService())->generateSvgDataUri($ticket['qr_token'], 7);

        return view('customer/tickets/show', [
            'title'      => 'E-Ticket ' . $ticket['ticket_code'] . ' — TIKETIN',
            'activeMenu' => 'tickets',
            'ticket'     => $ticket,
            'qrDataUri'  => $qrDataUri,
        ]);
    }

    public function downloadPdf(string $ticketCode): ResponseInterface
    {
        $ticket = (new ETicketModel())->findDetailByCode($ticketCode);
        if (! $ticket) {
            throw PageNotFoundException::forPageNotFound('E-Ticket tidak ditemukan.');
        }

        $role    = $this->currentRole();
        $uid     = $this->currentUserId();
        $allowed = ($role === 'admin')
            || ((int) $ticket['user_id'] === $uid)
            || ($role === 'organizer' && (int) $ticket['organizer_id'] === $uid);

        if (! $allowed) {
            throw PageNotFoundException::forPageNotFound('E-Ticket tidak ditemukan.');
        }

        $qrDataUri = (new QRCodeService())->generateSvgDataUri($ticket['qr_token'], 6);
        $pdfBytes  = (new ReportService())->renderETicketPdf($ticket, $qrDataUri);

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="TIKETIN-' . $ticket['ticket_code'] . '.pdf"')
            ->setBody($pdfBytes);
    }

    public function manageIndex(): string
    {
        $organizerId = $this->scopeOrganizerId();
        $eventId     = (int) $this->request->getGet('event_id');
        $status      = trim((string) $this->request->getGet('status'));

        $tickets = (new ETicketModel())->getManagedTickets($organizerId, $eventId ?: null, $status ?: null);
        $events  = (new EventModel())->getManagedEvents($organizerId);

        return view('management/tickets/issued', [
            'title'        => 'Daftar E-Ticket & Peserta — TIKETIN',
            'portalPrefix' => $this->portalPrefix(),
            'activeNav'    => 'etickets',
            'tickets'      => $tickets,
            'events'       => $events,
            'eventFilter'  => $eventId,
            'statusFilter' => $status,
        ]);
    }
}
