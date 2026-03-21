<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class TeacherEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [];

    public function getFormattedCpf(): string
    {
        $cpf = preg_replace('/\D/', '', (string) $this->cpf);

        if (strlen($cpf) !== 11) {
            return (string) $this->cpf;
        }

        return substr($cpf, 0, 3) . '.' . substr($cpf, 3, 3) . '.' . substr($cpf, 6, 3) . '-' . substr($cpf, 9, 2);
    }
}
