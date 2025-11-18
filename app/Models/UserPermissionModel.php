<?php

namespace App\Models;

use CodeIgniter\Model;

class UserPermissionModel extends Model
{
    protected $table            = 'user_permissions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id',
        'permission_id',
        'granted_by'
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'user_id'       => 'required|is_natural_no_zero',
        'permission_id' => 'required|is_natural_no_zero',
        'granted_by'    => 'permit_empty|is_natural_no_zero',
    ];
    
    protected $validationMessages   = [];
    
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['setCreatedAt'];
    protected $beforeUpdate   = [];
    protected $afterInsert    = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Set created_at timestamp
     */
    protected function setCreatedAt(array $data)
    {
        $data['data']['created_at'] = date('Y-m-d H:i:s');
        return $data;
    }

    /**
     * Get permissions for a user
     */
    public function getUserPermissions(int $userId)
    {
        return $this->select('permissions.*')
                    ->join('permissions', 'permissions.id = user_permissions.permission_id')
                    ->where('user_permissions.user_id', $userId)
                    ->where('permissions.status', 'active')
                    ->findAll();
    }

    /**
     * Get permission IDs for a user
     */
    public function getUserPermissionIds(int $userId)
    {
        $permissions = $this->select('permission_id')
                            ->where('user_id', $userId)
                            ->findAll();
        
        return array_column($permissions, 'permission_id');
    }

    /**
     * Check if user has a specific permission
     */
    public function userHasPermission(int $userId, string $permissionSlug)
    {
        $result = $this->select('user_permissions.id')
                       ->join('permissions', 'permissions.id = user_permissions.permission_id')
                       ->where('user_permissions.user_id', $userId)
                       ->where('permissions.permission_slug', $permissionSlug)
                       ->where('permissions.status', 'active')
                       ->first();
        
        return !empty($result);
    }

    /**
     * Assign permissions to user
     */
    public function assignPermissions(int $userId, array $permissionIds, int $grantedBy = null)
    {
        // Remove existing permissions first
        $this->where('user_id', $userId)->delete();

        // Assign new permissions
        if (!empty($permissionIds)) {
            $data = [];
            foreach ($permissionIds as $permissionId) {
                $data[] = [
                    'user_id'       => $userId,
                    'permission_id' => $permissionId,
                    'granted_by'    => $grantedBy,
                    'created_at'    => date('Y-m-d H:i:s')
                ];
            }
            return $this->insertBatch($data);
        }

        return true;
    }

    /**
     * Remove all permissions from user
     */
    public function removeAllPermissions(int $userId)
    {
        return $this->where('user_id', $userId)->delete();
    }

    /**
     * Get users with a specific permission
     */
    public function getUsersWithPermission(int $permissionId)
    {
        return $this->select('users.*')
                    ->join('users', 'users.id = user_permissions.user_id')
                    ->where('user_permissions.permission_id', $permissionId)
                    ->findAll();
    }

    /**
     * Count permissions for a user
     */
    public function countUserPermissions(int $userId)
    {
        return $this->where('user_id', $userId)->countAllResults();
    }
}

