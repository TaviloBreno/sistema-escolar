<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class AcademicEventEntity extends Entity
{
    protected $attributes = [
        'id' => null,
        'code' => null,
        'title' => null,
        'description' => null,
        'event_date' => null,
        'event_type' => 'Geral',
        'created_at' => null,
        'updated_at' => null,
        'deleted_at' => null,
    ];
}
