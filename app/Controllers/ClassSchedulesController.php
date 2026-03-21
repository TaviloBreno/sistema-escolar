<?php

namespace App\Controllers;

use App\Models\ClassSchedulesModel;
use App\Models\DisciplinesModel;
use App\Models\SchoolClassesModel;
use App\Models\TeachersModel;

class ClassSchedulesController extends BaseController
{
    private const VIEWS_DIRECTORY = 'ClassSchedules/';

    private ClassSchedulesModel $schedulesModel;
    private SchoolClassesModel $classesModel;
    private DisciplinesModel $disciplinesModel;
    private TeachersModel $teachersModel;

    public function __construct()
    {
        $this->schedulesModel = new ClassSchedulesModel();
        $this->classesModel = new SchoolClassesModel();
        $this->disciplinesModel = new DisciplinesModel();
        $this->teachersModel = new TeachersModel();
    }

    public function index(int $classId)
    {
        $class = $this->classesModel->find($classId);

        if (! $class) {
            return redirect()->route('classes.index')->with('error', 'Turma nao encontrada.');
        }

        $this->dataToView['title'] = 'Horarios da Turma';
        $this->dataToView['class'] = $class;
        $this->dataToView['disciplines'] = $this->disciplinesModel->orderBy('name', 'ASC')->findAll();
        $this->dataToView['teachers'] = $this->teachersModel->orderBy('name', 'ASC')->findAll();
        $this->dataToView['schedules'] = $this->getClassSchedules($classId);

        return view(self::VIEWS_DIRECTORY . 'index', $this->dataToView);
    }

    public function store(int $classId)
    {
        $class = $this->classesModel->find($classId);

        if (! $class) {
            return redirect()->route('classes.index')->with('error', 'Turma nao encontrada.');
        }

        $requestData = $this->request->getPost();

        if (! $this->validate($this->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'school_class_id' => $classId,
            'discipline_id' => (int) ($requestData['discipline_id'] ?? 0),
            'teacher_id' => (int) ($requestData['teacher_id'] ?? 0),
            'weekday' => trim((string) ($requestData['weekday'] ?? '')),
            'starts_at' => trim((string) ($requestData['starts_at'] ?? '')),
            'ends_at' => trim((string) ($requestData['ends_at'] ?? '')),
        ];

        if (strtotime($data['ends_at']) <= strtotime($data['starts_at'])) {
            return redirect()->back()->withInput()->with('errors', ['ends_at' => 'O horario final deve ser maior que o inicial.']);
        }

        if (! $this->schedulesModel->insert($data, true)) {
            return redirect()->back()->withInput()->with('error', 'Nao foi possivel cadastrar o horario.');
        }

        return redirect()->route('classSchedules.index', [$classId])->with('success', 'Horario cadastrado com sucesso.');
    }

    public function delete(int $id)
    {
        $schedule = $this->schedulesModel->find($id);

        if (! $schedule) {
            return redirect()->back()->with('error', 'Horario nao encontrado.');
        }

        $classId = (int) $schedule->school_class_id;

        if (! $this->schedulesModel->delete($id)) {
            return redirect()->route('classSchedules.index', [$classId])->with('error', 'Nao foi possivel excluir o horario.');
        }

        return redirect()->route('classSchedules.index', [$classId])->with('success', 'Horario excluido com sucesso.');
    }

    private function getValidationRules(): array
    {
        return [
            'discipline_id' => 'required|integer',
            'teacher_id' => 'required|integer',
            'weekday' => 'required|in_list[Segunda,Terca,Quarta,Quinta,Sexta,Sabado]',
            'starts_at' => 'required',
            'ends_at' => 'required',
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
