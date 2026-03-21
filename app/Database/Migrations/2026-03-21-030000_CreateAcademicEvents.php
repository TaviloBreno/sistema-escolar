<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAcademicEvents extends Migration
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
                'constraint' => 150,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'event_date' => [
                'type' => 'DATE',
            ],
            'event_type' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
                'default' => 'Geral',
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
        $this->forge->addKey('event_date');
        $this->forge->createTable('academic_events');
    }

    public function down()
    {
        $this->forge->dropTable('academic_events');
    }
}
