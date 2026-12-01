<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AttendanceRecord;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\SchoolClassSubject;
use App\Models\SchoolSetting;
use App\Models\StudentProfile;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sidebar_and_management_pages_are_available(): void
    {
        $this->actingAs($this->administrator())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Alunos')
            ->assertSee('Professores')
            ->assertSee('Turmas')
            ->assertSee('Disciplinas')
            ->assertSee('Notas')
            ->assertSee('Frequência')
            ->assertSee('Relatórios')
            ->assertSee('Calendário')
            ->assertSee('Configurações')
            ->assertSee('Sair')
            ->assertSee('As médias aparecerão após o lançamento de notas.')
            ->assertSee('A frequência será calculada após o primeiro registro.');

        foreach ([
            'admin.students.index',
            'admin.teachers.index',
            'admin.classes.index',
            'admin.subjects.index',
            'admin.grades.index',
            'admin.attendance.index',
            'admin.reports.index',
            'admin.calendar.index',
            'admin.settings.edit',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }
    }

    public function test_admin_can_create_update_view_and_delete_a_student(): void
    {
        Notification::fake();
        $this->actingAs($this->administrator());

        $this->post(route('admin.students.store'), [
            'name' => 'Estudante Inicial',
            'email' => 'Estudante@Example.com',
            'registration_number' => 'MAT-2026-001',
            'phone' => '11999990000',
            'date_of_birth' => '2012-04-15',
            'address' => 'Rua da Escola, 10',
        ])->assertRedirect(route('admin.students.index'));

        $student = User::where('email', 'estudante@example.com')->firstOrFail();
        $this->assertSame(UserRole::Student, $student->role);
        $this->assertSame('MAT-2026-001', $student->studentProfile->registration_number);
        Notification::assertSentTo($student, ResetPassword::class);
        $this->assertDatabaseHas('activity_logs', ['description' => 'Aluno cadastrado: Estudante Inicial']);

        $this->get(route('admin.students.show', $student))
            ->assertOk()
            ->assertSee('MAT-2026-001')
            ->assertSee('Rua da Escola, 10');

        $this->put(route('admin.students.update', $student), [
            'name' => 'Estudante Atualizado',
            'email' => 'ATUALIZADO@example.com',
            'registration_number' => 'MAT-2026-002',
            'phone' => '11999991111',
            'date_of_birth' => '2012-04-15',
            'address' => 'Avenida Central, 20',
        ])->assertRedirect(route('admin.students.show', $student));

        $student->refresh();
        $this->assertSame('Estudante Atualizado', $student->name);
        $this->assertSame('atualizado@example.com', $student->email);
        $this->assertSame('MAT-2026-002', $student->studentProfile->registration_number);

        $this->delete(route('admin.students.destroy', $student))
            ->assertRedirect(route('admin.students.index'));

        $this->assertDatabaseMissing('users', ['id' => $student->id]);
        $this->assertDatabaseMissing('student_profiles', ['user_id' => $student->id]);
    }

    public function test_admin_can_create_update_view_and_delete_a_teacher(): void
    {
        Notification::fake();
        $this->actingAs($this->administrator());

        $this->post(route('admin.teachers.store'), [
            'name' => 'Professor Inicial',
            'email' => 'professor@example.com',
        ])->assertRedirect(route('admin.dashboard'));

        $teacher = User::where('email', 'professor@example.com')->firstOrFail();
        $this->assertSame(UserRole::Teacher, $teacher->role);
        Notification::assertSentTo($teacher, ResetPassword::class);

        $this->get(route('admin.teachers.index'))->assertOk()->assertSee('Professor Inicial');
        $this->get(route('admin.teachers.show', $teacher))->assertOk()->assertSee('professor@example.com');

        $this->put(route('admin.teachers.update', $teacher), [
            'name' => 'Professor Atualizado',
            'email' => 'professor.novo@example.com',
        ])->assertRedirect(route('admin.teachers.show', $teacher));

        $this->assertSame('Professor Atualizado', $teacher->fresh()->name);

        $this->delete(route('admin.teachers.destroy', $teacher))
            ->assertRedirect(route('admin.teachers.index'));

        $this->assertDatabaseMissing('users', ['id' => $teacher->id]);
    }

    public function test_admin_can_manage_classes_subjects_and_responsible_teachers(): void
    {
        $this->actingAs($this->administrator());
        $teacher = $this->teacher('responsavel@example.com');
        $student = $this->student('matriculado@example.com');

        $this->post(route('admin.classes.store'), [
            'name' => '7º Ano',
            'section' => 'A',
            'school_year' => SchoolSetting::query()->findOrFail(1)->academic_year,
            'teacher_ids' => [$teacher->id],
            'student_ids' => [$student->id],
        ])->assertRedirect(route('admin.classes.index'));

        $schoolClass = SchoolClass::where('name', '7º Ano')->firstOrFail();
        $this->assertTrue($schoolClass->teachers->contains($teacher));
        $this->assertTrue($schoolClass->students->contains($student));
        $this->get(route('admin.classes.show', $schoolClass))->assertOk()->assertSee('7º Ano');

        $this->put(route('admin.classes.update', $schoolClass), [
            'name' => '7º Ano',
            'section' => 'B',
            'school_year' => $schoolClass->school_year,
            'teacher_ids' => [$teacher->id],
            'student_ids' => [$student->id],
        ])->assertRedirect(route('admin.classes.show', $schoolClass));

        $this->assertSame('B', $schoolClass->fresh()->section);
        $this->post(route('admin.subjects.store'), [
            'code' => 'MAT',
            'name' => 'Matemática',
            'description' => 'Conteúdos de matemática.',
        ])->assertRedirect(route('admin.subjects.index'));

        $subject = Subject::where('code', 'MAT')->firstOrFail();
        $this->put(route('admin.subjects.assignments.update', $subject), [
            'assignments' => [$schoolClass->id => $teacher->id],
        ])->assertRedirect(route('admin.subjects.show', $subject));

        $assignment = SchoolClassSubject::where('school_class_id', $schoolClass->id)
            ->where('subject_id', $subject->id)
            ->firstOrFail();
        $this->assertSame($teacher->id, $assignment->teacher_id);

        $otherTeacher = $this->teacher('outro@example.com');
        $this->from(route('admin.subjects.assignments.edit', $subject))
            ->put(route('admin.subjects.assignments.update', $subject), [
                'assignments' => [$schoolClass->id => $otherTeacher->id],
            ])
            ->assertRedirect(route('admin.subjects.assignments.edit', $subject))
            ->assertSessionHasErrors('assignments');

        $this->get(route('admin.subjects.show', $subject))->assertOk()->assertSee('Matemática');
        $this->put(route('admin.classes.update', $schoolClass), [
            'name' => '7º Ano',
            'section' => 'B',
            'school_year' => $schoolClass->school_year,
            'student_ids' => [$student->id],
        ])->assertRedirect(route('admin.classes.show', $schoolClass));

        $this->assertNull($assignment->fresh()->teacher_id);
        $this->put(route('admin.subjects.update', $subject), [
            'code' => 'MAT1',
            'name' => 'Matemática I',
            'description' => 'Descrição atualizada.',
        ])->assertRedirect(route('admin.subjects.show', $subject));

        $this->assertSame('Matemática I', $subject->fresh()->name);
        $this->delete(route('admin.subjects.destroy', $subject))->assertRedirect(route('admin.subjects.index'));

        $this->delete(route('admin.classes.destroy', $schoolClass))->assertRedirect(route('admin.classes.index'));
        $this->assertDatabaseMissing('school_classes', ['id' => $schoolClass->id]);
    }

    public function test_admin_can_record_grades_and_daily_attendance_used_by_real_reports(): void
    {
        $this->actingAs($this->administrator());
        $teacher = $this->teacher('teacher@example.com');
        $firstStudent = $this->student('first@example.com');
        $secondStudent = $this->student('second@example.com');
        $schoolClass = SchoolClass::create([
            'name' => '8º Ano',
            'section' => 'A',
            'school_year' => SchoolSetting::query()->findOrFail(1)->academic_year,
        ]);
        $schoolClass->teachers()->attach($teacher);
        $schoolClass->students()->attach([$firstStudent->id, $secondStudent->id]);
        $subject = Subject::create(['code' => 'CIE', 'name' => 'Ciências']);
        $subject->classes()->attach($schoolClass, ['teacher_id' => $teacher->id]);
        $assignment = SchoolClassSubject::firstOrFail();

        $this->post(route('admin.grades.store'), [
            'school_class_subject_id' => $assignment->id,
            'student_id' => $firstStudent->id,
            'assessment' => 'Avaliação 1',
            'score' => '8.50',
            'assessed_at' => today()->toDateString(),
        ])->assertRedirect(route('admin.grades.index'));

        $grade = Grade::firstOrFail();
        $this->assertSame('8.50', $grade->score);
        $this->get(route('admin.grades.show', $grade))->assertOk()->assertSee('Avaliação 1');
        $setting = SchoolSetting::query()->findOrFail(1);
        $academicYear = $setting->academic_year;
        $setting->update(['academic_year' => $academicYear + 1]);
        $this->get(route('admin.grades.edit', $grade))->assertOk()->assertSee('8º Ano');
        $setting->update(['academic_year' => $academicYear]);
        $this->put(route('admin.grades.update', $grade), [
            'school_class_subject_id' => $assignment->id,
            'student_id' => $firstStudent->id,
            'assessment' => 'Avaliação revisada',
            'score' => '9.00',
            'assessed_at' => today()->toDateString(),
        ])->assertRedirect(route('admin.grades.index'));

        $this->assertSame('9.00', $grade->fresh()->score);
        $this->from(route('admin.grades.create'))
            ->post(route('admin.grades.store'), [
                'school_class_subject_id' => $assignment->id,
                'student_id' => $secondStudent->id,
                'assessment' => 'Nota fora da escala',
                'score' => '10.01',
                'assessed_at' => today()->toDateString(),
            ])
            ->assertRedirect(route('admin.grades.create'))
            ->assertSessionHasErrors('score');

        $this->get(route('admin.attendance.create', [
            'school_class_id' => $schoolClass->id,
            'attendance_date' => today()->toDateString(),
        ]))->assertOk()->assertSee($firstStudent->name)
            ->assertSee($secondStudent->name);

        $this->from(route('admin.attendance.create'))
            ->post(route('admin.attendance.store'), [
                'school_class_id' => $schoolClass->id,
                'attendance_date' => today()->toDateString(),
                'attendance' => [$firstStudent->id => '1'],
            ])
            ->assertRedirect(route('admin.attendance.create'))
            ->assertSessionHasErrors('attendance');

        $this->post(route('admin.attendance.store'), [
            'school_class_id' => $schoolClass->id,
            'attendance_date' => today()->toDateString(),
            'attendance' => [$firstStudent->id => '1', $secondStudent->id => '0'],
        ])->assertRedirect(route('admin.attendance.index'));

        $this->assertSame(2, AttendanceRecord::count());
        $this->put(route('admin.grades.update', $grade), [
            'school_class_subject_id' => $assignment->id,
            'student_id' => $firstStudent->id,
            'assessment' => 'Avaliação revisada',
            'score' => '9.00',
            'assessed_at' => today()->toDateString(),
        ]);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('9,00')
            ->assertSee('data-values=', false);
        $this->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Ciências')
            ->assertSee('50,0%');
    }

    public function test_admin_can_update_school_settings_used_by_the_dashboard(): void
    {
        $this->actingAs($this->administrator())
            ->put(route('admin.settings.update'), [
                'school_name' => 'Escola Horizonte',
                'academic_year' => '2027',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertDatabaseHas('school_settings', [
            'id' => 1,
            'school_name' => 'Escola Horizonte',
            'academic_year' => 2027,
        ]);
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Escola Horizonte');
    }

    private function administrator(): User
    {
        return User::factory()->create(['role' => UserRole::Administrator]);
    }

    private function teacher(string $email): User
    {
        return User::factory()->create([
            'email' => $email,
            'role' => UserRole::Teacher,
        ]);
    }

    private function student(string $email): User
    {
        return User::factory()->create([
            'email' => $email,
            'role' => UserRole::Student,
        ]);
    }
}
