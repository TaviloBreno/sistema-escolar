<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class LoanEntity extends Entity
{
    protected $attributes = [
        'id' => null,
        'code' => null,
        'book_id' => null,
        'student_card_id' => null,
        'loan_date' => null,
        'due_date' => null,
        'returned_at' => null,
        'fine_amount' => 0,
        'fine_paid_at' => null,
        'status' => 'Aberto',
        'created_at' => null,
        'updated_at' => null,
        'deleted_at' => null,
    ];
}
