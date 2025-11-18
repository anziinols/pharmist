<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\FacilityModel;
use App\Models\AgencyModel;

class DakoiiFacility extends BaseController
{
    protected $facilityModel;
    protected $agencyModel;
    protected $session;

    public function __construct()
    {
        $this->facilityModel = new FacilityModel();
        $this->agencyModel = new AgencyModel();
        $this->session = \Config\Services::session();
        helper(['form', 'url', 'filesystem']);
    }

    /**
     * Display list of facilities
     */
    public function index()
    {
        // Check if user is logged in
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to(base_url('dakoii'))->with('error', 'Please login to continue');
        }

        $data = [
            'title' => 'Facilities - Dakoii Portal',
            'active_menu' => 'facilities',
            'page_heading' => 'Facilities',
            'page_subheading' => 'Manage facilities in the system',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'facilities' => $this->facilityModel->getFacilitiesWithAgency(),
            'total_facilities' => $this->facilityModel->getTotalCount(),
            'active_facilities' => $this->facilityModel->getActiveCount(),
        ];

        return view('dakoii/facility/facility_list', $data);
    }

    /**
     * Show create facility form
     */
    public function create()
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to(base_url('dakoii'))->with('error', 'Please login to continue');
        }

        $data = [
            'title' => 'Create Facility - Dakoii Portal',
            'active_menu' => 'facilities',
            'page_heading' => 'Create Facility',
            'page_subheading' => 'Add a new facility to the system',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'agencies' => $this->agencyModel->getActiveAgencies(),
            'validation' => \Config\Services::validation(),
        ];

        return view('dakoii/facility/facility_create', $data);
    }

    /**
     * Store new facility
     */
    public function store()
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $rules = [
            'agency_id'        => 'required|is_natural_no_zero',
            'facility_code'    => 'required|min_length[2]|max_length[50]|is_unique[facility.facility_code]',
            'name'             => 'required|min_length[3]|max_length[255]',
            'description'      => 'permit_empty|max_length[5000]',
            'gps_coordinates'  => 'permit_empty|max_length[255]',
            'status'           => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Handle multiple file uploads
        $imagePaths = [];
        $imageFiles = $this->request->getFileMultiple('image_files');
        
        if ($imageFiles) {
            foreach ($imageFiles as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    // Validate file type
                    $mimeType = $file->getMimeType();
                    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                    
                    if (!in_array($mimeType, $allowedTypes)) {
                        continue;
                    }
                    
                    if ($file->getSize() > 2048 * 1024) { // 2MB max
                        continue;
                    }

                    $newName = $file->getRandomName();
                    $file->move(FCPATH . 'public/uploads/facility_images', $newName);
                    $imagePaths[] = 'public/uploads/facility_images/' . $newName;
                }
            }
        }

        $data = [
            'agency_id'       => $this->request->getPost('agency_id'),
            'facility_code'   => $this->request->getPost('facility_code'),
            'name'            => $this->request->getPost('name'),
            'description'     => $this->request->getPost('description'),
            'image_files'     => !empty($imagePaths) ? json_encode($imagePaths) : null,
            'gps_coordinates' => $this->request->getPost('gps_coordinates'),
            'status'          => $this->request->getPost('status'),
        ];

        if ($this->facilityModel->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Facility created successfully',
                'redirect' => base_url('dakoii/facilities')
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to create facility'
        ]);
    }

    /**
     * Show facility details
     */
    public function show($id)
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to(base_url('dakoii'))->with('error', 'Please login to continue');
        }

        $facility = $this->facilityModel->getFacilityWithAgency($id);

        if (!$facility) {
            return redirect()->to(base_url('dakoii/facilities'))->with('error', 'Facility not found');
        }

        $data = [
            'title' => 'View Facility - Dakoii Portal',
            'active_menu' => 'facilities',
            'page_heading' => 'View Facility',
            'page_subheading' => 'Facility details and information',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'facility' => $facility,
        ];

        return view('dakoii/facility/facility_view', $data);
    }

    /**
     * Show edit facility form
     */
    public function edit($id)
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to(base_url('dakoii'))->with('error', 'Please login to continue');
        }

        $facility = $this->facilityModel->find($id);

        if (!$facility) {
            return redirect()->to(base_url('dakoii/facilities'))->with('error', 'Facility not found');
        }

        $data = [
            'title' => 'Edit Facility - Dakoii Portal',
            'active_menu' => 'facilities',
            'page_heading' => 'Edit Facility',
            'page_subheading' => 'Update facility information',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'facility' => $facility,
            'agencies' => $this->agencyModel->getActiveAgencies(),
            'validation' => \Config\Services::validation(),
        ];

        return view('dakoii/facility/facility_edit', $data);
    }

    /**
     * Update facility
     */
    public function update($id)
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $facility = $this->facilityModel->find($id);

        if (!$facility) {
            return $this->response->setJSON(['success' => false, 'message' => 'Facility not found']);
        }

        $rules = [
            'agency_id'        => 'required|is_natural_no_zero',
            'facility_code'    => "required|min_length[2]|max_length[50]|is_unique[facility.facility_code,id,{$id}]",
            'name'             => 'required|min_length[3]|max_length[255]',
            'description'      => 'permit_empty|max_length[5000]',
            'gps_coordinates'  => 'permit_empty|max_length[255]',
            'status'           => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Handle multiple file uploads
        $existingImages = !empty($facility['image_files']) ? json_decode($facility['image_files'], true) : [];
        $imagePaths = $existingImages;
        
        $imageFiles = $this->request->getFileMultiple('image_files');
        
        if ($imageFiles) {
            foreach ($imageFiles as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    // Validate file type
                    $mimeType = $file->getMimeType();
                    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                    
                    if (!in_array($mimeType, $allowedTypes)) {
                        continue;
                    }
                    
                    if ($file->getSize() > 2048 * 1024) { // 2MB max
                        continue;
                    }

                    $newName = $file->getRandomName();
                    $file->move(FCPATH . 'public/uploads/facility_images', $newName);
                    $imagePaths[] = 'public/uploads/facility_images/' . $newName;
                }
            }
        }

        // Handle image deletion (from POST data if sent)
        $deletedImages = $this->request->getPost('deleted_images');
        if ($deletedImages) {
            $deletedImagesArray = json_decode($deletedImages, true);
            if (is_array($deletedImagesArray)) {
                foreach ($deletedImagesArray as $deletedImage) {
                    // Remove from array
                    $imagePaths = array_filter($imagePaths, function($img) use ($deletedImage) {
                        return $img !== $deletedImage;
                    });
                    
                    // Delete physical file
                    if (file_exists(FCPATH . $deletedImage)) {
                        unlink(FCPATH . $deletedImage);
                    }
                }
                $imagePaths = array_values($imagePaths); // Re-index array
            }
        }

        $data = [
            'agency_id'       => $this->request->getPost('agency_id'),
            'facility_code'   => $this->request->getPost('facility_code'),
            'name'            => $this->request->getPost('name'),
            'description'     => $this->request->getPost('description'),
            'image_files'     => !empty($imagePaths) ? json_encode($imagePaths) : null,
            'gps_coordinates' => $this->request->getPost('gps_coordinates'),
            'status'          => $this->request->getPost('status'),
        ];

        if ($this->facilityModel->update($id, $data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Facility updated successfully',
                'redirect' => base_url('dakoii/facilities')
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update facility'
        ]);
    }

    /**
     * Delete facility
     */
    public function delete($id)
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $facility = $this->facilityModel->find($id);

        if (!$facility) {
            return $this->response->setJSON(['success' => false, 'message' => 'Facility not found']);
        }

        // Delete image files if exist
        if (!empty($facility['image_files'])) {
            $imagePaths = json_decode($facility['image_files'], true);
            if (is_array($imagePaths)) {
                foreach ($imagePaths as $imagePath) {
                    if (file_exists(FCPATH . $imagePath)) {
                        unlink(FCPATH . $imagePath);
                    }
                }
            }
        }

        if ($this->facilityModel->delete($id)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Facility deleted successfully'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to delete facility'
        ]);
    }
}

