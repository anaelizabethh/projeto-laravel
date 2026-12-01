<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\SchoolSetting;
use App\Models\User;
use App\Services\AdminActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SchoolClassController extends Controller
{
    public function index(): View
    {
        return view('admin.classes.index', [
            'classes' => SchoolClass::withCount(['students', 'teachers', 'subjects'])
                ->orderByDesc('school_year')
                ->orderBy('name')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.classes.create', $this->formOptions());
    }

    public function store(Request $request, AdminActivityLogger $activity): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request);

        DB::transaction(function () use ($attributes, $activity): void {
            $schoolClass = SchoolClass::create(Arr::only($attributes, ['name', 'section', 'school_year']));
            $schoolClass->teachers()->sync($attributes['teacher_ids'] ?? []);
            $schoolClass->students()->sync($attributes['student_ids'] ?? []);
            $activity->record(auth()->user(), 'Turma criada', $this->className($schoolClass));
        });

        return redirect()->route('admin.classes.index')
            ->with('status', 'Turma criada com sucesso.');
    }

    public function show(SchoolClass $schoolClass): View
    {
        $schoolClass->load([
            'teachers',
            'students.studentProfile',
            'subjectAssignments.subject',
            'subjectAssignments.teacher',
        ]);

        return view('admin.classes.show', compact('schoolClass'));
    }

    public function edit(SchoolClass $schoolClass): View
    {
        return view('admin.classes.edit', [
            ...$this->formOptions(),
            'schoolClass' => $schoolClass->load(['teachers', 'students']),
        ]);
    }

    public function update(Request $request, SchoolClass $schoolClass, AdminActivityLogger $activity): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request, $schoolClass);

        DB::transaction(function () use ($schoolClass, $attributes, $activity): void {
            $schoolClass->update(Arr::only($attributes, ['name', 'section', 'school_year']));
            $teacherIds = $attributes['teacher_ids'] ?? [];
            $schoolClass->subjectAssignments()
                ->whereNotNull('teacher_id')
                ->whereNotIn('teacher_id', $teacherIds)
                ->update(['teacher_id' => null]);
            $schoolClass->teachers()->sync($teacherIds);
            $schoolClass->students()->sync($attributes['student_ids'] ?? []);
            $activity->record(auth()->user(), 'Turma atualizada', $this->className($schoolClass));
        });

        return redirect()->route('admin.classes.show', $schoolClass)
            ->with('status', 'Turma atualizada com sucesso.');
    }

    public function destroy(SchoolClass $schoolClass, AdminActivityLogger $activity): RedirectResponse
    {
        DB::transaction(function () use ($schoolClass, $activity): void {
            $activity->record(auth()->user(), 'Turma removida', $this->className($schoolClass));
            $schoolClass->delete();
        });

        return redirect()->route('admin.classes.index')
            ->with('status', 'Turma e seus vínculos acadêmicos foram removidos.');
    }

    private function validatedAttributes(Request $request, ?SchoolClass $schoolClass = null): array
    {
        $request->merge([
            'section' => trim((string) $request->input('section')),
        ]);

        $section = $request->input('section');
        $year = $request->input('school_year');

        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('school_classes', 'name')
                    ->where(fn ($query) => $query->where('section', $section)->where('school_year', $year))
                    ->ignore($schoolClass?->id),
            ],
            'section' => ['nullable', 'string', 'max:20'],
            'school_year' => ['required', 'integer', 'between:2000,2100'],
            'teacher_ids' => ['sometimes', 'array'],
            'teacher_ids.*' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', UserRole::Teacher->value),
            ],
            'student_ids' => ['sometimes', 'array'],
            'student_ids.*' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', UserRole::Student->value),
            ],
        ], [
            'name.required' => 'Informe o nome da turma.',
            'name.unique' => 'Já existe uma turma com este nome, seção e ano letivo.',
            'school_year.required' => 'Informe o ano letivo.',
            'teacher_ids.*.exists' => 'Selecione apenas usuários cadastrados como professores.',
            'student_ids.*.exists' => 'Selecione apenas usuários cadastrados como alunos.',
        ]);
    }

    private function formOptions(): array
    {
        return [
            'academicYear' => SchoolSetting::query()->findOrFail(1)->academic_year,
            'teachers' => User::where('role', UserRole::Teacher->value)->orderBy('name')->get(),
            'students' => User::where('role', UserRole::Student->value)
                ->with('studentProfile')
                ->orderBy('name')
                ->get(),
        ];
    }

    private function className(SchoolClass $schoolClass): string
    {
        return trim($schoolClass->name.' '.$schoolClass->section).' ('.$schoolClass->school_year.')';
    }
}
