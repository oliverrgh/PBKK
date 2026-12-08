<?php

namespace App\Controllers;

use App\Models\CheckInModel;
use App\Models\ETicketModel;
use App\Models\EventModel;
use App\Models\EventOfficerModel;
use App\Services\QRCodeService;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class ValidationController extends BaseController
{
    public function index(): string
    {
        $role = $this->currentRole();
        $uid  = $this->currentUserId();

        $events          = [];
        $allowedEventIds = null;

        if ($role === 'admin') {
            $events = (new EventModel())->getManagedEvents(null);
        } elseif ($role === 'organizer') {
            $events = (new EventModel())->getManagedEvents($uid);
        } else {
            $events          = (new EventOfficerModel())->getAssignedEvents($uid);
            $allowedEventIds = array_map('intval', array_column($events, 'id'));
        }

        $selectedEventId = (int) $this->request->getGet('event_id');
        if ($selectedEventId <= 0 && ! empty($events)) {
            $selectedEventId = (int) $events[0]['id'];
        }

        // Enforce event access scope
        $validIds = array_map('intval', array_column($events, 'id'));
        if ($selectedEventId > 0 && ! in_array($selectedEventId, $validIds, true)) {
            $selectedEventId = ! empty($validIds) ? $validIds[0] : 0;
        }

        $eventStats = ['total' => 0, 'used' => 0, 'remaining' => 0];
        $sampleTickets = [];
        if ($selectedEventId > 0) {
            $etModel = new ETicketModel();
            $allEvTickets = $etModel->where('event_id', $selectedEventId)->where('status !=', 'cancelled')->findAll();
            $usedCount    = count(array_filter($allEvTickets, static fn ($t) => $t['status'] === 'used'));
            $eventStats   = [
                'total'     => count($allEvTickets),
                'used'      => $usedCount,
                'remaining' => max(0, count($allEvTickets) - $usedCount),
            ];
            $sampleTickets = array_slice($allEvTickets, 0, 5);
        }

        $recentCheckIns = (new CheckInModel())->getRecentCheckIns(
            $selectedEventId ?: null,
            $role === 'organizer' ? $uid : null,
            $allowedEventIds,
            25
        );

        return view('management/checkin/index', [
            'title'           => 'Validasi QR & Check-in — TIKETIN',
            'portalPrefix'    => $this->portalPrefix(),
            'activeNav'       => 'checkin',
            'events'          => $events,
            'selectedEventId' => $selectedEventId,
            'eventStats'      => $eventStats,
            'recentCheckIns'  => $recentCheckIns,
            'sampleTickets'   => $sampleTickets,
        ]);
    }

    public function verify(): ResponseInterface|RedirectResponse
    {
        $eventId     = (int) $this->request->getPost('event_id');
        $tokenOrCode = trim((string) $this->request->getPost('qr_code'));

        // Verify officer/organizer is authorized for this event
        if (! $this->isAuthorizedForEvent($eventId)) {
            $err = ['success' => false, 'status' => 'forbidden', 'message' => 'Anda tidak ditugaskan untuk memvalidasi tiket acara ini.', 'csrf_hash' => csrf_hash()];
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(403)->setJSON($err);
            }

            return redirect()->back()->with('error', $err['message']);
        }

        $result                 = (new QRCodeService())->validateAndCheckIn($tokenOrCode, $eventId, $this->currentUserId());
        $result['csrf_hash']    = csrf_hash();
        $result['checked_at']   = format_datetime_id(date('Y-m-d H:i:s'));
        $result['officer_name'] = (string) session()->get('name');
        $result['status_label'] = status_label_id((string) ($result['status'] ?? ''));

        if ($this->request->isAJAX()) {
            return $this->response->setJSON($result);
        }

        return redirect()->to($this->portalPrefix() . '/checkin?event_id=' . $eventId)
            ->with($result['success'] ? 'success' : 'error', $result['message'])
            ->with('last_scan', $result);
    }

    private function isAuthorizedForEvent(int $eventId): bool
    {
        if ($eventId <= 0) {
            return false;
        }
        $role = $this->currentRole();
        $uid  = $this->currentUserId();

        if ($role === 'admin') {
            return (new EventModel())->find($eventId) !== null;
        }
        if ($role === 'organizer') {
            $ev = (new EventModel())->find($eventId);

            return $ev !== null && (int) $ev['organizer_id'] === $uid;
        }

        $assigned = (new EventOfficerModel())->getAssignedEventIds($uid);

        return in_array($eventId, $assigned, true);
    }
}
