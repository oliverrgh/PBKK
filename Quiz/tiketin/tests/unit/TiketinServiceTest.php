<?php

namespace Tests\Unit;

use App\Services\PaymentService;
use App\Services\QRCodeService;
use App\Services\ReportService;
use App\Services\TicketService;
use CodeIgniter\Test\CIUnitTestCase;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;

final class TiketinServiceTest extends CIUnitTestCase
{
    public function testCalculateAvailableStockFormula(): void
    {
        $service = new TicketService();
        // PRD 8.4: Available = Quota - Reserved Qty - Sold Qty
        $this->assertSame(65, $service->calculateAvailable(100, 10, 25));
        $this->assertSame(0, $service->calculateAvailable(50, 10, 40));
        $this->assertSame(0, $service->calculateAvailable(50, 20, 40)); // never negative
    }

    public function testCalculatePricingMatchesPrdRule(): void
    {
        $service = new TicketService();
        // PRD 11.1 Example: VIP Rp250.000 x 2 + Admin Fee Rp5.000 - Discount Rp0 = Rp505.000
        $res = $service->calculatePricing(250000.0, 2, 5000.0, 0.0);

        $this->assertSame(500000.0, $res['subtotal']);
        $this->assertSame(5000.0, $res['admin_fee']);
        $this->assertSame(0.0, $res['discount']);
        $this->assertSame(505000.0, $res['total_amount']);
    }

    public function testWebhookHmacSignatureVerification(): void
    {
        $service = new PaymentService();
        $payload = json_encode([
            'gateway_event_id'  => 'EVT-TEST-001',
            'payment_reference' => 'PAY-TEST-001',
            'amount'            => 505000,
            'status'            => 'paid',
        ]);

        $validSig = $service->computeSignature($payload);
        $this->assertTrue($service->verifySignature($payload, $validSig));
        $this->assertFalse($service->verifySignature($payload, 'tampered-signature'));
        $this->assertFalse($service->verifySignature($payload . ' ', $validSig));
    }

    public function testQrCodeGeneratesValidSvgDataUri(): void
    {
        $qrService = new QRCodeService();
        $token     = bin2hex(random_bytes(24));
        $dataUri   = $qrService->generateSvgDataUri($token, 5);

        $this->assertStringStartsWith('data:image/svg+xml;base64,', $dataUri);
        $decoded = base64_decode(substr($dataUri, strlen('data:image/svg+xml;base64,')), true);
        $this->assertIsString($decoded);
        $this->assertStringContainsString('<svg', $decoded);
    }

    public function testETicketPdfRenderingWorksWithoutGd(): void
    {
        helper('tiketin');
        $qrDataUri = (new QRCodeService())->generateSvgDataUri('sample-qr-token-123456', 5);
        $ticket    = [
            'ticket_code'          => 'ETK-101-TEST99',
            'booking_code'         => 'TKT-20261202-TEST01',
            'attendee_name'        => 'Rennard Filbert Tanjaya',
            'attendee_email'       => 'rennard@tiketin.local',
            'ticket_name_snapshot' => 'VIP Executive Pass',
            'unit_price'           => 550000,
            'event_name'           => 'Indonesia AI & Cloud Summit 2026',
            'category_name'        => 'Seminar & Workshop',
            'organizer_name'       => 'Nusantara Event Studio',
            'event_date'           => '2026-12-20',
            'start_time'           => '08:30:00',
            'end_time'             => '17:00:00',
            'venue'                => 'Dyandra Convention Center',
            'city'                 => 'Surabaya',
            'address'              => 'Jl. Basuki Rahmat No. 93-105',
            'status'               => 'valid',
            'issued_at'            => '2026-12-02 12:00:00',
            'qr_token'             => 'sample-qr-token-123456',
        ];

        $pdfBytes = (new ReportService())->renderETicketPdf($ticket, $qrDataUri);
        $this->assertStringStartsWith('%PDF-', $pdfBytes);
        $this->assertGreaterThan(2000, strlen($pdfBytes));
    }

    public function testOpenSpoutXlsxWriterCreatesValidWorkbook(): void
    {
        $tmpFile = WRITEPATH . 'cache/test-export-' . uniqid('', true) . '.xlsx';
        $writer  = new Writer();
        $writer->openToFile($tmpFile);
        $writer->addRow(Row::fromValues(['Kode', 'Acara', 'Total']));
        $writer->addRow(Row::fromValues(['TKT-01', 'AI Summit', 'Rp 505.000']));
        $writer->close();

        $this->assertFileExists($tmpFile);
        $bytes = file_get_contents($tmpFile);
        $this->assertIsString($bytes);
        $this->assertStringStartsWith("PK\x03\x04", $bytes); // Valid XLSX ZIP header
        @unlink($tmpFile);
    }
}
