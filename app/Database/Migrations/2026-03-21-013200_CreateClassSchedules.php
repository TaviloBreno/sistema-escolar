<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateClassSchedules extends Migration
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
            'school_class_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'discipline_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'teacher_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'weekday' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
            ],
            'starts_at' => [
                'type' => 'TIME',
            ],
            'ends_at' => [
                'type' => 'TIME',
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
        $this->forge->addKey('school_class_id');
        $this->forge->addKey('discipline_id');
        $this->forge->addKey('teacher_id');
        $this->forge->addKey(['school_class_id', 'weekday']);
        $this->forge->addForeignKey('school_class_id', 'school_classes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('discipline_id', 'disciplines', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('teacher_id', 'teachers', 'id', 'RESTRICT', 'CASCADE');

        $this->forge->createTable('class_schedules');
    }

    public function down()
    {
        $this->forge->dropTable('class_schedules');
    }
}
