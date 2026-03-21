<?php

namespace App\Controllers;

use App\Models\BooksModel;

class BooksController extends BaseController
{
    private const VIEWS_DIRECTORY = 'Books/';

    private BooksModel $booksModel;

    public function __construct()
    {
        $this->booksModel = new BooksModel();
    }

    public function index(): string
    {
        return view(self::VIEWS_DIRECTORY . 'index', [
            'title' => 'Livros',
            'books' => $this->booksModel->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create(): string
    {
        return view(self::VIEWS_DIRECTORY . 'create', ['title' => 'Novo Livro']);
    }

    public function store()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (! $this->booksModel->insert($this->payload(), true)) {
            return redirect()->back()->withInput()->with('error', 'Nao foi possivel cadastrar o livro.');
        }

        return redirect()->route('books.index')->with('success', 'Livro cadastrado com sucesso.');
    }

    public function edit(int $id)
    {
        $book = $this->booksModel->find($id);
        if (! $book) {
            return redirect()->route('books.index')->with('error', 'Livro nao encontrado.');
        }

        return view(self::VIEWS_DIRECTORY . 'edit', [
            'title' => 'Editar Livro',
            'book' => $book,
        ]);
    }

    public function update(int $id)
    {
        $book = $this->booksModel->find($id);
        if (! $book) {
            return redirect()->route('books.index')->with('error', 'Livro nao encontrado.');
        }

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = $this->payload();
        if ((int) $payload['available_copies'] > (int) $payload['total_copies']) {
            return redirect()->back()->withInput()->with('error', 'Exemplares disponiveis nao podem exceder o total.');
        }

        if (! $this->booksModel->update($id, $payload)) {
            return redirect()->back()->withInput()->with('error', 'Nao foi possivel atualizar o livro.');
        }

        return redirect()->route('books.index')->with('success', 'Livro atualizado com sucesso.');
    }

    public function delete(int $id)
    {
        if (! $this->booksModel->find($id)) {
            return redirect()->route('books.index')->with('error', 'Livro nao encontrado.');
        }

        $this->booksModel->delete($id);

        return redirect()->route('books.index')->with('success', 'Livro excluido com sucesso.');
    }

    private function rules(): array
    {
        return [
            'title' => 'required|min_length[3]|max_length[160]',
            'author' => 'required|min_length[3]|max_length[120]',
            'publisher' => 'permit_empty|max_length[120]',
            'isbn' => 'permit_empty|max_length[20]',
            'publication_year' => 'permit_empty|integer|greater_than[1000]|less_than_equal_to[2100]',
            'total_copies' => 'required|integer|greater_than[0]|less_than_equal_to[99999]',
            'available_copies' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[99999]',
        ];
    }

    private function payload(): array
    {
        return [
            'title' => trim((string) $this->request->getPost('title')),
            'author' => trim((string) $this->request->getPost('author')),
            'publisher' => trim((string) $this->request->getPost('publisher')),
            'isbn' => trim((string) $this->request->getPost('isbn')),
            'publication_year' => $this->request->getPost('publication_year') !== '' ? (int) $this->request->getPost('publication_year') : null,
            'total_copies' => (int) $this->request->getPost('total_copies'),
            'available_copies' => (int) $this->request->getPost('available_copies'),
        ];
    }
}
