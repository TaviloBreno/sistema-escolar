<?php

namespace App\Models;

use App\Entities\StudentCardEntity;
use App\Models\Basic\AppModel;

class StudentCardsModel extends AppModel
{
    protected $table            = 'student_cards';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = StudentCardEntity::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'code',
        'student_id',
        'issue_date',
        'expires_at',
        'status',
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
        return $this->select('student_cards.*, students.name as student_name, students.code as student_code')
            ->join('students', 'students.id = student_cards.student_id')
            ->orderBy('student_cards.id', 'DESC')
            ->findAll();
    }
}
