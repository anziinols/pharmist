<?php

namespace App\Controllers;

use App\Models\AgencyModel;

class Dashboard extends BaseController
{
    protected $session;
    protected $agencyModel;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->agencyModel = new AgencyModel();
    }

    /**
     * Display agency dashboard
     */
    public function index()
    {
        // Check if user is logged in
        if (!$this->session->get('logged_in')) {
            return redirect()->to('/')->with('error', 'Please login to continue');
        }

        // Fetch agency data from database to get the latest logo
        $agencyId = $this->session->get('agency_id');
        $agency = $this->agencyModel->find($agencyId);

        if (!$agency) {
            return redirect()->to('/logout')->with('error', 'Agency not found');
        }

        $data = [
            'title' => 'Dashboard - ' . $agency['name'],
            'active_menu' => 'dashboard',
            'page_heading' => 'Dashboard',
            'page_subheading' => 'Welcome to Agency Portal',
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
            ]
        ];

        return view('dashboard/dashboard_index', $data);
    }
}

