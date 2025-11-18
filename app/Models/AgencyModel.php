<?php

namespace App\Models;

use CodeIgniter\Model;

class AgencyModel extends Model
{
    protected $table            = 'agency';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'agency_code',
        'name',
        'description',
        'logo',
        'contact_person',
        'contact_email',
        'contact_phone',
        'address',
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
        'agency_code'     => 'required|min_length[2]|max_length[50]|is_unique[agency.agency_code,id,{id}]',
        'name'            => 'required|min_length[3]|max_length[255]',
        'description'     => 'permit_empty|max_length[5000]',
        'logo'            => 'permit_empty|max_length[500]',
        'contact_person'  => 'permit_empty|max_length[255]',
        'contact_email'   => 'permit_empty|valid_email|max_length[255]',
        'contact_phone'   => 'permit_empty|max_length[20]',
        'address'         => 'permit_empty|max_length[1000]',
        'status'          => 'required|in_list[active,inactive]',
    ];
    
    protected $validationMessages   = [
        'agency_code' => [
            'required'    => 'Agency code is required',
            'min_length'  => 'Agency code must be at least 2 characters long',
            'is_unique'   => 'Agency code already exists',
        ],
        'name' => [
            'required'    => 'Agency name is required',
            'min_length'  => 'Agency name must be at least 3 characters long',
        ],
        'contact_email' => [
            'valid_email' => 'Please provide a valid email address',
        ],
    ];
    
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $beforeUpdate   = [];
    protected $afterInsert    = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Get active agencies only
     */
    public function getActiveAgencies()
    {
        return $this->where('status', 'active')->findAll();
    }

    /**
     * Check if agency is active
     */
    public function isActive(int $agencyId)
    {
        $agency = $this->find($agencyId);
        return $agency && $agency['status'] === 'active';
    }

    /**
     * Get agency count
     */
    public function getTotalCount()
    {
        return $this->countAll();
    }

    /**
     * Get active agency count
     */
    public function getActiveCount()
    {
        return $this->where('status', 'active')->countAllResults();
    }

    /**
     * Search agencies
     */
    public function searchAgencies($keyword)
    {
        return $this->like('name', $keyword)
                    ->orLike('agency_code', $keyword)
                    ->orLike('contact_person', $keyword)
                    ->findAll();
    }
}

