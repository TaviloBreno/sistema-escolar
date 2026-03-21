<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class GradeEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [];
}
