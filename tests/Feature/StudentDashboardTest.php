<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AttendanceRecord;
use App\Models\ClassAnnouncement;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\SchoolClassSubject;
use App\Models\SchoolEvent;
use App\Models\StudentProfile;
use App\Models\SchoolSetting;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_dashboard_calculates_only_the_authenticated_students_averages_and_absences(): void
    {
        $student = $this->student('Aluno do Painel');
        $student->studentProfile()->create([
            'registration_number' => 'AL-2026-001',
        ]);
        $schoolClass = $this->schoolClass('Turma do Aluno', [$student]);
        $math = Subject::create(['code' => 'MAT', 'name' => 'Matemática']);
        $science = Subject::create(['code' => 'CIE', 'name' => 'Ciências']);
        $math->classes()->attach($schoolClass);
        $science->classes()->attach($schoolClass);
        $mathAssignment = SchoolClassSubject::where('subject_id', $math->id)->firstOrFail();
        $scienceAssignment = SchoolClassSubject::where('subject_id', $science->id)->firstOrFail();

        $this->grade($student, $mathAssignment, 'Prova 1', 8);
        $this->grade($student, $mathAssignment, 'Prova 2', 6);
        $this->grade($student, $scienceAssignment, 'Trabalho 1', 10);
        $this->grade($student, $scienceAssignment, 'Trabalho 2', 9);

        $otherStudent = $this->student('Outro Aluno');
        $otherClass = $this->schoolClass('Turma Privada', [$otherStudent]);
        $otherSubject = Subject::create(['code' => 'HIS', 'name' => 'História']);
        $otherSubject->classes()->attach($otherClass);
        $this->grade(
            $otherStudent,
            SchoolClassSubject::where('subject_id', $otherSubject->id)->firstOrFail(),
            'Nota privada',
            0
        );

        $academicYear = SchoolSetting::query()->findOrFail(1)->academic_year;
        foreach ([true, false, true, true] as $index => $present) {
            AttendanceRecord::create([
                'school_class_id' => $schoolClass->id,
                'student_id' => $student->id,
                'attendance_date' => sprintf('%d-02-%02d', $academicYear, $index + 1),
                'recorded_by' => null,
                'is_present' => $present,
            ]);
        }
        foreach ([false, false, false] as $index => $present) {
            AttendanceRecord::create([
                'school_class_id' => $otherClass->id,
                'student_id' => $otherStudent->id,
                'attendance_date' => sprintf('%d-02-%02d', $academicYear, $index + 1),
                'is_present' => $present,
            ]);
        }

        ClassAnnouncement::create([
            'school_class_id' => $schoolClass->id,
            'title' => 'Comunicado da turma',
            'body' => 'Informação para esta turma.',
            'published_at' => now(),
        ]);
        ClassAnnouncement::create([
            'school_class_id' => $otherClass->id,
            'title' => 'Comunicado privado',
            'body' => 'Não deve aparecer para outro estudante.',
            'published_at' => now(),
        ]);
        SchoolEvent::create([
            'title' => 'Evento escolar publicado',
            'starts_at' => now()->addDays(3),
            'is_published' => true,
        ]);
        SchoolEvent::create([
            'title' => 'Evento ainda não publicado',
            'starts_at' => now()->addDays(4),
            'is_published' => false,
        ]);

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Olá, Aluno do Painel')
            ->assertSee('AL-2026-001')
            ->assertSee('Turma do Aluno')
            ->assertSee('Matemática')
            ->assertSee('Ciências')
            ->assertSee('Prova 1')
            ->assertSee('8,3')
            ->assertSee('7,00')
            ->assertSee('9,50')
            ->assertSee('25%')
            ->assertSee('Percentual de ausência no período')
            ->assertSee('Comunicado da turma')
            ->assertSee('Evento escolar publicado')
            ->assertDontSee('Turma Privada')
            ->assertDontSee('Nota privada')
            ->assertDontSee('Comunicado privado')
            ->assertDontSee('Evento ainda não publicado')
            ->assertDontSee('Salvar alterações');
    }

    public function test_student_dashboard_handles_missing_enrollment_grades_and_attendance(): void
    {
        $student = $this->student('Aluno sem registros');

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Olá, Aluno sem registros')
            ->assertSee('Média geral')
            ->assertSee('Índice de faltas')
            ->assertSee('As matérias aparecerão após sua matrícula em uma turma.')
            ->assertSee('Não há avisos publicados para suas turmas.')
            ->assertSee('Não há eventos escolares futuros publicados.');
    }

    private function student(string $name): User
    {
        return User::factory()->create([
            'name' => $name,
            'role' => UserRole::Student,
        ]);
    }

    private function schoolClass(string $name, array $students): SchoolClass
    {
        $schoolClass = SchoolClass::create([
            'name' => $name,
            'section' => 'A',
            'school_year' => SchoolSetting::query()->findOrFail(1)->academic_year,
        ]);
        if ($students !== []) {
            $schoolClass->students()->attach(array_map(
                static fn (User $student): int => $student->id,
                $students
            ));
        }

        return $schoolClass;
    }

    private function grade(User $student, SchoolClassSubject $assignment, string $assessment, float $score): void
    {
        Grade::create([
            'school_class_subject_id' => $assignment->id,
            'student_id' => $student->id,
            'assessment' => $assessment,
            'score' => $score,
            'assessed_at' => today()->toDateString(),
        ]);
    }
}
