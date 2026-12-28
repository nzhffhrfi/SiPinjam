<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSipinjamTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INTEGER', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'username' => ['type' => 'VARCHAR', 'constraint' => 50],
            'full_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'user'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('users');

        $this->forge->addField([
            'id' => ['type' => 'INTEGER', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'category' => ['type' => 'VARCHAR', 'constraint' => 20],
            'location' => ['type' => 'VARCHAR', 'constraint' => 120],
            'quantity' => ['type' => 'INTEGER', 'constraint' => 5, 'default' => 1],
            'description' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('resources');

        $this->forge->addField([
            'id' => ['type' => 'INTEGER', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'resource_id' => ['type' => 'INTEGER', 'constraint' => 5, 'unsigned' => true],
            'user_id' => ['type' => 'INTEGER', 'constraint' => 5, 'unsigned' => true],
            'purpose' => ['type' => 'VARCHAR', 'constraint' => 250],
            'start_date' => ['type' => 'DATE'],
            'end_date' => ['type' => 'DATE'],
            'quantity' => ['type' => 'INTEGER', 'constraint' => 5, 'default' => 1],
            'status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Menunggu'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('resource_id', 'resources', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('bookings');
    }

    public function down()
    {
        $this->forge->dropTable('bookings', true);
        $this->forge->dropTable('resources', true);
        $this->forge->dropTable('users', true);
    }
}
