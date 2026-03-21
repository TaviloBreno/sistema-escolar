<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class SchoolClassEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [];
}
