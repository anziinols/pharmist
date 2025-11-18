<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AgencyModel;

class DakoiiAgency extends BaseController
{
    protected $agencyModel;
    protected $session;

    public function __construct()
    {
        $this->agencyModel = new AgencyModel();
        $this->session = \Config\Services::session();
        helper(['form', 'url', 'filesystem']);
    }

    /**
     * Display list of agencies
     */
    public function index()
    {
        // Check if user is logged in
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to(base_url('dakoii'))->with('error', 'Please login to continue');
        }

        $data = [
            'title' => 'Agencies - Dakoii Portal',
            'active_menu' => 'agencies',
            'page_heading' => 'Agencies',
            'page_subheading' => 'Manage agencies in the system',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'agencies' => $this->agencyModel->orderBy('created_at', 'DESC')->findAll(),
            'total_agencies' => $this->agencyModel->getTotalCount(),
            'active_agencies' => $this->agencyModel->getActiveCount(),
        ];

        return view('dakoii/agency/agency_list', $data);
    }

    /**
     * Show create agency form
     */
    public function create()
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to(base_url('dakoii'))->with('error', 'Please login to continue');
        }

        $data = [
            'title' => 'Create Agency - Dakoii Portal',
            'active_menu' => 'agencies',
            'page_heading' => 'Create Agency',
            'page_subheading' => 'Add a new agency to the system',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'validation' => \Config\Services::validation(),
        ];

        return view('dakoii/agency/agency_create', $data);
    }

    /**
     * Store new agency
     */
    public function store()
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $rules = [
            'agency_code'     => 'required|min_length[2]|max_length[50]|is_unique[agency.agency_code]',
            'name'            => 'required|min_length[3]|max_length[255]',
            'description'     => 'permit_empty|max_length[5000]',
            'contact_person'  => 'permit_empty|max_length[255]',
            'contact_email'   => 'permit_empty|valid_email|max_length[255]',
            'contact_phone'   => 'permit_empty|max_length[20]',
            'address'         => 'permit_empty|max_length[1000]',
            'status'          => 'required|in_list[active,inactive]',
            'logo'            => 'permit_empty|uploaded[logo]|max_size[logo,2048]|is_image[logo]|mime_in[logo,image/jpg,image/jpeg,image/png,image/gif]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Handle file upload
        $logoPath = null;
        $logo = $this->request->getFile('logo');
        
        if ($logo && $logo->isValid() && !$logo->hasMoved()) {
            $newName = $logo->getRandomName();
            $logo->move(FCPATH . 'public/uploads/agency_logos', $newName);
            $logoPath = 'public/uploads/agency_logos/' . $newName;
        }

        $data = [
            'agency_code'    => $this->request->getPost('agency_code'),
            'name'           => $this->request->getPost('name'),
            'description'    => $this->request->getPost('description'),
            'logo'           => $logoPath,
            'contact_person' => $this->request->getPost('contact_person'),
            'contact_email'  => $this->request->getPost('contact_email'),
            'contact_phone'  => $this->request->getPost('contact_phone'),
            'address'        => $this->request->getPost('address'),
            'status'         => $this->request->getPost('status'),
        ];

        if ($this->agencyModel->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Agency created successfully',
                'redirect' => base_url('dakoii/agencies')
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to create agency'
        ]);
    }

    /**
     * Show agency details
     */
    public function show($id)
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to(base_url('dakoii'))->with('error', 'Please login to continue');
        }

        $agency = $this->agencyModel->find($id);

        if (!$agency) {
            return redirect()->to(base_url('dakoii/agencies'))->with('error', 'Agency not found');
        }

        $data = [
            'title' => 'View Agency - Dakoii Portal',
            'active_menu' => 'agencies',
            'page_heading' => 'View Agency',
            'page_subheading' => 'Agency details and information',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'agency' => $agency,
        ];

        return view('dakoii/agency/agency_view', $data);
    }

    /**
     * Show edit agency form
     */
    public function edit($id)
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to(base_url('dakoii'))->with('error', 'Please login to continue');
        }

        $agency = $this->agencyModel->find($id);

        if (!$agency) {
            return redirect()->to(base_url('dakoii/agencies'))->with('error', 'Agency not found');
        }

        $data = [
            'title' => 'Edit Agency - Dakoii Portal',
            'active_menu' => 'agencies',
            'page_heading' => 'Edit Agency',
            'page_subheading' => 'Update agency information',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'agency' => $agency,
            'validation' => \Config\Services::validation(),
        ];

        return view('dakoii/agency/agency_edit', $data);
    }

    /**
     * Update agency
     */
    public function update($id)
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $agency = $this->agencyModel->find($id);

        if (!$agency) {
            return $this->response->setJSON(['success' => false, 'message' => 'Agency not found']);
        }

        $rules = [
            'agency_code'     => "required|min_length[2]|max_length[50]|is_unique[agency.agency_code,id,{$id}]",
            'name'            => 'required|min_length[3]|max_length[255]',
            'description'     => 'permit_empty|max_length[5000]',
            'contact_person'  => 'permit_empty|max_length[255]',
            'contact_email'   => 'permit_empty|valid_email|max_length[255]',
            'contact_phone'   => 'permit_empty|max_length[20]',
            'address'         => 'permit_empty|max_length[1000]',
            'status'          => 'required|in_list[active,inactive]',
            'logo'            => 'permit_empty|uploaded[logo]|max_size[logo,2048]|is_image[logo]|mime_in[logo,image/jpg,image/jpeg,image/png,image/gif]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Handle file upload
        $logoPath = $agency['logo']; // Keep existing logo by default
        $logo = $this->request->getFile('logo');
        
        if ($logo && $logo->isValid() && !$logo->hasMoved()) {
            // Delete old logo if exists
            if ($agency['logo'] && file_exists(FCPATH . $agency['logo'])) {
                unlink(FCPATH . $agency['logo']);
            }

            $newName = $logo->getRandomName();
            $logo->move(FCPATH . 'public/uploads/agency_logos', $newName);
            $logoPath = 'public/uploads/agency_logos/' . $newName;
        }

        $data = [
            'agency_code'    => $this->request->getPost('agency_code'),
            'name'           => $this->request->getPost('name'),
            'description'    => $this->request->getPost('description'),
            'logo'           => $logoPath,
            'contact_person' => $this->request->getPost('contact_person'),
            'contact_email'  => $this->request->getPost('contact_email'),
            'contact_phone'  => $this->request->getPost('contact_phone'),
            'address'        => $this->request->getPost('address'),
            'status'         => $this->request->getPost('status'),
        ];

        if ($this->agencyModel->update($id, $data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Agency updated successfully',
                'redirect' => base_url('dakoii/agencies')
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update agency'
        ]);
    }

    /**
     * Delete agency
     */
    public function delete($id)
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $agency = $this->agencyModel->find($id);

        if (!$agency) {
            return $this->response->setJSON(['success' => false, 'message' => 'Agency not found']);
        }

        // Delete logo file if exists
        if ($agency['logo'] && file_exists(FCPATH . $agency['logo'])) {
            unlink(FCPATH . $agency['logo']);
        }

        if ($this->agencyModel->delete($id)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Agency deleted successfully'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to delete agency'
        ]);
    }
}

