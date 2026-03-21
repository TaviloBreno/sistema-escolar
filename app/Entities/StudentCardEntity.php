<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class StudentCardEntity extends Entity
{
    protected $attributes = [
        'id' => null,
        'code' => null,
        'student_id' => null,
        'issue_date' => null,
        'expires_at' => null,
        'status' => 'Ativa',
        'created_at' => null,
        'updated_at' => null,
        'deleted_at' => null,
    ];
}
