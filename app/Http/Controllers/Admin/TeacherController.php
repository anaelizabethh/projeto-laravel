<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AdminActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function index(): View
    {
        return view('admin.teachers.index', [
            'teachers' => User::where('role', UserRole::Teacher->value)
                ->with('teachingClasses.subjects')
                ->orderBy('name')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.teachers.create');
    }

    public function store(Request $request, AdminActivityLogger $activity): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request);

        DB::transaction(function () use ($attributes, $activity): void {
            $teacher = User::create([
                'name' => $attributes['name'],
                'email' => $attributes['email'],
                'password' => Str::random(64),
            ]);
            $teacher->role = UserRole::Teacher;
            if (isset($attributes['profile_photo'])) {
                $teacher->profile_photo_path = $this->storeProfilePhoto($attributes['profile_photo']);
            }
            $teacher->save();

            $status = Password::sendResetLink(['email' => $teacher->email]);

            if ($status !== Password::RESET_LINK_SENT) {
                throw ValidationException::withMessages([
                    'email' => 'Não foi possível enviar o link para definir a senha. Confira a configuração de e-mail e tente novamente.',
                ]);
            }

            $activity->record(auth()->user(), 'Professor cadastrado', $teacher->name);
        });

        return redirect()->route('admin.dashboard')
            ->with('status', 'Professor cadastrado. Um link para definir a senha foi enviado ao e-mail informado.');
    }

    public function show(User $teacher): View
    {
        $this->ensureTeacher($teacher);
        $teacher->load('teachingClasses');

        return view('admin.teachers.show', compact('teacher'));
    }

    public function edit(User $teacher): View
    {
        $this->ensureTeacher($teacher);

        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, User $teacher, AdminActivityLogger $activity): RedirectResponse
    {
        $this->ensureTeacher($teacher);
        $attributes = $this->validatedAttributes($request, $teacher);
        $profilePhoto = $attributes['profile_photo'] ?? null;
        unset($attributes['profile_photo']);
        $oldPhotoPath = $teacher->profile_photo_path;

        DB::transaction(function () use ($teacher, $attributes, $activity, $profilePhoto): void {
            $teacher->update($attributes);
            if ($profilePhoto) {
                $teacher->profile_photo_path = $this->storeProfilePhoto($profilePhoto);
                $teacher->save();
            }
            $activity->record(auth()->user(), 'Dados do professor atualizados', $teacher->name);
        });

        if ($profilePhoto && $oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()->route('admin.teachers.show', $teacher)
            ->with('status', 'Dados do professor atualizados.');
    }

    public function destroy(User $teacher, AdminActivityLogger $activity): RedirectResponse
    {
        $this->ensureTeacher($teacher);

        $photoPath = $teacher->profile_photo_path;

        DB::transaction(function () use ($teacher, $activity): void {
            $activity->record(auth()->user(), 'Professor removido', $teacher->name);
            $teacher->delete();
        });
        if ($photoPath) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()->route('admin.teachers.index')
            ->with('status', 'Professor removido.');
    }

    private function validatedAttributes(Request $request, ?User $teacher = null): array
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
                Rule::unique('users', 'email')->ignore($teacher?->id),
            ],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Informe o nome completo do professor.',
            'email.required' => 'Informe o e-mail do professor.',
            'email.email' => 'Informe um endereço de e-mail válido.',
            'email.unique' => 'Este e-mail já possui uma conta.',
            'profile_photo.image' => 'Envie uma imagem válida para a foto do professor.',
            'profile_photo.max' => 'A foto deve ter no máximo 2 MB.',
        ]);
    }

    private function storeProfilePhoto(\Illuminate\Http\UploadedFile $photo): string
    {
        $path = $photo->store('teacher-photos', 'public');
        if (! is_string($path)) {
            throw new \RuntimeException('Não foi possível salvar a foto do professor.');
        }

        return $path;
    }

    private function ensureTeacher(User $teacher): void
    {
        abort_unless($teacher->role === UserRole::Teacher, 404);
    }
}
