<?php

namespace App\Http\Controllers\Teacher;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\SchoolClassSubject;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TeacherGradeController extends Controller
{
    public function index(): View
    {
        return view('teacher.grades.index', [
            'grades' => Grade::whereHas('assignment', fn ($query) => $this->assignedQuery($query))
                ->with(['student', 'assignment.schoolClass', 'assignment.subject'])
                ->latest('assessed_at')
                ->paginate(25),
        ]);
    }

    public function create(): View
    {
        return view('teacher.grades.create', $this->formOptions());
    }

    public function store(Request $request, ActivityLogger $activity): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request);
        $assignment = $this->findAssignedSubject((int) $attributes['school_class_subject_id']);
        $this->ensureStudentIsEnrolled($assignment, (int) $attributes['student_id']);

        DB::transaction(function () use ($attributes, $assignment, $activity): void {
            $grade = Grade::create([
                ...$attributes,
                'recorded_by' => auth()->id(),
            ]);

            $activity->record(
                auth()->user(),
                'Professor registrou nota',
                $grade->student->name.' — '.$assignment->schoolClass->name.' — '.$assignment->subject->name
            );
        });

        return redirect()->route('teacher.grades.index')
            ->with('status', 'Nota registrada para a turma e disciplina atribuídas.');
    }

    public function edit(Grade $grade): View
    {
        $grade = $this->findOwnedGrade($grade);
        $grade->load('assignment');

        return view('teacher.grades.edit', [
            ...$this->formOptions(),
            'grade' => $grade,
        ]);
    }

    public function update(Request $request, Grade $grade, ActivityLogger $activity): RedirectResponse
    {
        $grade = $this->findOwnedGrade($grade);
        $attributes = $this->validatedAttributes($request);
        $assignment = $this->findAssignedSubject((int) $attributes['school_class_subject_id']);
        $this->ensureStudentIsEnrolled($assignment, (int) $attributes['student_id']);

        DB::transaction(function () use ($grade, $attributes, $assignment, $activity): void {
            $grade->update([
                ...$attributes,
                'updated_by' => auth()->id(),
            ]);
            $grade->load('student');

            $activity->record(
                auth()->user(),
                'Professor atualizou nota',
                $grade->student->name.' — '.$assignment->schoolClass->name.' — '.$assignment->subject->name
            );
        });

        return redirect()->route('teacher.grades.index')
            ->with('status', 'Nota atualizada.');
    }

    private function validatedAttributes(Request $request): array
    {
        return $request->validate([
            'school_class_subject_id' => ['required', 'integer', 'exists:school_class_subjects,id'],
            'student_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', UserRole::Student->value),
            ],
            'assessment' => ['required', 'string', 'max:120'],
            'score' => ['required', 'numeric', 'between:0,10'],
            'assessed_at' => ['required', 'date', 'before_or_equal:today'],
        ], [
            'student_id.exists' => 'Selecione uma conta de aluno válida.',
            'score.between' => 'A nota deve estar entre 0 e 10.',
            'assessed_at.before_or_equal' => 'A data da avaliação não pode ser futura.',
        ]);
    }

    private function formOptions(): array
    {
        $teacherId = auth()->id();

        return [
            'assignments' => SchoolClassSubject::where('teacher_id', $teacherId)
                ->whereHas('schoolClass.teachers', fn ($query) => $query->whereKey($teacherId))
                ->with(['schoolClass', 'subject'])
                ->orderBy('school_class_id')
                ->get(),
            'students' => User::where('role', UserRole::Student->value)
                ->whereHas('schoolClasses.teachers', fn ($query) => $query->whereKey($teacherId))
                ->orderBy('name')
                ->get(),
        ];
    }

    private function findAssignedSubject(int $assignmentId): SchoolClassSubject
    {
        return SchoolClassSubject::whereKey($assignmentId)
            ->where('teacher_id', auth()->id())
            ->whereHas('schoolClass.teachers', fn ($query) => $query->whereKey(auth()->id()))
            ->with(['schoolClass', 'subject'])
            ->firstOrFail();
    }

    private function findOwnedGrade(Grade $grade): Grade
    {
        return Grade::whereKey($grade->id)
            ->whereHas('assignment', fn ($query) => $this->assignedQuery($query))
            ->firstOrFail();
    }

    private function assignedQuery(Builder $query): void
    {
        $query->where('teacher_id', auth()->id())
            ->whereHas('schoolClass.teachers', fn ($classQuery) => $classQuery->whereKey(auth()->id()));
    }

    private function ensureStudentIsEnrolled(SchoolClassSubject $assignment, int $studentId): void
    {
        if (! $assignment->schoolClass->students()->whereKey($studentId)->exists()) {
            throw ValidationException::withMessages([
                'student_id' => 'O aluno precisa estar matriculado na turma da disciplina selecionada.',
            ]);
        }
    }
}
