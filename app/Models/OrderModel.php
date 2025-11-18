<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'order_number',
        'agency_id',
        'facility_id',
        'user_id',
        'supplier_name',
        'supplier_contact',
        'supplier_email',
        'supplier_phone',
        'order_date',
        'expected_delivery_date',
        'actual_delivery_date',
        'total_amount',
        'notes',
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
        'order_number'           => 'required|min_length[3]|max_length[50]|is_unique[orders.order_number,id,{id}]',
        'agency_id'              => 'required|is_natural_no_zero',
        'facility_id'            => 'required|is_natural_no_zero',
        'user_id'                => 'required|is_natural_no_zero',
        'supplier_name'          => 'required|min_length[3]|max_length[255]',
        'supplier_contact'       => 'permit_empty|max_length[100]',
        'supplier_email'         => 'permit_empty|valid_email|max_length[255]',
        'supplier_phone'         => 'permit_empty|max_length[20]',
        'order_date'             => 'required|valid_date',
        'expected_delivery_date' => 'permit_empty|valid_date',
        'actual_delivery_date'   => 'permit_empty|valid_date',
        'total_amount'           => 'permit_empty|decimal',
        'notes'                  => 'permit_empty',
        'status'                 => 'required|in_list[draft,pending,confirmed,received,cancelled]',
    ];
    
    protected $validationMessages   = [
        'order_number' => [
            'required'    => 'Order number is required',
            'min_length'  => 'Order number must be at least 3 characters long',
            'is_unique'   => 'Order number already exists',
        ],
        'agency_id' => [
            'required'           => 'Agency is required',
            'is_natural_no_zero' => 'Please select a valid agency',
        ],
        'facility_id' => [
            'required'           => 'Facility is required',
            'is_natural_no_zero' => 'Please select a valid facility',
        ],
        'supplier_name' => [
            'required'    => 'Supplier name is required',
            'min_length'  => 'Supplier name must be at least 3 characters long',
        ],
        'order_date' => [
            'required'    => 'Order date is required',
            'valid_date'  => 'Please enter a valid date',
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
     * Get orders with related data (agency, facility, user, items)
     */
    public function getOrdersWithDetails($agencyId = null)
    {
        $builder = $this->select('orders.*, 
                                  agency.name as agency_name, 
                                  agency.agency_code,
                                  facility.name as facility_name,
                                  facility.facility_code,
                                  users.first_name,
                                  users.last_name,
                                  users.email')
                        ->join('agency', 'agency.id = orders.agency_id', 'left')
                        ->join('facility', 'facility.id = orders.facility_id', 'left')
                        ->join('users', 'users.id = orders.user_id', 'left')
                        ->orderBy('orders.created_at', 'DESC');

        if ($agencyId) {
            $builder->where('orders.agency_id', $agencyId);
        }

        return $builder->findAll();
    }

    /**
     * Get single order with details
     */
    public function getOrderWithDetails($id)
    {
        return $this->select('orders.*, 
                             agency.name as agency_name, 
                             agency.agency_code,
                             facility.name as facility_name,
                             facility.facility_code,
                             users.first_name,
                             users.last_name,
                             users.email')
                    ->join('agency', 'agency.id = orders.agency_id', 'left')
                    ->join('facility', 'facility.id = orders.facility_id', 'left')
                    ->join('users', 'users.id = orders.user_id', 'left')
                    ->where('orders.id', $id)
                    ->first();
    }

    /**
     * Get orders by facility with details
     */
    public function getOrdersByFacility($facilityId)
    {
        return $this->select('orders.*, 
                             agency.name as agency_name, 
                             agency.agency_code,
                             facility.name as facility_name,
                             facility.facility_code,
                             users.first_name,
                             users.last_name,
                             users.email')
                    ->join('agency', 'agency.id = orders.agency_id', 'left')
                    ->join('facility', 'facility.id = orders.facility_id', 'left')
                    ->join('users', 'users.id = orders.user_id', 'left')
                    ->where('orders.facility_id', $facilityId)
                    ->orderBy('orders.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get orders by status
     */
    public function getOrdersByStatus($status, $agencyId = null)
    {
        $builder = $this->where('status', $status);
        
        if ($agencyId) {
            $builder->where('agency_id', $agencyId);
        }
        
        return $builder->orderBy('created_at', 'DESC')->findAll();
    }

    /**
     * Generate unique order number
     */
    public function generateOrderNumber($prefix = 'ORD')
    {
        $year = date('Y');
        $month = date('m');
        $lastOrder = $this->like('order_number', "{$prefix}-{$year}{$month}")
                          ->orderBy('id', 'DESC')
                          ->first();

        if ($lastOrder) {
            $lastNumber = (int) substr($lastOrder['order_number'], -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "{$prefix}-{$year}{$month}-{$newNumber}";
    }

    /**
     * Get order statistics by agency
     */
    public function getOrderStats($agencyId)
    {
        $stats = [
            'total_orders' => $this->where('agency_id', $agencyId)->countAllResults(false),
            'draft_orders' => $this->where('agency_id', $agencyId)->where('status', 'draft')->countAllResults(false),
            'pending_orders' => $this->where('agency_id', $agencyId)->where('status', 'pending')->countAllResults(false),
            'confirmed_orders' => $this->where('agency_id', $agencyId)->where('status', 'confirmed')->countAllResults(false),
            'received_orders' => $this->where('agency_id', $agencyId)->where('status', 'received')->countAllResults(false),
            'cancelled_orders' => $this->where('agency_id', $agencyId)->where('status', 'cancelled')->countAllResults(false),
        ];

        // Get total amount
        $totalAmount = $this->selectSum('total_amount')
                            ->where('agency_id', $agencyId)
                            ->where('status !=', 'cancelled')
                            ->first();
        
        $stats['total_amount'] = $totalAmount['total_amount'] ?? 0;

        return $stats;
    }

    /**
     * Get order statistics by facility
     */
    public function getOrderStatsByFacility($facilityId)
    {
        $stats = [
            'total_orders' => $this->where('facility_id', $facilityId)->countAllResults(false),
            'draft_orders' => $this->where('facility_id', $facilityId)->where('status', 'draft')->countAllResults(false),
            'pending_orders' => $this->where('facility_id', $facilityId)->where('status', 'pending')->countAllResults(false),
            'confirmed_orders' => $this->where('facility_id', $facilityId)->where('status', 'confirmed')->countAllResults(false),
            'received_orders' => $this->where('facility_id', $facilityId)->where('status', 'received')->countAllResults(false),
            'cancelled_orders' => $this->where('facility_id', $facilityId)->where('status', 'cancelled')->countAllResults(false),
        ];

        // Get total amount
        $totalAmount = $this->selectSum('total_amount')
                            ->where('facility_id', $facilityId)
                            ->where('status !=', 'cancelled')
                            ->first();
        
        $stats['total_amount'] = $totalAmount['total_amount'] ?? 0;

        return $stats;
    }

    /**
     * Search orders
     */
    public function searchOrders($keyword, $agencyId = null)
    {
        $builder = $this->select('orders.*, 
                                  agency.name as agency_name,
                                  facility.name as facility_name')
                        ->join('agency', 'agency.id = orders.agency_id', 'left')
                        ->join('facility', 'facility.id = orders.facility_id', 'left')
                        ->groupStart()
                            ->like('orders.order_number', $keyword)
                            ->orLike('orders.supplier_name', $keyword)
                            ->orLike('facility.name', $keyword)
                        ->groupEnd();

        if ($agencyId) {
            $builder->where('orders.agency_id', $agencyId);
        }

        return $builder->findAll();
    }
}

