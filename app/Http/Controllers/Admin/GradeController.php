<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\SchoolClassSubject;
use App\Models\SchoolSetting;
use App\Models\User;
use App\Services\AdminActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(): View
    {
        return view('admin.grades.index', [
            'grades' => Grade::with([
                'student',
                'assignment.schoolClass',
                'assignment.subject',
                'assignment.teacher',
            ])->latest('assessed_at')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.grades.create', $this->formOptions());
    }

    public function store(Request $request, AdminActivityLogger $activity): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request);
        $assignment = SchoolClassSubject::with('schoolClass')->findOrFail($attributes['school_class_subject_id']);
        $this->ensureStudentIsEnrolled($assignment, (int) $attributes['student_id']);

        $grade = DB::transaction(function () use ($attributes, $assignment, $activity): Grade {
            $grade = Grade::create([
                ...$attributes,
                'recorded_by' => auth()->id(),
            ]);

            $activity->record(
                auth()->user(),
                'Nota registrada',
                $grade->student->name.' — '.$assignment->subject->name
            );

            return $grade;
        });

        return redirect()->route('admin.grades.index')
            ->with('status', 'Nota registrada com sucesso.');
    }

    public function show(Grade $grade): View
    {
        $grade->load([
            'student',
            'assignment.schoolClass',
            'assignment.subject',
            'assignment.teacher',
            'recorder',
        ]);

        return view('admin.grades.show', compact('grade'));
    }

    public function edit(Grade $grade): View
    {
        $grade->load('assignment');

        return view('admin.grades.edit', [
            ...$this->formOptions($grade),
            'grade' => $grade,
        ]);
    }

    public function update(Request $request, Grade $grade, AdminActivityLogger $activity): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request);
        $assignment = SchoolClassSubject::with('schoolClass')->findOrFail($attributes['school_class_subject_id']);
        $this->ensureStudentIsEnrolled($assignment, (int) $attributes['student_id']);

        DB::transaction(function () use ($grade, $attributes, $assignment, $activity): void {
            $grade->update($attributes);
            $grade->updated_by = auth()->id();
            $grade->save();
            $grade->load('student');

            $activity->record(
                auth()->user(),
                'Nota atualizada',
                $grade->student->name.' — '.$assignment->subject->name
            );
        });

        return redirect()->route('admin.grades.index')
            ->with('status', 'Nota atualizada com sucesso.');
    }

    public function destroy(Grade $grade, AdminActivityLogger $activity): RedirectResponse
    {
        $grade->load(['student', 'assignment.subject']);

        DB::transaction(function () use ($grade, $activity): void {
            $activity->record(
                auth()->user(),
                'Nota removida',
                $grade->student->name.' — '.$grade->assignment->subject->name
            );
            $grade->delete();
        });

        return redirect()->route('admin.grades.index')
            ->with('status', 'Nota removida.');
    }

    private function validatedAttributes(Request $request): array
    {
        return $request->validate([
            'school_class_subject_id' => ['required', 'integer', 'exists:school_class_subjects,id'],
            'student_id' => [
                'required',
                'integer',
                'exists:users,id,role,'.UserRole::Student->value,
            ],
            'assessment' => ['required', 'string', 'max:120'],
            'trimester' => ['sometimes', 'nullable', 'integer', 'between:1,3'],
            'score' => ['required', 'numeric', 'between:0,10'],
            'assessed_at' => ['required', 'date', 'before_or_equal:today'],
        ], [
            'student_id.exists' => 'Selecione uma conta de aluno válida.',
            'assessment.required' => 'Informe a avaliação.',
            'score.between' => 'A nota deve estar entre 0 e 10.',
            'assessed_at.before_or_equal' => 'A data da avaliação não pode ser futura.',
        ]);
    }

    private function ensureStudentIsEnrolled(SchoolClassSubject $assignment, int $studentId): void
    {
        if (! $assignment->schoolClass->students()->whereKey($studentId)->exists()) {
            throw ValidationException::withMessages([
                'student_id' => 'O aluno precisa estar matriculado na turma da disciplina selecionada.',
            ]);
        }
    }

    private function formOptions(?Grade $grade = null): array
    {
        $year = SchoolSetting::query()->findOrFail(1)->academic_year;

        return [
            'assignments' => SchoolClassSubject::with(['schoolClass', 'subject', 'teacher'])
                ->where(function ($query) use ($year, $grade): void {
                    $query->whereHas('schoolClass', fn ($classQuery) => $classQuery->where('school_year', $year));
                    if ($grade) {
                        $query->orWhere('id', $grade->school_class_subject_id);
                    }
                })
                ->orderBy('school_class_id')
                ->get(),
            'students' => User::where('role', UserRole::Student->value)->orderBy('name')->get(),
        ];
    }
}
