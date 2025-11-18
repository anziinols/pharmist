<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AgencyModel;
use App\Models\PermissionModel;
use App\Models\UserPermissionModel;

class DakoiiAdminUser extends BaseController
{
    protected $userModel;
    protected $agencyModel;
    protected $permissionModel;
    protected $userPermissionModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->agencyModel = new AgencyModel();
        $this->permissionModel = new PermissionModel();
        $this->userPermissionModel = new UserPermissionModel();
        $this->session = \Config\Services::session();
    }

    /**
     * Check if dakoii user is logged in
     */
    private function checkAuth()
    {
        if (!$this->session->get('dakoii_logged_in')) {
            return redirect()->to('/dakoii')->with('error', 'Please login to continue');
        }
        return null;
    }

    /**
     * Display list of admin users
     */
    public function index()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $data = [
            'title' => 'Agency Admin Users - Dakoii Portal',
            'active_menu' => 'admin-users',
            'page_heading' => 'Agency Admin Users',
            'page_subheading' => 'Manage agency administrators and their permissions',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'admin_users' => $this->userModel->getAdminUsers()
        ];

        return view('dakoii/admin_user/admin_user_index', $data);
    }

    /**
     * Display form to create new admin user
     */
    public function create()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $data = [
            'title' => 'Create Agency Admin User - Dakoii Portal',
            'active_menu' => 'admin-users',
            'page_heading' => 'Create Admin User',
            'page_subheading' => 'Add a new agency administrator',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'agencies' => $this->agencyModel->getActiveAgencies(),
            'permissions' => $this->permissionModel->getPermissionsGroupedByCategory(),
            'validation' => \Config\Services::validation()
        ];

        return view('dakoii/admin_user/admin_user_create', $data);
    }

    /**
     * Store new admin user
     */
    public function store()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $rules = [
            'agency_id'  => 'required|is_natural_no_zero',
            'email'      => 'required|valid_email|is_unique[users.email]',
            'password'   => 'required|min_length[4]',
            'first_name' => 'required|max_length[100]',
            'last_name'  => 'required|max_length[100]',
            'phone'      => 'permit_empty|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userData = [
            'agency_id'  => $this->request->getPost('agency_id'),
            'email'      => $this->request->getPost('email'),
            'password'   => $this->request->getPost('password'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name'  => $this->request->getPost('last_name'),
            'phone'      => $this->request->getPost('phone'),
            'user_type'  => 'admin',
            'status'     => $this->request->getPost('status') ?? 'active',
        ];

        // Skip model validation since we already validated above
        $this->userModel->skipValidation(true);
        $userId = $this->userModel->insert($userData);
        $this->userModel->skipValidation(false);

        if ($userId) {
            // Assign permissions if selected
            $permissions = $this->request->getPost('permissions');
            if (!empty($permissions)) {
                $this->userPermissionModel->assignPermissions(
                    $userId, 
                    $permissions, 
                    $this->session->get('dakoii_user_id')
                );
            }

            return redirect()->to('/dakoii/admin-users')->with('success', 'Agency admin user created successfully');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to create admin user');
    }

    /**
     * Display admin user details
     */
    public function show($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $adminUser = $this->userModel->getUserWithAgency($id);
        
        if (!$adminUser) {
            return redirect()->to('/dakoii/admin-users')->with('error', 'Admin user not found');
        }

        $data = [
            'title' => 'View Admin User - Dakoii Portal',
            'active_menu' => 'admin-users',
            'page_heading' => 'View Admin User',
            'page_subheading' => 'Admin user details and permissions',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'admin_user' => $adminUser,
            'user_permissions' => $this->userPermissionModel->getUserPermissions($id)
        ];

        return view('dakoii/admin_user/admin_user_view', $data);
    }

    /**
     * Display form to edit admin user
     */
    public function edit($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $adminUser = $this->userModel->getUserWithAgency($id);
        
        if (!$adminUser) {
            return redirect()->to('/dakoii/admin-users')->with('error', 'Admin user not found');
        }

        $data = [
            'title' => 'Edit Admin User - Dakoii Portal',
            'active_menu' => 'admin-users',
            'page_heading' => 'Edit Admin User',
            'page_subheading' => 'Update admin user information and permissions',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'admin_user' => $adminUser,
            'agencies' => $this->agencyModel->getActiveAgencies(),
            'permissions' => $this->permissionModel->getPermissionsGroupedByCategory(),
            'user_permission_ids' => $this->userPermissionModel->getUserPermissionIds($id),
            'validation' => \Config\Services::validation()
        ];

        return view('dakoii/admin_user/admin_user_edit', $data);
    }

    /**
     * Update admin user
     */
    public function update($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $adminUser = $this->userModel->find($id);
        
        if (!$adminUser) {
            return redirect()->to('/dakoii/admin-users')->with('error', 'Admin user not found');
        }

        $rules = [
            'agency_id'  => 'required|is_natural_no_zero',
            'email'      => "required|valid_email|is_unique[users.email,id,{$id}]",
            'first_name' => 'required|max_length[100]',
            'last_name'  => 'required|max_length[100]',
            'phone'      => 'permit_empty|max_length[20]',
        ];

        // Only validate password if provided
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $rules['password'] = 'min_length[4]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userData = [
            'agency_id'  => $this->request->getPost('agency_id'),
            'email'      => $this->request->getPost('email'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name'  => $this->request->getPost('last_name'),
            'phone'      => $this->request->getPost('phone'),
            'status'     => $this->request->getPost('status') ?? 'active',
        ];

        // Only update password if provided
        if (!empty($password)) {
            $userData['password'] = $password;
        }

        // Skip model validation since we already validated above
        $this->userModel->skipValidation(true);
        $updated = $this->userModel->update($id, $userData);
        $this->userModel->skipValidation(false);

        if ($updated !== false) {
            // Update permissions
            $permissions = $this->request->getPost('permissions');
            if (is_array($permissions)) {
                $this->userPermissionModel->assignPermissions(
                    $id, 
                    $permissions, 
                    $this->session->get('dakoii_user_id')
                );
            } else {
                // Remove all permissions if none selected
                $this->userPermissionModel->removeAllPermissions($id);
            }

            return redirect()->to('/dakoii/admin-users')->with('success', 'Admin user updated successfully');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to update admin user');
    }

    /**
     * Delete admin user
     */
    public function delete($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $adminUser = $this->userModel->find($id);
        
        if (!$adminUser) {
            return $this->response->setJSON(['success' => false, 'message' => 'Admin user not found']);
        }

        // Remove user permissions first
        $this->userPermissionModel->removeAllPermissions($id);

        // Delete user
        if ($this->userModel->delete($id)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Admin user deleted successfully']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete admin user']);
    }
}

