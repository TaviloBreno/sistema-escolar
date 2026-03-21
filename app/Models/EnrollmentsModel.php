<?php

namespace App\Models;

use App\Entities\EnrollmentEntity;
use App\Models\Basic\AppModel;

class EnrollmentsModel extends AppModel
{
    protected $table            = 'enrollments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EnrollmentEntity::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'code',
        'student_id',
        'school_class_id',
        'enrollment_date',
        'status',
        'renewal_count',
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

    public function findDetailedAll(): array
    {
        return $this->select('enrollments.*, students.name as student_name, school_classes.name as class_name, school_classes.school_year')
            ->join('students', 'students.id = enrollments.student_id')
            ->join('school_classes', 'school_classes.id = enrollments.school_class_id')
            ->orderBy('enrollments.id', 'DESC')
            ->findAll();
    }

    public function findDetailedById(int $id)
    {
        return $this->select('enrollments.*, students.name as student_name, students.code as student_code, school_classes.name as class_name, school_classes.school_year, school_classes.shift')
            ->join('students', 'students.id = enrollments.student_id')
            ->join('school_classes', 'school_classes.id = enrollments.school_class_id')
            ->where('enrollments.id', $id)
            ->first();
    }
}
