<?php

namespace App\Models;

use CodeIgniter\Model;

class StudioModel extends Model
{
    public const ROOM_TYPES = ['Rehearsal', 'Recording', 'Mixing', 'Podcast'];

    protected $table            = 'studios';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name',
        'room_type',
        'capacity',
        'equipment',
        'price_per_hour',
        'description',
        'image',
        'status',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getFiltered(?string $roomType = null, bool $onlyAvailable = false): array
    {
        $builder = $this->orderBy('status', 'ASC')->orderBy('price_per_hour', 'ASC');

        if ($roomType !== null && in_array($roomType, self::ROOM_TYPES, true)) {
            $builder->where('room_type', $roomType);
        }

        if ($onlyAvailable) {
            $builder->where('status', 'available');
        }

        return $builder->findAll();
    }
}
