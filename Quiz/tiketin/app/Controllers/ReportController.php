<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Services\ReportService;
use CodeIgniter\HTTP\ResponseInterface;

class ReportController extends BaseController
{
    public function index(): string
    {
        $organizerId = $this->scopeOrganizerId();
        $type        = (string) ($this->request->getGet('type') ?: 'sales');
        if (! array_key_exists($type, ReportService::REPORT_TYPES)) {
            $type = 'sales';
        }

        $filters = [
            'start_date' => trim((string) $this->request->getGet('start_date')),
            'end_date'   => trim((string) $this->request->getGet('end_date')),
            'event_id'   => (int) $this->request->getGet('event_id'),
        ];

        $report = (new ReportService())->buildReport($type, $filters, $organizerId);
        $events = (new EventModel())->getManagedEvents($organizerId);

        return view('management/reports/index', [
            'title'        => 'Laporan & Analitik — TIKETIN',
            'portalPrefix' => $this->portalPrefix(),
            'activeNav'    => 'reports',
            'reportTypes'  => ReportService::REPORT_TYPES,
            'currentType'  => $type,
            'filters'      => $filters,
            'report'       => $report,
            'events'       => $events,
        ]);
    }

    public function exportPdf(): ResponseInterface
    {
        $organizerId = $this->scopeOrganizerId();
        $type        = (string) ($this->request->getGet('type') ?: 'sales');
        if (! array_key_exists($type, ReportService::REPORT_TYPES)) {
            $type = 'sales';
        }

        $filters = [
            'start_date' => trim((string) $this->request->getGet('start_date')),
            'end_date'   => trim((string) $this->request->getGet('end_date')),
            'event_id'   => (int) $this->request->getGet('event_id'),
        ];

        $pdfBytes = (new ReportService())->exportPdf($type, $filters, $organizerId);
        $filename = 'TIKETIN-Laporan-' . $type . '-' . date('Ymd') . '.pdf';

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($pdfBytes);
    }

    public function exportExcel(): ResponseInterface
    {
        $organizerId = $this->scopeOrganizerId();
        $type        = (string) ($this->request->getGet('type') ?: 'sales');
        if (! array_key_exists($type, ReportService::REPORT_TYPES)) {
            $type = 'sales';
        }

        $filters = [
            'start_date' => trim((string) $this->request->getGet('start_date')),
            'end_date'   => trim((string) $this->request->getGet('end_date')),
            'event_id'   => (int) $this->request->getGet('event_id'),
        ];

        $xlsxBytes = (new ReportService())->exportExcel($type, $filters, $organizerId);
        $filename  = 'TIKETIN-Laporan-' . $type . '-' . date('Ymd') . '.xlsx';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($xlsxBytes);
    }
}
