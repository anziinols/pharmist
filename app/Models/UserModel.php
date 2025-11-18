<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'agency_id',
        'facility_id',
        'email',
        'password',
        'first_name',
        'last_name',
        'phone',
        'user_type',
        'status',
        'last_login'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'agency_id'   => 'required|is_natural_no_zero',
        'facility_id' => 'permit_empty|is_natural_no_zero',
        'email'       => 'required|valid_email|max_length[255]|is_unique[users.email,id,{id}]',
        'password'    => 'required|min_length[4]',
        'first_name'  => 'required|max_length[100]',
        'last_name'   => 'required|max_length[100]',
        'phone'       => 'permit_empty|max_length[20]',
        'user_type'   => 'required|in_list[admin,doctor,pharmacist,management,staff]',
        'status'      => 'required|in_list[active,inactive]',
    ];
    
    protected $validationMessages   = [
        'agency_id' => [
            'required'           => 'Agency is required',
            'is_natural_no_zero' => 'Please select a valid agency',
        ],
        'facility_id' => [
            'is_natural_no_zero' => 'Please select a valid facility',
        ],
        'email' => [
            'required'     => 'Email is required',
            'valid_email'  => 'Please provide a valid email address',
            'is_unique'    => 'Email already exists',
        ],
        'password' => [
            'required'    => 'Password is required',
            'min_length'  => 'Password must be at least 4 characters long',
        ],
        'first_name' => [
            'required'    => 'First name is required',
        ],
        'last_name' => [
            'required'    => 'Last name is required',
        ],
    ];
    
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['hashPassword'];
    protected $beforeUpdate   = ['hashPassword'];
    protected $afterInsert    = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Hash password before insert or update
     */
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    /**
     * Verify user credentials
     */
    public function verifyCredentials(string $email, string $password)
    {
        $user = $this->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }

    /**
     * Update last login timestamp
     */
    public function updateLastLogin(int $userId)
    {
        return $this->update($userId, ['last_login' => date('Y-m-d H:i:s')]);
    }

    /**
     * Get active users only
     */
    public function getActiveUsers()
    {
        return $this->where('status', 'active')->findAll();
    }

    /**
     * Check if user is active
     */
    public function isActive(int $userId)
    {
        $user = $this->find($userId);
        return $user && $user['status'] === 'active';
    }

    /**
     * Get users by agency
     */
    public function getUsersByAgency(int $agencyId)
    {
        return $this->where('agency_id', $agencyId)->findAll();
    }

    /**
     * Get users with agency information
     */
    public function getUsersWithAgency()
    {
        return $this->select('users.*, agency.name as agency_name, agency.agency_code, facility.name as facility_name')
                    ->join('agency', 'agency.id = users.agency_id', 'left')
                    ->join('facility', 'facility.id = users.facility_id', 'left')
                    ->orderBy('users.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get user with agency information
     */
    public function getUserWithAgency(int $userId)
    {
        return $this->select('users.*, agency.name as agency_name, agency.agency_code, facility.name as facility_name')
                    ->join('agency', 'agency.id = users.agency_id', 'left')
                    ->join('facility', 'facility.id = users.facility_id', 'left')
                    ->where('users.id', $userId)
                    ->first();
    }

    /**
     * Get total users count
     */
    public function getTotalCount()
    {
        return $this->countAll();
    }

    /**
     * Get users count by type
     */
    public function getCountByType(string $type)
    {
        return $this->where('user_type', $type)->countAllResults();
    }

    /**
     * Get admin users only
     */
    public function getAdminUsers()
    {
        return $this->select('users.*, agency.name as agency_name, agency.agency_code, facility.name as facility_name')
                    ->join('agency', 'agency.id = users.agency_id', 'left')
                    ->join('facility', 'facility.id = users.facility_id', 'left')
                    ->where('users.user_type', 'admin')
                    ->orderBy('users.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get users by facility
     */
    public function getUsersByFacility(int $facilityId)
    {
        return $this->where('facility_id', $facilityId)->findAll();
    }
}
