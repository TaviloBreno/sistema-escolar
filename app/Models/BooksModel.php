<?php

namespace App\Models;

use App\Entities\BookEntity;
use App\Models\Basic\AppModel;

class BooksModel extends AppModel
{
    protected $table            = 'books';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = BookEntity::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'code',
        'title',
        'author',
        'publisher',
        'isbn',
        'publication_year',
        'total_copies',
        'available_copies',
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
