<?php

namespace App\Controllers;

use App\Models\ParentsModel;
use App\Models\StudentsModel;

class StudentsController extends BaseController
{
    private const VIEWS_DIRECTORY = 'Students/';

    private StudentsModel $studentsModel;
    private ParentsModel $parentsModel;

    public function __construct()
    {
        $this->studentsModel = new StudentsModel();
        $this->parentsModel = new ParentsModel();
    }

    public function index(): string
    {
        $this->dataToView['title'] = 'Alunos';
        $this->dataToView['students'] = $this->studentsModel
            ->select('students.*, parents.name as parent_name, parents.cpf as parent_cpf')
            ->join('parents', 'parents.id = students.parent_id')
            ->orderBy('students.id', 'DESC')
            ->findAll();

        return view(self::VIEWS_DIRECTORY . 'index', $this->dataToView);
    }

    public function create(): string
    {
        $this->dataToView['title'] = 'Novo Aluno';

        return view(self::VIEWS_DIRECTORY . 'create', $this->dataToView);
    }

    public function store()
    {
        $requestData = $this->request->getPost();

        if (! $this->validate($this->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $studentData = $this->normalizeStudentData($requestData);

        if (! $this->parentsModel->find($studentData['parent_id'])) {
            return redirect()->back()->withInput()->with('errors', ['parent_id' => 'Responsavel selecionado e invalido.']);
        }

        $uniqueErrors = $this->getUniqueEnrollmentError($studentData['enrollment']);

        if ($uniqueErrors !== []) {
            return redirect()->back()->withInput()->with('errors', $uniqueErrors);
        }

        if (! $this->studentsModel->insert($studentData, true)) {
            return redirect()->back()->withInput()->with('error', 'Nao foi possivel cadastrar o aluno.');
        }

        return redirect()->route('students.index')->with('success', 'Aluno cadastrado com sucesso.');
    }

    public function edit(int $id)
    {
        $student = $this->studentsModel->find($id);

        if (! $student) {
            return redirect()->route('students.index')->with('error', 'Aluno nao encontrado.');
        }

        $parent = $this->parentsModel->find($student->parent_id);

        $this->dataToView['title'] = 'Editar Aluno';
        $this->dataToView['student'] = $student;
        $this->dataToView['parent'] = $parent;

        return view(self::VIEWS_DIRECTORY . 'edit', $this->dataToView);
    }

    public function update(int $id)
    {
        $student = $this->studentsModel->find($id);

        if (! $student) {
            return redirect()->route('students.index')->with('error', 'Aluno nao encontrado.');
        }

        $requestData = $this->request->getPost();

        if (! $this->validate($this->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $studentData = $this->normalizeStudentData($requestData);

        if (! $this->parentsModel->find($studentData['parent_id'])) {
            return redirect()->back()->withInput()->with('errors', ['parent_id' => 'Responsavel selecionado e invalido.']);
        }

        $uniqueErrors = $this->getUniqueEnrollmentError($studentData['enrollment'], $id);

        if ($uniqueErrors !== []) {
            return redirect()->back()->withInput()->with('errors', $uniqueErrors);
        }

        if (! $this->studentsModel->update($id, $studentData)) {
            return redirect()->back()->withInput()->with('error', 'Nao foi possivel atualizar o aluno.');
        }

        return redirect()->route('students.index')->with('success', 'Aluno atualizado com sucesso.');
    }

    public function delete(int $id)
    {
        $student = $this->studentsModel->find($id);

        if (! $student) {
            return redirect()->route('students.index')->with('error', 'Aluno nao encontrado.');
        }

        if (! $this->studentsModel->delete($id)) {
            return redirect()->route('students.index')->with('error', 'Nao foi possivel excluir o aluno.');
        }

        return redirect()->route('students.index')->with('success', 'Aluno excluido com sucesso.');
    }

    public function searchParent()
    {
        $term = trim((string) $this->request->getGet('term'));

        if (mb_strlen($term) < 2) {
            return $this->response->setJSON(['items' => []]);
        }

        $parents = $this->parentsModel
            ->select('id, code, name, cpf, email')
            ->groupStart()
            ->like('name', $term)
            ->orLike('code', $term)
            ->orLike('cpf', $term)
            ->groupEnd()
            ->orderBy('name', 'ASC')
            ->findAll(10);

        return $this->response->setJSON(['items' => $parents]);
    }

    private function getValidationRules(): array
    {
        return [
            'name' => 'required|min_length[3]|max_length[150]',
            'email' => 'permit_empty|valid_email|max_length[120]',
            'birth_date' => 'required|valid_date',
            'gender' => 'required|in_list[Feminino,Masculino,Outro]',
            'enrollment' => 'required|min_length[4]|max_length[20]',
            'parent_id' => 'required|integer',
        ];
    }

    private function normalizeStudentData(array $data): array
    {
        return [
            'name' => trim((string) ($data['name'] ?? '')),
            'email' => strtolower(trim((string) ($data['email'] ?? ''))),
            'birth_date' => trim((string) ($data['birth_date'] ?? '')),
            'gender' => trim((string) ($data['gender'] ?? '')),
            'enrollment' => strtoupper(trim((string) ($data['enrollment'] ?? ''))),
            'parent_id' => (int) ($data['parent_id'] ?? 0),
        ];
    }

    private function getUniqueEnrollmentError(string $enrollment, ?int $ignoreId = null): array
    {
        $query = $this->studentsModel->where('enrollment', $enrollment);

        if ($ignoreId !== null) {
            $query = $query->where('id !=', $ignoreId);
        }

        if (! $query->first()) {
            return [];
        }

        return ['enrollment' => 'Esta matricula ja esta cadastrada.'];
    }
}
