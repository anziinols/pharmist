<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = \Config\Services::session();
    }

    /**
     * Process login request from homepage
     */
    public function login()
    {
        // Validation rules
        $rules = [
            'username' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Email is required'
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
            return redirect()->to('/')->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Verify credentials
        $user = $this->userModel->verifyCredentials($email, $password);

        if (!$user) {
            return redirect()->to('/')->withInput()->with('error', 'Invalid email or password');
        }

        // Check if user is active
        if ($user['status'] !== 'active') {
            return redirect()->to('/')->withInput()->with('error', 'Your account is inactive. Please contact your administrator.');
        }

        // Get user with agency and facility details
        $userWithAgency = $this->userModel->getUserWithAgency($user['id']);

        // Update last login
        $this->userModel->updateLastLogin($user['id']);

        // Set session data
        $sessionData = [
            'user_id' => $user['id'],
            'email' => $user['email'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'user_type' => $user['user_type'],
            'agency_id' => $user['agency_id'],
            'agency_name' => $userWithAgency['agency_name'] ?? '',
            'agency_code' => $userWithAgency['agency_code'] ?? '',
            'agency_logo' => $userWithAgency['agency_logo'] ?? '',
            'facility_id' => $user['facility_id'] ?? null,
            'facility_name' => $userWithAgency['facility_name'] ?? null,
            'logged_in' => true
        ];

        $this->session->set($sessionData);

        return redirect()->to('/dashboard')->with('success', 'Welcome back, ' . $user['first_name'] . '!');
    }

    /**
     * Logout user
     */
    public function logout()
    {
        // Destroy session data
        $this->session->destroy();

        return redirect()->to('/')->with('success', 'You have been logged out successfully');
    }
}

