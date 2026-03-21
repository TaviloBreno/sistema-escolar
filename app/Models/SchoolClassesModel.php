<?php

namespace App\Models;

use App\Entities\SchoolClassEntity;
use App\Models\Basic\AppModel;

class SchoolClassesModel extends AppModel
{
    protected $table            = 'school_classes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = SchoolClassEntity::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'code',
        'name',
        'school_year',
        'shift',
        'vacancies',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = false;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $allowCallbacks = true;
    protected $beforeInsert   = ['setCode', 'scapeData'];
    protected $beforeUpdate   = ['scapeData'];

    public function getStudentsByClassId(int $classId): array
    {
        return $this->db->table('enrollments')
            ->select('students.id, students.name, students.code')
            ->join('students', 'students.id = enrollments.student_id')
            ->where('enrollments.school_class_id', $classId)
            ->where('enrollments.status !=', 'Cancelada')
            ->orderBy('students.name', 'ASC')
            ->get()
            ->getResult();
    }

    public function getDisciplinesByClassId(int $classId): array
    {
        return $this->db->table('class_schedules')
            ->distinct()
            ->select('disciplines.id, disciplines.name')
            ->join('disciplines', 'disciplines.id = class_schedules.discipline_id')
            ->where('class_schedules.school_class_id', $classId)
            ->orderBy('disciplines.name', 'ASC')
            ->get()
            ->getResult();
    }
}
