<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        // First, check if there are any agencies
        $db = \Config\Database::connect();
        $agencyQuery = $db->table('agency')->get();
        
        if ($agencyQuery->getNumRows() === 0) {
            echo "No agencies found. Please create an agency first before seeding users.\n";
            return;
        }
        
        $firstAgency = $agencyQuery->getRow();
        
        // Create test users for the first agency
        $users = [
            [
                'agency_id'  => $firstAgency->id,
                'email'      => 'admin@agency.com',
                'password'   => password_hash('password123', PASSWORD_DEFAULT),
                'first_name' => 'Agency',
                'last_name'  => 'Administrator',
                'phone'      => '+1234567890',
                'user_type'  => 'admin',
                'status'     => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'agency_id'  => $firstAgency->id,
                'email'      => 'pharmacist@agency.com',
                'password'   => password_hash('password123', PASSWORD_DEFAULT),
                'first_name' => 'John',
                'last_name'  => 'Pharmacist',
                'phone'      => '+1234567891',
                'user_type'  => 'pharmacist',
                'status'     => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'agency_id'  => $firstAgency->id,
                'email'      => 'doctor@agency.com',
                'password'   => password_hash('password123', PASSWORD_DEFAULT),
                'first_name' => 'Dr. Sarah',
                'last_name'  => 'Johnson',
                'phone'      => '+1234567892',
                'user_type'  => 'doctor',
                'status'     => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'agency_id'  => $firstAgency->id,
                'email'      => 'management@agency.com',
                'password'   => password_hash('password123', PASSWORD_DEFAULT),
                'first_name' => 'Maria',
                'last_name'  => 'Manager',
                'phone'      => '+1234567893',
                'user_type'  => 'management',
                'status'     => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Insert users
        foreach ($users as $user) {
            // Check if user already exists
            $existing = $db->table('users')->where('email', $user['email'])->get()->getRow();
            
            if (!$existing) {
                $db->table('users')->insert($user);
                echo "Created user: {$user['email']}\n";
            } else {
                echo "User already exists: {$user['email']}\n";
            }
        }
        
        echo "\n===========================================\n";
        echo "USER SEEDING COMPLETED\n";
        echo "===========================================\n";
        echo "Test Users Created:\n";
        echo "-------------------------------------------\n";
        echo "1. Admin User:\n";
        echo "   Email: admin@agency.com\n";
        echo "   Password: password123\n";
        echo "-------------------------------------------\n";
        echo "2. Pharmacist:\n";
        echo "   Email: pharmacist@agency.com\n";
        echo "   Password: password123\n";
        echo "-------------------------------------------\n";
        echo "3. Doctor:\n";
        echo "   Email: doctor@agency.com\n";
        echo "   Password: password123\n";
        echo "-------------------------------------------\n";
        echo "4. Management:\n";
        echo "   Email: management@agency.com\n";
        echo "   Password: password123\n";
        echo "===========================================\n\n";
    }
}

