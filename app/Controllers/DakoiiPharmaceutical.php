<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PharmaceuticalModel;
use App\Models\PharmaceuticalCategoryModel;

class DakoiiPharmaceutical extends BaseController
{
    protected $pharmaceuticalModel;
    protected $categoryModel;
    protected $session;

    public function __construct()
    {
        $this->pharmaceuticalModel = new PharmaceuticalModel();
        $this->categoryModel = new PharmaceuticalCategoryModel();
        $this->session = \Config\Services::session();
        helper(['form', 'url']);
    }

    /**
     * Display list of pharmaceuticals
     */
    public function index()
    {
        // Check if user is logged in
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to(base_url('dakoii'))->with('error', 'Please login to continue');
        }

        $data = [
            'title' => 'Pharmaceuticals - Dakoii Portal',
            'active_menu' => 'pharmaceuticals',
            'page_heading' => 'Pharmaceuticals',
            'page_subheading' => 'Manage pharmaceutical products in the system',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'pharmaceuticals' => $this->pharmaceuticalModel->getPharmaceuticalsWithCategory(),
            'total_pharmaceuticals' => $this->pharmaceuticalModel->getTotalCount(),
            'active_pharmaceuticals' => $this->pharmaceuticalModel->getActiveCount(),
            'discontinued_pharmaceuticals' => $this->pharmaceuticalModel->getDiscontinuedCount(),
        ];

