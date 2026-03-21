<?php

namespace App\Controllers;

use App\Models\BooksModel;
use App\Models\LoansModel;
use App\Models\StudentCardsModel;
use App\Services\LoanFineService;

class LoansController extends BaseController
{
    private const VIEWS_DIRECTORY = 'Loans/';

    private LoansModel $loansModel;
    private BooksModel $booksModel;
    private StudentCardsModel $cardsModel;
    private LoanFineService $fineService;

    public function __construct()
    {
        $this->loansModel = new LoansModel();
        $this->booksModel = new BooksModel();
        $this->cardsModel = new StudentCardsModel();
        $this->fineService = new LoanFineService();
    }

    public function index(): string
    {
        return view(self::VIEWS_DIRECTORY . 'index', [
            'title' => 'Emprestimos',
            'loans' => $this->loansModel->findDetailedAll(),
        ]);
    }

    public function create(): string
    {
        return view(self::VIEWS_DIRECTORY . 'create', [
            'title' => 'Novo Emprestimo',
            'books' => $this->booksModel->orderBy('title', 'ASC')->findAll(),
            'cards' => $this->cardsModel->findDetailedAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = $this->payload();

        $book = $this->booksModel->find((int) $payload['book_id']);
        $card = $this->cardsModel->find((int) $payload['student_card_id']);

        if (! $book || ! $card) {
            return redirect()->back()->withInput()->with('error', 'Livro ou carteirinha invalido.');
        }

        if ((int) $book->available_copies <= 0) {
            return redirect()->back()->withInput()->with('error', 'Nao ha exemplares disponiveis para este livro.');
        }

        if ($card->status !== 'Ativa') {
            return redirect()->back()->withInput()->with('error', 'A carteirinha precisa estar ativa para emprestimo.');
        }

        if (! $this->loansModel->insert($payload, true)) {
            return redirect()->back()->withInput()->with('error', 'Nao foi possivel registrar o emprestimo.');
        }

        $this->booksModel->update($book->id, [
            'available_copies' => max(0, (int) $book->available_copies - 1),
        ]);

        return redirect()->route('loans.index')->with('success', 'Emprestimo registrado com sucesso.');
    }

    public function returnBook(int $id)
    {
        $loan = $this->loansModel->find($id);

        if (! $loan) {
            return redirect()->route('loans.index')->with('error', 'Emprestimo nao encontrado.');
        }

        if ($loan->status === 'Devolvido') {
            return redirect()->route('loans.index')->with('warning', 'Este emprestimo ja foi devolvido.');
        }

        $returnedAt = date('Y-m-d');
        $fine = $this->fineService->calculate((string) $loan->due_date, $returnedAt);

        $this->loansModel->update($id, [
            'returned_at' => $returnedAt,
            'fine_amount' => $fine,
            'status' => 'Devolvido',
        ]);

        $book = $this->booksModel->find((int) $loan->book_id);
        if ($book) {
            $this->booksModel->update($book->id, [
                'available_copies' => (int) $book->available_copies + 1,
            ]);
        }

        return redirect()->route('loans.index')->with('success', 'Devolucao registrada com sucesso.');
    }

    public function payFine(int $id)
    {
        $loan = $this->loansModel->find($id);

        if (! $loan) {
            return redirect()->route('loans.index')->with('error', 'Emprestimo nao encontrado.');
        }

        if ((float) $loan->fine_amount <= 0) {
            return redirect()->route('loans.index')->with('warning', 'Nao ha multa pendente para este emprestimo.');
        }

        $this->loansModel->update($id, [
            'fine_paid_at' => date('Y-m-d'),
            'status' => 'Concluido',
        ]);

        return redirect()->route('loans.index')->with('success', 'Multa marcada como paga.');
    }

    private function rules(): array
    {
        return [
            'book_id' => 'required|integer|greater_than[0]',
            'student_card_id' => 'required|integer|greater_than[0]',
            'loan_date' => 'required|valid_date[Y-m-d]',
            'due_date' => 'required|valid_date[Y-m-d]',
        ];
    }

    private function payload(): array
    {
        return [
            'book_id' => (int) $this->request->getPost('book_id'),
            'student_card_id' => (int) $this->request->getPost('student_card_id'),
            'loan_date' => (string) $this->request->getPost('loan_date'),
            'due_date' => (string) $this->request->getPost('due_date'),
            'status' => 'Aberto',
        ];
    }
}
