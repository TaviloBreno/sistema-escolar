<?php

namespace App\Controllers;

use App\Models\TeachersModel;

class TeachersController extends BaseController
{
    private const VIEWS_DIRECTORY = 'Teachers/';

    private TeachersModel $teachersModel;

    public function __construct()
    {
        $this->teachersModel = new TeachersModel();
    }

    public function index(): string
    {
        $this->dataToView['title'] = 'Professores';
        $this->dataToView['teachers'] = $this->teachersModel->orderBy('id', 'DESC')->findAll();

        return view(self::VIEWS_DIRECTORY . 'index', $this->dataToView);
    }

    public function create(): string
    {
        $this->dataToView['title'] = 'Novo Professor';

        return view(self::VIEWS_DIRECTORY . 'create', $this->dataToView);
    }

    public function store()
    {
        $requestData = $this->request->getPost();

        if (! $this->validate($this->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $teacherData = $this->normalizeTeacherData($requestData);
        $uniqueErrors = $this->getUniqueDocumentAndEmailErrors($teacherData);

        if ($uniqueErrors !== []) {
            return redirect()->back()->withInput()->with('errors', $uniqueErrors);
        }

        if (! $this->teachersModel->insert($teacherData, true)) {
            return redirect()->back()->withInput()->with('error', 'Nao foi possivel cadastrar o professor.');
        }

        return redirect()->route('teachers.index')->with('success', 'Professor cadastrado com sucesso.');
    }

    public function edit(int $id)
    {
        $teacher = $this->teachersModel->find($id);

        if (! $teacher) {
            return redirect()->route('teachers.index')->with('error', 'Professor nao encontrado.');
        }

        $this->dataToView['title'] = 'Editar Professor';
        $this->dataToView['teacher'] = $teacher;

        return view(self::VIEWS_DIRECTORY . 'edit', $this->dataToView);
    }

    public function update(int $id)
    {
        $teacher = $this->teachersModel->find($id);

        if (! $teacher) {
            return redirect()->route('teachers.index')->with('error', 'Professor nao encontrado.');
        }

        $requestData = $this->request->getPost();

        if (! $this->validate($this->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $teacherData = $this->normalizeTeacherData($requestData);
        $uniqueErrors = $this->getUniqueDocumentAndEmailErrors($teacherData, $id);

        if ($uniqueErrors !== []) {
            return redirect()->back()->withInput()->with('errors', $uniqueErrors);
        }

        if (! $this->teachersModel->update($id, $teacherData)) {
            return redirect()->back()->withInput()->with('error', 'Nao foi possivel atualizar o professor.');
        }

        return redirect()->route('teachers.index')->with('success', 'Professor atualizado com sucesso.');
    }

    public function delete(int $id)
    {
        $teacher = $this->teachersModel->find($id);

        if (! $teacher) {
            return redirect()->route('teachers.index')->with('error', 'Professor nao encontrado.');
        }

        if (! $this->teachersModel->delete($id)) {
            return redirect()->route('teachers.index')->with('error', 'Nao foi possivel excluir o professor.');
        }

        return redirect()->route('teachers.index')->with('success', 'Professor excluido com sucesso.');
    }

    private function getValidationRules(): array
    {
        return [
            'name' => 'required|min_length[3]|max_length[150]',
            'cpf' => 'required|exact_length[14]|valid_cpf',
            'email' => 'required|valid_email|max_length[120]',
            'phone' => 'permit_empty|max_length[20]',
            'specialty' => 'permit_empty|max_length[100]',
        ];
    }

    private function normalizeTeacherData(array $data): array
    {
        return [
            'name' => trim((string) ($data['name'] ?? '')),
            'cpf' => $this->formatCpf((string) ($data['cpf'] ?? '')),
            'email' => strtolower(trim((string) ($data['email'] ?? ''))),
            'phone' => trim((string) ($data['phone'] ?? '')),
            'specialty' => trim((string) ($data['specialty'] ?? '')),
        ];
    }

    private function getUniqueDocumentAndEmailErrors(array $data, ?int $ignoreId = null): array
    {
        $cpfQuery = $this->teachersModel->where('cpf', $data['cpf']);
        $emailQuery = $this->teachersModel->where('email', $data['email']);

        if ($ignoreId !== null) {
            $cpfQuery = $cpfQuery->where('id !=', $ignoreId);
            $emailQuery = $emailQuery->where('id !=', $ignoreId);
        }

        $errors = [];

        if ($cpfQuery->first()) {
            $errors['cpf'] = 'Este CPF ja esta cadastrado.';
        }

        if ($emailQuery->first()) {
            $errors['email'] = 'Este e-mail ja esta cadastrado.';
        }

        return $errors;
    }

    private function formatCpf(string $value): string
    {
        $digits = preg_replace('/\D/', '', $value);

        if (strlen($digits) !== 11) {
            return $value;
        }

        return substr($digits, 0, 3) . '.' . substr($digits, 3, 3) . '.' . substr($digits, 6, 3) . '-' . substr($digits, 9, 2);
    }
}
