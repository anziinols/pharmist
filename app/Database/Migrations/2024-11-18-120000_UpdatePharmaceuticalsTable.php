<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdatePharmaceuticalsTable extends Migration
{
    public function up()
    {
        // Drop foreign key first
        $this->forge->dropForeignKey('pharmaceuticals', 'pharmaceuticals_category_id_foreign');
        
        // Drop columns that are no longer needed
        $this->forge->dropColumn('pharmaceuticals', ['name', 'manufacturer', 'unit_price']);
        
        // Rename product_code to catalog_number
        $fields = [
            'product_code' => [
                'name' => 'catalog_number',
                'type' => 'VARCHAR',
                'constraint' => '100',
                'unique' => true,
            ],
        ];
        $this->forge->modifyColumn('pharmaceuticals', $fields);
        
        // Rename description to item_description
        $fields = [
            'description' => [
                'name' => 'item_description',
                'type' => 'TEXT',
                'null' => true,
            ],
        ];
        $this->forge->modifyColumn('pharmaceuticals', $fields);
        
        // Add remarks column after item_description
        $this->forge->addColumn('pharmaceuticals', [
            'remarks' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'item_description',
            ],
        ]);
        
        // Re-add foreign key constraint
        $this->forge->addForeignKey('category_id', 'pharmaceutical_categories', 'id', 'RESTRICT', 'CASCADE');
    }

    public function down()
    {
        // Drop foreign key first
        $this->forge->dropForeignKey('pharmaceuticals', 'pharmaceuticals_category_id_foreign');
        
        // Rename catalog_number back to product_code
        $fields = [
            'catalog_number' => [
                'name' => 'product_code',
                'type' => 'VARCHAR',
                'constraint' => '100',
                'unique' => true,
            ],
        ];
        $this->forge->modifyColumn('pharmaceuticals', $fields);
        
        // Rename item_description back to description
        $fields = [
            'item_description' => [
                'name' => 'description',
                'type' => 'TEXT',
                'null' => true,
            ],
        ];
        $this->forge->modifyColumn('pharmaceuticals', $fields);
        
        // Drop remarks column
        $this->forge->dropColumn('pharmaceuticals', 'remarks');
        
        // Add back removed columns
        $this->forge->addColumn('pharmaceuticals', [
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'after' => 'product_code',
            ],
            'manufacturer' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
                'after' => 'generic_name',
            ],
            'unit_price' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'null' => true,
                'default' => 0.00,
                'after' => 'reorder_level',
            ],
        ]);
        
        // Re-add foreign key constraint
        $this->forge->addForeignKey('category_id', 'pharmaceutical_categories', 'id', 'RESTRICT', 'CASCADE');
    }
}

