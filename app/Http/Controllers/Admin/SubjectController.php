<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use App\Enums\UserRole;
use App\Services\AdminActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(): View
    {
        return view('admin.subjects.index', [
            'subjects' => Subject::withCount('classes')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.subjects.create');
    }

    public function store(Request $request, AdminActivityLogger $activity): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request);
        $subject = Subject::create($attributes);
        $activity->record(auth()->user(), 'Disciplina cadastrada', $subject->name);

        return redirect()->route('admin.subjects.index')
            ->with('status', 'Disciplina cadastrada com sucesso.');
    }

    public function show(Subject $subject): View
    {
        $subject->load(['assignments.schoolClass', 'assignments.teacher']);

        return view('admin.subjects.show', compact('subject'));
    }

    public function edit(Subject $subject): View
    {
        return view('admin.subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject, AdminActivityLogger $activity): RedirectResponse
    {
        $subject->update($this->validatedAttributes($request, $subject));
        $activity->record(auth()->user(), 'Disciplina atualizada', $subject->name);

        return redirect()->route('admin.subjects.show', $subject)
            ->with('status', 'Disciplina atualizada com sucesso.');
    }

    public function destroy(Subject $subject, AdminActivityLogger $activity): RedirectResponse
    {
        DB::transaction(function () use ($subject, $activity): void {
            $activity->record(auth()->user(), 'Disciplina removida', $subject->name);
            $subject->delete();
        });

        return redirect()->route('admin.subjects.index')
            ->with('status', 'Disciplina e seus vínculos acadêmicos foram removidos.');
    }

    public function editAssignments(Subject $subject): View
    {
        $subject->load(['assignments.schoolClass.teachers', 'assignments.teacher']);

        return view('admin.subjects.assignments', [
            'subject' => $subject,
            'classes' => SchoolClass::with('teachers')
                ->orderByDesc('school_year')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function updateAssignments(
        Request $request,
        Subject $subject,
        AdminActivityLogger $activity
    ): RedirectResponse {
        $attributes = $request->validate([
            'assignments' => ['sometimes', 'array'],
            'assignments.*' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', UserRole::Teacher->value),
            ],
        ], [
            'assignments.*.exists' => 'Selecione apenas usuários cadastrados como professores.',
        ]);

        $selectedAssignments = array_filter(
            $attributes['assignments'] ?? [],
            static fn ($teacherId): bool => $teacherId !== null && $teacherId !== ''
        );
        $classIds = array_map('intval', array_keys($selectedAssignments));
        $classes = SchoolClass::with('teachers')->whereIn('id', $classIds)->get()->keyBy('id');
        $sync = [];

        foreach ($selectedAssignments as $classId => $teacherId) {
            $schoolClass = $classes->get((int) $classId);
            if (! $schoolClass || ! $schoolClass->teachers->contains('id', (int) $teacherId)) {
                throw ValidationException::withMessages([
                    'assignments' => 'Cada professor responsável precisa estar associado à turma escolhida.',
                ]);
            }

            $sync[(int) $classId] = ['teacher_id' => (int) $teacherId];
        }

        DB::transaction(function () use ($subject, $sync, $activity): void {
            $subject->classes()->sync($sync);
            $activity->record(auth()->user(), 'Vínculos da disciplina atualizados', $subject->name);
        });

        return redirect()->route('admin.subjects.show', $subject)
            ->with('status', 'Turmas e professores responsáveis atualizados.');
    }

    private function validatedAttributes(Request $request, ?Subject $subject = null): array
    {
        $request->merge([
            'code' => Str::upper(trim((string) $request->input('code'))),
        ]);

        return $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('subjects', 'code')->ignore($subject?->id),
            ],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['sometimes', 'nullable', 'string', 'in:formacao_geral_basica,itinerarios_formativos'],
        ], [
            'code.required' => 'Informe o código da disciplina.',
            'code.unique' => 'Este código já está cadastrado.',
            'name.required' => 'Informe o nome da disciplina.',
            'category.required' => 'Selecione a categoria da matéria.',
        ]);
    }
}
