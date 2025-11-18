<?php

namespace App\Models;

use CodeIgniter\Model;

class PharmaceuticalCategoryModel extends Model
{
    protected $table            = 'pharmaceutical_categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'category_code',
        'name',
        'description',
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
        'category_code' => 'required|min_length[2]|max_length[50]|is_unique[pharmaceutical_categories.category_code,id,{id}]',
        'name'          => 'required|min_length[3]|max_length[255]',
        'description'   => 'permit_empty|max_length[5000]',
        'status'        => 'required|in_list[active,inactive]',
    ];
    
    protected $validationMessages   = [
        'category_code' => [
            'required'    => 'Category code is required',
            'min_length'  => 'Category code must be at least 2 characters long',
            'is_unique'   => 'Category code already exists',
        ],
        'name' => [
            'required'    => 'Category name is required',
            'min_length'  => 'Category name must be at least 3 characters long',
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
     * Get active categories only
     */
    public function getActiveCategories()
    {
        return $this->where('status', 'active')->findAll();
    }

    /**
     * Check if category is active
     */
    public function isActive(int $categoryId)
    {
        $category = $this->find($categoryId);
        return $category && $category['status'] === 'active';
    }

    /**
     * Get category count
     */
    public function getTotalCount()
    {
        return $this->countAll();
    }

    /**
     * Get active category count
     */
    public function getActiveCount()
    {
        return $this->where('status', 'active')->countAllResults();
    }

    /**
     * Search categories
     */
    public function searchCategories($keyword)
    {
        return $this->like('name', $keyword)
                    ->orLike('category_code', $keyword)
                    ->orLike('description', $keyword)
                    ->findAll();
    }

    /**
     * Get category with pharmaceutical count
     */
    public function getCategoriesWithCount()
    {
        return $this->select('pharmaceutical_categories.*, COUNT(pharmaceuticals.id) as pharmaceutical_count')
                    ->join('pharmaceuticals', 'pharmaceuticals.category_id = pharmaceutical_categories.id', 'left')
                    ->groupBy('pharmaceutical_categories.id')
                    ->orderBy('pharmaceutical_categories.created_at', 'DESC')
                    ->findAll();
    }
}

