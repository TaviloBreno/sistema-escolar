<?php

namespace App\Controllers;

use App\Models\GradesModel;
use App\Models\SchoolClassesModel;

class GradesController extends BaseController
{
    private const VIEWS_DIRECTORY = 'Grades/';
    private const TERMS = ['1o Bimestre', '2o Bimestre', '3o Bimestre', '4o Bimestre'];

    private GradesModel $gradesModel;
    private SchoolClassesModel $classesModel;

    public function __construct()
    {
        $this->gradesModel = new GradesModel();
        $this->classesModel = new SchoolClassesModel();
    }

    public function index(): string
    {
        $classId = (int) ($this->request->getGet('class_id') ?? 0);
        $studentId = (int) ($this->request->getGet('student_id') ?? 0);

        $classes = $this->classesModel->orderBy('name', 'ASC')->findAll();
        $students = $classId > 0 ? $this->classesModel->getStudentsByClassId($classId) : [];
        $disciplines = $classId > 0 ? $this->classesModel->getDisciplinesByClassId($classId) : [];
        $grades = ($classId > 0 && $studentId > 0)
            ? $this->gradesModel->getIndexedByStudentAndClass($studentId, $classId)
            : [];

        return view(self::VIEWS_DIRECTORY . 'index', [
            'title' => 'Notas dos Alunos',
            'classes' => $classes,
            'students' => $students,
            'disciplines' => $disciplines,
            'grades' => $grades,
            'terms' => self::TERMS,
            'selectedClassId' => $classId,
            'selectedStudentId' => $studentId,
        ]);
    }

    public function studentsByClass()
    {
        $classId = (int) ($this->request->getGet('class_id') ?? 0);
        $students = $classId > 0 ? $this->classesModel->getStudentsByClassId($classId) : [];

        return $this->response->setJSON(['items' => $students]);
    }

    public function save()
    {
        $classId = (int) ($this->request->getPost('class_id') ?? 0);
        $studentId = (int) ($this->request->getPost('student_id') ?? 0);
        $grades = $this->request->getPost('grades') ?? [];

        if ($classId <= 0 || $studentId <= 0 || ! is_array($grades)) {
            return redirect()->back()->withInput()->with('error', 'Dados invalidos para lancamento de notas.');
        }

        foreach ($grades as $disciplineGrades) {
            if (! is_array($disciplineGrades)) {
                continue;
            }
            foreach ($disciplineGrades as $score) {
                if ($score === '' || $score === null) {
                    continue;
                }

                $value = (float) $score;
                if ($value < 0 || $value > 10) {
                    return redirect()->back()->withInput()->with('error', 'As notas devem estar entre 0 e 10.');
                }
            }
        }

        $this->gradesModel->upsertByStudentClass($studentId, $classId, $grades);

        return redirect()->to(route_to('grades.index') . '?class_id=' . $classId . '&student_id=' . $studentId)
            ->with('success', 'Notas lancadas com sucesso.');
    }
}
