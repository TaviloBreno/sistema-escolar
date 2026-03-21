<?php

namespace App\Models;

use App\Entities\AcademicEventEntity;
use App\Models\Basic\AppModel;

class AcademicEventsModel extends AppModel
{
    protected $table            = 'academic_events';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AcademicEventEntity::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'code',
        'title',
        'description',
        'event_date',
        'event_type',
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
}
