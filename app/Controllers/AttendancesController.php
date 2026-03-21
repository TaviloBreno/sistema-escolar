<?php

namespace App\Controllers;

use App\Models\AttendancesModel;
use App\Models\ClassSchedulesModel;
use App\Models\SchoolClassesModel;
use App\Models\StudentsModel;
use Dompdf\Dompdf;

class AttendancesController extends BaseController
{
    private const VIEWS_DIRECTORY = 'Attendances/';

    private AttendancesModel $attendancesModel;
    private ClassSchedulesModel $schedulesModel;
    private SchoolClassesModel $classesModel;
    private StudentsModel $studentsModel;

    public function __construct()
    {
        $this->attendancesModel = new AttendancesModel();
        $this->schedulesModel = new ClassSchedulesModel();
        $this->classesModel = new SchoolClassesModel();
        $this->studentsModel = new StudentsModel();
    }

    public function index(): string
    {
        $classId = (int) ($this->request->getGet('class_id') ?? 0);
        $studentId = (int) ($this->request->getGet('student_id') ?? 0);
        $month = (string) ($this->request->getGet('month') ?? date('Y-m'));

        $this->dataToView['title'] = 'Frequencias';
        $this->dataToView['classes'] = $this->classesModel->orderBy('name', 'ASC')->findAll();
        $this->dataToView['selectedClassId'] = $classId;
        $this->dataToView['selectedStudentId'] = $studentId;
        $this->dataToView['month'] = $month;
        $this->dataToView['students'] = $classId > 0 ? $this->classesModel->getStudentsByClassId($classId) : [];
        $this->dataToView['attendances'] = ($studentId > 0 && $classId > 0)
            ? $this->attendancesModel->getAllByStudentId($studentId, $classId, $month)
            : [];

        return view(self::VIEWS_DIRECTORY . 'index', $this->dataToView);
    }

    public function studentsByClass()
    {
        $classId = (int) ($this->request->getGet('class_id') ?? 0);
        $students = $classId > 0 ? $this->classesModel->getStudentsByClassId($classId) : [];

        return $this->response->setJSON(['items' => $students]);
    }

    public function generate()
    {
        $requestData = $this->request->getPost();

        $classId = (int) ($requestData['class_id'] ?? 0);
        $studentId = (int) ($requestData['student_id'] ?? 0);
        $month = (string) ($requestData['month'] ?? '');

        if (! preg_match('/^\d{4}-\d{2}$/', $month) || $classId <= 0 || $studentId <= 0) {
            return redirect()->back()->withInput()->with('error', 'Informe turma, aluno e mes validos para gerar frequencias.');
        }

        $schedules = $this->schedulesModel
            ->where('school_class_id', $classId)
            ->findAll();

        if ($schedules === []) {
            return redirect()->back()->withInput()->with('warning', 'A turma nao possui horarios cadastrados.');
        }

        [$year, $monthNumber] = explode('-', $month);
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int) $monthNumber, (int) $year);
        $weekdayMap = [
            1 => 'Segunda',
            2 => 'Terca',
            3 => 'Quarta',
            4 => 'Quinta',
            5 => 'Sexta',
            6 => 'Sabado',
            7 => 'Domingo',
        ];

        $createdCount = 0;

        foreach ($schedules as $schedule) {
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $date = sprintf('%04d-%02d-%02d', (int) $year, (int) $monthNumber, $day);
                $weekday = $weekdayMap[(int) date('N', strtotime($date))] ?? '';

                if ($weekday !== $schedule->weekday) {
                    continue;
                }

                $exists = $this->attendancesModel
                    ->where('student_id', $studentId)
                    ->where('school_class_id', $classId)
                    ->where('discipline_id', (int) $schedule->discipline_id)
                    ->where('reference_date', $date)
                    ->first();

                if ($exists) {
                    continue;
                }

                $this->attendancesModel->insert([
                    'student_id' => $studentId,
                    'school_class_id' => $classId,
                    'discipline_id' => (int) $schedule->discipline_id,
                    'reference_date' => $date,
                    'status' => 'Presente',
                ], true);

                $createdCount++;
            }
        }

        return redirect()->to(route_to('attendances.index') . '?class_id=' . $classId . '&student_id=' . $studentId . '&month=' . urlencode($month))
            ->with('success', "Frequencias geradas: {$createdCount} registros.");
    }

    public function update(int $id)
    {
        $attendance = $this->attendancesModel->find($id);

        if (! $attendance) {
            return redirect()->back()->with('error', 'Registro de frequencia nao encontrado.');
        }

        $status = (string) ($this->request->getPost('status') ?? 'Presente');
        $notes = (string) ($this->request->getPost('notes') ?? '');

        if (! in_array($status, ['Presente', 'Falta'], true)) {
            $status = 'Presente';
        }

        $this->attendancesModel->update($id, [
            'status' => $status,
            'notes' => trim($notes),
        ]);

        return redirect()->back()->with('success', 'Frequencia atualizada.');
    }

    public function pdf()
    {
        $classId = (int) ($this->request->getGet('class_id') ?? 0);
        $studentId = (int) ($this->request->getGet('student_id') ?? 0);
        $month = (string) ($this->request->getGet('month') ?? date('Y-m'));

        if ($classId <= 0 || $studentId <= 0 || ! preg_match('/^\d{4}-\d{2}$/', $month)) {
            return redirect()->to(route_to('attendances.index'))->with('error', 'Parametros invalidos para gerar PDF.');
        }

        $student = $this->studentsModel->find($studentId);
        $class = $this->classesModel->find($classId);
        $attendances = $this->attendancesModel->getAllByStudentId($studentId, $classId, $month);

        $html = view(self::VIEWS_DIRECTORY . 'pdf', [
            'student' => $student,
            'class' => $class,
            'month' => $month,
            'attendances' => $attendances,
        ]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="frequencias.pdf"')
            ->setBody($dompdf->output());
    }
}
