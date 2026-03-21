<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBooks extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'code' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 160,
            ],
            'author' => [
                'type' => 'VARCHAR',
                'constraint' => 120,
            ],
            'publisher' => [
                'type' => 'VARCHAR',
                'constraint' => 120,
                'null' => true,
            ],
            'isbn' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
            ],
            'publication_year' => [
                'type' => 'INT',
                'constraint' => 4,
                'unsigned' => true,
                'null' => true,
            ],
            'total_copies' => [
                'type' => 'INT',
                'constraint' => 5,
                'unsigned' => true,
                'default' => 1,
            ],
            'available_copies' => [
                'type' => 'INT',
                'constraint' => 5,
                'unsigned' => true,
                'default' => 1,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addKey('title');
        $this->forge->createTable('books');
    }

    public function down()
    {
        $this->forge->dropTable('books');
    }
}
