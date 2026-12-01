<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AttendanceRecord;
use App\Models\ClassAnnouncement;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\SchoolClassSubject;
use App\Models\SchoolEvent;
use App\Models\SchoolSetting;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeacherPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_dashboard_shows_only_assigned_classes_and_published_school_events(): void
    {
        $teacher = $this->teacher('Professora Exemplo');
        $student = $this->student('Aluno da Turma');
        $schoolClass = $this->schoolClass($teacher, 'Turma Alfa', [$student]);
        $subject = Subject::create(['code' => 'ALF', 'name' => 'Alfabetização']);
        $subject->classes()->attach($schoolClass, ['teacher_id' => $teacher->id]);

        $otherTeacher = $this->teacher('Outro Professor');
        $this->schoolClass($otherTeacher, 'Turma Restrita');
        SchoolEvent::create([
            'title' => 'Reunião pedagógica',
            'starts_at' => now()->addDays(3),
            'is_published' => true,
        ]);
        SchoolEvent::create([
            'title' => 'Evento em rascunho',
            'starts_at' => now()->addDays(4),
            'is_published' => false,
        ]);

        $this->actingAs($teacher)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee('Olá, Professora Exemplo')
            ->assertSee('Turma Alfa')
            ->assertSee('Alfabetização')
            ->assertSee('Reunião pedagógica')
            ->assertDontSee('Turma Restrita')
            ->assertDontSee('Evento em rascunho');

        $this->get(route('teacher.classes.show', $schoolClass))->assertOk()->assertSee('Aluno da Turma');
    }

    public function test_teacher_can_record_and_edit_grades_only_for_assigned_subjects(): void
    {
        $teacher = $this->teacher('Professora de Ciências');
        $student = $this->student('Aluno em Ciências');
        $schoolClass = $this->schoolClass($teacher, 'Turma Ciências', [$student]);
        $subject = Subject::create(['code' => 'CIE', 'name' => 'Ciências']);
        $subject->classes()->attach($schoolClass, ['teacher_id' => $teacher->id]);
        $assignment = SchoolClassSubject::where('school_class_id', $schoolClass->id)->firstOrFail();

        $otherTeacher = $this->teacher('Professor de História');
        $otherStudent = $this->student('Aluno em História');
        $otherClass = $this->schoolClass($otherTeacher, 'Turma História', [$otherStudent]);
        $otherSubject = Subject::create(['code' => 'HIS', 'name' => 'História']);
        $otherSubject->classes()->attach($otherClass, ['teacher_id' => $otherTeacher->id]);
        $otherAssignment = SchoolClassSubject::where('school_class_id', $otherClass->id)->firstOrFail();

        $this->actingAs($teacher)
            ->post(route('teacher.grades.store'), [
                'school_class_subject_id' => $assignment->id,
                'student_id' => $student->id,
                'assessment' => 'Prova 1',
                'score' => '8.25',
                'assessed_at' => today()->toDateString(),
            ])
            ->assertRedirect(route('teacher.grades.index'));

        $grade = Grade::firstOrFail();
        $this->assertSame($teacher->id, $grade->recorded_by);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $teacher->id,
            'description' => 'Professor registrou nota: Aluno em Ciências — Turma Ciências — Ciências',
        ]);
        $this->get(route('teacher.grades.index'))->assertOk()->assertSee('Prova 1');
        $this->from(route('teacher.grades.create'))
            ->post(route('teacher.grades.store'), [
                'school_class_subject_id' => $assignment->id,
                'student_id' => $student->id,
                'assessment' => 'Nota fora da escala',
                'score' => '10.01',
                'assessed_at' => today()->toDateString(),
            ])
            ->assertRedirect(route('teacher.grades.create'))
            ->assertSessionHasErrors('score');
        $this->post(route('teacher.grades.store'), [
            'school_class_subject_id' => $assignment->id,
            'student_id' => $otherStudent->id,
            'assessment' => 'Aluno de outra turma',
            'score' => '8',
            'assessed_at' => today()->toDateString(),
        ])->assertSessionHasErrors('student_id');

        $this->put(route('teacher.grades.update', $grade), [
            'school_class_subject_id' => $assignment->id,
            'student_id' => $student->id,
            'assessment' => 'Prova 1 revisada',
            'score' => '9.00',
            'assessed_at' => today()->toDateString(),
        ])->assertRedirect(route('teacher.grades.index'));

        $this->assertSame('9.00', $grade->fresh()->score);
        $this->assertSame($teacher->id, $grade->fresh()->updated_by);
        $this->assertSame($teacher->id, $grade->fresh()->recorded_by);

        $this->from(route('teacher.grades.create'))
            ->post(route('teacher.grades.store'), [
                'school_class_subject_id' => $otherAssignment->id,
                'student_id' => $otherStudent->id,
                'assessment' => 'Prova não autorizada',
                'score' => '7',
                'assessed_at' => today()->toDateString(),
            ])
            ->assertNotFound();

        $otherGrade = Grade::create([
            'school_class_subject_id' => $otherAssignment->id,
            'student_id' => $otherStudent->id,
            'recorded_by' => $otherTeacher->id,
            'assessment' => 'História 1',
            'score' => 6,
            'assessed_at' => today(),
        ]);
        $this->get(route('teacher.grades.edit', $otherGrade))->assertNotFound();
        $this->put(route('teacher.grades.update', $otherGrade), [
            'school_class_subject_id' => $otherAssignment->id,
            'student_id' => $otherStudent->id,
            'assessment' => 'Tentativa indevida',
            'score' => '10',
            'assessed_at' => today()->toDateString(),
        ])->assertNotFound();

        $this->get(route('teacher.classes.show', $otherClass))->assertNotFound();
        $this->get(route('teacher.grades.index'))->assertDontSee('História 1');
        $this->assertSame(2, Grade::count());
    }

    public function test_teacher_can_record_attendance_for_an_assigned_class_and_audit_changes(): void
    {
        $teacher = $this->teacher('Professor de Matemática');
        $students = [
            $this->student('Aluno Presente'),
            $this->student('Aluno Ausente'),
        ];
        $schoolClass = $this->schoolClass($teacher, 'Turma Matemática', $students);
        $otherTeacher = $this->teacher('Professor não associado');
        $otherClass = $this->schoolClass($otherTeacher, 'Turma Alheia', [$this->student('Outro aluno')]);

        $this->actingAs($teacher)
            ->get(route('teacher.attendance.create', ['school_class_id' => $schoolClass->id]))
            ->assertOk()
            ->assertSee('Aluno Presente');

        $this->get(route('teacher.attendance.create', ['school_class_id' => $otherClass->id]))
            ->assertNotFound();

        $this->post(route('teacher.attendance.store'), [
            'school_class_id' => $schoolClass->id,
            'attendance_date' => today()->toDateString(),
            'attendance' => [$students[0]->id => '1', $students[1]->id => '0'],
        ])->assertRedirect(route('teacher.attendance.index'));

        $record = AttendanceRecord::where('student_id', $students[0]->id)->firstOrFail();
        $this->assertSame($teacher->id, $record->recorded_by);
        $this->assertTrue($record->is_present);

        $this->post(route('teacher.attendance.store'), [
            'school_class_id' => $otherClass->id,
            'attendance_date' => today()->toDateString(),
            'attendance' => [$otherClass->students->first()->id => '1'],
        ])->assertNotFound();

        $this->post(route('teacher.attendance.store'), [
            'school_class_id' => $schoolClass->id,
            'attendance_date' => today()->toDateString(),
            'attendance' => [$students[0]->id => '0'],
        ])->assertSessionHasErrors('attendance');

        $this->post(route('teacher.attendance.store'), [
            'school_class_id' => $schoolClass->id,
            'attendance_date' => today()->toDateString(),
            'attendance' => [$students[0]->id => '0', $students[1]->id => '1'],
        ])->assertRedirect(route('teacher.attendance.index'));

        $record->refresh();
        $this->assertFalse($record->is_present);
        $this->assertSame($teacher->id, $record->updated_by);
        $this->assertSame($teacher->id, $record->recorded_by);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $teacher->id,
            'description' => 'Professor registrou frequência: Turma Matemática — '.today()->toDateString(),
        ]);
    }

    public function test_teacher_can_publish_and_edit_notices_only_for_their_classes_and_their_own_posts(): void
    {
        $teacher = $this->teacher('Professora de Português');
        $schoolClass = $this->schoolClass($teacher, 'Turma Português');
        $otherTeacher = $this->teacher('Professor de Geografia');
        $otherClass = $this->schoolClass($otherTeacher, 'Turma Geografia');

        $this->actingAs($teacher)
            ->post(route('teacher.announcements.store'), [
                'school_class_id' => $schoolClass->id,
                'title' => 'Leitura da semana',
                'body' => 'Leiam o capítulo três.',
            ])
            ->assertRedirect(route('teacher.announcements.index'));

        $announcement = ClassAnnouncement::firstOrFail();
        $this->assertSame($teacher->id, $announcement->published_by);
        $this->get(route('teacher.announcements.index'))
            ->assertOk()
            ->assertSee('Leitura da semana')
            ->assertSee('Leiam o capítulo três.');

        $this->put(route('teacher.announcements.update', $announcement), [
            'school_class_id' => $schoolClass->id,
            'title' => 'Leitura atualizada',
            'body' => 'Leiam os capítulos três e quatro.',
        ])->assertRedirect(route('teacher.announcements.index'));

        $this->assertSame($teacher->id, $announcement->fresh()->updated_by);
        $this->post(route('teacher.announcements.store'), [
            'school_class_id' => $otherClass->id,
            'title' => 'Aviso indevido',
            'body' => 'Conteúdo.',
        ])->assertNotFound();

        $this->actingAs($otherTeacher)
            ->put(route('teacher.announcements.update', $announcement), [
                'school_class_id' => $otherClass->id,
                'title' => 'Alteração indevida',
                'body' => 'Conteúdo.',
            ])->assertNotFound();

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $teacher->id,
            'description' => 'Professor publicou aviso: Turma Português — Leitura da semana',
        ]);
    }

    public function test_administrator_manages_school_events_and_only_teachers_access_the_teacher_portal(): void
    {
        $administrator = User::factory()->create(['role' => UserRole::Administrator]);
        $teacher = $this->teacher('Professor do Calendário');
        $student = $this->student('Estudante do Calendário');

        $this->actingAs($administrator)
            ->get(route('admin.calendar.index'))
            ->assertOk()
            ->assertSee('Eventos escolares');

        $this->post(route('admin.calendar.store'), [
            'title' => 'Feira cultural',
            'starts_at' => now()->addDays(5)->format('Y-m-d\TH:i'),
            'ends_at' => now()->addDays(5)->addHour()->format('Y-m-d\TH:i'),
            'location' => 'Pátio',
            'description' => 'Apresentações das turmas.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.calendar.index'));

        $event = SchoolEvent::firstOrFail();
        $this->assertSame($administrator->id, $event->created_by);
        $this->get(route('teacher.dashboard'))->assertForbidden();

        $this->actingAs($teacher)
            ->get(route('admin.calendar.index'))
            ->assertForbidden();

        $this->actingAs($teacher)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee('Feira cultural')
            ->assertSee('Apresentações das turmas.');

        $this->actingAs($student)
            ->get(route('teacher.dashboard'))
            ->assertForbidden();
    }

    public function test_administrator_can_upload_a_teacher_profile_photo(): void
    {
        Storage::fake('public');
        $administrator = User::factory()->create(['role' => UserRole::Administrator]);
        $teacher = $this->teacher('Professora com Foto');
        $image = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/r9sAAAAASUVORK5CYII=');

        $this->actingAs($administrator)
            ->put(route('admin.teachers.update', $teacher), [
                'name' => $teacher->name,
                'email' => $teacher->email,
                'profile_photo' => UploadedFile::fake()->createWithContent('professora.png', $image),
            ])
            ->assertRedirect(route('admin.teachers.show', $teacher));

        $teacher->refresh();
        $this->assertNotNull($teacher->profile_photo_path);
        Storage::disk('public')->assertExists($teacher->profile_photo_path);
    }

    private function teacher(string $name): User
    {
        return User::factory()->create([
            'name' => $name,
            'role' => UserRole::Teacher,
        ]);
    }

    private function student(string $name): User
    {
        return User::factory()->create([
            'name' => $name,
            'role' => UserRole::Student,
        ]);
    }

    private function schoolClass(User $teacher, string $name, array $students = []): SchoolClass
    {
        $schoolClass = SchoolClass::create([
            'name' => $name,
            'section' => 'A',
            'school_year' => SchoolSetting::query()->findOrFail(1)->academic_year,
        ]);
        $schoolClass->teachers()->attach($teacher);
        if ($students !== []) {
            $schoolClass->students()->attach(array_map(
                static fn (User $student): int => $student->id,
                $students
            ));
        }

        return $schoolClass;
    }
}
