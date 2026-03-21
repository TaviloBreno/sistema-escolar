<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class BookEntity extends Entity
{
    protected $attributes = [
        'id' => null,
        'code' => null,
        'title' => null,
        'author' => null,
        'publisher' => null,
        'isbn' => null,
        'publication_year' => null,
        'total_copies' => 1,
        'available_copies' => 1,
        'created_at' => null,
        'updated_at' => null,
        'deleted_at' => null,
    ];
}
