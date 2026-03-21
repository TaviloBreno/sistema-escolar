<?php

namespace App\Models;

use App\Entities\LoanEntity;
use App\Models\Basic\AppModel;

class LoansModel extends AppModel
{
    protected $table            = 'loans';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = LoanEntity::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'code',
        'book_id',
        'student_card_id',
        'loan_date',
        'due_date',
        'returned_at',
        'fine_amount',
        'fine_paid_at',
        'status',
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

    public function findDetailedAll(): array
    {
        return $this->select('loans.*, books.title as book_title, books.code as book_code, students.name as student_name, student_cards.code as card_code')
            ->join('books', 'books.id = loans.book_id')
            ->join('student_cards', 'student_cards.id = loans.student_card_id')
            ->join('students', 'students.id = student_cards.student_id')
            ->orderBy('loans.id', 'DESC')
            ->findAll();
    }

    public function getOpenByBook(int $bookId): array
    {
        return $this->where('book_id', $bookId)
            ->where('status', 'Aberto')
            ->findAll();
    }
}
