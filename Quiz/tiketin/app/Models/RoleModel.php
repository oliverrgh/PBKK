<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table         = 'roles';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['role_name', 'display_name', 'description'];

    public function findByName(string $roleName): ?array
    {
        return $this->where('role_name', $roleName)->first();
    }
}
