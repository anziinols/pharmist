<?php

namespace App\Controllers;

use App\Models\DakoiiUserModel;
use App\Models\AgencyModel;
use App\Models\UserModel;

class Dakoii extends BaseController
{
    protected $dakoiiUserModel;
    protected $agencyModel;
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->dakoiiUserModel = new DakoiiUserModel();
        $this->agencyModel = new AgencyModel();
        $this->userModel = new UserModel();
        $this->session = \Config\Services::session();
    }

    /**
     * Display Dakoii login page
     */
    public function index()
    {
        // If user is already logged in, redirect to dashboard
        if ($this->session->get('dakoii_logged_in')) {
            return redirect()->to('/dakoii/dashboard');
        }

        $data = [
            'title' => 'Dakoii Portal - Super Admin Login',
            'validation' => \Config\Services::validation()
        ];

        return view('dakoii/dakoii_login', $data);
    }

    /**
     * Process login request
     */
    public function login()
    {
        // Validation rules
        $rules = [
            'username' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Username or Email is required'
                ]
            ],
            'password' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Password is required'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Verify credentials
        $user = $this->dakoiiUserModel->verifyCredentials($username, $password);

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Invalid username or password');
        }

        // Check if user is active
        if ($user['status'] !== 'active') {
            return redirect()->back()->withInput()->with('error', 'Your account is inactive. Please contact administrator.');
        }

        // Update last login
        $this->dakoiiUserModel->updateLastLogin($user['id']);

        // Set session data
        $sessionData = [
            'dakoii_user_id' => $user['id'],
            'dakoii_username' => $user['username'],
            'dakoii_email' => $user['email'],
            'dakoii_first_name' => $user['first_name'],
            'dakoii_last_name' => $user['last_name'],
            'dakoii_logged_in' => true
        ];

        $this->session->set($sessionData);

        return redirect()->to('/dakoii/dashboard')->with('success', 'Welcome back, ' . $user['first_name'] . '!');
    }

    /**
     * Display Dakoii dashboard
     */
    public function dashboard()
    {
        // Check if user is logged in
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to('/dakoii')->with('error', 'Please login to continue');
        }

        $data = [
            'title' => 'Dakoii Dashboard - Super Admin Portal',
            'active_menu' => 'dashboard',
            'page_heading' => 'Dashboard',
            'page_subheading' => 'Welcome to Dakoii Super Admin Portal',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
                'email' => $this->session->get('dakoii_email')
            ],
            'total_agencies' => $this->agencyModel->getTotalCount(),
            'active_agencies' => $this->agencyModel->getActiveCount(),
            'total_admin_users' => $this->userModel->getCountByType('admin')
        ];

        return view('dakoii/dakoii_dashboard', $data);
    }

    /**
     * Display profile page
     */
    public function profile()
    {
        // Check if user is logged in
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to('/dakoii')->with('error', 'Please login to continue');
        }

        $userId = $this->session->get('dakoii_user_id');
        $user = $this->dakoiiUserModel->find($userId);

        if (!$user) {
            return redirect()->to('/dakoii/dashboard')->with('error', 'User not found');
        }

        $data = [
            'title' => 'Profile - Dakoii Portal',
            'active_menu' => '',
            'page_heading' => 'My Profile',
            'page_subheading' => 'Manage your personal information',
            'user' => $user,
            'validation' => \Config\Services::validation()
        ];

        return view('dakoii/dakoii_profile', $data);
    }

    /**
     * Update profile
     */
    public function updateProfile()
    {
        // Check if user is logged in
        if (!$this->session->get('dakoii_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $userId = $this->session->get('dakoii_user_id');
        $user = $this->dakoiiUserModel->find($userId);

        if (!$user) {
            return $this->response->setJSON(['success' => false, 'message' => 'User not found']);
        }

        $rules = [
            'username'   => "required|min_length[3]|max_length[100]|is_unique[dakoii_users.username,id,{$userId}]",
            'email'      => "required|valid_email|max_length[255]|is_unique[dakoii_users.email,id,{$userId}]",
            'first_name' => 'required|max_length[100]',
            'last_name'  => 'required|max_length[100]',
            'phone'      => 'permit_empty|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data = [
            'username'   => $this->request->getPost('username'),
            'email'      => $this->request->getPost('email'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name'  => $this->request->getPost('last_name'),
            'phone'      => $this->request->getPost('phone'),
        ];

        if ($this->dakoiiUserModel->update($userId, $data)) {
            // Update session data
            $this->session->set([
                'dakoii_username' => $data['username'],
                'dakoii_email' => $data['email'],
                'dakoii_first_name' => $data['first_name'],
                'dakoii_last_name' => $data['last_name']
            ]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Profile updated successfully',
                'redirect' => base_url('dakoii/profile')
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update profile'
        ]);
    }

    /**
     * Display settings page
     */
    public function settings()
    {
        // Check if user is logged in
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to('/dakoii')->with('error', 'Please login to continue');
        }

        $data = [
            'title' => 'Settings - Dakoii Portal',
            'active_menu' => '',
            'page_heading' => 'Settings',
            'page_subheading' => 'Manage your account settings',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
                'email' => $this->session->get('dakoii_email')
            ],
            'validation' => \Config\Services::validation()
        ];

        return view('dakoii/dakoii_settings', $data);
    }

    /**
     * Change password
     */
    public function changePassword()
    {
        // Check if user is logged in
        if (!$this->session->get('dakoii_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[4]|max_length[255]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $userId = $this->session->get('dakoii_user_id');
        $user = $this->dakoiiUserModel->find($userId);

        if (!$user) {
            return $this->response->setJSON(['success' => false, 'message' => 'User not found']);
        }

        // Verify current password
        if (!password_verify($this->request->getPost('current_password'), $user['password'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Current password is incorrect'
            ]);
        }

        // Update password
        $data = [
            'password' => $this->request->getPost('new_password')
        ];

        if ($this->dakoiiUserModel->update($userId, $data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Password changed successfully'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to change password'
        ]);
    }

    /**
     * Logout user
     */
    public function logout()
    {
        // Destroy Dakoii session data
        $this->session->remove(['dakoii_user_id', 'dakoii_username', 'dakoii_email', 
                                'dakoii_first_name', 'dakoii_last_name', 'dakoii_logged_in']);

        return redirect()->to('/dakoii')->with('success', 'You have been logged out successfully');
    }
}

