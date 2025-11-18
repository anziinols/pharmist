<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AgencyModel;
use App\Models\FacilityModel;

class AgencyUser extends BaseController
{
    protected $userModel;
    protected $agencyModel;
    protected $facilityModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->agencyModel = new AgencyModel();
        $this->facilityModel = new FacilityModel();
        $this->session = \Config\Services::session();
    }

    /**
     * Check if agency user is logged in and is admin
     */
    private function checkAuth()
    {
        if (!$this->session->get('logged_in')) {
            return redirect()->to('/')->with('error', 'Please login to continue');
        }
        
        // Only allow admin users to access user management
        if ($this->session->get('user_type') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied. Administrator privileges required.');
        }
        
        return null;
    }

    /**
     * Display list of users
     */
    public function index()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $agencyId = $this->session->get('agency_id');
        
        // Get users with facility information
        $users = $this->userModel->select('users.*, facility.name as facility_name')
                    ->join('facility', 'facility.id = users.facility_id', 'left')
                    ->where('users.agency_id', $agencyId)
                    ->orderBy('users.created_at', 'DESC')
                    ->findAll();
        
        $agency = $this->agencyModel->find($agencyId);

        $data = [
            'title' => 'Users Management - Agency Portal',
            'active_menu' => 'users',
            'page_heading' => 'Users Management',
            'page_subheading' => 'Manage users in your agency',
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
            'users' => $users
        ];

        return view('agency/agency_user/agency_user_index', $data);
    }

    /**
     * Display form to create new user
     */
    public function create()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $agencyId = $this->session->get('agency_id');
        $agency = $this->agencyModel->find($agencyId);
        $facilities = $this->facilityModel->where('agency_id', $agencyId)
                                         ->where('status', 'active')
                                         ->findAll();

        $data = [
            'title' => 'Create User - Agency Portal',
            'active_menu' => 'users',
            'page_heading' => 'Create User',
            'page_subheading' => 'Add a new user to your agency',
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
            'validation' => \Config\Services::validation()
        ];

        return view('agency/agency_user/agency_user_create', $data);
    }

    /**
     * Store new user
     */
    public function store()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $userType = $this->request->getPost('user_type');
        
        // Facility is required for all users except admin and management
        $facilityRule = in_array($userType, ['admin', 'management']) 
                        ? 'permit_empty|is_natural_no_zero' 
                        : 'required|is_natural_no_zero';

        $rules = [
            'email'       => 'required|valid_email|is_unique[users.email]',
            'password'    => 'required|min_length[4]',
            'first_name'  => 'required|max_length[100]',
            'last_name'   => 'required|max_length[100]',
            'phone'       => 'permit_empty|max_length[20]',
            'user_type'   => 'required|in_list[admin,doctor,pharmacist,management,staff]',
            'status'      => 'required|in_list[active,inactive]',
            'facility_id' => $facilityRule,
        ];

        $messages = [
            'facility_id' => [
                'required'           => 'Facility is required for this user type',
                'is_natural_no_zero' => 'Please select a valid facility',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $facilityId = $this->request->getPost('facility_id');
        
        $userData = [
            'agency_id'   => $this->session->get('agency_id'),
            'facility_id' => !empty($facilityId) ? $facilityId : null,
            'email'       => $this->request->getPost('email'),
            'password'    => $this->request->getPost('password'),
            'first_name'  => $this->request->getPost('first_name'),
            'last_name'   => $this->request->getPost('last_name'),
            'phone'       => $this->request->getPost('phone'),
            'user_type'   => $userType,
            'status'      => $this->request->getPost('status'),
        ];

        if ($this->userModel->insert($userData)) {
            return redirect()->to('/agency/users')->with('success', 'User created successfully');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to create user');
    }

    /**
     * Display user details
     */
    public function show($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $agencyId = $this->session->get('agency_id');
        
        // Get user with facility information
        $userData = $this->userModel->select('users.*, facility.name as facility_name')
                        ->join('facility', 'facility.id = users.facility_id', 'left')
                        ->where('users.id', $id)
                        ->first();
        
        $agency = $this->agencyModel->find($agencyId);
        
        if (!$userData || $userData['agency_id'] != $agencyId) {
            return redirect()->to('/agency/users')->with('error', 'User not found');
        }

        $data = [
            'title' => 'View User - Agency Portal',
            'active_menu' => 'users',
            'page_heading' => 'View User',
            'page_subheading' => 'User details and information',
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
            'user_data' => $userData
        ];

        return view('agency/agency_user/agency_user_view', $data);
    }

    /**
     * Display form to edit user
     */
    public function edit($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $agencyId = $this->session->get('agency_id');
        $userData = $this->userModel->find($id);
        $agency = $this->agencyModel->find($agencyId);
        
        if (!$userData || $userData['agency_id'] != $agencyId) {
            return redirect()->to('/agency/users')->with('error', 'User not found');
        }

        $facilities = $this->facilityModel->where('agency_id', $agencyId)
                                         ->where('status', 'active')
                                         ->findAll();

        $data = [
            'title' => 'Edit User - Agency Portal',
            'active_menu' => 'users',
            'page_heading' => 'Edit User',
            'page_subheading' => 'Update user information',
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
            'user_data' => $userData,
            'facilities' => $facilities,
            'validation' => \Config\Services::validation()
        ];

        return view('agency/agency_user/agency_user_edit', $data);
    }

    /**
     * Update user
     */
    public function update($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $agencyId = $this->session->get('agency_id');
        $userData = $this->userModel->find($id);
        
        if (!$userData || $userData['agency_id'] != $agencyId) {
            return redirect()->to('/agency/users')->with('error', 'User not found');
        }

        $userType = $this->request->getPost('user_type');
        
        // Facility is required for all users except admin and management
        $facilityRule = in_array($userType, ['admin', 'management']) 
                        ? 'permit_empty|is_natural_no_zero' 
                        : 'required|is_natural_no_zero';

        $rules = [
            'email'       => "required|valid_email|is_unique[users.email,id,{$id}]",
            'first_name'  => 'required|max_length[100]',
            'last_name'   => 'required|max_length[100]',
            'phone'       => 'permit_empty|max_length[20]',
            'user_type'   => 'required|in_list[admin,doctor,pharmacist,management,staff]',
            'status'      => 'required|in_list[active,inactive]',
            'facility_id' => $facilityRule,
        ];

        $messages = [
            'facility_id' => [
                'required'           => 'Facility is required for this user type',
                'is_natural_no_zero' => 'Please select a valid facility',
            ],
        ];

        // Only validate password if provided
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $rules['password'] = 'min_length[4]';
        }

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $facilityId = $this->request->getPost('facility_id');

        $updateData = [
            'facility_id' => !empty($facilityId) ? $facilityId : null,
            'email'       => $this->request->getPost('email'),
            'first_name'  => $this->request->getPost('first_name'),
            'last_name'   => $this->request->getPost('last_name'),
            'phone'       => $this->request->getPost('phone'),
            'user_type'   => $userType,
            'status'      => $this->request->getPost('status'),
        ];

        // Only update password if provided
        if (!empty($password)) {
            $updateData['password'] = $password;
        }

        // Skip model validation since we already validated above
        $this->userModel->skipValidation(true);
        $updated = $this->userModel->update($id, $updateData);
        $this->userModel->skipValidation(false);

        if ($updated !== false) {
            return redirect()->to('/agency/users')->with('success', 'User updated successfully');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to update user');
    }

    /**
     * Delete user
     */
    public function delete($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $agencyId = $this->session->get('agency_id');
        $userData = $this->userModel->find($id);
        
        if (!$userData || $userData['agency_id'] != $agencyId) {
            return $this->response->setJSON(['success' => false, 'message' => 'User not found']);
        }

        // Prevent deleting self
        if ($id == $this->session->get('user_id')) {
            return $this->response->setJSON(['success' => false, 'message' => 'You cannot delete your own account']);
        }

        if ($this->userModel->delete($id)) {
            return $this->response->setJSON(['success' => true, 'message' => 'User deleted successfully']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete user']);
    }
}

