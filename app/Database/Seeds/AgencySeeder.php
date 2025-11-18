<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AgencySeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'agency_code'    => 'PHA001',
                'name'           => 'Public Housing Authority North',
                'description'    => 'Public Housing Authority serving the northern region with multiple facilities and healthcare centers.',
                'logo'           => null,
                'contact_person' => 'John Smith',
                'contact_email'  => 'john.smith@phahauthoritynorth.org',
                'contact_phone'  => '+1 234 567 8901',
                'address'        => '123 Main Street, North City, NC 12345',
                'status'         => 'active',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'agency_code'    => 'PHA002',
                'name'           => 'Public Housing Authority South',
                'description'    => 'Comprehensive healthcare and housing services for the southern district.',
                'logo'           => null,
                'contact_person' => 'Sarah Johnson',
                'contact_email'  => 'sarah.johnson@phasouth.org',
                'contact_phone'  => '+1 234 567 8902',
                'address'        => '456 Oak Avenue, South City, SC 67890',
                'status'         => 'active',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'agency_code'    => 'PHA003',
                'name'           => 'Metro Housing Services',
                'description'    => 'Metropolitan housing and healthcare services provider.',
                'logo'           => null,
                'contact_person' => 'Michael Brown',
                'contact_email'  => 'michael.brown@metrohousing.org',
                'contact_phone'  => '+1 234 567 8903',
                'address'        => '789 Metro Boulevard, Metro City, MC 13579',
                'status'         => 'active',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
        ];

        // Using Query Builder
        foreach ($data as $agency) {
            $this->db->table('agency')->insert($agency);
        }

        echo "Sample agencies created successfully!\n";
    }
}

