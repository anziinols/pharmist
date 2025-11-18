<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\FacilityModel;
use App\Models\AgencyModel;

class AgencyOrder extends BaseController
{
    protected $orderModel;
    protected $orderItemModel;
    protected $facilityModel;
    protected $agencyModel;
    protected $session;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->orderItemModel = new OrderItemModel();
        $this->facilityModel = new FacilityModel();
        $this->agencyModel = new AgencyModel();
        $this->session = \Config\Services::session();
        helper(['form', 'url']);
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
     * Display list of orders for the logged-in agency
     */
    public function index()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $agencyId = $this->session->get('agency_id');
        $facilityId = $this->session->get('facility_id');
        $agency = $this->agencyModel->find($agencyId);
        
        // If user is attached to a facility, only show orders for that facility
        if (!empty($facilityId)) {
            $orders = $this->orderModel->getOrdersByFacility($facilityId);
            $stats = $this->orderModel->getOrderStatsByFacility($facilityId);
        } else {
            $orders = $this->orderModel->getOrdersWithDetails($agencyId);
            $stats = $this->orderModel->getOrderStats($agencyId);
        }

        $data = [
            'title' => 'Orders - Agency Portal',
            'active_menu' => 'orders',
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
            'orders' => $orders,
            'stats' => $stats,
        ];

