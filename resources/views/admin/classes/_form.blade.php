@php
    $selectedTeacherIds = old('teacher_ids', isset($schoolClass) ? $schoolClass->teachers->modelKeys() : []);
    $selectedStudentIds = old('student_ids', isset($schoolClass) ? $schoolClass->students->modelKeys() : []);
@endphp
<form method="POST" action="{{ isset($schoolClass) ? route('admin.classes.update', $schoolClass) : route('admin.classes.store') }}">
    @csrf
    @if (isset($schoolClass))
        @method('PUT')
    @endif
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="name">Nome da turma</label>
            <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $schoolClass->name ?? '') }}" maxlength="100" required autofocus>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3">
            <label class="form-label" for="section">Seção <span class="text-secondary fw-normal">(opcional)</span></label>
            <input class="form-control @error('section') is-invalid @enderror" id="section" name="section" value="{{ old('section', $schoolClass->section ?? '') }}" maxlength="20">
            @error('section')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3">
            <label class="form-label" for="school_year">Ano letivo</label>
            <input class="form-control @error('school_year') is-invalid @enderror" id="school_year" name="school_year" type="number" min="2000" max="2100" value="{{ old('school_year', $schoolClass->school_year ?? $academicYear) }}" required>
            @error('school_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="teacher_ids">Professores</label>
            <select class="form-select @error('teacher_ids') is-invalid @enderror" id="teacher_ids" name="teacher_ids[]" multiple size="6">
                @foreach ($teachers as $teacher)
                    <option value="{{ $teacher->id }}" @selected(in_array($teacher->id, $selectedTeacherIds))>{{ $teacher->name }} — {{ $teacher->email }}</option>
                @endforeach
            </select>
            @error('teacher_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @error('teacher_ids.*')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            @if ($teachers->isEmpty())<div class="form-text">Cadastre professores antes de associá-los à turma.</div>@endif
        </div>
        <div class="col-md-6">
            <label class="form-label" for="student_ids">Alunos matriculados</label>
            <select class="form-select @error('student_ids') is-invalid @enderror" id="student_ids" name="student_ids[]" multiple size="6">
                @foreach ($students as $student)
                    <option value="{{ $student->id }}" @selected(in_array($student->id, $selectedStudentIds))>
                        {{ $student->name }}{{ $student->studentProfile ? ' — '.$student->studentProfile->registration_number : '' }}
                    </option>
                @endforeach
            </select>
            @error('student_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @error('student_ids.*')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            @if ($students->isEmpty())<div class="form-text">Cadastre alunos antes de matriculá-los.</div>@endif
        </div>
    </div>
    <p class="form-text mt-3 mb-0">Associe disciplinas e professores responsáveis pela página de disciplinas após salvar a turma.</p>
    <div class="d-flex flex-wrap gap-2 mt-4">
        <button class="btn btn-primary" type="submit">{{ isset($schoolClass) ? 'Salvar alterações' : 'Criar turma' }}</button>
        <a class="btn btn-soft" href="{{ route('admin.classes.index') }}">Cancelar</a>
    </div>
</form>
