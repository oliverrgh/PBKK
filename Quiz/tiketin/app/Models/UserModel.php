<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table          = 'users';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'role_id',
        'name',
        'email',
        'password',
        'phone',
        'status',
        'reset_token',
        'reset_expires_at',
    ];

    public function findWithRoleByEmail(string $email): ?array
    {
        return $this->select('users.*, roles.role_name, roles.display_name AS role_display_name')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.email', $email)
            ->first();
    }

    public function findWithRole(int $id): ?array
    {
        return $this->select('users.*, roles.role_name, roles.display_name AS role_display_name')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.id', $id)
            ->first();
    }

    public function getUsersWithRoles(?string $roleFilter = null, ?string $statusFilter = null, ?string $search = null): array
    {
        $builder = $this->select('users.*, roles.role_name, roles.display_name AS role_display_name')
            ->join('roles', 'roles.id = users.role_id')
            ->orderBy('users.created_at', 'DESC');

        if (! empty($roleFilter)) {
            $builder->where('roles.role_name', $roleFilter);
        }

        if (! empty($statusFilter)) {
            $builder->where('users.status', $statusFilter);
        }

        if (! empty($search)) {
            $builder->groupStart()
                ->like('users.name', $search)
                ->orLike('users.email', $search)
                ->orLike('users.phone', $search)
                ->groupEnd();
        }

        return $builder->findAll();
    }

    public function getByRoleName(string $roleName): array
    {
        return $this->select('users.*, roles.role_name, roles.display_name AS role_display_name')
            ->join('roles', 'roles.id = users.role_id')
            ->where('roles.role_name', $roleName)
            ->where('users.status', 'active')
            ->orderBy('users.name', 'ASC')
            ->findAll();
    }
}