        return view('agency/order/order_index', $data);
    }

    /**
     * Show create order form
     */
    public function create()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Check if user is admin or pharmacist
        $userType = $this->session->get('user_type');
        if (!in_array($userType, ['admin', 'pharmacist'])) {
            return redirect()->to('/dashboard')->with('error', 'Access denied. Pharmacist or Administrator privileges required.');
        }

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

        // Generate order number
        $orderNumber = $this->orderModel->generateOrderNumber();

        $data = [
            'title' => 'Create Order - Agency Portal',
            'active_menu' => 'orders',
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
            'selected_facility_id' => $facilityId,
            'order_number' => $orderNumber,
            'validation' => \Config\Services::validation(),
        ];

        return view('agency/order/order_create', $data);
    }

    /**
     * Store new order
     */
    public function store()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Check if user is admin or pharmacist
        $userType = $this->session->get('user_type');
        if (!in_array($userType, ['admin', 'pharmacist'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Access denied. Pharmacist or Administrator privileges required.']);
        }

        $agencyId = $this->session->get('agency_id');
        $userId = $this->session->get('user_id');

        // Validate order data
        $rules = [
            'order_number'           => 'required|min_length[3]|max_length[50]|is_unique[orders.order_number]',
            'facility_id'            => 'required|is_natural_no_zero',
            'supplier_name'          => 'required|min_length[3]|max_length[255]',
            'supplier_email'         => 'permit_empty|valid_email',
            'order_date'             => 'required|valid_date',
            'expected_delivery_date' => 'permit_empty|valid_date',
            'status'                 => 'required|in_list[draft,pending,confirmed]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Get order items from POST data
        $items = $this->request->getPost('items');
        
        if (empty($items) || !is_array($items)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please add at least one item to the order'
            ]);
        }

        // Calculate total amount
        $totalAmount = 0;
        foreach ($items as $item) {
            if (!empty($item['quantity']) && !empty($item['unit_price'])) {
                $totalAmount += floatval($item['quantity']) * floatval($item['unit_price']);
            }
        }

        // Prepare order data
        $orderData = [
            'order_number'           => $this->request->getPost('order_number'),
            'agency_id'              => $agencyId,
            'facility_id'            => $this->request->getPost('facility_id'),
            'user_id'                => $userId,
            'supplier_name'          => $this->request->getPost('supplier_name'),
            'supplier_contact'       => $this->request->getPost('supplier_contact'),
            'supplier_email'         => $this->request->getPost('supplier_email'),
            'supplier_phone'         => $this->request->getPost('supplier_phone'),
            'order_date'             => $this->request->getPost('order_date'),
            'expected_delivery_date' => $this->request->getPost('expected_delivery_date'),
            'total_amount'           => $totalAmount,
            'notes'                  => $this->request->getPost('notes'),
            'status'                 => $this->request->getPost('status'),
        ];

        // Start transaction
        $db = \Config\Database::connect();
        $db->transStart();

        // Insert order
        $orderId = $this->orderModel->insert($orderData);

        if (!$orderId) {
            $db->transRollback();
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create order',
                'errors' => $this->orderModel->errors()
            ]);
        }

        // Insert order items
        foreach ($items as $item) {
            if (!empty($item['product_name']) && !empty($item['quantity'])) {
                $itemData = [
                    'order_id'      => $orderId,
                    'product_name'  => $item['product_name'],
                    'product_code'  => $item['product_code'] ?? null,
                    'description'   => $item['description'] ?? null,
                    'quantity'      => $item['quantity'],
                    'unit'          => $item['unit'] ?? null,
                    'unit_price'    => $item['unit_price'] ?? 0,
                    'total_price'   => floatval($item['quantity']) * floatval($item['unit_price'] ?? 0),
                    'batch_number'  => $item['batch_number'] ?? null,
                    'expiry_date'   => $item['expiry_date'] ?? null,
                    'notes'         => $item['notes'] ?? null,
                ];

                $this->orderItemModel->insert($itemData);
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create order'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Order created successfully',
            'redirect' => base_url('agency/orders')
        ]);
    }

    /**
     * Show order details
     */
    public function show($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $agencyId = $this->session->get('agency_id');
        $order = $this->orderModel->getOrderWithDetails($id);

        // Check if order belongs to logged-in agency
        if (!$order || $order['agency_id'] != $agencyId) {
            return redirect()->to(base_url('agency/orders'))->with('error', 'Order not found or access denied');
        }

        $agency = $this->agencyModel->find($agencyId);
        $items = $this->orderItemModel->getItemsByOrder($id);

        $data = [
            'title' => 'View Order - Agency Portal',
            'active_menu' => 'orders',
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
            'order' => $order,
            'items' => $items,
        ];

        return view('agency/order/order_view', $data);
    }

    /**
     * Show edit order form
     */
    public function edit($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Check if user is admin or pharmacist
        $userType = $this->session->get('user_type');
        if (!in_array($userType, ['admin', 'pharmacist'])) {
            return redirect()->to('/dashboard')->with('error', 'Access denied. Pharmacist or Administrator privileges required.');
        }

        $agencyId = $this->session->get('agency_id');
        $facilityId = $this->session->get('facility_id');
        $order = $this->orderModel->getOrderWithDetails($id);

        // Check if order belongs to logged-in agency
        if (!$order || $order['agency_id'] != $agencyId) {
            return redirect()->to(base_url('agency/orders'))->with('error', 'Order not found or access denied');
        }
        
        // If user is attached to a facility, verify order belongs to that facility
        if (!empty($facilityId) && $order['facility_id'] != $facilityId) {
            return redirect()->to(base_url('agency/orders'))->with('error', 'Access denied. This order belongs to a different facility.');
        }

        // Can only edit draft or pending orders
        if (!in_array($order['status'], ['draft', 'pending'])) {
            return redirect()->to(base_url('agency/orders'))->with('error', 'Only draft or pending orders can be edited');
        }

        $agency = $this->agencyModel->find($agencyId);
        
        // If user is attached to a facility, only show that facility
        if (!empty($facilityId)) {
            $facility = $this->facilityModel->find($facilityId);
            $facilities = $facility ? [$facility] : [];
        } else {
            $facilities = $this->facilityModel->getFacilitiesByAgency($agencyId);
        }
        
        $items = $this->orderItemModel->getItemsByOrder($id);

        $data = [
            'title' => 'Edit Order - Agency Portal',
            'active_menu' => 'orders',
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
            'order' => $order,
            'items' => $items,
            'validation' => \Config\Services::validation(),
        ];

        return view('agency/order/order_edit', $data);
    }

    /**
     * Update order
     */
    public function update($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Check if user is admin or pharmacist
        $userType = $this->session->get('user_type');
        if (!in_array($userType, ['admin', 'pharmacist'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Access denied. Pharmacist or Administrator privileges required.']);
        }

        $agencyId = $this->session->get('agency_id');
        $order = $this->orderModel->find($id);

        // Check if order belongs to logged-in agency
        if (!$order || $order['agency_id'] != $agencyId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Order not found or access denied']);
        }

        // Can only edit draft or pending orders
        if (!in_array($order['status'], ['draft', 'pending'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Only draft or pending orders can be edited']);
        }

        // Validate order data
        $rules = [
            'order_number'           => "required|min_length[3]|max_length[50]|is_unique[orders.order_number,id,{$id}]",
            'facility_id'            => 'required|is_natural_no_zero',
            'supplier_name'          => 'required|min_length[3]|max_length[255]',
            'supplier_email'         => 'permit_empty|valid_email',
            'order_date'             => 'required|valid_date',
            'expected_delivery_date' => 'permit_empty|valid_date',
            'status'                 => 'required|in_list[draft,pending,confirmed,received,cancelled]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Get order items from POST data
        $items = $this->request->getPost('items');
        
        if (empty($items) || !is_array($items)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please add at least one item to the order'
            ]);
        }

        // Calculate total amount
        $totalAmount = 0;
        foreach ($items as $item) {
            if (!empty($item['quantity']) && !empty($item['unit_price'])) {
                $totalAmount += floatval($item['quantity']) * floatval($item['unit_price']);
            }
        }

        // Prepare order data
        $orderData = [
            'order_number'           => $this->request->getPost('order_number'),
            'facility_id'            => $this->request->getPost('facility_id'),
            'supplier_name'          => $this->request->getPost('supplier_name'),
            'supplier_contact'       => $this->request->getPost('supplier_contact'),
            'supplier_email'         => $this->request->getPost('supplier_email'),
            'supplier_phone'         => $this->request->getPost('supplier_phone'),
            'order_date'             => $this->request->getPost('order_date'),
            'expected_delivery_date' => $this->request->getPost('expected_delivery_date'),
            'actual_delivery_date'   => $this->request->getPost('actual_delivery_date'),
            'total_amount'           => $totalAmount,
            'notes'                  => $this->request->getPost('notes'),
            'status'                 => $this->request->getPost('status'),
        ];

        // Start transaction
        $db = \Config\Database::connect();
        $db->transStart();

        // Update order
        if (!$this->orderModel->update($id, $orderData)) {
            $db->transRollback();
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update order',
                'errors' => $this->orderModel->errors()
            ]);
        }

        // Delete existing items
        $this->orderItemModel->deleteByOrder($id);

        // Insert updated order items
        foreach ($items as $item) {
            if (!empty($item['product_name']) && !empty($item['quantity'])) {
                $itemData = [
                    'order_id'      => $id,
                    'product_name'  => $item['product_name'],
                    'product_code'  => $item['product_code'] ?? null,
                    'description'   => $item['description'] ?? null,
                    'quantity'      => $item['quantity'],
                    'unit'          => $item['unit'] ?? null,
                    'unit_price'    => $item['unit_price'] ?? 0,
                    'total_price'   => floatval($item['quantity']) * floatval($item['unit_price'] ?? 0),
                    'batch_number'  => $item['batch_number'] ?? null,
                    'expiry_date'   => $item['expiry_date'] ?? null,
                    'notes'         => $item['notes'] ?? null,
                ];

                $this->orderItemModel->insert($itemData);
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update order'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Order updated successfully',
            'redirect' => base_url('agency/orders')
        ]);
    }

    /**
     * Delete order
     */
    public function delete($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Check if user is admin or pharmacist
        $userType = $this->session->get('user_type');
        if (!in_array($userType, ['admin', 'pharmacist'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Access denied. Pharmacist or Administrator privileges required.']);
        }

        $agencyId = $this->session->get('agency_id');
        $order = $this->orderModel->find($id);

        // Check if order belongs to logged-in agency
        if (!$order || $order['agency_id'] != $agencyId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Order not found or access denied']);
        }

        // Can only delete draft orders
        if ($order['status'] !== 'draft') {
            return $this->response->setJSON(['success' => false, 'message' => 'Only draft orders can be deleted']);
        }

        // Start transaction
        $db = \Config\Database::connect();
        $db->transStart();

        // Delete order items first (cascading should handle this, but being explicit)
        $this->orderItemModel->deleteByOrder($id);

        // Delete order
        if (!$this->orderModel->delete($id)) {
            $db->transRollback();
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete order'
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete order'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Order deleted successfully'
        ]);
    }
}

