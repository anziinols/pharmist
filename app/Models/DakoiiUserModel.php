<?php

namespace App\Models;

use CodeIgniter\Model;

class DakoiiUserModel extends Model
{
    protected $table            = 'dakoii_users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'username',
        'email',
        'password',
        'first_name',
        'last_name',
        'phone',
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
        'username'   => 'required|min_length[3]|max_length[100]|is_unique[dakoii_users.username,id,{id}]',
        'email'      => 'required|valid_email|max_length[255]|is_unique[dakoii_users.email,id,{id}]',
        'password'   => 'required|min_length[4]',
        'first_name' => 'required|max_length[100]',
        'last_name'  => 'required|max_length[100]',
        'phone'      => 'permit_empty|max_length[20]',
        'status'     => 'required|in_list[active,inactive]',
    ];
    
    protected $validationMessages   = [
        'username' => [
            'required'    => 'Username is required',
            'min_length'  => 'Username must be at least 3 characters long',
            'is_unique'   => 'Username already exists',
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
    public function verifyCredentials(string $username, string $password)
    {
        $user = $this->where('username', $username)
                     ->orWhere('email', $username)
                     ->first();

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
}

