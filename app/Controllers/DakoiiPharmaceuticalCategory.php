<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PharmaceuticalCategoryModel;

class DakoiiPharmaceuticalCategory extends BaseController
{
    protected $categoryModel;
    protected $session;

    public function __construct()
    {
        $this->categoryModel = new PharmaceuticalCategoryModel();
        $this->session = \Config\Services::session();
        helper(['form', 'url']);
    }

    /**
     * Display list of pharmaceutical categories
     */
    public function index()
    {
        // Check if user is logged in
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to(base_url('dakoii'))->with('error', 'Please login to continue');
        }

        $data = [
            'title' => 'Pharmaceutical Categories - Dakoii Portal',
            'active_menu' => 'pharmaceutical-categories',
            'page_heading' => 'Pharmaceutical Categories',
            'page_subheading' => 'Manage pharmaceutical categories in the system',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'categories' => $this->categoryModel->getCategoriesWithCount(),
            'total_categories' => $this->categoryModel->getTotalCount(),
            'active_categories' => $this->categoryModel->getActiveCount(),
        ];

        return view('dakoii/pharmaceutical_category/pharmaceutical_category_index', $data);
    }

    /**
     * Show create pharmaceutical category form
     */
    public function create()
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to(base_url('dakoii'))->with('error', 'Please login to continue');
        }

        $data = [
            'title' => 'Create Pharmaceutical Category - Dakoii Portal',
            'active_menu' => 'pharmaceutical-categories',
            'page_heading' => 'Create Pharmaceutical Category',
            'page_subheading' => 'Add a new pharmaceutical category to the system',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'validation' => \Config\Services::validation(),
        ];

        return view('dakoii/pharmaceutical_category/pharmaceutical_category_create', $data);
    }

    /**
     * Store new pharmaceutical category
     */
    public function store()
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $rules = [
            'category_code' => 'required|min_length[2]|max_length[50]|is_unique[pharmaceutical_categories.category_code]',
            'name'          => 'required|min_length[3]|max_length[255]',
            'description'   => 'permit_empty|max_length[5000]',
            'status'        => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data = [
            'category_code' => strtoupper($this->request->getPost('category_code')),
            'name'          => $this->request->getPost('name'),
            'description'   => $this->request->getPost('description'),
            'status'        => $this->request->getPost('status'),
        ];

        if ($this->categoryModel->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pharmaceutical category created successfully',
                'redirect' => base_url('dakoii/pharmaceutical-categories')
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to create pharmaceutical category'
        ]);
    }

    /**
     * Show pharmaceutical category details
     */
    public function show($id)
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to(base_url('dakoii'))->with('error', 'Please login to continue');
        }

        $category = $this->categoryModel->find($id);

        if (!$category) {
            return redirect()->to(base_url('dakoii/pharmaceutical-categories'))->with('error', 'Category not found');
        }

        // Get pharmaceuticals count for this category
        $pharmaceuticalModel = new \App\Models\PharmaceuticalModel();
        $pharmaceuticals = $pharmaceuticalModel->where('category_id', $id)->findAll();

        $data = [
            'title' => 'View Pharmaceutical Category - Dakoii Portal',
            'active_menu' => 'pharmaceutical-categories',
            'page_heading' => 'View Pharmaceutical Category',
            'page_subheading' => 'Category details and information',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'category' => $category,
            'pharmaceuticals' => $pharmaceuticals,
            'pharmaceutical_count' => count($pharmaceuticals),
        ];

        return view('dakoii/pharmaceutical_category/pharmaceutical_category_view', $data);
    }

    /**
     * Show edit pharmaceutical category form
     */
    public function edit($id)
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to(base_url('dakoii'))->with('error', 'Please login to continue');
        }

        $category = $this->categoryModel->find($id);

        if (!$category) {
            return redirect()->to(base_url('dakoii/pharmaceutical-categories'))->with('error', 'Category not found');
        }

        $data = [
            'title' => 'Edit Pharmaceutical Category - Dakoii Portal',
            'active_menu' => 'pharmaceutical-categories',
            'page_heading' => 'Edit Pharmaceutical Category',
            'page_subheading' => 'Update category information',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'category' => $category,
            'validation' => \Config\Services::validation(),
        ];

        return view('dakoii/pharmaceutical_category/pharmaceutical_category_edit', $data);
    }

    /**
     * Update pharmaceutical category
     */
    public function update($id)
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $category = $this->categoryModel->find($id);

        if (!$category) {
            return $this->response->setJSON(['success' => false, 'message' => 'Category not found']);
        }

        $rules = [
            'category_code' => "required|min_length[2]|max_length[50]|is_unique[pharmaceutical_categories.category_code,id,{$id}]",
            'name'          => 'required|min_length[3]|max_length[255]',
            'description'   => 'permit_empty|max_length[5000]',
            'status'        => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data = [
            'category_code' => strtoupper($this->request->getPost('category_code')),
            'name'          => $this->request->getPost('name'),
            'description'   => $this->request->getPost('description'),
            'status'        => $this->request->getPost('status'),
        ];

        if ($this->categoryModel->update($id, $data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pharmaceutical category updated successfully',
                'redirect' => base_url('dakoii/pharmaceutical-categories')
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update pharmaceutical category'
        ]);
    }

    /**
     * Delete pharmaceutical category
     */
    public function delete($id)
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $category = $this->categoryModel->find($id);

        if (!$category) {
            return $this->response->setJSON(['success' => false, 'message' => 'Category not found']);
        }

        // Check if category has pharmaceuticals
        $pharmaceuticalModel = new \App\Models\PharmaceuticalModel();
        $pharmaceuticalsCount = $pharmaceuticalModel->where('category_id', $id)->countAllResults();

        if ($pharmaceuticalsCount > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Cannot delete category. It has ' . $pharmaceuticalsCount . ' pharmaceutical(s) associated with it.'
            ]);
        }

        if ($this->categoryModel->delete($id)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pharmaceutical category deleted successfully'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to delete pharmaceutical category'
        ]);
    }
}

