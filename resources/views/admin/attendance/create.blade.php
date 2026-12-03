@extends('layouts.admin')

@section('title', 'Registrar frequência — EduConnect')
@section('page-title', 'Registrar frequência')

@section('content')
    <div class="admin-section-heading">
        <div><h2>Frequência diária</h2><p>Marque presença ou ausência para cada aluno matriculado.</p></div>
        <a class="btn btn-soft" href="{{ route('admin.attendance.index') }}">Ver registros</a>
    </div>

    <section class="admin-form-card mb-4">
        <form method="GET" action="{{ route('admin.attendance.create') }}" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label" for="school_class_id">Turma</label>
                <select class="form-select" id="school_class_id" name="school_class_id" required>
                    <option value="">Selecione uma turma</option>
                    @foreach ($classes as $schoolClass)
                        <option value="{{ $schoolClass->id }}" @selected(($selectedClass?->id ?? request('school_class_id')) == $schoolClass->id)>
                            {{ $schoolClass->name }} {{ $schoolClass->section }} · {{ $schoolClass->school_year }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="attendance_date">Data</label>
                <input class="form-control" id="attendance_date" name="attendance_date" type="date" max="{{ today()->toDateString() }}" value="{{ $attendanceDate }}" required>
            </div>
            <div class="col-md-2"><button class="btn btn-soft w-100" type="submit">Carregar lista</button></div>
        </form>
    </section>

    @if ($selectedClass)
        <section class="admin-form-card">
            <h2 class="h5 mb-1">{{ $selectedClass->name }} {{ $selectedClass->section }}</h2>
            <p class="text-secondary small mb-3">Frequência de {{ \Illuminate\Support\Carbon::parse($attendanceDate)->format('d/m/Y') }}</p>
            @if ($selectedClass->students->isEmpty())
                <div class="admin-empty-state"><i class="bi bi-people" aria-hidden="true"></i><p>Esta turma ainda não tem alunos matriculados.</p></div>
            @else
                <form method="POST" action="{{ route('admin.attendance.store') }}">
                    @csrf
                    <input type="hidden" name="school_class_id" value="{{ $selectedClass->id }}">
                    <input type="hidden" name="attendance_date" value="{{ $attendanceDate }}">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label" for="subject_id">Matéria <span class="text-secondary fw-normal">(ausências detalhadas)</span></label>
                            <select class="form-select" id="subject_id" name="subject_id">
                                <option value="">Não informar</option>
                                @foreach ($selectedClass->subjects as $subject)
                                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="trimester">Trimestre</label>
                            <select class="form-select" id="trimester" name="trimester">
                                <option value="">Não informar</option>
                                <option value="1">1º trimestre</option>
                                <option value="2">2º trimestre</option>
                                <option value="3">3º trimestre</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="absence_type">Tipo da ausência</label>
                            <select class="form-select" id="absence_type" name="absence_type">
                                <option value="">Não informar</option>
                                <option value="justificada">Falta justificada (FJ)</option>
                                <option value="nao_justificada">Falta não justificada (FNJ)</option>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table admin-table align-middle">
                            <thead><tr><th>Aluno</th><th class="text-center">Presente</th><th class="text-center">Ausente</th></tr></thead>
                            <tbody>
                                @foreach ($selectedClass->students as $student)
                                    @php($currentStatus = old("attendance.{$student->id}", isset($existingRecords[$student->id]) ? (int) $existingRecords[$student->id]->is_present : null))
                                    <tr>
                                        <td><strong>{{ $student->name }}</strong><br><span class="text-secondary small">{{ $student->studentProfile?->registration_number ?? $student->email }}</span></td>
                                        <td class="text-center"><input class="form-check-input" type="radio" name="attendance[{{ $student->id }}]" value="1" aria-label="Presente: {{ $student->name }}" @checked((string) $currentStatus === '1') required></td>
                                        <td class="text-center"><input class="form-check-input" type="radio" name="attendance[{{ $student->id }}]" value="0" aria-label="Ausente: {{ $student->name }}" @checked((string) $currentStatus === '0') required></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @error('attendance')<div class="text-danger small mb-3">{{ $message }}</div>@enderror
                    <button class="btn btn-primary" type="submit">Salvar frequência</button>
                </form>
            @endif
        </section>
    @endif
@endsection
