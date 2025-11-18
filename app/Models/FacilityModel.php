<?php

namespace App\Models;

use CodeIgniter\Model;

class FacilityModel extends Model
{
    protected $table            = 'facility';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'agency_id',
        'facility_code',
        'name',
        'description',
        'image_files',
        'gps_coordinates',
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
        'agency_id'        => 'required|is_natural_no_zero',
        'facility_code'    => 'required|min_length[2]|max_length[50]|is_unique[facility.facility_code,id,{id}]',
        'name'             => 'required|min_length[3]|max_length[255]',
        'description'      => 'permit_empty|max_length[5000]',
        'image_files'      => 'permit_empty',
        'gps_coordinates'  => 'permit_empty|max_length[255]',
        'status'           => 'required|in_list[active,inactive]',
    ];
    
    protected $validationMessages   = [
        'agency_id' => [
            'required'           => 'Agency is required',
            'is_natural_no_zero' => 'Please select a valid agency',
        ],
        'facility_code' => [
            'required'    => 'Facility code is required',
            'min_length'  => 'Facility code must be at least 2 characters long',
            'is_unique'   => 'Facility code already exists',
        ],
        'name' => [
            'required'    => 'Facility name is required',
            'min_length'  => 'Facility name must be at least 3 characters long',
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
     * Get facilities with agency information
     */
    public function getFacilitiesWithAgency()
    {
        return $this->select('facility.*, agency.name as agency_name, agency.agency_code')
                    ->join('agency', 'agency.id = facility.agency_id', 'left')
                    ->orderBy('facility.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get facility by ID with agency information
     */
    public function getFacilityWithAgency($id)
    {
        return $this->select('facility.*, agency.name as agency_name, agency.agency_code')
                    ->join('agency', 'agency.id = facility.agency_id', 'left')
                    ->where('facility.id', $id)
                    ->first();
    }

    /**
     * Get facilities by agency
     */
    public function getFacilitiesByAgency($agencyId)
    {
        return $this->where('agency_id', $agencyId)->findAll();
    }

    /**
     * Get active facilities only
     */
    public function getActiveFacilities()
    {
        return $this->where('status', 'active')->findAll();
    }

    /**
     * Check if facility is active
     */
    public function isActive(int $facilityId)
    {
        $facility = $this->find($facilityId);
        return $facility && $facility['status'] === 'active';
    }

    /**
     * Get facility count
     */
    public function getTotalCount()
    {
        return $this->countAll();
    }

    /**
     * Get active facility count
     */
    public function getActiveCount()
    {
        return $this->where('status', 'active')->countAllResults();
    }

    /**
     * Search facilities
     */
    public function searchFacilities($keyword)
    {
        return $this->select('facility.*, agency.name as agency_name')
                    ->join('agency', 'agency.id = facility.agency_id', 'left')
                    ->groupStart()
                        ->like('facility.name', $keyword)
                        ->orLike('facility.facility_code', $keyword)
                        ->orLike('facility.description', $keyword)
                        ->orLike('agency.name', $keyword)
                    ->groupEnd()
                    ->findAll();
    }
}

