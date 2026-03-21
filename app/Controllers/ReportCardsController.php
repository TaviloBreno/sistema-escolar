<?php

namespace App\Controllers;

use App\Models\SchoolClassesModel;
use App\Services\ReportCardService;

use Dompdf\Dompdf;
use Dompdf\Options;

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
        $classId = (int)($this->request->getGet('class_id') ?? 0);
        $studentId = (int)($this->request->getGet('student_id') ?? 0);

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
        $classId = (int)($this->request->getGet('class_id') ?? 0);
        $students = $classId > 0 ? $this->classesModel->getStudentsByClassId($classId) : [];

        return $this->response->setJSON(['items' => $students]);
    }

    public function pdf()
    {
        $classId = (int)($this->request->getGet('class_id') ?? 0);
        $studentId = (int)($this->request->getGet('student_id') ?? 0);

        if ($classId <= 0 || $studentId <= 0) {
            return redirect()->route('reportCards.index')->with('error', 'Selecione uma turma e um aluno para gerar o boletim.');
        }

        $report = $this->reportCardService->buildByStudentAndClass($studentId, $classId);

        if (empty($report)) {
            return redirect()->route('reportCards.index')->with('error', 'Boletim nao encontrado.');
        }

        $schoolInfo = [
            'name' => env('APP_NAME', 'COLÉGIOTEMPLÁRIO'),
            'cnpj' => '00.000.000/0000-00',
            'phone' => '(XX) XXXX-XXXX',
            'address' => 'Endereço da Escola',
        ];

        $html = view(self::VIEWS_DIRECTORY . 'pdf', [
            'report' => $report,
            'logoPath' => FCPATH . 'assets/img/logo-ct.png',
            'schoolInfo' => $schoolInfo,
        ]);

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'Boletim_' . preg_replace('/[^a-zA-Z0-9]/', '_', $report['student']->name) . '.pdf';

        $dompdf->stream($filename, ['Attachment' => false]);
        return null;
    }
}
