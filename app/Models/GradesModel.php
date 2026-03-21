<?php

namespace App\Models;

use App\Entities\GradeEntity;
use App\Models\Basic\AppModel;

class GradesModel extends AppModel
{
    protected $table            = 'grades';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = GradeEntity::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'student_id',
        'school_class_id',
        'discipline_id',
        'term',
        'score',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = false;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $allowCallbacks = true;
    protected $beforeInsert   = ['scapeData'];
    protected $beforeUpdate   = ['scapeData'];

    public function getIndexedByStudentAndClass(int $studentId, int $classId): array
    {
        $rows = $this->where('student_id', $studentId)
            ->where('school_class_id', $classId)
            ->findAll();

        $indexed = [];
        foreach ($rows as $row) {
            $indexed[$row->discipline_id][$row->term] = $row->score;
        }

        return $indexed;
    }

    public function upsertByStudentClass(int $studentId, int $classId, array $grades): void
    {
        foreach ($grades as $disciplineId => $terms) {
            foreach ($terms as $term => $score) {
                if ($score === '' || $score === null) {
                    continue;
                }

                $payload = [
                    'student_id' => $studentId,
                    'school_class_id' => $classId,
                    'discipline_id' => (int) $disciplineId,
                    'term' => (string) $term,
                    'score' => (float) $score,
                ];

                $existing = $this->where('student_id', $studentId)
                    ->where('school_class_id', $classId)
                    ->where('discipline_id', (int) $disciplineId)
                    ->where('term', (string) $term)
                    ->first();

                if ($existing) {
                    $this->update($existing->id, $payload);
                    continue;
                }

                $this->insert($payload, true);
            }
        }
    }
}
