<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\FacilityModel;
use App\Models\AgencyModel;

class AgencyFacility extends BaseController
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
     * Check if agency user is logged in
     */
    private function checkAuth()
    {
        if (!$this->session->get('logged_in')) {
            return redirect()->to('/')->with('error', 'Please login to continue');
        }
        return null;
    }

    /**
     * Display list of facilities for the logged-in agency
     */
    public function index()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $agencyId = $this->session->get('agency_id');
        $facilityId = $this->session->get('facility_id');
        $agency = $this->agencyModel->find($agencyId);
        
        // If user is attached to a facility, only show that facility
        if (!empty($facilityId)) {
            $facility = $this->facilityModel->find($facilityId);
            $facilities = $facility ? [$facility] : [];
        } else {
            $facilities = $this->facilityModel->getFacilitiesByAgency($agencyId);
        }

        $data = [
            'title' => 'Facilities - Agency Portal',
            'active_menu' => 'facilities',
            'user' => [
                'first_name' => $this->session->get('first_name'),
                'last_name' => $this->session->get('last_name'),
                'email' => $this->session->get('email'),
                'user_type' => $this->session->get('user_type'),
            ],
            'agency' => [
                'name' => $agency['name'],
                'agency_code' => $agency['agency_code'],
                'logo' => $agency['logo'],
            ],
            'facilities' => $facilities,
            'total_facilities' => count($facilities),
            'active_facilities' => count(array_filter($facilities, fn($f) => $f['status'] === 'active')),
        ];

        return view('agency/facility/facility_index', $data);
    }

    /**
     * Show create facility form
     */
    public function create()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Check if user is admin
        if ($this->session->get('user_type') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied. Administrator privileges required.');
        }

        $agencyId = $this->session->get('agency_id');
        $agency = $this->agencyModel->find($agencyId);

        $data = [
            'title' => 'Create Facility - Agency Portal',
            'active_menu' => 'facilities',
            'user' => [
                'first_name' => $this->session->get('first_name'),
                'last_name' => $this->session->get('last_name'),
                'email' => $this->session->get('email'),
                'user_type' => $this->session->get('user_type'),
            ],
            'agency' => [
                'name' => $agency['name'],
                'agency_code' => $agency['agency_code'],
                'logo' => $agency['logo'],
            ],
            'validation' => \Config\Services::validation(),
        ];

        return view('agency/facility/facility_create', $data);
    }

    /**
     * Store new facility
     */
    public function store()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Check if user is admin
        if ($this->session->get('user_type') !== 'admin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Access denied. Administrator privileges required.']);
        }

        $agencyId = $this->session->get('agency_id');

        $rules = [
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
            'agency_id'       => $agencyId, // Automatically set to logged-in agency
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
                'redirect' => base_url('agency/facilities')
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
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $agencyId = $this->session->get('agency_id');
        $facility = $this->facilityModel->find($id);

        // Check if facility belongs to logged-in agency
        if (!$facility || $facility['agency_id'] != $agencyId) {
            return redirect()->to(base_url('agency/facilities'))->with('error', 'Facility not found or access denied');
        }

        $agency = $this->agencyModel->find($agencyId);

        $data = [
            'title' => 'View Facility - Agency Portal',
            'active_menu' => 'facilities',
            'user' => [
                'first_name' => $this->session->get('first_name'),
                'last_name' => $this->session->get('last_name'),
                'email' => $this->session->get('email'),
                'user_type' => $this->session->get('user_type'),
            ],
            'agency' => [
                'name' => $agency['name'],
                'agency_code' => $agency['agency_code'],
                'logo' => $agency['logo'],
            ],
            'facility' => $facility,
        ];

        return view('agency/facility/facility_view', $data);
    }

    /**
     * Show edit facility form
     */
    public function edit($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Check if user is admin
        if ($this->session->get('user_type') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied. Administrator privileges required.');
        }

        $agencyId = $this->session->get('agency_id');
        $facility = $this->facilityModel->find($id);

        // Check if facility belongs to logged-in agency
        if (!$facility || $facility['agency_id'] != $agencyId) {
            return redirect()->to(base_url('agency/facilities'))->with('error', 'Facility not found or access denied');
        }

        $agency = $this->agencyModel->find($agencyId);

        $data = [
            'title' => 'Edit Facility - Agency Portal',
            'active_menu' => 'facilities',
            'user' => [
                'first_name' => $this->session->get('first_name'),
                'last_name' => $this->session->get('last_name'),
                'email' => $this->session->get('email'),
                'user_type' => $this->session->get('user_type'),
            ],
            'agency' => [
                'name' => $agency['name'],
                'agency_code' => $agency['agency_code'],
                'logo' => $agency['logo'],
            ],
            'facility' => $facility,
            'validation' => \Config\Services::validation(),
        ];

        return view('agency/facility/facility_edit', $data);
    }

    /**
     * Update facility
     */
    public function update($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Check if user is admin
        if ($this->session->get('user_type') !== 'admin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Access denied. Administrator privileges required.']);
        }

        $agencyId = $this->session->get('agency_id');
        $facility = $this->facilityModel->find($id);

        // Check if facility belongs to logged-in agency
        if (!$facility || $facility['agency_id'] != $agencyId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Facility not found or access denied']);
        }

        $rules = [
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
                'redirect' => base_url('agency/facilities')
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
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Check if user is admin
        if ($this->session->get('user_type') !== 'admin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Access denied. Administrator privileges required.']);
        }

        $agencyId = $this->session->get('agency_id');
        $facility = $this->facilityModel->find($id);

        // Check if facility belongs to logged-in agency
        if (!$facility || $facility['agency_id'] != $agencyId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Facility not found or access denied']);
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

