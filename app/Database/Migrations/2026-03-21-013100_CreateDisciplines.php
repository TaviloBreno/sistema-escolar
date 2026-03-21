<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDisciplines extends Migration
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
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 120,
            ],
            'workload' => [
                'type' => 'INT',
                'constraint' => 4,
                'unsigned' => true,
                'comment' => 'Carga horaria em horas',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'default' => null,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'default' => null,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'default' => null,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addUniqueKey('name');

        $this->forge->createTable('disciplines');
    }

    public function down()
    {
        $this->forge->dropTable('disciplines');
    }
}
