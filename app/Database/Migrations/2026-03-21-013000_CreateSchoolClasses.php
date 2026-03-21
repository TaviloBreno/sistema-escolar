<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSchoolClasses extends Migration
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
                'constraint' => 100,
            ],
            'school_year' => [
                'type' => 'VARCHAR',
                'constraint' => 9,
            ],
            'shift' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
            ],
            'vacancies' => [
                'type' => 'INT',
                'constraint' => 3,
                'unsigned' => true,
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
        $this->forge->addKey('name');
        $this->forge->addKey('school_year');

        $this->forge->createTable('school_classes');
    }

    public function down()
    {
        $this->forge->dropTable('school_classes');
    }
}
