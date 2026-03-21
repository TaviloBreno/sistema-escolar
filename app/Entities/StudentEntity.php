<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class StudentEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [];

    public function getFormattedBirthDate(): string
    {
        if (! $this->birth_date) {
            return '-';
        }

        return date('d/m/Y', strtotime((string) $this->birth_date));
    }
}
