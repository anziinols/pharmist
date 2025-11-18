<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table            = 'order_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'order_id',
        'product_name',
        'product_code',
        'description',
        'quantity',
        'unit',
        'unit_price',
        'total_price',
        'batch_number',
        'expiry_date',
        'notes'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'order_id'      => 'required|is_natural_no_zero',
        'product_name'  => 'required|min_length[3]|max_length[255]',
        'product_code'  => 'permit_empty|max_length[100]',
        'description'   => 'permit_empty',
        'quantity'      => 'required|is_natural_no_zero',
        'unit'          => 'permit_empty|max_length[50]',
        'unit_price'    => 'permit_empty|decimal',
        'total_price'   => 'permit_empty|decimal',
        'batch_number'  => 'permit_empty|max_length[100]',
        'expiry_date'   => 'permit_empty|valid_date',
        'notes'         => 'permit_empty',
    ];
    
    protected $validationMessages   = [
        'order_id' => [
            'required'           => 'Order ID is required',
            'is_natural_no_zero' => 'Please select a valid order',
        ],
        'product_name' => [
            'required'    => 'Product name is required',
            'min_length'  => 'Product name must be at least 3 characters long',
        ],
        'quantity' => [
            'required'           => 'Quantity is required',
            'is_natural_no_zero' => 'Quantity must be a positive number',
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
     * Get items by order ID
     */
    public function getItemsByOrder($orderId)
    {
        return $this->where('order_id', $orderId)->findAll();
    }

    /**
     * Delete items by order ID
     */
    public function deleteByOrder($orderId)
    {
        return $this->where('order_id', $orderId)->delete();
    }

    /**
     * Get total items count for an order
     */
    public function getItemsCount($orderId)
    {
        return $this->where('order_id', $orderId)->countAllResults();
    }

    /**
     * Calculate order total from items
     */
    public function calculateOrderTotal($orderId)
    {
        $result = $this->selectSum('total_price')
                       ->where('order_id', $orderId)
                       ->first();
        
        return $result['total_price'] ?? 0;
    }

    /**
     * Update item total price based on quantity and unit price
     */
    public function updateItemTotal($itemId)
    {
        $item = $this->find($itemId);
        
        if ($item) {
            $totalPrice = $item['quantity'] * $item['unit_price'];
            $this->update($itemId, ['total_price' => $totalPrice]);
            return $totalPrice;
        }
        
        return 0;
    }
}

