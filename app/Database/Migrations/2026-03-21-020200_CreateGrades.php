<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGrades extends Migration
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
            'student_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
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
            'term' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
            ],
            'score' => [
                'type' => 'DECIMAL',
                'constraint' => '5,2',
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
        $this->forge->addUniqueKey(['student_id', 'school_class_id', 'discipline_id', 'term'], 'uq_grade_unique');
        $this->forge->addForeignKey('student_id', 'students', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('school_class_id', 'school_classes', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('discipline_id', 'disciplines', 'id', 'RESTRICT', 'CASCADE');

        $this->forge->createTable('grades');
    }

    public function down()
    {
        $this->forge->dropTable('grades');
    }
}
