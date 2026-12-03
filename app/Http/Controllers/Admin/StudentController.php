<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AdminActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        return view('admin.students.index', [
            'students' => User::where('role', UserRole::Student->value)
                ->with(['studentProfile', 'schoolClasses'])
                ->orderBy('name')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.students.create');
    }

    public function store(Request $request, AdminActivityLogger $activity): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request);

        DB::transaction(function () use ($attributes, $activity): void {
            $student = User::create([
                'name' => $attributes['name'],
                'email' => $attributes['email'],
                'password' => Str::random(64),
            ]);
            $student->role = UserRole::Student;
            $student->save();
            $student->studentProfile()->create(Arr::only($attributes, [
                'registration_number',
                'course',
                'grade_level',
                'shift',
                'attendance_frequency',
                'absence_percentage',
                'phone',
                'date_of_birth',
                'address',
            ]));

            $status = Password::sendResetLink(['email' => $student->email]);
            if ($status !== Password::RESET_LINK_SENT) {
                throw ValidationException::withMessages([
                    'email' => 'Não foi possível enviar o link para definir a senha. Confira a configuração de e-mail e tente novamente.',
                ]);
            }

            $activity->record(auth()->user(), 'Aluno cadastrado', $student->name);
        });

        return redirect()->route('admin.students.index')
            ->with('status', 'Aluno cadastrado. Um link para definir a senha foi enviado ao e-mail informado.');
    }

    public function show(User $student): View
    {
        $this->ensureStudent($student);
        $student->load(['studentProfile', 'schoolClasses.teachers', 'schoolClasses.subjects']);

        return view('admin.students.show', compact('student'));
    }

    public function edit(User $student): View
    {
        $this->ensureStudent($student);
        $student->load('studentProfile');

        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, User $student, AdminActivityLogger $activity): RedirectResponse
    {
        $this->ensureStudent($student);
        $attributes = $this->validatedAttributes($request, $student);

        DB::transaction(function () use ($student, $attributes, $activity): void {
            $student->update(Arr::only($attributes, ['name', 'email']));
            $student->studentProfile()->updateOrCreate([], Arr::only($attributes, [
                'registration_number',
                'course',
                'grade_level',
                'shift',
                'attendance_frequency',
                'absence_percentage',
                'phone',
                'date_of_birth',
                'address',
            ]));

            $activity->record(auth()->user(), 'Dados do aluno atualizados', $student->name);
        });

        return redirect()->route('admin.students.show', $student)
            ->with('status', 'Dados do aluno atualizados.');
    }

    public function destroy(User $student, AdminActivityLogger $activity): RedirectResponse
    {
        $this->ensureStudent($student);

        DB::transaction(function () use ($student, $activity): void {
            $activity->record(auth()->user(), 'Aluno removido', $student->name);
            $student->delete();
        });

        return redirect()->route('admin.students.index')
            ->with('status', 'Aluno e seus vínculos acadêmicos foram removidos.');
    }

    private function validatedAttributes(Request $request, ?User $student = null): array
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);

        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($student?->id),
            ],
            'registration_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('student_profiles', 'registration_number')
                    ->ignore($student?->studentProfile?->id),
            ],
            'course' => ['nullable', 'string', 'max:160'],
            'grade_level' => ['nullable', 'string', 'max:80'],
            'shift' => ['nullable', 'string', 'max:30'],
            'attendance_frequency' => ['nullable', 'numeric', 'between:0,100'],
            'absence_percentage' => ['nullable', 'numeric', 'between:0,100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'address' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Informe o nome completo do aluno.',
            'email.required' => 'Informe o e-mail do aluno.',
            'email.email' => 'Informe um endereço de e-mail válido.',
            'email.unique' => 'Este e-mail já possui uma conta.',
            'registration_number.required' => 'Informe o número de matrícula.',
            'registration_number.unique' => 'Este número de matrícula já está em uso.',
            'date_of_birth.before' => 'A data de nascimento deve ser anterior a hoje.',
        ]);
    }

    private function ensureStudent(User $student): void
    {
        abort_unless($student->role === UserRole::Student, 404);
    }
}
