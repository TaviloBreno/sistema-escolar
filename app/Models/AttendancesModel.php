<?php

namespace App\Models;

use App\Entities\AttendanceEntity;
use App\Models\Basic\AppModel;

class AttendancesModel extends AppModel
{
    protected $table            = 'attendances';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AttendanceEntity::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'student_id',
        'school_class_id',
        'discipline_id',
        'reference_date',
        'status',
        'notes',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = false;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $allowCallbacks = true;
    protected $beforeInsert   = ['scapeData'];
    protected $beforeUpdate   = ['scapeData'];

    public function getAllByStudentId(int $studentId, ?int $classId = null, ?string $month = null): array
    {
        $builder = $this->select('attendances.*, disciplines.name as discipline_name, students.name as student_name, school_classes.name as class_name')
            ->join('disciplines', 'disciplines.id = attendances.discipline_id')
            ->join('students', 'students.id = attendances.student_id')
            ->join('school_classes', 'school_classes.id = attendances.school_class_id')
            ->where('attendances.student_id', $studentId);

        if ($classId !== null) {
            $builder->where('attendances.school_class_id', $classId);
        }

        if ($month !== null && preg_match('/^\d{4}-\d{2}$/', $month)) {
            $builder->like('attendances.reference_date', $month, 'after');
        }

        return $builder
            ->orderBy('attendances.reference_date', 'ASC')
            ->orderBy('disciplines.name', 'ASC')
            ->findAll();
    }
}
