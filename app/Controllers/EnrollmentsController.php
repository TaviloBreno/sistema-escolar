<?php

namespace App\Controllers;

use App\Models\EnrollmentsModel;
use App\Models\SchoolClassesModel;
use App\Models\StudentsModel;

class EnrollmentsController extends BaseController
{
    private const VIEWS_DIRECTORY = 'Enrollments/';

    private EnrollmentsModel $enrollmentsModel;
    private StudentsModel $studentsModel;
    private SchoolClassesModel $classesModel;

    public function __construct()
    {
        $this->enrollmentsModel = new EnrollmentsModel();
        $this->studentsModel = new StudentsModel();
        $this->classesModel = new SchoolClassesModel();
    }

    public function index(): string
    {
        $this->dataToView['title'] = 'Matriculas';
        $this->dataToView['enrollments'] = $this->enrollmentsModel->findDetailedAll();

        return view(self::VIEWS_DIRECTORY . 'index', $this->dataToView);
    }

    public function create(): string
    {
        $this->dataToView['title'] = 'Nova Matricula';
        $this->dataToView['students'] = $this->studentsModel->orderBy('name', 'ASC')->findAll();
        $this->dataToView['classes'] = $this->classesModel->orderBy('name', 'ASC')->findAll();

        return view(self::VIEWS_DIRECTORY . 'create', $this->dataToView);
    }

    public function store()
    {
        $requestData = $this->request->getPost();

        if (! $this->validate($this->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'student_id' => (int) ($requestData['student_id'] ?? 0),
            'school_class_id' => (int) ($requestData['school_class_id'] ?? 0),
            'enrollment_date' => (string) ($requestData['enrollment_date'] ?? ''),
            'status' => 'Ativa',
            'renewal_count' => 0,
        ];

        $existing = $this->enrollmentsModel
            ->where('student_id', $data['student_id'])
            ->where('school_class_id', $data['school_class_id'])
            ->first();

        if ($existing) {
            return redirect()->back()->withInput()->with('errors', ['student_id' => 'Este aluno ja possui matricula para esta turma.']);
        }

        if (! $this->enrollmentsModel->insert($data, true)) {
            return redirect()->back()->withInput()->with('error', 'Nao foi possivel cadastrar a matricula.');
        }

        return redirect()->route('enrollments.index')->with('success', 'Matricula cadastrada com sucesso.');
    }

    public function show(int $id)
    {
        $enrollment = $this->enrollmentsModel->findDetailedById($id);

        if (! $enrollment) {
            return redirect()->route('enrollments.index')->with('error', 'Matricula nao encontrada.');
        }

        $this->dataToView['title'] = 'Detalhes da Matricula';
        $this->dataToView['enrollment'] = $enrollment;

        return view(self::VIEWS_DIRECTORY . 'show', $this->dataToView);
    }

    public function renew(int $id)
    {
        $enrollment = $this->enrollmentsModel->find($id);

        if (! $enrollment) {
            return redirect()->route('enrollments.index')->with('error', 'Matricula nao encontrada.');
        }

        $payload = [
            'enrollment_date' => date('Y-m-d'),
            'renewal_count' => ((int) $enrollment->renewal_count) + 1,
            'status' => 'Renovada',
        ];

        if (! $this->enrollmentsModel->update($id, $payload)) {
            return redirect()->route('enrollments.show', [$id])->with('error', 'Nao foi possivel renovar a matricula.');
        }

        return redirect()->route('enrollments.show', [$id])->with('success', 'Matricula renovada com sucesso.');
    }

    private function getValidationRules(): array
    {
        return [
            'student_id' => 'required|integer',
            'school_class_id' => 'required|integer',
            'enrollment_date' => 'required|valid_date',
        ];
    }
}
