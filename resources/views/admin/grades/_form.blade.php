<form method="POST" action="{{ isset($grade) ? route('admin.grades.update', $grade) : route('admin.grades.store') }}">
    @csrf
    @if (isset($grade))
        @method('PUT')
    @endif
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="school_class_subject_id">Turma e disciplina</label>
            <select class="form-select @error('school_class_subject_id') is-invalid @enderror" id="school_class_subject_id" name="school_class_subject_id" required>
                <option value="">Selecione</option>
                @foreach ($assignments as $assignment)
                    <option value="{{ $assignment->id }}" @selected(old('school_class_subject_id', $grade->school_class_subject_id ?? '') == $assignment->id)>
                        {{ $assignment->schoolClass->name }} {{ $assignment->schoolClass->section }} · {{ $assignment->subject->name }}
                    </option>
                @endforeach
            </select>
            @error('school_class_subject_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="student_id">Aluno matriculado</label>
            <select class="form-select @error('student_id') is-invalid @enderror" id="student_id" name="student_id" required>
                <option value="">Selecione</option>
                @foreach ($students as $student)
                    <option value="{{ $student->id }}" @selected(old('student_id', $grade->student_id ?? '') == $student->id)>{{ $student->name }}</option>
                @endforeach
            </select>
            @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">O aluno precisa estar matriculado na turma escolhida.</div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="assessment">Avaliação</label>
            <input class="form-control @error('assessment') is-invalid @enderror" id="assessment" name="assessment" value="{{ old('assessment', $grade->assessment ?? '') }}" maxlength="120" placeholder="Ex.: Avaliação bimestral" required>
            @error('assessment')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3">
            <label class="form-label" for="trimester">Trimestre</label>
            <select class="form-select @error('trimester') is-invalid @enderror" id="trimester" name="trimester" required>
                <option value="">Selecione</option>
                @foreach ([1 => '1º trimestre', 2 => '2º trimestre', 3 => '3º trimestre'] as $number => $label)
                    <option value="{{ $number }}" @selected((string) old('trimester', $grade->trimester ?? '') === (string) $number)>{{ $label }}</option>
                @endforeach
            </select>
            @error('trimester')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3">
            <label class="form-label" for="score">Nota (0 a 10)</label>
            <input class="form-control @error('score') is-invalid @enderror" id="score" name="score" type="number" min="0" max="10" step="0.01" value="{{ old('score', $grade->score ?? '') }}" required>
            @error('score')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3">
            <label class="form-label" for="assessed_at">Data da avaliação</label>
            <input class="form-control @error('assessed_at') is-invalid @enderror" id="assessed_at" name="assessed_at" type="date" max="{{ today()->toDateString() }}" value="{{ old('assessed_at', isset($grade) ? $grade->assessed_at->format('Y-m-d') : today()->toDateString()) }}" required>
            @error('assessed_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    @if ($assignments->isEmpty())
        <div class="alert alert-info mt-3 mb-0">Associe disciplinas a turmas antes de lançar notas.</div>
    @elseif ($students->isEmpty())
        <div class="alert alert-info mt-3 mb-0">Cadastre alunos antes de lançar notas.</div>
    @endif
    <div class="d-flex flex-wrap gap-2 mt-4">
        <button class="btn btn-primary" type="submit" @disabled($assignments->isEmpty() || $students->isEmpty())>{{ isset($grade) ? 'Salvar alterações' : 'Registrar nota' }}</button>
        <a class="btn btn-soft" href="{{ route('admin.grades.index') }}">Cancelar</a>
    </div>
</form>
