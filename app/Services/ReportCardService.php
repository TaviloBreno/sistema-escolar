<?php

namespace App\Services;

use App\Models\AttendancesModel;
use App\Models\DisciplinesModel;
use App\Models\GradesModel;
use App\Models\SchoolClassesModel;
use App\Models\StudentsModel;

class ReportCardService
{
    private const TERMS = ['1o Bimestre', '2o Bimestre', '3o Bimestre', '4o Bimestre'];

    public function buildByStudentAndClass(int $studentId, int $classId): array
    {
        $studentsModel = new StudentsModel();
        $classesModel = new SchoolClassesModel();
        $disciplinesModel = new DisciplinesModel();
        $gradesModel = new GradesModel();
        $attendancesModel = new AttendancesModel();

        $student = $studentsModel->find($studentId);
        $class = $classesModel->find($classId);

        if (!$student || !$class) {
            return [];
        }

        $disciplines = $disciplinesModel
            ->where('class_id', $classId)
            ->orderBy('name', 'ASC')
            ->findAll();

        $gradesByDiscipline = $gradesModel->getIndexedByStudentAndClass($studentId, $classId);

        $attendanceRows = $attendancesModel->getAllByStudentId($studentId, $classId);
        $attendanceTotal = count($attendanceRows);
        $attendancePresent = count(array_filter($attendanceRows, static fn ($row) => (($row->status ?? '') === 'Presente')));
        $attendancePercent = $attendanceTotal > 0 ? round(($attendancePresent / $attendanceTotal) * 100, 2) : 0.0;

        $items = [];
        $sum = 0;
        $count = 0;

        foreach ($disciplines as $discipline) {
            $scores = $gradesByDiscipline[(int) $discipline->id] ?? [];
            $validScores = [];
            foreach (self::TERMS as $term) {
                if (isset($scores[$term]) && $scores[$term] !== '' && $scores[$term] !== null) {
                    $validScores[] = (float) $scores[$term];
                }
            }

            $average = $validScores !== [] ? round(array_sum($validScores) / count($validScores), 2) : 0.0;

            if ($validScores !== []) {
                $sum += $average;
                $count++;
            }

            $items[] = [
                'discipline' => $discipline,
                'scores' => $scores,
                'average' => $average,
            ];
        }

        $overallAverage = $count > 0 ? round($sum / $count, 2) : 0.0;

        return [
            'student' => $student,
            'class' => $class,
            'items' => $items,
            'overall_average' => $overallAverage,
            'attendance_total' => $attendanceTotal,
            'attendance_present' => $attendancePresent,
            'attendance_percent' => $attendancePercent,
            'status' => $overallAverage >= 7 ? 'Aprovado' : 'Em recuperação',
        ];
    }
}
