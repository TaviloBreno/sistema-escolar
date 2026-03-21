<?php

namespace App\Services;

use App\Models\AttendancesModel;
use App\Models\DisciplinesModel;
use App\Models\GradesModel;
use App\Models\SchoolClassesModel;
use App\Models\StudentsModel;

class ReportCardService
{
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

        $grades = $gradesModel
            ->where('student_id', $studentId)
            ->where('class_id', $classId)
            ->findAll();

        $gradesByDiscipline = [];
        foreach ($grades as $grade) {
            $gradesByDiscipline[(int) $grade->discipline_id] = $grade;
        }

        $attendanceRows = $attendancesModel->getAllByStudentId($studentId, $classId);
        $attendanceTotal = count($attendanceRows);
        $attendancePresent = count(array_filter($attendanceRows, static fn ($row) => $row['present']));
        $attendancePercent = $attendanceTotal > 0 ? round(($attendancePresent / $attendanceTotal) * 100, 2) : 0.0;

        $items = [];
        $sum = 0;
        $count = 0;

        foreach ($disciplines as $discipline) {
            $grade = $gradesByDiscipline[(int) $discipline->id] ?? null;
            $average = 0;

            if ($grade) {
                $average = round(((float) $grade->bimester_1 + (float) $grade->bimester_2 + (float) $grade->bimester_3 + (float) $grade->bimester_4) / 4, 2);
                $sum += $average;
                $count++;
            }

            $items[] = [
                'discipline' => $discipline,
                'grade' => $grade,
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
