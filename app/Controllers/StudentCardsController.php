<?php

namespace App\Controllers;

use App\Models\StudentCardsModel;
use App\Models\StudentsModel;

class StudentCardsController extends BaseController
{
    private const VIEWS_DIRECTORY = 'StudentCards/';

    private StudentCardsModel $cardsModel;
    private StudentsModel $studentsModel;

    public function __construct()
    {
        $this->cardsModel = new StudentCardsModel();
        $this->studentsModel = new StudentsModel();
    }

    public function index(): string
    {
        return view(self::VIEWS_DIRECTORY . 'index', [
            'title' => 'Carteirinhas',
            'cards' => $this->cardsModel->findDetailedAll(),
        ]);
    }

    public function create(): string
    {
        return view(self::VIEWS_DIRECTORY . 'create', [
            'title' => 'Nova Carteirinha',
            'students' => $this->studentsModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = $this->payload();

        $activeCard = $this->cardsModel
            ->where('student_id', (int) $payload['student_id'])
            ->where('status', 'Ativa')
            ->first();

        if ($activeCard) {
            return redirect()->back()->withInput()->with('error', 'Este aluno ja possui carteirinha ativa.');
        }

        if (! $this->cardsModel->insert($payload, true)) {
            return redirect()->back()->withInput()->with('error', 'Nao foi possivel cadastrar a carteirinha.');
        }

        return redirect()->route('studentCards.index')->with('success', 'Carteirinha cadastrada com sucesso.');
    }

    public function edit(int $id)
    {
        $card = $this->cardsModel->find($id);
        if (! $card) {
            return redirect()->route('studentCards.index')->with('error', 'Carteirinha nao encontrada.');
        }

        return view(self::VIEWS_DIRECTORY . 'edit', [
            'title' => 'Editar Carteirinha',
            'card' => $card,
            'students' => $this->studentsModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        if (! $this->cardsModel->find($id)) {
            return redirect()->route('studentCards.index')->with('error', 'Carteirinha nao encontrada.');
        }

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (! $this->cardsModel->update($id, $this->payload())) {
            return redirect()->back()->withInput()->with('error', 'Nao foi possivel atualizar a carteirinha.');
        }

        return redirect()->route('studentCards.index')->with('success', 'Carteirinha atualizada com sucesso.');
    }

    public function delete(int $id)
    {
        if (! $this->cardsModel->find($id)) {
            return redirect()->route('studentCards.index')->with('error', 'Carteirinha nao encontrada.');
        }

        $this->cardsModel->delete($id);

        return redirect()->route('studentCards.index')->with('success', 'Carteirinha excluida com sucesso.');
    }

    private function rules(): array
    {
        return [
            'student_id' => 'required|integer|greater_than[0]',
            'issue_date' => 'required|valid_date[Y-m-d]',
            'expires_at' => 'required|valid_date[Y-m-d]',
            'status' => 'required|in_list[Ativa,Expirada,Bloqueada]',
        ];
    }

    private function payload(): array
    {
        return [
            'student_id' => (int) $this->request->getPost('student_id'),
            'issue_date' => (string) $this->request->getPost('issue_date'),
            'expires_at' => (string) $this->request->getPost('expires_at'),
            'status' => (string) $this->request->getPost('status'),
        ];
    }
}
