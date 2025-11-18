<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFacilityIdToUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'facility_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'agency_id',
            ],
        ]);

        // Add foreign key for facility_id
        $this->forge->processIndexes('users');
        $this->db->query('ALTER TABLE users ADD CONSTRAINT fk_users_facility FOREIGN KEY (facility_id) REFERENCES facility(id) ON DELETE SET NULL ON UPDATE CASCADE');
    }

    public function down()
    {
        // Drop foreign key first
        $this->forge->dropForeignKey('users', 'fk_users_facility');
        
        // Drop the column
        $this->forge->dropColumn('users', 'facility_id');
    }
}

