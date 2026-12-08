<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Tiketin extends BaseConfig
{
    public string $appName = 'TIKETIN';

    public string $appTagline = 'Online Ticket Booking & Management System';

    public float $adminFee = 5000.0;

    public int $bookingExpiryMinutes = 15;

    public string $webhookSecret = 'tiketin-sandbox-hmac-secret-2026';

    public string $gatewayMode = 'sandbox';

    public string $supportEmail = 'support@tiketin.local';

    public string $supportPhone = '+62 31 5994 251';
}
