<?php

namespace App\Controllers;

use App\Models\PermissionModel;
use App\Models\UserPermissionModel;

class DakoiiPermission extends BaseController
{
    protected $permissionModel;
    protected $userPermissionModel;
    protected $session;

    public function __construct()
    {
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
     * Display list of permissions
     */
    public function index()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $data = [
            'title' => 'Permissions Management - Dakoii Portal',
            'active_menu' => 'permissions',
            'page_heading' => 'Permissions Management',
            'page_subheading' => 'Manage system permissions and access controls',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'permissions' => $this->permissionModel->orderBy('category, permission_name')->findAll()
        ];

        return view('dakoii/permission/permission_index', $data);
    }

    /**
     * Display form to create new permission
     */
    public function create()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $data = [
            'title' => 'Create Permission - Dakoii Portal',
            'active_menu' => 'permissions',
            'page_heading' => 'Create Permission',
            'page_subheading' => 'Add a new permission to the system',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'categories' => $this->permissionModel->getCategories(),
            'validation' => \Config\Services::validation()
        ];

        return view('dakoii/permission/permission_create', $data);
    }

    /**
     * Store new permission
     */
    public function store()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $rules = [
            'permission_name' => 'required|min_length[3]|max_length[100]|is_unique[permissions.permission_name]',
            'permission_slug' => 'required|min_length[3]|max_length[100]|alpha_dash|is_unique[permissions.permission_slug]',
            'description'     => 'permit_empty',
            'category'        => 'permit_empty|max_length[50]',
            'status'          => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $permissionData = [
            'permission_name' => $this->request->getPost('permission_name'),
            'permission_slug' => $this->request->getPost('permission_slug'),
            'description'     => $this->request->getPost('description'),
            'category'        => $this->request->getPost('category'),
            'status'          => $this->request->getPost('status'),
        ];

        if ($this->permissionModel->insert($permissionData)) {
            return redirect()->to('/dakoii/permissions')->with('success', 'Permission created successfully');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to create permission');
    }

    /**
     * Display permission details
     */
    public function show($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $permission = $this->permissionModel->find($id);
        
        if (!$permission) {
            return redirect()->to('/dakoii/permissions')->with('error', 'Permission not found');
        }

        $data = [
            'title' => 'View Permission - Dakoii Portal',
            'active_menu' => 'permissions',
            'page_heading' => 'View Permission',
            'page_subheading' => 'Permission details and users',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'permission' => $permission,
            'users_with_permission' => $this->userPermissionModel->getUsersWithPermission($id)
        ];

        return view('dakoii/permission/permission_view', $data);
    }

    /**
     * Display form to edit permission
     */
    public function edit($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $permission = $this->permissionModel->find($id);
        
        if (!$permission) {
            return redirect()->to('/dakoii/permissions')->with('error', 'Permission not found');
        }

        $data = [
            'title' => 'Edit Permission - Dakoii Portal',
            'active_menu' => 'permissions',
            'page_heading' => 'Edit Permission',
            'page_subheading' => 'Update permission information',
            'user' => [
                'first_name' => $this->session->get('dakoii_first_name'),
                'last_name' => $this->session->get('dakoii_last_name'),
            ],
            'permission' => $permission,
            'categories' => $this->permissionModel->getCategories(),
            'validation' => \Config\Services::validation()
        ];

        return view('dakoii/permission/permission_edit', $data);
    }

    /**
     * Update permission
     */
    public function update($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $permission = $this->permissionModel->find($id);
        
        if (!$permission) {
            return redirect()->to('/dakoii/permissions')->with('error', 'Permission not found');
        }

        $rules = [
            'permission_name' => "required|min_length[3]|max_length[100]|is_unique[permissions.permission_name,id,{$id}]",
            'permission_slug' => "required|min_length[3]|max_length[100]|alpha_dash|is_unique[permissions.permission_slug,id,{$id}]",
            'description'     => 'permit_empty',
            'category'        => 'permit_empty|max_length[50]',
            'status'          => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $permissionData = [
            'permission_name' => $this->request->getPost('permission_name'),
            'permission_slug' => $this->request->getPost('permission_slug'),
            'description'     => $this->request->getPost('description'),
            'category'        => $this->request->getPost('category'),
            'status'          => $this->request->getPost('status'),
        ];

        if ($this->permissionModel->update($id, $permissionData)) {
            return redirect()->to('/dakoii/permissions')->with('success', 'Permission updated successfully');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to update permission');
    }

    /**
     * Delete permission
     */
    public function delete($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $permission = $this->permissionModel->find($id);
        
        if (!$permission) {
            return $this->response->setJSON(['success' => false, 'message' => 'Permission not found']);
        }

        // Check if permission is assigned to any users
        $usersCount = $this->userPermissionModel->where('permission_id', $id)->countAllResults();
        
        if ($usersCount > 0) {
            return $this->response->setJSON([
                'success' => false, 
                'message' => "Cannot delete permission. It is assigned to {$usersCount} user(s). Please remove it from users first."
            ]);
        }

        if ($this->permissionModel->delete($id)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Permission deleted successfully']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete permission']);
    }
}

