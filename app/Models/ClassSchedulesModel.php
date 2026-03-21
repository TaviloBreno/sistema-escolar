<?php

namespace App\Models;

use App\Entities\ClassScheduleEntity;
use App\Models\Basic\AppModel;

class ClassSchedulesModel extends AppModel
{
    protected $table            = 'class_schedules';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = ClassScheduleEntity::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'school_class_id',
        'discipline_id',
        'teacher_id',
        'weekday',
        'starts_at',
        'ends_at',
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
}
