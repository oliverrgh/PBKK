<?php

namespace App\Services;

use App\Models\ActivityLogModel;

class ActivityLogService
{
    public function log(?int $userId, string $activity, string $description, ?string $ipAddress = null): void
    {
        try {
            if ($ipAddress === null) {
                $request   = service('request');
                $ipAddress = method_exists($request, 'getIPAddress') ? $request->getIPAddress() : '127.0.0.1';
            }

            (new ActivityLogModel())->insert([
                'user_id'     => $userId,
                'activity'    => $activity,
                'description' => $description,
                'ip_address'  => $ipAddress ?: '127.0.0.1',
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'ActivityLogService error: ' . $e->getMessage());
        }
    }
}
