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
}
