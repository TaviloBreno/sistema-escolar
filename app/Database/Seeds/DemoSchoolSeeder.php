<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\Shield\Models\UserModel;
use Faker\Factory;

class DemoSchoolSeeder extends Seeder
{
    public function run()
    {
        $faker = Factory::create('pt_BR');
        $now = date('Y-m-d H:i:s');

        $this->ensureAdminUser();

        $existingStudents = (int)$this->db->table('students')->countAllResults();
        $toCreate = max(0, 40 - $existingStudents);

        $classIds = $this->ensureClasses($now);
        $disciplineIds = $this->ensureDisciplines($now);
        $teacherIds = $this->ensureTeachers($now);

        if ($toCreate > 0) {
            for ($i = 0; $i < $toCreate; $i++) {
                $addressId = $this->insertAddress($faker, $now);
                $parentId = $this->insertParent($faker, $addressId, $existingStudents + $i + 1, $now);
                $studentId = $this->insertStudent($faker, $parentId, $existingStudents + $i + 1, $now);

                $classId = $classIds[array_rand($classIds)];
                $this->insertEnrollment($studentId, $classId, $existingStudents + $i + 1, $now);
            }
        }

        $this->ensureEvents($faker, $now);
        $bookIds = $this->ensureBooks($faker, $now);
        $cardIds = $this->ensureStudentCards($now);
        $this->ensureLoans($bookIds, $cardIds, $now);
        $this->ensureSchedules($classIds, $disciplineIds, $teacherIds, $now);
        $this->ensureGrades($classIds, $disciplineIds, $now);
        $this->ensureAttendances($classIds, $now);

        echo "Seeder executado com sucesso.\n";
        echo "Total atual de alunos: " . $this->db->table('students')->countAllResults() . "\n";
        echo "Total de notas inseridas: " . $this->db->table('grades')->countAllResults() . "\n";
        echo "Total de frequencias inseridas: " . $this->db->table('attendances')->countAllResults() . "\n";
    }

    private function ensureAdminUser(): void
    {
        $users = new UserModel();
        $email = 'admin@sistemaescolar.local';

        if ($users->findByCredentials(['email' => $email]) !== null) {
            return;
        }

        $user = $users->createNewUser([
            'username' => 'admin',
            'email' => $email,
            'password' => '12345678',
            'active' => true,
        ]);

        $users->save($user);
        $savedUser = $users->findById($users->getInsertID());

        if ($savedUser !== null) {
            $users->addToDefaultGroup($savedUser);
        }
    }

    private function ensureClasses(string $now): array
    {
        $classes = $this->db->table('school_classes')->select('id')->get()->getResultArray();
        if ($classes !== []) {
            return array_map(static fn($row) => (int)$row['id'], $classes);
        }

        $rows = [
            ['code' => 'TURMA00001', 'name' => '1 Ano A', 'school_year' => '2026', 'shift' => 'Manha', 'vacancies' => 40],
            ['code' => 'TURMA00002', 'name' => '2 Ano A', 'school_year' => '2026', 'shift' => 'Tarde', 'vacancies' => 40],
            ['code' => 'TURMA00003', 'name' => '3 Ano A', 'school_year' => '2026', 'shift' => 'Manha', 'vacancies' => 35],
            ['code' => 'TURMA00004', 'name' => '3 Ano B', 'school_year' => '2026', 'shift' => 'Noite', 'vacancies' => 30],
        ];

        foreach ($rows as $row) {
            $row['created_at'] = $now;
            $row['updated_at'] = $now;
            $this->db->table('school_classes')->insert($row);
        }

        return array_map(static fn($row) => (int)$row['id'], $this->db->table('school_classes')->select('id')->get()->getResultArray());
    }

