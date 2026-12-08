<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table         = 'activity_logs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['user_id', 'activity', 'description', 'ip_address', 'created_at'];

    public function getRecentLogs(int $limit = 50, ?int $userId = null): array
    {
        $db      = \Config\Database::connect();
        $builder = $db->table('activity_logs al')
            ->select('al.*, u.name AS user_name, u.email AS user_email')
            ->join('users u', 'u.id = al.user_id', 'left')
            ->orderBy('al.created_at', 'DESC')
            ->limit($limit);

        if ($userId !== null) {
            $builder->where('al.user_id', $userId);
        }

        return $builder->get()->getResultArray();
    }
}
