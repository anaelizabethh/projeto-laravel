@extends('layouts.app')

@section('title', 'Registrar frequência — EduConnect')

@section('content')
    <section class="section-space">
        <div class="container">
            <div class="teacher-page-heading">
                <div><span class="eyebrow">Área do professor</span><h1>Registrar frequência</h1><p>Marque a presença ou ausência de cada aluno matriculado.</p></div>
                <a class="btn btn-soft" href="{{ route('teacher.attendance.index') }}">Ver histórico</a>
            </div>
            <section class="teacher-panel mb-4">
                <form method="GET" action="{{ route('teacher.attendance.create') }}" class="row g-3 align-items-end">
                    <div class="col-md-6">
                        <label class="form-label" for="school_class_id">Turma</label>
                        <select class="form-select" id="school_class_id" name="school_class_id" required>
                            <option value="">Selecione uma turma</option>
                            @foreach ($classes as $schoolClass)
                                <option value="{{ $schoolClass->id }}" @selected(($selectedClass?->id ?? request('school_class_id')) == $schoolClass->id)>
                                    {{ $schoolClass->name }}{{ $schoolClass->section ? ' · '.$schoolClass->section : '' }} · {{ $schoolClass->school_year }}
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
                <section class="teacher-panel">
                    <div class="teacher-panel-heading"><div><h2>{{ $selectedClass->name }}{{ $selectedClass->section ? ' · '.$selectedClass->section : '' }}</h2><p>Frequência de {{ \Illuminate\Support\Carbon::parse($attendanceDate)->format('d/m/Y') }}</p></div></div>
                    @if ($selectedClass->students->isEmpty())
                        <div class="teacher-empty-state">Esta turma ainda não tem alunos matriculados.</div>
                    @else
                        <form method="POST" action="{{ route('teacher.attendance.store') }}">
                            @csrf
                            <input type="hidden" name="school_class_id" value="{{ $selectedClass->id }}">
                            <input type="hidden" name="attendance_date" value="{{ $attendanceDate }}">
                            <div class="table-responsive">
                                <table class="table teacher-table align-middle">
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
        </div>
    </section>
@endsection
