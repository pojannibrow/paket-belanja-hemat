<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCatalog extends Migration
{
    public function up()
    {
        $id = ['type' => 'INTEGER', 'auto_increment' => true];
        $this->forge->addField([
            'id' => $id,
            'slug' => ['type' => 'VARCHAR', 'constraint' => 50],
            'name' => ['type' => 'VARCHAR', 'constraint' => 80],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('categories');

        $this->forge->addField([
            'id' => $id,
            'category_id' => ['type' => 'INTEGER'],
            'name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'description' => ['type' => 'TEXT'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('category_id', 'categories', 'id');
        $this->forge->createTable('packages');

        $this->forge->addField([
            'id' => $id,
            'package_id' => ['type' => 'INTEGER'],
            'name' => ['type' => 'VARCHAR', 'constraint' => 150],
            'quantity' => ['type' => 'INTEGER'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['package_id', 'name']);
        $this->forge->addForeignKey('package_id', 'packages', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('package_items');
    }

    public function down()
    {
        foreach (['package_items', 'packages', 'categories'] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
