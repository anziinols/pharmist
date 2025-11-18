<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PharmaceuticalCategorySeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'category_code' => 'ANALG',
                'name'          => 'Analgesics',
                'description'   => 'Pain relief medications',
                'status'        => 'active',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'category_code' => 'ANTIBIO',
                'name'          => 'Antibiotics',
                'description'   => 'Antibacterial medications',
                'status'        => 'active',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'category_code' => 'ANTIHYP',
                'name'          => 'Antihypertensives',
                'description'   => 'Blood pressure medications',
                'status'        => 'active',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'category_code' => 'ANTIDIA',
                'name'          => 'Antidiabetics',
                'description'   => 'Diabetes management medications',
                'status'        => 'active',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'category_code' => 'VITAMINS',
                'name'          => 'Vitamins & Supplements',
                'description'   => 'Nutritional supplements and vitamins',
                'status'        => 'active',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
        ];

        // Insert data
        $this->db->table('pharmaceutical_categories')->insertBatch($data);
    }
}

