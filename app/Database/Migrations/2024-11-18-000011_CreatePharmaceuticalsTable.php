<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePharmaceuticalsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'category_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'product_code' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'unique'     => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'generic_name' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'manufacturer' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'dosage_form' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
                'comment'    => 'e.g., Tablet, Capsule, Syrup, Injection',
            ],
            'strength' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
                'comment'    => 'e.g., 500mg, 10ml',
            ],
            'unit_of_measure' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'comment'    => 'e.g., box, bottle, piece',
            ],
            'reorder_level' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
                'default'    => 0,
                'comment'    => 'Minimum stock level before reorder',
            ],
            'unit_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
                'default'    => 0.00,
            ],
            'storage_conditions' => [
                'type'    => 'TEXT',
                'null'    => true,
                'comment' => 'Storage requirements',
            ],
            'expiry_alert_days' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
                'default'    => 30,
                'comment'    => 'Days before expiry to alert',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['active', 'inactive', 'discontinued'],
                'default'    => 'active',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addKey('category_id');
        $this->forge->addKey('status');
        
        // Add foreign key constraint
        $this->forge->addForeignKey('category_id', 'pharmaceutical_categories', 'id', 'RESTRICT', 'CASCADE');
        
        $this->forge->createTable('pharmaceuticals');
    }

    public function down()
    {
        $this->forge->dropTable('pharmaceuticals');
    }
}

