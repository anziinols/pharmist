<?php

namespace App\Models;

use CodeIgniter\Model;

class PharmaceuticalModel extends Model
{
    protected $table            = 'pharmaceuticals';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'category_id',
        'catalog_number',
        'generic_name',
        'item_description',
        'remarks',
        'dosage_form',
        'strength',
        'unit_of_measure',
        'reorder_level',
        'storage_conditions',
        'expiry_alert_days',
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
        'category_id'      => 'required|is_natural_no_zero',
        'catalog_number'   => 'required|min_length[2]|max_length[100]|is_unique[pharmaceuticals.catalog_number,id,{id}]',
        'generic_name'     => 'required|min_length[3]|max_length[255]',
        'item_description' => 'permit_empty|max_length[5000]',
        'remarks'          => 'permit_empty|max_length[5000]',
        'dosage_form'      => 'permit_empty|max_length[100]',
        'strength'         => 'permit_empty|max_length[100]',
        'unit_of_measure'  => 'permit_empty|max_length[50]',
        'reorder_level'    => 'permit_empty|is_natural',
        'storage_conditions' => 'permit_empty|max_length[5000]',
        'expiry_alert_days' => 'permit_empty|is_natural',
        'status'           => 'required|in_list[active,inactive,discontinued]',
    ];
    
    protected $validationMessages   = [
        'category_id' => [
            'required'           => 'Category is required',
            'is_natural_no_zero' => 'Please select a valid category',
        ],
        'catalog_number' => [
            'required'    => 'Catalog number is required',
            'min_length'  => 'Catalog number must be at least 2 characters long',
            'is_unique'   => 'Catalog number already exists',
        ],
        'generic_name' => [
            'required'    => 'Generic name is required',
            'min_length'  => 'Generic name must be at least 3 characters long',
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
     * Get pharmaceuticals with category information
     */
    public function getPharmaceuticalsWithCategory()
    {
        return $this->select('pharmaceuticals.*, pharmaceutical_categories.name as category_name, pharmaceutical_categories.category_code')
                    ->join('pharmaceutical_categories', 'pharmaceutical_categories.id = pharmaceuticals.category_id', 'left')
                    ->orderBy('pharmaceuticals.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get pharmaceutical by ID with category information
     */
    public function getPharmaceuticalWithCategory($id)
    {
        return $this->select('pharmaceuticals.*, pharmaceutical_categories.name as category_name, pharmaceutical_categories.category_code')
                    ->join('pharmaceutical_categories', 'pharmaceutical_categories.id = pharmaceuticals.category_id', 'left')
                    ->where('pharmaceuticals.id', $id)
                    ->first();
    }

    /**
     * Get pharmaceuticals by category
     */
    public function getPharmaceuticalsByCategory($categoryId)
    {
        return $this->where('category_id', $categoryId)->findAll();
    }

    /**
     * Get active pharmaceuticals only
     */
    public function getActivePharmaceuticals()
    {
        return $this->where('status', 'active')->findAll();
    }

    /**
     * Check if pharmaceutical is active
     */
    public function isActive(int $pharmaceuticalId)
    {
        $pharmaceutical = $this->find($pharmaceuticalId);
        return $pharmaceutical && $pharmaceutical['status'] === 'active';
    }

    /**
     * Get pharmaceutical count
     */
    public function getTotalCount()
    {
        return $this->countAll();
    }

    /**
     * Get active pharmaceutical count
     */
    public function getActiveCount()
    {
        return $this->where('status', 'active')->countAllResults();
    }

    /**
     * Get discontinued pharmaceutical count
     */
    public function getDiscontinuedCount()
    {
        return $this->where('status', 'discontinued')->countAllResults();
    }

    /**
     * Search pharmaceuticals
     */
    public function searchPharmaceuticals($keyword)
    {
        return $this->select('pharmaceuticals.*, pharmaceutical_categories.name as category_name')
                    ->join('pharmaceutical_categories', 'pharmaceutical_categories.id = pharmaceuticals.category_id', 'left')
                    ->groupStart()
                        ->like('pharmaceuticals.catalog_number', $keyword)
                        ->orLike('pharmaceuticals.generic_name', $keyword)
                        ->orLike('pharmaceuticals.item_description', $keyword)
                        ->orLike('pharmaceuticals.remarks', $keyword)
                        ->orLike('pharmaceutical_categories.name', $keyword)
                    ->groupEnd()
                    ->findAll();
    }

    /**
     * Get pharmaceuticals below reorder level
     */
    public function getBelowReorderLevel()
    {
        return $this->select('pharmaceuticals.*, pharmaceutical_categories.name as category_name')
                    ->join('pharmaceutical_categories', 'pharmaceutical_categories.id = pharmaceuticals.category_id', 'left')
                    ->where('pharmaceuticals.status', 'active')
                    ->where('pharmaceuticals.reorder_level >', 0)
                    ->findAll();
    }
}

