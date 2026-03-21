<?php

namespace App\Controllers;

use App\Models\ClassSchedulesModel;
use App\Models\DisciplinesModel;
use App\Models\SchoolClassesModel;
use App\Models\TeachersModel;

class SchoolClassesController extends BaseController
{
    private const VIEWS_DIRECTORY = 'SchoolClasses/';

    private SchoolClassesModel $classesModel;
    private ClassSchedulesModel $schedulesModel;
    private DisciplinesModel $disciplinesModel;
    private TeachersModel $teachersModel;

    public function __construct()
    {
        $this->classesModel = new SchoolClassesModel();
        $this->schedulesModel = new ClassSchedulesModel();
        $this->disciplinesModel = new DisciplinesModel();
        $this->teachersModel = new TeachersModel();
    }

    public function index(): string
    {
        $this->dataToView['title'] = 'Turmas';
        $this->dataToView['classes'] = $this->classesModel->orderBy('id', 'DESC')->findAll();

        return view(self::VIEWS_DIRECTORY . 'index', $this->dataToView);
    }

    public function create(): string
    {
        $this->dataToView['title'] = 'Nova Turma';

        return view(self::VIEWS_DIRECTORY . 'create', $this->dataToView);
    }

    public function store()
    {
        $requestData = $this->request->getPost();

        if (! $this->validate($this->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $classData = $this->normalizeClassData($requestData);

        if (! $this->classesModel->insert($classData, true)) {
            return redirect()->back()->withInput()->with('error', 'Nao foi possivel cadastrar a turma.');
        }

        return redirect()->route('classes.index')->with('success', 'Turma cadastrada com sucesso.');
    }

    public function show(int $id)
    {
        $class = $this->classesModel->find($id);

        if (! $class) {
            return redirect()->route('classes.index')->with('error', 'Turma nao encontrada.');
        }

        $this->dataToView['title'] = 'Detalhes da Turma';
        $this->dataToView['class'] = $class;
        $this->dataToView['schedules'] = $this->getClassSchedules($id);
        $this->dataToView['students'] = $this->classesModel->getStudentsByClassId($id);

        return view(self::VIEWS_DIRECTORY . 'show', $this->dataToView);
    }

    public function edit(int $id)
    {
        $class = $this->classesModel->find($id);

        if (! $class) {
            return redirect()->route('classes.index')->with('error', 'Turma nao encontrada.');
        }

        $this->dataToView['title'] = 'Editar Turma';
        $this->dataToView['class'] = $class;

        return view(self::VIEWS_DIRECTORY . 'edit', $this->dataToView);
    }

    public function update(int $id)
    {
        $class = $this->classesModel->find($id);

        if (! $class) {
            return redirect()->route('classes.index')->with('error', 'Turma nao encontrada.');
        }

        $requestData = $this->request->getPost();

        if (! $this->validate($this->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $classData = $this->normalizeClassData($requestData);

        if (! $this->classesModel->update($id, $classData)) {
            return redirect()->back()->withInput()->with('error', 'Nao foi possivel atualizar a turma.');
        }

        return redirect()->route('classes.index')->with('success', 'Turma atualizada com sucesso.');
    }

    public function delete(int $id)
    {
        $class = $this->classesModel->find($id);

        if (! $class) {
            return redirect()->route('classes.index')->with('error', 'Turma nao encontrada.');
        }

        if (! $this->classesModel->delete($id)) {
            return redirect()->route('classes.index')->with('error', 'Nao foi possivel excluir a turma.');
        }

        return redirect()->route('classes.index')->with('success', 'Turma excluida com sucesso.');
    }

    private function getValidationRules(): array
    {
        return [
            'name' => 'required|min_length[2]|max_length[100]',
            'school_year' => 'required|regex_match[/^\d{4}$/]',
            'shift' => 'required|in_list[Manha,Tarde,Noite,Integral]',
            'vacancies' => 'required|integer|greater_than[0]|less_than_equal_to[200]',
        ];
    }

    private function normalizeClassData(array $data): array
    {
        return [
            'name' => trim((string) ($data['name'] ?? '')),
            'school_year' => trim((string) ($data['school_year'] ?? '')),
            'shift' => trim((string) ($data['shift'] ?? '')),
            'vacancies' => (int) ($data['vacancies'] ?? 0),
        ];
    }

    private function getClassSchedules(int $classId): array
    {
        return $this->schedulesModel
            ->select('class_schedules.*, disciplines.name as discipline_name, teachers.name as teacher_name')
            ->join('disciplines', 'disciplines.id = class_schedules.discipline_id')
            ->join('teachers', 'teachers.id = class_schedules.teacher_id')
            ->where('class_schedules.school_class_id', $classId)
            ->orderBy("FIELD(class_schedules.weekday, 'Segunda','Terca','Quarta','Quinta','Sexta','Sabado')", '', false)
            ->orderBy('class_schedules.starts_at', 'ASC')
            ->findAll();
    }
}
