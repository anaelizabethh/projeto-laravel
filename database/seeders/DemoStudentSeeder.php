<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\SchoolClassSubject;
use App\Models\SchoolSetting;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoStudentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $student = User::updateOrCreate(
                ['email' => 'ana.clara@educonnect.com'],
                [
                    'name' => 'Ana Clara Silva Vila Nova',
                    'password' => 'clara123',
                    'role' => UserRole::Student->value,
                ]
            );

            $student->role = UserRole::Student;
            $student->save();

            $student->studentProfile()->updateOrCreate([], [
                'registration_number' => '3879822',
                'course' => 'Ensino Médio - Técnico em Desenvolvimento de Sistemas',
                'grade_level' => '2º Ano do Ensino Médio',
                'shift' => 'Integral',
                'attendance_frequency' => 95.00,
                'absence_percentage' => 5.00,
            ]);

            SchoolSetting::query()->updateOrCreate(
                ['id' => 1],
                ['academic_year' => 2026]
            );

            $schoolClass = SchoolClass::updateOrCreate(
                [
                    'name' => 'TDS2IN-B',
                    'section' => '',
                    'school_year' => 2026,
                ]
            );

            $student->schoolClasses()->sync([$schoolClass->id]);

            $subjects = [
                'formacao_geral_basica' => [
                    ['code' => 'ART', 'name' => 'Arte', [10.0, 10.0, 8.0]],
                    ['code' => 'BIO', 'name' => 'Biologia', [9.5, 7.5, 6.0]],
                    ['code' => 'EDF', 'name' => 'Educação Física', [7.5, 9.5, 9.0]],
                    ['code' => 'FIL', 'name' => 'Filosofia', [7.5, 9.0, null]],
                    ['code' => 'FIS', 'name' => 'Física', [8.5, 8.0, null]],
                    ['code' => 'GEO', 'name' => 'Geografia', [9.0, 9.5, null]],
                    ['code' => 'HIS', 'name' => 'História', [8.0, 9.5, 9.5]],
                    ['code' => 'LIN', 'name' => 'Língua Inglesa', [9.5, 10.0, null]],
                    ['code' => 'POR', 'name' => 'Língua Portuguesa', [9.0, 8.0, null]],
                    ['code' => 'MAT', 'name' => 'Matemática', [8.0, 8.5, 8.0]],
                    ['code' => 'QUI', 'name' => 'Química', [7.0, 9.0, 9.0]],
                    ['code' => 'SOC', 'name' => 'Sociologia', [10.0, 10.0, 8.5]],
                ],
                'itinerarios_formativos' => [
                    ['code' => 'ALI', 'name' => 'Aperfeiçoamento de Língua Inglesa (Eletivo 1)', [10.0, 10.0, 10.0]],
                    ['code' => 'ATIC', 'name' => 'Aprofundamento em TICs', [8.5, 9.5, 7.5]],
                    ['code' => 'ATIC1', 'name' => 'Aprofundamento em TICs I', [9.0, 8.5, null]],
                    ['code' => 'ACT', 'name' => 'Atividades Complementares', [null, null, null]],
                    ['code' => 'CRI', 'name' => 'Criatividade e Inovação', [7.0, 9.0, 10.0]],
                    ['code' => 'ENG', 'name' => 'Engenharia de Software Aplicada', [8.0, 8.5, null]],
                    ['code' => 'LET', 'name' => 'Letramento Linguístico', [9.5, 9.5, 10.0]],
                    ['code' => 'LST', 'name' => 'Lógica Matemática e STEM', [10.0, 9.5, 9.5]],
                    ['code' => 'PNTD', 'name' => 'Programação em Novas Tecnologias (Desktop)', [6.5, 6.5, null]],
                    ['code' => 'PNTW', 'name' => 'Programação em Novas Tecnologias (Web) I', [8.5, 9.0, 7.5]],
                    ['code' => 'PTS', 'name' => 'Projeto, Trabalho e Sociedade (PTS)', [10.0, 9.5, 9.0]],
                ],
            ];

            foreach ($subjects as $category => $subjectRows) {
                foreach ($subjectRows as $subjectRow) {
                    $subject = Subject::updateOrCreate(
                        ['code' => $subjectRow['code']],
                        [
                            'name' => $subjectRow['name'],
                            'category' => $category,
                        ]
                    );

                    $assignment = SchoolClassSubject::updateOrCreate([
                        'school_class_id' => $schoolClass->id,
                        'subject_id' => $subject->id,
                    ]);

                    Grade::where('student_id', $student->id)
                        ->where('school_class_subject_id', $assignment->id)
                        ->delete();

                    foreach ([1, 2, 3] as $trimester) {
                        $scores = $subjectRow[array_key_last($subjectRow)];
                        $score = $scores[$trimester - 1] ?? null;
                        if ($score === null) {
                            continue;
                        }

                        Grade::create([
                            'school_class_subject_id' => $assignment->id,
                            'student_id' => $student->id,
                            'recorded_by' => $student->id,
                            'assessment' => $trimester.'º trimestre',
                            'trimester' => $trimester,
                            'score' => $score,
                            'assessed_at' => [1 => '2026-03-31', 2 => '2026-07-31', 3 => '2026-10-31'][$trimester],
                        ]);
                    }
                }
            }
        });
    }
}
