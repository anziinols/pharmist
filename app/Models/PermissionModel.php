<?php

namespace App\Models;

use CodeIgniter\Model;

class PermissionModel extends Model
{
    protected $table            = 'permissions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'permission_name',
        'permission_slug',
        'description',
        'category',
        'status'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'permission_name' => 'required|min_length[3]|max_length[100]|is_unique[permissions.permission_name,id,{id}]',
        'permission_slug' => 'required|min_length[3]|max_length[100]|alpha_dash|is_unique[permissions.permission_slug,id,{id}]',
        'description'     => 'permit_empty',
        'category'        => 'permit_empty|max_length[50]',
        'status'          => 'required|in_list[active,inactive]',
    ];
    
    protected $validationMessages   = [
        'permission_name' => [
            'required'    => 'Permission name is required',
            'min_length'  => 'Permission name must be at least 3 characters long',
            'is_unique'   => 'Permission name already exists',
        ],
        'permission_slug' => [
            'required'    => 'Permission slug is required',
            'alpha_dash'  => 'Permission slug can only contain letters, numbers, dashes and underscores',
            'is_unique'   => 'Permission slug already exists',
        ],
    ];
    
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['generateSlug'];
    protected $beforeUpdate   = ['generateSlug'];
    protected $afterInsert    = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Generate slug from permission name if not provided
     */
    protected function generateSlug(array $data)
    {
        if (isset($data['data']['permission_name']) && empty($data['data']['permission_slug'])) {
            $slug = strtolower(str_replace(' ', '_', $data['data']['permission_name']));
            $slug = preg_replace('/[^a-z0-9_-]/', '', $slug);
            $data['data']['permission_slug'] = $slug;
        }
        return $data;
    }

    /**
     * Get active permissions only
     */
    public function getActivePermissions()
    {
        return $this->where('status', 'active')->findAll();
    }

    /**
     * Get permissions by category
     */
    public function getPermissionsByCategory(string $category)
    {
        return $this->where('category', $category)
                    ->where('status', 'active')
                    ->findAll();
    }

    /**
     * Get all categories
     */
    public function getCategories()
    {
        return $this->select('category')
                    ->distinct()
                    ->where('category IS NOT NULL')
                    ->where('category !=', '')
                    ->findAll();
    }

    /**
     * Get permissions grouped by category
     */
    public function getPermissionsGroupedByCategory()
    {
        $permissions = $this->orderBy('category, permission_name')->findAll();
        $grouped = [];
        
        foreach ($permissions as $permission) {
            $category = $permission['category'] ?: 'Uncategorized';
            if (!isset($grouped[$category])) {
                $grouped[$category] = [];
            }
            $grouped[$category][] = $permission;
        }
        
        return $grouped;
    }

    /**
     * Get total permissions count
     */
    public function getTotalCount()
    {
        return $this->countAll();
    }

    /**
     * Search permissions
     */
    public function searchPermissions(string $keyword)
    {
        return $this->like('permission_name', $keyword)
                    ->orLike('permission_slug', $keyword)
                    ->orLike('description', $keyword)
                    ->findAll();
    }
}

