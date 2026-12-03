@php
    $profile = $student?->studentProfile;
@endphp
<form method="POST" action="{{ $student ? route('admin.students.update', $student) : route('admin.students.store') }}">
    @csrf
    @if ($student)
        @method('PUT')
    @endif
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="name">Nome completo</label>
            <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $student?->name) }}" maxlength="120" required autofocus>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="email">E-mail</label>
            <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $student?->email) }}" autocomplete="email" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="registration_number">Matrícula</label>
            <input class="form-control @error('registration_number') is-invalid @enderror" id="registration_number" name="registration_number" value="{{ old('registration_number', $profile?->registration_number) }}" maxlength="30" required>
            @error('registration_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="phone">Telefone <span class="text-secondary fw-normal">(opcional)</span></label>
            <input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" type="tel" value="{{ old('phone', $profile?->phone) }}" maxlength="30">
            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="course">Curso <span class="text-secondary fw-normal">(opcional)</span></label>
            <input class="form-control" id="course" name="course" value="{{ old('course', $profile?->course) }}" maxlength="160">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="grade_level">Ano escolar <span class="text-secondary fw-normal">(opcional)</span></label>
            <input class="form-control" id="grade_level" name="grade_level" value="{{ old('grade_level', $profile?->grade_level) }}" maxlength="80">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="shift">Turno <span class="text-secondary fw-normal">(opcional)</span></label>
            <input class="form-control" id="shift" name="shift" value="{{ old('shift', $profile?->shift) }}" maxlength="30">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="attendance_frequency">Frequência escolar (%)</label>
            <input class="form-control" id="attendance_frequency" name="attendance_frequency" type="number" min="0" max="100" step="0.01" value="{{ old('attendance_frequency', $profile?->attendance_frequency) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="absence_percentage">Percentual de ausência (%)</label>
            <input class="form-control" id="absence_percentage" name="absence_percentage" type="number" min="0" max="100" step="0.01" value="{{ old('absence_percentage', $profile?->absence_percentage) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="date_of_birth">Data de nascimento <span class="text-secondary fw-normal">(opcional)</span></label>
            <input class="form-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', $profile?->date_of_birth?->format('Y-m-d')) }}">
            @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label" for="address">Endereço <span class="text-secondary fw-normal">(opcional)</span></label>
            <input class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $profile?->address) }}" maxlength="255">
            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    @unless ($student)
        <p class="small text-secondary mt-3 mb-0">Um link seguro para definir a senha será enviado ao e-mail informado.</p>
    @endunless
    <div class="d-flex flex-wrap gap-2 mt-4">
        <button class="btn btn-primary" type="submit">{{ $student ? 'Salvar alterações' : 'Cadastrar aluno' }}</button>
        <a class="btn btn-soft" href="{{ route('admin.students.index') }}">Cancelar</a>
    </div>
</form>
