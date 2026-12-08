<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SampleTransactionSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->db->table('bookings')->countAllResults() > 0) {
            return;
        }

        $rennard = $this->db->table('users')->where('email', 'rennard@tiketin.local')->get()->getRowArray();
        $nathan  = $this->db->table('users')->where('email', 'nathan@tiketin.local')->get()->getRowArray();
        $officer = $this->db->table('users')->where('email', 'officer@tiketin.local')->get()->getRowArray();
        $admin   = $this->db->table('users')->where('email', 'admin@tiketin.local')->get()->getRowArray();

        $events = $this->db->table('events')->get()->getResultArray();
        $bySlug = [];
        foreach ($events as $e) {
            $bySlug[$e['slug']] = $e;
        }

        $samples = [
            [
                'code'       => 'TKT-20261201-A101',
                'user'       => $rennard,
                'event'      => $bySlug['indonesia-ai-cloud-summit-2026'],
                'ticketName' => 'VIP Executive Pass',
                'qty'        => 2,
                'status'     => 'paid',
                'method'     => 'qris',
                'channel'    => 'QRIS Dynamic',
                'daysAgo'    => 4,
                'checkinOne' => true,
            ],
            [
                'code'       => 'TKT-20261201-B204',
                'user'       => $rennard,
                'event'      => $bySlug['nusantara-symphony-live-in-concert'],
                'ticketName' => 'Festival Standing',
                'qty'        => 2,
                'status'     => 'paid',
                'method'     => 'virtual_account',
                'channel'    => 'BCA Virtual Account',
                'daysAgo'    => 3,
                'checkinOne' => false,
            ],
            [
                'code'       => 'TKT-20261201-C309',
                'user'       => $nathan,
                'event'      => $bySlug['national-informatics-olympiad-career-fair-2026'],
                'ticketName' => 'Olympiad Participant',
                'qty'        => 1,
                'status'     => 'paid',
                'method'     => 'e_wallet',
                'channel'    => 'GoPay',
                'daysAgo'    => 2,
                'checkinOne' => true,
            ],
            [
                'code'       => 'TKT-20261202-D412',
                'user'       => $nathan,
                'event'      => $bySlug['surabaya-indie-soundscape-festival'],
                'ticketName' => 'VIP Lounge',
                'qty'        => 2,
                'status'     => 'paid',
                'method'     => 'virtual_account',
                'channel'    => 'Mandiri Virtual Account',
                'daysAgo'    => 1,
                'checkinOne' => false,
            ],
            [
                'code'       => 'TKT-20261202-E518',
                'user'       => $rennard,
                'event'      => $bySlug['surabaya-devfest-open-source-meetup'],
                'ticketName' => 'Supporter Ticket',
                'qty'        => 1,
                'status'     => 'paid',
                'method'     => 'qris',
                'channel'    => 'QRIS Dynamic',
                'daysAgo'    => 0,
                'checkinOne' => false,
            ],
        ];

        $adminFee = 5000;

        foreach ($samples as $idx => $s) {
            $tc = $this->db->table('ticket_categories')
                ->where('event_id', $s['event']['id'])
                ->where('ticket_name', $s['ticketName'])
                ->get()
                ->getRowArray();
            if (! $tc) {
                continue;
            }

            $ts       = date('Y-m-d H:i:s', strtotime("-{$s['daysAgo']} days -2 hours"));
            $subtotal = (float) $tc['price'] * $s['qty'];
            $total    = $subtotal + $adminFee;

            $this->db->table('bookings')->insert([
                'booking_code'   => $s['code'],
                'user_id'        => $s['user']['id'],
                'event_id'       => $s['event']['id'],
                'customer_name'  => $s['user']['name'],
                'customer_email' => $s['user']['email'],
                'customer_phone' => $s['user']['phone'],
                'booking_date'   => $ts,
                'subtotal'       => $subtotal,
                'admin_fee'      => $adminFee,
                'discount'       => 0,
                'total_amount'   => $total,
                'status'         => $s['status'],
                'expired_at'     => date('Y-m-d H:i:s', strtotime($ts . ' +15 minutes')),
                'created_at'     => $ts,
                'updated_at'     => $ts,
            ]);
            $bookingId = (int) $this->db->insertID();

            $this->db->table('booking_items')->insert([
                'booking_id'           => $bookingId,
                'ticket_category_id'   => $tc['id'],
                'ticket_name_snapshot' => $tc['ticket_name'],
                'quantity'             => $s['qty'],
                'unit_price'           => $tc['price'],
                'subtotal'             => $subtotal,
                'created_at'           => $ts,
                'updated_at'           => $ts,
            ]);
            $itemId = (int) $this->db->insertID();

            $payRef = 'PAY-' . strtoupper(substr(md5($s['code']), 0, 10));
            $this->db->table('payments')->insert([
                'booking_id'        => $bookingId,
                'payment_reference' => $payRef,
                'payment_method'    => $s['method'],
                'payment_channel'   => $s['channel'],
                'amount'            => $total,
                'payment_status'    => 'paid',
                'verified_by'       => $admin['id'],
                'paid_at'           => date('Y-m-d H:i:s', strtotime($ts . ' +4 minutes')),
                'created_at'        => $ts,
                'updated_at'        => $ts,
            ]);
            $paymentId = (int) $this->db->insertID();

            $payload = json_encode([
                'gateway_event_id'  => 'EVT-SEED-' . ($idx + 1),
                'payment_reference' => $payRef,
                'amount'            => $total,
                'status'            => 'paid',
                'timestamp'         => $ts,
            ]);
            $this->db->table('payment_logs')->insert([
                'payment_id'       => $paymentId,
                'gateway_event_id' => 'EVT-SEED-' . ($idx + 1),
                'payload'          => $payload,
                'signature_valid'  => 1,
                'processed_at'     => date('Y-m-d H:i:s', strtotime($ts . ' +4 minutes')),
                'created_at'       => date('Y-m-d H:i:s', strtotime($ts . ' +4 minutes')),
            ]);

            for ($i = 1; $i <= $s['qty']; $i++) {
                $ticketCode = sprintf('ETK-%d%02d-%s', $bookingId, $i, strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)));
                $qrToken    = bin2hex(random_bytes(24));
                $isUsed     = ($s['checkinOne'] && $i === 1);

                $this->db->table('e_tickets')->insert([
                    'booking_item_id' => $itemId,
                    'booking_id'      => $bookingId,
                    'event_id'        => $s['event']['id'],
                    'ticket_code'     => $ticketCode,
                    'attendee_name'   => $i === 1 ? $s['user']['name'] : $s['user']['name'] . ' (Tamu ' . $i . ')',
                    'attendee_email'  => $s['user']['email'],
                    'qr_token'        => $qrToken,
                    'status'          => $isUsed ? 'used' : 'valid',
                    'issued_at'       => date('Y-m-d H:i:s', strtotime($ts . ' +4 minutes')),
                    'created_at'      => $ts,
                    'updated_at'      => $ts,
                ]);
                $eTicketId = (int) $this->db->insertID();

                if ($isUsed) {
                    $checkinAt = date('Y-m-d H:i:s', strtotime($ts . ' +1 hour'));
                    $this->db->table('check_ins')->insert([
                        'e_ticket_id'  => $eTicketId,
                        'officer_id'   => $officer['id'],
                        'event_id'     => $s['event']['id'],
                        'checkin_time' => $checkinAt,
                        'status'       => 'success',
                        'notes'        => 'Check-in awal terverifikasi QR Gate A',
                        'created_at'   => $checkinAt,
                    ]);
                }
            }
        }

        // Seed initial audit logs
        $logs = [
            ['user_id' => $admin['id'], 'activity' => 'system.seed', 'description' => 'Inisialisasi katalog 10 acara & 5 kategori tiket TIKETIN', 'ip_address' => '127.0.0.1', 'created_at' => date('Y-m-d H:i:s', strtotime('-5 days'))],
            ['user_id' => $rennard['id'], 'activity' => 'booking.paid', 'description' => 'Pembayaran booking TKT-20261201-A101 terverifikasi via QRIS', 'ip_address' => '127.0.0.1', 'created_at' => date('Y-m-d H:i:s', strtotime('-4 days'))],
            ['user_id' => $officer['id'], 'activity' => 'ticket.checkin', 'description' => 'Validasi QR check-in berhasil untuk Indonesia AI & Cloud Summit 2026', 'ip_address' => '127.0.0.1', 'created_at' => date('Y-m-d H:i:s', strtotime('-3 days'))],
        ];
        $this->db->table('activity_logs')->insertBatch($logs);
    }
}