        return view('dakoii/pharmaceutical/pharmaceutical_index', $data);
    }

    /**
     * Show create pharmaceutical form
     */
    public function create()
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to(base_url('dakoii'))->with('error', 'Please login to continue');
        }

        $data = [
            'title' => 'Create Pharmaceutical - Dakoii Portal',
            'active_menu' => 'pharmaceuticals',
            'page_heading' => 'Create Pharmaceutical',
            'page_subheading' => 'Add a new pharmaceutical product to the system',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'categories' => $this->categoryModel->getActiveCategories(),
            'validation' => \Config\Services::validation(),
        ];

        return view('dakoii/pharmaceutical/pharmaceutical_create', $data);
    }

    /**
     * Store new pharmaceutical
     */
    public function store()
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $rules = [
            'category_id'        => 'required|is_natural_no_zero',
            'catalog_number'     => 'required|min_length[2]|max_length[100]|is_unique[pharmaceuticals.catalog_number]',
            'generic_name'       => 'required|min_length[3]|max_length[255]',
            'item_description'   => 'permit_empty|max_length[5000]',
            'remarks'            => 'permit_empty|max_length[5000]',
            'dosage_form'        => 'permit_empty|max_length[100]',
            'strength'           => 'permit_empty|max_length[100]',
            'unit_of_measure'    => 'permit_empty|max_length[50]',
            'reorder_level'      => 'permit_empty|is_natural',
            'storage_conditions' => 'permit_empty|max_length[5000]',
            'expiry_alert_days'  => 'permit_empty|is_natural',
            'status'             => 'required|in_list[active,inactive,discontinued]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data = [
            'category_id'        => $this->request->getPost('category_id'),
            'catalog_number'     => strtoupper($this->request->getPost('catalog_number')),
            'generic_name'       => $this->request->getPost('generic_name'),
            'item_description'   => $this->request->getPost('item_description'),
            'remarks'            => $this->request->getPost('remarks'),
            'dosage_form'        => $this->request->getPost('dosage_form'),
            'strength'           => $this->request->getPost('strength'),
            'unit_of_measure'    => $this->request->getPost('unit_of_measure'),
            'reorder_level'      => $this->request->getPost('reorder_level') ?: 0,
            'storage_conditions' => $this->request->getPost('storage_conditions'),
            'expiry_alert_days'  => $this->request->getPost('expiry_alert_days') ?: 30,
            'status'             => $this->request->getPost('status'),
        ];

        if ($this->pharmaceuticalModel->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pharmaceutical created successfully',
                'redirect' => base_url('dakoii/pharmaceuticals')
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to create pharmaceutical'
        ]);
    }

    /**
     * Show pharmaceutical details
     */
    public function show($id)
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to(base_url('dakoii'))->with('error', 'Please login to continue');
        }

        $pharmaceutical = $this->pharmaceuticalModel->getPharmaceuticalWithCategory($id);

        if (!$pharmaceutical) {
            return redirect()->to(base_url('dakoii/pharmaceuticals'))->with('error', 'Pharmaceutical not found');
        }

        $data = [
            'title' => 'View Pharmaceutical - Dakoii Portal',
            'active_menu' => 'pharmaceuticals',
            'page_heading' => 'View Pharmaceutical',
            'page_subheading' => 'Pharmaceutical details and information',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'pharmaceutical' => $pharmaceutical,
        ];

        return view('dakoii/pharmaceutical/pharmaceutical_view', $data);
    }

    /**
     * Show edit pharmaceutical form
     */
    public function edit($id)
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to(base_url('dakoii'))->with('error', 'Please login to continue');
        }

        $pharmaceutical = $this->pharmaceuticalModel->find($id);

        if (!$pharmaceutical) {
            return redirect()->to(base_url('dakoii/pharmaceuticals'))->with('error', 'Pharmaceutical not found');
        }

        $data = [
            'title' => 'Edit Pharmaceutical - Dakoii Portal',
            'active_menu' => 'pharmaceuticals',
            'page_heading' => 'Edit Pharmaceutical',
            'page_subheading' => 'Update pharmaceutical information',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'pharmaceutical' => $pharmaceutical,
            'categories' => $this->categoryModel->getActiveCategories(),
            'validation' => \Config\Services::validation(),
        ];

        return view('dakoii/pharmaceutical/pharmaceutical_edit', $data);
    }

    /**
     * Update pharmaceutical
     */
    public function update($id)
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $pharmaceutical = $this->pharmaceuticalModel->find($id);

        if (!$pharmaceutical) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pharmaceutical not found']);
        }

        $rules = [
            'category_id'        => 'required|is_natural_no_zero',
            'catalog_number'     => "required|min_length[2]|max_length[100]|is_unique[pharmaceuticals.catalog_number,id,{$id}]",
            'generic_name'       => 'required|min_length[3]|max_length[255]',
            'item_description'   => 'permit_empty|max_length[5000]',
            'remarks'            => 'permit_empty|max_length[5000]',
            'dosage_form'        => 'permit_empty|max_length[100]',
            'strength'           => 'permit_empty|max_length[100]',
            'unit_of_measure'    => 'permit_empty|max_length[50]',
            'reorder_level'      => 'permit_empty|is_natural',
            'storage_conditions' => 'permit_empty|max_length[5000]',
            'expiry_alert_days'  => 'permit_empty|is_natural',
            'status'             => 'required|in_list[active,inactive,discontinued]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data = [
            'category_id'        => $this->request->getPost('category_id'),
            'catalog_number'     => strtoupper($this->request->getPost('catalog_number')),
            'generic_name'       => $this->request->getPost('generic_name'),
            'item_description'   => $this->request->getPost('item_description'),
            'remarks'            => $this->request->getPost('remarks'),
            'dosage_form'        => $this->request->getPost('dosage_form'),
            'strength'           => $this->request->getPost('strength'),
            'unit_of_measure'    => $this->request->getPost('unit_of_measure'),
            'reorder_level'      => $this->request->getPost('reorder_level') ?: 0,
            'storage_conditions' => $this->request->getPost('storage_conditions'),
            'expiry_alert_days'  => $this->request->getPost('expiry_alert_days') ?: 30,
            'status'             => $this->request->getPost('status'),
        ];

        if ($this->pharmaceuticalModel->update($id, $data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pharmaceutical updated successfully',
                'redirect' => base_url('dakoii/pharmaceuticals')
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update pharmaceutical'
        ]);
    }

    /**
     * Delete pharmaceutical
     */
    public function delete($id)
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $pharmaceutical = $this->pharmaceuticalModel->find($id);

        if (!$pharmaceutical) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pharmaceutical not found']);
        }

        if ($this->pharmaceuticalModel->delete($id)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pharmaceutical deleted successfully'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to delete pharmaceutical'
        ]);
    }
}

