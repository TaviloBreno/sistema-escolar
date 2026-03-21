<?php

namespace App\Controllers;

use App\Models\SchoolClassesModel;
use App\Services\ReportCardService;

class ReportCardsController extends BaseController
{
    private const VIEWS_DIRECTORY = 'ReportCards/';

    private SchoolClassesModel $classesModel;
    private ReportCardService $reportCardService;

    public function __construct()
    {
        $this->classesModel = new SchoolClassesModel();
        $this->reportCardService = new ReportCardService();
    }

    public function index(): string
    {
        $classId = (int) ($this->request->getGet('class_id') ?? 0);
        $studentId = (int) ($this->request->getGet('student_id') ?? 0);

        $classes = $this->classesModel->orderBy('name', 'ASC')->findAll();
        $students = $classId > 0 ? $this->classesModel->getStudentsByClassId($classId) : [];
        $report = ($classId > 0 && $studentId > 0)
            ? $this->reportCardService->buildByStudentAndClass($studentId, $classId)
            : [];

        return view(self::VIEWS_DIRECTORY . 'index', [
            'title' => 'Boletim Escolar',
            'classes' => $classes,
            'students' => $students,
            'selectedClassId' => $classId,
            'selectedStudentId' => $studentId,
            'report' => $report,
        ]);
    }

    public function studentsByClass()
    {
        $classId = (int) ($this->request->getGet('class_id') ?? 0);
        $students = $classId > 0 ? $this->classesModel->getStudentsByClassId($classId) : [];

        return $this->response->setJSON(['items' => $students]);
    }
}
