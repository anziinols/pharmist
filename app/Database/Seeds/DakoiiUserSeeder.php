<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DakoiiUserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'username'   => 'fkenny',
            'email'      => 'fkenny@dakoii.com',
            'password'   => password_hash('dakoii', PASSWORD_DEFAULT),
            'first_name' => 'Dakoii',
            'last_name'  => 'Admin',
            'phone'      => null,
            'status'     => 'active',
            'last_login' => null,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Using Query Builder
        $this->db->table('dakoii_users')->insert($data);

        echo "Dakoii user 'fkenny' created successfully!\n";
    }
}