    private function ensureDisciplines(string $now): array
    {
        $disciplines = $this->db->table('disciplines')->select('id')->get()->getResultArray();
        if ($disciplines !== []) {
            return array_map(static fn($row) => (int)$row['id'], $disciplines);
        }

        $rows = [
            ['code' => 'DISC000001', 'name' => 'Matematica', 'workload' => 80],
            ['code' => 'DISC000002', 'name' => 'Portugues', 'workload' => 80],
            ['code' => 'DISC000003', 'name' => 'Historia', 'workload' => 60],
            ['code' => 'DISC000004', 'name' => 'Geografia', 'workload' => 60],
            ['code' => 'DISC000005', 'name' => 'Ciencias', 'workload' => 60],
            ['code' => 'DISC000006', 'name' => 'Ingles', 'workload' => 40],
        ];

        foreach ($rows as $row) {
            $row['created_at'] = $now;
            $row['updated_at'] = $now;
            $this->db->table('disciplines')->insert($row);
        }

        return array_map(static fn($row) => (int)$row['id'], $this->db->table('disciplines')->select('id')->get()->getResultArray());
    }

    private function ensureTeachers(string $now): array
    {
        $teachers = $this->db->table('teachers')->select('id')->get()->getResultArray();
        if (count($teachers) >= 6) {
            return array_map(static fn($row) => (int)$row['id'], $teachers);
        }

        $start = count($teachers) + 1;
        for ($i = $start; $i <= 6; $i++) {
            $cpfDigits = str_pad((string)(10000000000 + $i), 11, '0', STR_PAD_LEFT);
            $cpf = substr($cpfDigits, 0, 3) . '.' . substr($cpfDigits, 3, 3) . '.' . substr($cpfDigits, 6, 3) . '-' . substr($cpfDigits, 9, 2);
            $this->db->table('teachers')->insert([
                'code' => 'PROF' . str_pad((string)$i, 6, '0', STR_PAD_LEFT),
                'name' => 'Professor ' . $i,
                'cpf' => $cpf,
                'email' => 'professor' . $i . '@sistemaescolar.local',
                'phone' => '(11) 9' . str_pad((string)random_int(10000000, 99999999), 8, '0', STR_PAD_LEFT),
                'specialty' => 'Ensino Fundamental',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        return array_map(static fn($row) => (int)$row['id'], $this->db->table('teachers')->select('id')->get()->getResultArray());
    }

    private function insertAddress($faker, string $now): int
    {
        $this->db->table('addresses')->insert([
            'street' => $faker->streetName(),
            'number' => (string)$faker->buildingNumber(),
            'city' => $faker->city(),
            'district' => 'Centro',
            'postal_code' => sprintf('%05d-%03d', random_int(10000, 99999), random_int(100, 999)),
            'state' => 'SP',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return (int)$this->db->insertID();
    }

    private function insertParent($faker, int $addressId, int $sequence, string $now): int
    {
        $cpfDigits = str_pad((string)(20000000000 + $sequence), 11, '0', STR_PAD_LEFT);
        $cpf = substr($cpfDigits, 0, 3) . '.' . substr($cpfDigits, 3, 3) . '.' . substr($cpfDigits, 6, 3) . '-' . substr($cpfDigits, 9, 2);

        $this->db->table('parents')->insert([
            'code' => 'RESP' . str_pad((string)$sequence, 6, '0', STR_PAD_LEFT),
            'name' => $faker->name(),
            'cpf' => $cpf,
            'email' => 'responsavel' . $sequence . '@sistemaescolar.local',
            'phone' => '(11) 9' . str_pad((string)random_int(10000000, 99999999), 8, '0', STR_PAD_LEFT),
            'profession' => $faker->jobTitle(),
            'address_id' => $addressId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return (int)$this->db->insertID();
    }

    private function insertStudent($faker, int $parentId, int $sequence, string $now): int
    {
        $this->db->table('students')->insert([
            'code' => 'ALUN' . str_pad((string)$sequence, 6, '0', STR_PAD_LEFT),
            'name' => $faker->name(),
            'email' => 'aluno' . $sequence . '@sistemaescolar.local',
            'birth_date' => $faker->date('Y-m-d', '-10 years'),
            'gender' => $sequence % 2 === 0 ? 'Masculino' : 'Feminino',
            'enrollment' => 'MAT' . str_pad((string)$sequence, 7, '0', STR_PAD_LEFT),
            'parent_id' => $parentId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return (int)$this->db->insertID();
    }

    private function insertEnrollment(int $studentId, int $classId, int $sequence, string $now): void
    {
        $this->db->table('enrollments')->insert([
            'code' => 'MATR' . str_pad((string)$sequence, 6, '0', STR_PAD_LEFT),
            'student_id' => $studentId,
            'school_class_id' => $classId,
            'enrollment_date' => date('Y-m-d'),
            'status' => 'Ativa',
            'renewal_count' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    private function ensureEvents($faker, string $now): void
    {
        $count = (int)$this->db->table('academic_events')->countAllResults();
        if ($count >= 8) {
            return;
        }

        for ($i = $count + 1; $i <= 8; $i++) {
            $this->db->table('academic_events')->insert([
                'code' => 'EVNT' . str_pad((string)$i, 6, '0', STR_PAD_LEFT),
                'title' => 'Evento Academico ' . $i,
                'description' => $faker->sentence(8),
                'event_date' => date('Y-m-d', strtotime('+' . $i . ' days')),
                'event_type' => ['Geral', 'Prova', 'Reuniao', 'Atividade'][$i % 4],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function ensureBooks($faker, string $now): array
    {
        $rows = $this->db->table('books')->select('id')->get()->getResultArray();
        $count = count($rows);

        if ($count < 15) {
            for ($i = $count + 1; $i <= 15; $i++) {
                $this->db->table('books')->insert([
                    'code' => 'LIVR' . str_pad((string)$i, 6, '0', STR_PAD_LEFT),
                    'title' => 'Livro ' . $i,
                    'author' => $faker->name(),
                    'publisher' => 'Editora ' . $faker->lastName(),
                    'isbn' => (string)random_int(1000000000000, 9999999999999),
                    'publication_year' => random_int(2000, 2024),
                    'total_copies' => 5,
                    'available_copies' => 5,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        return array_map(static fn($row) => (int)$row['id'], $this->db->table('books')->select('id')->get()->getResultArray());
    }

    private function ensureStudentCards(string $now): array
    {
        $cards = $this->db->table('student_cards')->select('id')->get()->getResultArray();
        if (count($cards) >= 20) {
            return array_map(static fn($row) => (int)$row['id'], $cards);
        }

        $students = $this->db->table('students')->select('id')->limit(20)->get()->getResultArray();
        $existingStudentIds = array_map(static fn($row) => (int)$row['student_id'], $this->db->table('student_cards')->select('student_id')->get()->getResultArray());

        $seq = count($cards) + 1;
        foreach ($students as $student) {
            $studentId = (int)$student['id'];
            if (in_array($studentId, $existingStudentIds, true)) {
                continue;
            }

            $this->db->table('student_cards')->insert([
                'code' => 'CARD' . str_pad((string)$seq, 6, '0', STR_PAD_LEFT),
                'student_id' => $studentId,
                'issue_date' => date('Y-m-d'),
                'expires_at' => date('Y-m-d', strtotime('+1 year')),
                'status' => 'Ativa',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $seq++;
        }

        return array_map(static fn($row) => (int)$row['id'], $this->db->table('student_cards')->select('id')->get()->getResultArray());
    }

    private function ensureLoans(array $bookIds, array $cardIds, string $now): void
    {
        $count = (int)$this->db->table('loans')->countAllResults();
        if ($count >= 12 || $bookIds === [] || $cardIds === []) {
            return;
        }

        for ($i = $count + 1; $i <= 12; $i++) {
            $bookId = $bookIds[array_rand($bookIds)];
            $cardId = $cardIds[array_rand($cardIds)];
            $due = date('Y-m-d', strtotime('+' . random_int(3, 10) . ' days'));

            $this->db->table('loans')->insert([
                'code' => 'LOAN' . str_pad((string)$i, 6, '0', STR_PAD_LEFT),
                'book_id' => $bookId,
                'student_card_id' => $cardId,
                'loan_date' => date('Y-m-d'),
                'due_date' => $due,
                'status' => 'Aberto',
                'fine_amount' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $this->db->table('books')->set('available_copies', 'GREATEST(available_copies - 1, 0)', false)->where('id', $bookId)->update();
        }
    }

    private function ensureSchedules(array $classIds, array $disciplineIds, array $teacherIds, string $now): void
    {
        if ($classIds === [] || $disciplineIds === [] || $teacherIds === []) {
            return;
        }

        $weekdays = ['Segunda', 'Terca', 'Quarta', 'Quinta', 'Sexta'];
        $times = [
            ['07:30:00', '08:20:00'],
            ['08:20:00', '09:10:00'],
            ['09:30:00', '10:20:00'],
            ['10:20:00', '11:10:00'],
            ['13:00:00', '13:50:00'],
            ['13:50:00', '14:40:00'],
        ];

        foreach ($classIds as $classId) {
            foreach ($disciplineIds as $dIndex => $disciplineId) {
                $exists = $this->db->table('class_schedules')
                    ->where('school_class_id', $classId)
                    ->where('discipline_id', $disciplineId)
                    ->countAllResults();

                if ($exists > 0) {
                    continue;
                }

                $teacherId = $teacherIds[$dIndex % count($teacherIds)];
                $time = $times[$dIndex % count($times)];

                $this->db->table('class_schedules')->insert([
                    'school_class_id' => $classId,
                    'discipline_id' => $disciplineId,
                    'teacher_id' => $teacherId,
                    'weekday' => $weekdays[$dIndex % count($weekdays)],
                    'starts_at' => $time[0],
                    'ends_at' => $time[1],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    private function ensureGrades(array $classIds, array $disciplineIds, string $now): void
    {
        $existingGrades = (int)$this->db->table('grades')->countAllResults();
        if ($existingGrades > 0) {
            return;
        }

        $terms = ['1o Bimestre', '2o Bimestre', '3o Bimestre', '4o Bimestre'];

        foreach ($classIds as $classId) {
            $enrollments = $this->db->table('enrollments')
                ->select('student_id')
                ->where('school_class_id', $classId)
                ->where('status !=', 'Cancelada')
                ->get()
                ->getResultArray();

            $classDisciplines = $this->db->table('class_schedules')
                ->distinct()
                ->select('discipline_id')
                ->where('school_class_id', $classId)
                ->get()
                ->getResultArray();

            foreach ($enrollments as $enrollment) {
                $studentId = (int)$enrollment['student_id'];

                foreach ($classDisciplines as $disc) {
                    $discId = (int)$disc['discipline_id'];

                    foreach ($terms as $term) {
                        $base = random_int(40, 85) / 10;
                        $score = min(10, round($base + (random_int(0, 20) / 10), 2));

                        $this->db->table('grades')->insert([
                            'student_id' => $studentId,
                            'school_class_id' => $classId,
                            'discipline_id' => $discId,
                            'term' => $term,
                            'score' => $score,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }
                }
            }
        }
    }

    private function ensureAttendances(array $classIds, string $now): void
    {
        $existingAttendances = (int)$this->db->table('attendances')->countAllResults();
        if ($existingAttendances > 0) {
            return;
        }

        $months = ['2026-02', '2026-03'];

        foreach ($classIds as $classId) {
            $enrollments = $this->db->table('enrollments')
                ->select('student_id')
                ->where('school_class_id', $classId)
                ->where('status !=', 'Cancelada')
                ->get()
                ->getResultArray();

            $classDisciplines = $this->db->table('class_schedules')
                ->distinct()
                ->select('discipline_id')
                ->where('school_class_id', $classId)
                ->get()
                ->getResultArray();

            if ($classDisciplines === []) {
                continue;
            }

            $firstDiscId = (int)$classDisciplines[0]['discipline_id'];

            foreach ($enrollments as $enrollment) {
                $studentId = (int)$enrollment['student_id'];

                foreach ($months as $month) {
                    $daysInMonth = (int)date('t', strtotime($month . '-01'));
                    for ($day = 1; $day <= $daysInMonth; $day++) {
                        $date = $month . '-' . str_pad((string)$day, 2, '0', STR_PAD_LEFT);
                        $weekday = (int)date('w', strtotime($date));
                        if ($weekday === 0 || $weekday === 6) {
                            continue;
                        }

                        $status = random_int(1, 10) <= 8 ? 'Presente' : 'Falta';

                        $this->db->table('attendances')->insert([
                            'student_id' => $studentId,
                            'school_class_id' => $classId,
                            'discipline_id' => $firstDiscId,
                            'reference_date' => $date,
                            'status' => $status,
                            'notes' => '',
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }
                }
            }
        }
    }
}
