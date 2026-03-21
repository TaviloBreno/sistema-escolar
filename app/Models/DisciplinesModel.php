<?php

namespace App\Models;

use App\Entities\DisciplineEntity;
use App\Models\Basic\AppModel;

class DisciplinesModel extends AppModel
{
    protected $table            = 'disciplines';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = DisciplineEntity::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'code',
        'name',
        'workload',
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
